import { spawn } from 'child_process';
import { writeFileSync } from 'fs';

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const profileDir = 'D:\\AI WEBSITES\\DIVIGEMS\\tmp_chrome_profile';

async function run() {
    const chrome = spawn(chromePath, [
        '--headless=new',
        '--remote-debugging-port=9222',
        `--user-data-dir=${profileDir}`,
        '--window-size=1200,900',
        '--disable-gpu',
        '--hide-scrollbars'
    ]);

    let versionData = null;
    for (let i = 0; i < 20; i++) {
        try {
            await new Promise(r => setTimeout(r, 400));
            const versionRes = await fetch('http://127.0.0.1:9222/json/version');
            versionData = await versionRes.json();
            if (versionData && versionData.webSocketDebuggerUrl) break;
        } catch (e) {
            // wait
        }
    }

    const wsUrl = versionData.webSocketDebuggerUrl;

    try {
        const ws = new WebSocket(wsUrl);
        await new Promise((resolve) => ws.onopen = resolve);

        let id = 1;
        function send(method, params = {}) {
            return new Promise((resolve) => {
                const curId = id++;
                const handler = (e) => {
                    const res = JSON.parse(e.data);
                    if (res.id === curId) {
                        ws.removeEventListener('message', handler);
                        resolve(res.result);
                    }
                };
                ws.addEventListener('message', handler);
                ws.send(JSON.stringify({ id: curId, method, params }));
            });
        }

        const pagesToCapture = [
            { url: 'http://localhost:8000', width: 1024, file: 'D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_homepage_v2.png' },
            { url: 'http://localhost:8000/product/scorpio-crystal-bracelet', width: 1058, file: 'D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_product_detail.png' },
            { url: 'http://localhost:8000/journal', width: 1058, file: 'D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_journal.png' },
            { url: 'http://localhost:8000/journal/small-rituals-for-lasting-beauty', width: 897, file: 'D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_article_social.png' }
        ];

        for (const item of pagesToCapture) {
            console.log(`Capturing ${item.url} at ${item.width}px...`);
            const { targetId } = await send('Target.createTarget', { url: 'about:blank' });
            const targetWs = new WebSocket(`ws://127.0.0.1:9222/devtools/page/${targetId}`);
            await new Promise((resolve) => targetWs.onopen = resolve);

            let tId = 1;
            function tSend(method, params = {}) {
                return new Promise((resolve) => {
                    const curId = tId++;
                    const handler = (e) => {
                        const res = JSON.parse(e.data);
                        if (res.id === curId) {
                            targetWs.removeEventListener('message', handler);
                            resolve(res.result);
                        }
                    };
                    targetWs.addEventListener('message', handler);
                    targetWs.send(JSON.stringify({ id: curId, method, params }));
                });
            }

            await tSend('Page.enable');
            await tSend('Emulation.setDeviceMetricsOverride', {
                width: item.width,
                height: 1000,
                deviceScaleFactor: 1,
                mobile: false
            });

            await tSend('Page.navigate', { url: item.url });
            await new Promise(r => setTimeout(r, 2000));

            // Full page layout metric
            const layoutMetrics = await tSend('Page.getLayoutMetrics');
            const contentSize = layoutMetrics.contentSize || layoutMetrics.cssContentSize;

            await tSend('Emulation.setDeviceMetricsOverride', {
                width: item.width,
                height: Math.ceil(contentSize.height),
                deviceScaleFactor: 1,
                mobile: false
            });
            await new Promise(r => setTimeout(r, 500));

            const { data } = await tSend('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
            writeFileSync(item.file, Buffer.from(data, 'base64'));
            console.log(`Saved ${item.file}`);

            await send('Target.closeTarget', { targetId });
        }

        ws.close();
    } catch (err) {
        console.error('Error during capture:', err);
    } finally {
        chrome.kill();
    }
}

run();

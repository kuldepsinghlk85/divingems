import { spawn } from 'child_process';
import { writeFileSync } from 'fs';

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const profileDir = 'D:\\AI WEBSITES\\DIVIGEMS\\tmp_chrome_profile';

async function run() {
    const chrome = spawn(chromePath, [
        '--headless=new',
        '--remote-debugging-port=9222',
        `--user-data-dir=${profileDir}`,
        '--window-size=1400,1000',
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

        // 1. Capture Admin Homepage Designer Panel
        console.log('Capturing Admin Homepage Designer...');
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
            width: 1400,
            height: 1000,
            deviceScaleFactor: 1,
            mobile: false
        });

        // Login first
        await tSend('Page.navigate', { url: 'http://localhost:8000/admin/login' });
        await new Promise(r => setTimeout(r, 1500));
        await tSend('Runtime.evaluate', {
            expression: `
                document.querySelector('input[name="email"]').value = 'admin@divingems.com';
                document.querySelector('input[name="password"]').value = 'AdminPassword123!';
                document.querySelector('form').submit();
            `
        });
        await new Promise(r => setTimeout(r, 2000));

        // Navigate to Homepage Designer
        await tSend('Page.navigate', { url: 'http://localhost:8000/admin/homepage-designer' });
        await new Promise(r => setTimeout(r, 2000));

        // Capture full page of admin designer
        const layoutMetrics = await tSend('Page.getLayoutMetrics');
        const contentSize = layoutMetrics.contentSize || layoutMetrics.cssContentSize;

        await tSend('Emulation.setDeviceMetricsOverride', {
            width: 1400,
            height: Math.min(2200, Math.ceil(contentSize.height)),
            deviceScaleFactor: 1,
            mobile: false
        });
        await new Promise(r => setTimeout(r, 500));

        const adminSnap = await tSend('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        writeFileSync('D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_admin_homepage_designer.png', Buffer.from(adminSnap.data, 'base64'));
        console.log('Saved live_admin_homepage_designer.png');

        await send('Target.closeTarget', { targetId });

        // 2. Capture Live Homepage with New Modules
        console.log('Capturing Live Homepage...');
        const { targetId: homeTargetId } = await send('Target.createTarget', { url: 'about:blank' });
        const homeWs = new WebSocket(`ws://127.0.0.1:9222/devtools/page/${homeTargetId}`);
        await new Promise((resolve) => homeWs.onopen = resolve);

        let hId = 1;
        function hSend(method, params = {}) {
            return new Promise((resolve) => {
                const curId = hId++;
                const handler = (e) => {
                    const res = JSON.parse(e.data);
                    if (res.id === curId) {
                        homeWs.removeEventListener('message', handler);
                        resolve(res.result);
                    }
                };
                homeWs.addEventListener('message', handler);
                homeWs.send(JSON.stringify({ id: curId, method, params }));
            });
        }

        await hSend('Page.enable');
        await hSend('Emulation.setDeviceMetricsOverride', {
            width: 1024,
            height: 1000,
            deviceScaleFactor: 1,
            mobile: false
        });

        await hSend('Page.navigate', { url: 'http://localhost:8000' });
        await new Promise(r => setTimeout(r, 2000));

        const homeMetrics = await hSend('Page.getLayoutMetrics');
        const homeContentSize = homeMetrics.contentSize || homeMetrics.cssContentSize;

        await hSend('Emulation.setDeviceMetricsOverride', {
            width: 1024,
            height: Math.ceil(homeContentSize.height),
            deviceScaleFactor: 1,
            mobile: false
        });
        await new Promise(r => setTimeout(r, 600));

        const homeSnap = await hSend('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        writeFileSync('D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_homepage_modular.png', Buffer.from(homeSnap.data, 'base64'));
        console.log('Saved live_homepage_modular.png');

        await send('Target.closeTarget', { targetId: homeTargetId });

        ws.close();
    } catch (err) {
        console.error('Error during capture:', err);
    } finally {
        chrome.kill();
    }
}

run();

import { spawn } from 'child_process';
import { writeFileSync } from 'fs';

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const profileDir = 'D:\\AI WEBSITES\\DIVIGEMS\\tmp_chrome_profile';

async function run() {
    const chrome = spawn(chromePath, [
        '--headless=new',
        '--remote-debugging-port=9222',
        `--user-data-dir=${profileDir}`,
        '--window-size=1568,1100',
        '--disable-gpu',
        '--hide-scrollbars'
    ]);

    // Retry fetching version until Chrome starts listening
    let versionData = null;
    for (let i = 0; i < 15; i++) {
        try {
            await new Promise(r => setTimeout(r, 400));
            const versionRes = await fetch('http://127.0.0.1:9222/json/version');
            versionData = await versionRes.json();
            if (versionData && versionData.webSocketDebuggerUrl) break;
        } catch (e) {
            // waiting for Chrome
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

        // Create target
        const { targetId } = await send('Target.createTarget', { url: 'about:blank' });
        
        // Connect to target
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
        await tSend('Page.navigate', { url: 'http://localhost:8000/admin/login' });
        await new Promise(r => setTimeout(r, 1500));

        // Fill form and submit
        await tSend('Runtime.evaluate', {
            expression: `
                document.querySelector('input[name="email"]').value = 'admin@divingems.com';
                document.querySelector('input[name="password"]').value = 'AdminPassword123!';
                document.querySelector('form').submit();
            `
        });

        // Wait for redirect to dashboard
        await new Promise(r => setTimeout(r, 2500));

        // Capture screenshot
        const { data } = await tSend('Page.captureScreenshot', { format: 'png' });
        writeFileSync('D:\\AI WEBSITES\\DIVIGEMS\\public\\screenshots\\live_admin_dashboard.png', Buffer.from(data, 'base64'));
        console.log('Admin dashboard screenshot captured successfully!');

        targetWs.close();
        ws.close();
    } catch (err) {
        console.error('Error during capture:', err);
    } finally {
        chrome.kill();
    }
}

run();

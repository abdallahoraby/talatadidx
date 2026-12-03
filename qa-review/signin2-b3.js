// node signin2-b3.js -> direct visit to the sign-in deep link in Chrome, as a user clicking the CTA would
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const sleep = ms => new Promise(r => setTimeout(r, ms));
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'si2-' + Date.now()) });
  for (let i = 1; i <= 2; i++) {
    const p = await b.newPage(); await p.setViewport({ width: 1280, height: 800 });
    const t0 = Date.now(); let st = '-';
    try { const r = await p.goto('https://3ddiagnostix.com/newconnect-ui/auth/sign-in', { waitUntil: 'domcontentloaded', timeout: 60000 }); st = r.status(); } catch (e) { st = e.message; }
    await sleep(9000);
    console.log(i, st, (Date.now() - t0) + 'ms', p.url(), JSON.stringify((await p.evaluate(() => document.body ? document.body.innerText : '')).replace(/\s+/g, ' ').slice(0, 140)));
    await p.screenshot({ path: path.join(__dirname, 'screenshots', '2026-11-01', 'signin-link-' + i + '.png') });
    await p.close();
  }
  await b.close();
})();

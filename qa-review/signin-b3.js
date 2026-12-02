// node signin-b3.js -> what a real browser gets from the sign-in CTA; plus scroll jump when switching accordion items on phone
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const sleep = ms => new Promise(r => setTimeout(r, ms));
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'si-' + Date.now()) });
  let p = await b.newPage();
  for (const u of ['https://3ddiagnostix.com/newconnect-ui/auth/sign-in', 'https://3ddiagnostix.com/newconnect-ui/', 'https://3ddiagnostix.com/']) {
    try { const r = await p.goto(u, { waitUntil: 'networkidle2', timeout: 45000 }); await sleep(1500); console.log(u, '->', r.status(), p.url(), JSON.stringify(await p.title()), JSON.stringify((await p.evaluate(() => document.body.innerText)).replace(/\s+/g, ' ').slice(0, 160))); } catch (e) { console.log(u, 'ERR', e.message); }
  }
  await p.screenshot({ path: path.join(__dirname, 'screenshots', '2026-11-01', 'signin-link.png') });
  await p.close();
  for (const [u, sel, W] of [['/digital-design-services/', 'details.svc-acc summary', 390], ['/ismile-clear-aligners/', '[data-hf-faq] button', 390]]) {
    p = await b.newPage(); await p.setViewport({ width: W, height: 844, isMobile: true, hasTouch: true });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    const ss = await p.$$(sel);
    for (const i of [1, 2]) {
      await ss[i].evaluate(e => e.scrollIntoView({ block: 'center' })); await sleep(300);
      const before = await ss[i].evaluate(e => Math.round(e.getBoundingClientRect().top));
      await ss[i].tap(); await sleep(900);
      const after = await ss[i].evaluate(e => Math.round(e.getBoundingClientRect().top));
      console.log(u, 'item', i, 'top before', before, 'after', after);
    }
    await p.close();
  }
  await b.close();
})();

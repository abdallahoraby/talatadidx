const p = require('../themes/threeddx/node_modules/puppeteer-core'), os = require('os'), path = require('path'), fs = require('fs');
const DIR = 'C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v2';
const pages = require('./pages.json');
(async () => {
  const b = await p.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', userDataDir: path.join(os.tmpdir(), 'v-' + Date.now()) });
  const seen = new Set();
  for (const [pth, f] of Object.entries(pages)) {
    if (pth === '/' || seen.has(f)) continue; seen.add(f);
    const res = {};
    for (const [kind, url] of [['live', 'http://localhost:8080' + pth], ['file', 'file:///' + DIR + '/' + f]]) {
      const g = await b.newPage(); const failed = [], local = [];
      await g.setRequestInterception(true);
      g.on('request', (r) => { if (kind === 'file' && /localhost/.test(r.url())) { local.push(r.url()); r.abort(); } else r.continue(); });
      g.on('requestfailed', (r) => failed.push(r.url().slice(0, 80)));
      await g.setViewport({ width: 1440, height: 900 });
      await g.goto(url, { waitUntil: 'load', timeout: 90000 });
      await g.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { scrollTo(0, y); await new Promise(r => setTimeout(r, 80)); } scrollTo(0, 0); });
      await new Promise(r => setTimeout(r, 2000));
      res[kind] = await g.evaluate(() => ({ h: document.documentElement.scrollHeight, broken: [...document.images].filter(i => i.complete && !i.naturalWidth && i.src).length, links: [...new Set([...document.querySelectorAll('a[href$=".html"],a[href*=".html#"]')].map(a => a.getAttribute('href')))].join(' ') }));
      res[kind].local = local.length; res[kind].failed = failed.filter(u => !/youtube|google|gstatic|doubleclick/.test(u)).length;
      if (kind === 'file') await g.screenshot({ path: 'v-' + f.replace('.html', '') + '.png', clip: { x: 0, y: 0, width: 1440, height: 800 } });
      await g.close();
    }
    console.log(f, JSON.stringify(res));
  }
  await b.close();
})();

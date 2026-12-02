// node misc-b3.js -> heading accessible text, unnamed header link, alt text list, font preload, 360px overflow, repeat-visit cache headers
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const r = require('./results-b3.json');
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'mi-' + Date.now()) });
  let p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
  for (const u of ['/cbct-scan-analysis/', '/ismile-clear-aligners/', '/digital-design-services/']) {
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    console.log(u, JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('main h2')].filter(h => h.querySelector('br')).map(h => ({ aria: h.getAttribute('aria-label'), sr: (h.querySelector('.sr-only,.screen-reader-text') || {}).textContent, html: h.innerHTML.replace(/\s+/g, ' ').slice(0, 130) })))));
  }
  console.log('unnamed', await p.evaluate(() => [...document.querySelectorAll('header a')].filter(a => { const n = (a.getAttribute('aria-label') || a.textContent || '').trim(); const imgs = [...a.querySelectorAll('img')].map(i => i.alt).join(''); return !n && !imgs; }).map(a => a.outerHTML.slice(0, 240)).join(' ## ') || 'none'));
  console.log('preload', await p.evaluate(() => [...document.querySelectorAll('link[rel=preload]')].map(l => l.as + ' ' + l.href.split('/').pop()).join(' | ') || 'none'));
  const res = await p.goto('http://localhost:8080/wp-content/themes/threeddx/assets/images/logo-3d-diagnostix.png'); console.log('static cache', res.headers()['cache-control'], res.headers()['expires']);
  await p.close();
  for (const W of [360, 340]) { p = await b.newPage(); await p.setViewport({ width: W, height: 800, isMobile: true, hasTouch: true }); await p.goto('http://localhost:8080/cbct-scan-analysis/', { waitUntil: 'networkidle2' }); console.log(W, 'scrollWidth', await p.evaluate(() => document.documentElement.scrollWidth)); await p.close(); }
  await b.close();
  for (const k of Object.keys(r).filter(k => k.endsWith('@1440'))) console.log(k, 'alts:', r[k].alts.join(' | '));
})();

// node deepcheck.js <width> : compares every element of each exported page with the live page.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const W = +process.argv[2] || 1440;
const DIR = 'C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v2';
const pages = require('./pages.json');
const PROPS = ['fontSize', 'lineHeight', 'fontWeight', 'letterSpacing', 'color', 'backgroundColor', 'borderRadius', 'paddingTop', 'paddingLeft', 'opacity', 'boxShadow', 'display', 'transform', 'overflow', 'fontFamily', 'borderTopColor', 'borderTopWidth'];
async function snap(b, url) {
  const p = await b.newPage(); await p.setViewport({ width: W, height: 900 });
  await p.setRequestInterception(true); p.on('request', r => /youtube|ytimg|google/.test(r.url()) ? r.abort() : r.continue());
  await p.goto(url, { waitUntil: 'networkidle2', timeout: 120000 });
  await p.evaluate(async () => { document.documentElement.style.scrollBehavior = 'auto'; for (let y = 0; y < document.body.scrollHeight; y += 250) { scrollTo(0, y); await new Promise(r => setTimeout(r, 180)); } await new Promise(r => setTimeout(r, 2500)); scrollTo(0, 0); await new Promise(r => setTimeout(r, 600)); });
  await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important} video{visibility:hidden}' });
  await p.evaluate(() => { document.querySelectorAll('[data-count-up]').forEach(e => e.textContent = e.dataset.countUp); });
  await new Promise(r => setTimeout(r, 500));
  const d = await p.evaluate((PROPS) => {
    const out = []; const walk = (el, ps) => { const r = el.getBoundingClientRect(), cs = getComputedStyle(el); const o = { ps, tag: el.tagName, cls: (typeof el.className === 'string' ? el.className : '').slice(0, 50), x: Math.round(r.left), y: Math.round(r.top + scrollY), w: Math.round(r.width), h: Math.round(r.height) }; PROPS.forEach(k => o[k] = cs[k]); out.push(o); [...el.children].filter(c => !['SCRIPT', 'STYLE', 'LINK', 'META', 'NOSCRIPT'].includes(c.tagName)).forEach((c, i) => walk(c, ps + '>' + c.tagName.toLowerCase() + i)); };
    walk(document.body, 'body'); return out; }, PROPS);
  await p.close(); return d;
}
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'dc-' + Date.now()) });
  const seen = new Set();
  for (const [pth, f] of Object.entries(pages)) {
    if (pth === '/' || seen.has(f)) continue; seen.add(f);
    const [a, c] = [await snap(b, 'http://localhost:8080' + pth), await snap(b, 'file:///' + DIR + '/' + f)];
    const m = new Map(c.map(o => [o.ps, o])); const diffs = [];
    for (const x of a) { const y = m.get(x.ps); if (!y) { diffs.push('MISSING ' + x.ps + ' ' + x.tag + '.' + x.cls); continue; } const d = []; if (x.tag !== y.tag) d.push('tag'); ['x', 'y', 'w', 'h'].forEach(k => { if (Math.abs(x[k] - y[k]) > 1) d.push(k + ' ' + x[k] + '→' + y[k]); }); PROPS.forEach(k => { if (x[k] !== y[k]) d.push(k + ' ' + x[k] + '→' + y[k]); }); if (d.length) diffs.push(x.tag + '.' + x.cls + ' [' + x.ps + '] ' + d.join(' | ')); }
    console.log(`${f} @${W}: ${a.length} elements live, ${c.length} in file, ${diffs.length} differences`);
    diffs.slice(0, 8).forEach(x => console.log('   ' + x.slice(0, 260)));
  }
  await b.close();
})();

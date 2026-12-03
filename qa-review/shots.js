// node qa-review/shots.js  -> full-page shots of the 7 pages at 1440 and 390, plus the home mockup
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const OUT = path.join(__dirname, 'screenshots');
const MOCK = 'file:///' + path.join(os.homedir(), 'Downloads/New folder (3)/index.html').split(path.sep).join('/');
const pages = [['all-on-x','/all-on-x/'],['magnetix','/magnetix-guided-surgery/'],['temporary','/temporary-restorations-immediate-transitional/'],['chairside','/chairside-assistance/'],['final','/final-restorations/'],['photogrammetry','/photogrammetry/'],['home','/home-v2-concept/'],['home-mockup',MOCK]];
async function shot(b, name, url, W) {
  const p = await b.newPage(); await p.setViewport({ width: W, height: 900 }); await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  const errs = []; p.on('pageerror', e => errs.push(e.message)); p.on('response', r => { if (r.status() >= 400) errs.push(r.status() + ' ' + r.url()); });
  await p.goto(url.startsWith('file') ? url : 'http://localhost:8080' + url, { waitUntil: 'networkidle2', timeout: 120000 });
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 80)); } window.scrollTo(0, 0); });
  await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
  await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible','is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('.title-reveal__word').forEach(e => { e.style.filter = 'none'; e.style.opacity = 1; e.style.transform = 'none'; }); document.querySelectorAll('[data-count-up]').forEach(e => e.textContent = e.dataset.countUp); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading='eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 8000); }))); await new Promise(r => setTimeout(r, 800)); });
  const info = await p.evaluate(() => ({ h: document.documentElement.scrollHeight, sw: document.documentElement.scrollWidth, broken: [...document.images].filter(i => i.complete && i.naturalWidth === 0).map(i => i.src) }));
  await p.screenshot({ path: path.join(OUT, `${name}-${W}.png`), fullPage: true });
  console.log(name, W, JSON.stringify(info), errs.slice(0, 8).join(' | '));
  await p.close();
}
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'qa-' + Date.now()) });
  for (const [n, u] of pages) for (const W of [1440, 390]) await shot(b, n, u, W);
  await b.close();
})();

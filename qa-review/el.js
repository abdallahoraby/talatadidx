// node el.js -> screenshots of the sections around suspicious text, into shots/el-*.png
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const jobs = [
  ['chairside-photog-768', '/chairside-assistance/', 768, 'Photogrammetry Services'],
  ['chairside-photog-1024', '/chairside-assistance/', 1024, 'Photogrammetry Services'],
  ['photog-why-768', '/photogrammetry/', 768, 'Why Photogrammetry Matters'],
  ['photog-watch-768', '/photogrammetry/', 768, 'Watch Photogrammetry in Action'],
  ['photog-watch-390', '/photogrammetry/', 390, 'Watch Photogrammetry in Action'],
  ['home-res-1024', '/', 1024, 'Keep the'],
  ['home-wwd-768', '/', 768, 'One workflow'],
  ['mx-cases-768', '/magnetix-guided-surgery/', 768, 'Case Studies PDF'],
  ['temp-hover-768', '/temporary-restorations-immediate-transitional/', 768, 'GFMP (Guided Full Mouth'],
];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'el-' + Date.now()) });
  for (const [n, u, W, txt] of jobs) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('.title-reveal__word').forEach(e => { e.style.filter = 'none'; e.style.opacity = 1; e.style.transform = 'none'; }); });
    const h = await p.evaluateHandle(t => { const el = [...document.querySelectorAll('h1,h2,h3,p')].find(e => e.textContent.replace(/\s+/g, ' ').includes(t)); return el && el.closest('section') || el; }, txt);
    const el = h.asElement(); if (!el) { console.log('miss', n); continue; }
    await el.evaluate(e => e.scrollIntoView()); await new Promise(r => setTimeout(r, 800));
    await el.screenshot({ path: path.join(__dirname, 'shots', `el-${n}.png`) }); console.log('ok', n);
    await p.close();
  }
  await b.close();
})();

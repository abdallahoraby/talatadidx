// node hero-contrast-b3.js -> sample pixels behind named text blocks (hero heading accent, hero copy, AI tile 1, CTA copy)
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const lum = ([r, g, b]) => { const f = v => { v /= 255; return v <= .03928 ? v / 12.92 : ((v + .055) / 1.055) ** 2.4; }; return .2126 * f(r) + .7152 * f(g) + .0722 * f(b); };
const cr = (a, b) => { const [l, d] = [lum(a), lum(b)].sort((x, y) => y - x); return (l + .05) / (d + .05); };
const jobs = [
  ['gs', '/guided-surgery-solutions/', ['On Your Terms', 'A flexible guided', 'Whether you\'re placing']],
  ['cbct', '/cbct-scan-analysis/', ['One Clear Report', 'Comprehensive CBCT', 'Choose the evaluations relevant']],
  ['ismile', '/ismile-clear-aligners/', ['to a Better Smile', 'Orthodontist-planned clear', 'Whether you are treating']],
  ['lab', '/mobile-lab-support/', ['Delivered Chairside', 'On-site scanning', 'Plan the workflow']],
  ['ai', '/3ddx-ai-planning/', ['the-loop Clinical', 'Explore the first', 'Approve & Proceed', 'If the proposed plan', '3DDX AI™ prepares']],
  ['dd', '/digital-design-services/', ['Production-Ready Files', 'Expert-led dental', 'Keep your manufacturing workflow']],
];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'hc-' + Date.now()) });
  const worker = await b.newPage();
  for (const [k, u, texts] of jobs) for (const W of [1440, 768, 390]) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900, isMobile: W < 768, hasTouch: W < 768 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
    await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 4000); }))); });
    const h = await p.evaluate(() => document.documentElement.scrollHeight); await p.setViewport({ width: W, height: Math.min(h, 16000), isMobile: W < 768, hasTouch: W < 768 }); await new Promise(r => setTimeout(r, 500));
    const items = await p.evaluate(texts => texts.map(t => { const first = t.split(' ')[0]; const all = [...document.querySelectorAll('main h1 span,main h1,main h2,main h3,main p,main span')].filter(e => e.textContent.replace(/\s+/g, ' ').includes(t) && e.getBoundingClientRect().height); const e = all.sort((a, c) => a.textContent.length - c.textContent.length)[0]; if (!e) return null; const words = e.querySelector('.title-reveal__word') || e; const r = e.getBoundingClientRect(); const c = getComputedStyle(words).color.match(/[\d.]+/g).map(Number); return { t, x: r.left, y: r.top + scrollY, w: r.width, h: r.height, c: c.slice(0, 3), fs: parseFloat(getComputedStyle(words).fontSize) }; }).filter(Boolean), texts);
    await p.addStyleTag({ content: 'main *{color:transparent!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important}' });
    await new Promise(r => setTimeout(r, 200));
    const png = await p.screenshot({ encoding: 'base64' });
    await worker.setContent('<canvas id=c></canvas>');
    const res = await worker.evaluate(async (png, items) => { const i = new Image(); i.src = 'data:image/png;base64,' + png; await new Promise(r => i.onload = r); const c = document.getElementById('c'); c.width = i.width; c.height = i.height; const x = c.getContext('2d'); x.drawImage(i, 0, 0); return items.map(o => { const d = x.getImageData(o.x, o.y, o.w, o.h).data; const px = []; for (let k = 0; k < d.length; k += 40) px.push([d[k], d[k + 1], d[k + 2]]); return { ...o, px }; }); }, png, items);
    for (const o of res) { const v = o.px.map(q => cr(o.c, q)).sort((a, c) => a - c); console.log(`${k}@${W} "${o.t}" ${o.fs}px rgb(${o.c}) median ${v[v.length >> 1].toFixed(2)} worst10% ${v[Math.floor(v.length * .1)].toFixed(2)}`); }
    await p.close();
  }
  await b.close();
})();

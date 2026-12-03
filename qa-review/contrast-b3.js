// node contrast-b3.js -> contrast of text over photos/gradients: hide the text, sample the pixels behind it from a real screenshot
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const pages = { gs: '/guided-surgery-solutions/', cbct: '/cbct-scan-analysis/', ismile: '/ismile-clear-aligners/', lab: '/mobile-lab-support/', ai: '/3ddx-ai-planning/', dd: '/digital-design-services/' };
const lum = ([r, g, b]) => { const f = v => { v /= 255; return v <= .03928 ? v / 12.92 : ((v + .055) / 1.055) ** 2.4; }; return .2126 * f(r) + .7152 * f(g) + .0722 * f(b); };
const cr = (a, b) => { const [l, d] = [lum(a), lum(b)].sort((x, y) => y - x); return (l + .05) / (d + .05); };
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'ct-' + Date.now()) });
  const worker = await b.newPage();
  for (const [k, u] of Object.entries(pages)) for (const W of [1440, 768, 390]) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900, isMobile: W < 768, hasTouch: W < 768 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
    await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 4000); }))); });
    const h = await p.evaluate(() => document.documentElement.scrollHeight); await p.setViewport({ width: W, height: Math.min(h, 16000), isMobile: W < 768, hasTouch: W < 768 });
    await new Promise(r => setTimeout(r, 500));
    // candidates: text in a section whose background is a photo or gradient; report the group of light-on-image text
    const items = await p.evaluate(() => {
      const out = [];
      const hasImgBg = e => { let a = e; while (a && a !== document.documentElement) { const s = getComputedStyle(a); if (s.backgroundImage !== 'none') return true; const c = s.backgroundColor.match(/[\d.]+/g).map(Number); if (c.length < 4 || c[3] > .95) return false; if ([...a.children].some(c2 => (c2.tagName === 'IMG' || c2.tagName === 'PICTURE') && getComputedStyle(c2).position === 'absolute')) return true; a = a.parentElement; } return false; };
      document.querySelectorAll('main h1,main h2,main h3,main p,main li,main .title-reveal__word,main a').forEach(e => {
        const own = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim()); if (!own) return; const r = e.getBoundingClientRect(); if (!r.width || !r.height) return; const s = getComputedStyle(e); if (!hasImgBg(e)) return; const c = s.color.match(/[\d.]+/g).map(Number); if (c.length > 3 && c[3] < .5) return;
        out.push({ x: r.left, y: r.top + scrollY, w: r.width, h: r.height, c: c.slice(0, 3), a: c.length > 3 ? c[3] : 1, fs: parseFloat(s.fontSize), fw: +s.fontWeight, t: e.textContent.trim().replace(/\s+/g, ' ').slice(0, 38) });
      });
      return out.filter(o => o.y < 15900);
    });
    await p.addStyleTag({ content: 'main *{color:transparent!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important}main svg{visibility:hidden}main a,main button{border-color:transparent!important}' });
    await new Promise(r => setTimeout(r, 200));
    const png = (await p.screenshot({ encoding: 'base64' }));
    await worker.setContent('<canvas id=c></canvas>');
    const res = await worker.evaluate(async (png, items) => {
      const i = new Image(); i.src = 'data:image/png;base64,' + png; await new Promise(r => i.onload = r);
      const c = document.getElementById('c'); c.width = i.width; c.height = i.height; const x = c.getContext('2d'); x.drawImage(i, 0, 0);
      return items.map(o => { const d = x.getImageData(Math.max(0, o.x), o.y, Math.min(o.w, i.width - o.x), Math.min(o.h, i.height - o.y)).data; let best = null, sum = [0, 0, 0], n = 0; const px = []; for (let k = 0; k < d.length; k += 16) { px.push([d[k], d[k + 1], d[k + 2]]); sum[0] += d[k]; sum[1] += d[k + 1]; sum[2] += d[k + 2]; n++; } return { ...o, avg: sum.map(v => Math.round(v / n)), px: px.filter((_, j) => j % 7 === 0).slice(0, 1500) }; });
    }, png, items);
    const low = res.map(o => { const fgc = o.c; const vals = o.px.map(q => cr(fgc, q)).sort((a, b) => a - b); return { ...o, avgCR: cr(fgc, o.avg), p10: vals[Math.floor(vals.length * .1)], need: o.fs >= 24 || (o.fs >= 18.66 && o.fw >= 700) ? 3 : 4.5 }; }).filter(o => o.avgCR < o.need);
    const seen = new Set();
    for (const o of low.sort((a, b) => a.avgCR - b.avgCR)) { if (seen.has(o.t)) continue; seen.add(o.t); if (seen.size > 7) break; console.log(`${k}@${W} ${o.avgCR.toFixed(2)} (need ${o.need}) ${o.fs}px rgb(${o.c}) on avg rgb(${o.avg}) "${o.t}"`); }
    await p.close();
  }
  await b.close();
})();

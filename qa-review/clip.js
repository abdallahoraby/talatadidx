// node clip.js -> headings/text whose box is wider than its clipping ancestor, and narrow text columns, at 768/1024/390
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const pages = ['/','/all-on-x/','/magnetix-guided-surgery/','/temporary-restorations-immediate-transitional/','/chairside-assistance/','/final-restorations/','/photogrammetry/','/restorative-solutions/','/crowns-bridges/','/implant-supported-restorations/','/night-guards-splints/','/veneers/','/removable-restorations/'];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'cl-' + Date.now()) });
  for (const W of [768, 1024, 390]) for (const u of pages) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
    await p.evaluate(() => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); });
    const r = await p.evaluate(() => {
      const out = [];
      document.querySelectorAll('h1,h2,h3,h4,p,a,button,li,span').forEach(e => {
        if (!e.textContent.trim() || e.closest('header,footer,[aria-hidden=true],.sr-only,.screen-reader-text')) return;
        const r = e.getBoundingClientRect(); if (!r.width) return;
        if (/^H/.test(e.tagName) && e.scrollWidth > e.clientWidth + 2) out.push('OVERFLOW-TEXT ' + e.tagName + ' "' + e.textContent.trim().replace(/\s+/g, ' ').slice(0, 40) + '"');
        let a = e.parentElement;
        while (a && a !== document.body) { const s = getComputedStyle(a); if (s.overflow !== 'visible' || s.overflowX !== 'visible') { const ar = a.getBoundingClientRect(); if (r.right > ar.right + 2 || r.left < ar.left - 2) { if (!a.matches('[data-carousel-track],[class*=carousel],[class*=swiper],[class*=marquee],[class*=track],[class*=slider],.horizontal-story')) out.push('CLIPPED ' + e.tagName + ' "' + e.textContent.trim().replace(/\s+/g, ' ').slice(0, 40) + '" by ' + a.className.toString().slice(0, 40)); } break; } a = a.parentElement; }
        if (e.tagName === 'P' && r.width < 120 && e.textContent.trim().length > 60) out.push('NARROW-P ' + Math.round(r.width) + 'px "' + e.textContent.trim().slice(0, 40) + '"');
      });
      return [...new Set(out)].slice(0, 10);
    });
    if (r.length) console.log(W, u, '\n  ' + r.join('\n  '));
    await p.close();
  }
  await b.close();
})();

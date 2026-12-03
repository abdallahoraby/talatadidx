// node text-b3.js -> Batch 3 text/layout probes: glued words from hidden <br>, clipped text, narrow columns, stress widths (320, 1100, 1280, 1920), no-JS, reduced motion
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const pages = ['/guided-surgery-solutions/', '/cbct-scan-analysis/', '/ismile-clear-aligners/', '/mobile-lab-support/', '/3ddx-ai-planning/', '/digital-design-services/'];
const FIX = '*,*::before,*::after{transition:none!important;animation:none!important}';
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'tx-' + Date.now()) });
  for (const W of [1920, 1440, 1280, 1100, 1024, 768, 600, 390, 320]) for (const u of pages) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: FIX });
    await p.evaluate(() => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('details').forEach(d => d.open = true); });
    const r = await p.evaluate((W) => {
      const out = [];
      const txt = e => e.textContent.trim().replace(/\s+/g, ' ').slice(0, 44);
      if (document.documentElement.scrollWidth > W) out.push('HSCROLL ' + document.documentElement.scrollWidth);
      // a <br> hidden by CSS with no whitespace around it glues two words on screen
      document.querySelectorAll('main br').forEach(br => { const hidden = getComputedStyle(br).display === 'none'; const a = br.previousSibling, c = br.nextSibling; const left = a && a.nodeType === 3 ? a.textContent : ' '; const right = c && c.nodeType === 3 ? c.textContent : ' '; if (!/\s$/.test(left) && !/^\s/.test(right)) out.push((hidden ? 'GLUED-VISIBLE ' : 'NO-SPACE-BR(text only) ') + (left.slice(-16) + '|' + right.slice(0, 16)).replace(/\s+/g, ' ')); });
      document.querySelectorAll('main h1,main h2,main h3,main h4,main p,main a,main button,main li,main span,main summary').forEach(e => {
        if (!e.textContent.trim() || e.closest('[aria-hidden=true],.sr-only,.screen-reader-text')) return;
        const r = e.getBoundingClientRect(); if (!r.width) return;
        if (/^H/.test(e.tagName) && e.scrollWidth > e.clientWidth + 2) out.push('OVERFLOW-TEXT ' + e.tagName + ' "' + txt(e) + '"');
        if (e.scrollHeight > e.clientHeight + 3 && getComputedStyle(e).overflow !== 'visible') out.push('CLIPPED-V ' + e.tagName + ' "' + txt(e) + '"');
        let a = e.parentElement;
        while (a && a !== document.body) { const s = getComputedStyle(a); if (s.overflowX !== 'visible' || s.overflowY !== 'visible') { const ar = a.getBoundingClientRect(); if (r.right > ar.right + 2 || r.left < ar.left - 2 || (s.overflowY !== 'visible' && r.bottom > ar.bottom + 2)) out.push('CLIPPED ' + e.tagName + ' "' + txt(e) + '" by ' + a.className.toString().slice(0, 50)); break; } a = a.parentElement; }
        if (e.tagName === 'P' && r.width < 150 && e.textContent.trim().length > 60) out.push('NARROW-P ' + Math.round(r.width) + 'px "' + txt(e) + '"');
      });
      // sibling text boxes overlapping each other
      const boxes = [...document.querySelectorAll('main h2,main h3,main p')].filter(e => e.textContent.trim() && e.getBoundingClientRect().width).map(e => [e, e.getBoundingClientRect()]);
      for (let i = 0; i < boxes.length; i++) for (let j = i + 1; j < Math.min(i + 6, boxes.length); j++) { const [a, ra] = boxes[i], [c, rc] = boxes[j]; if (a.contains(c) || c.contains(a)) continue; const ox = Math.min(ra.right, rc.right) - Math.max(ra.left, rc.left), oy = Math.min(ra.bottom, rc.bottom) - Math.max(ra.top, rc.top); if (ox > 8 && oy > 6) out.push('OVERLAP "' + txt(a) + '" x "' + txt(c) + '" ' + Math.round(ox) + 'x' + Math.round(oy)); }
      return [...new Set(out)].slice(0, 14);
    }, W);
    if (r.length) console.log(W, u, '\n  ' + r.join('\n  '));
    await p.close();
  }
  // no-JS and reduced motion: is main content visible?
  for (const mode of ['nojs', 'reduced']) for (const u of pages) {
    const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
    if (mode === 'nojs') await p.setJavaScriptEnabled(false); else await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    if (mode === 'reduced') { await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 100)); } }); await new Promise(r => setTimeout(r, 600)); }
    const hidden = await p.evaluate(() => { const c = (e) => { let a = e, op = 1; while (a) { op *= +getComputedStyle(a).opacity; a = a.parentElement; } return op; }; const all = [...document.querySelectorAll('main h1,main h2,main h3,main p')].filter(e => e.getBoundingClientRect().width && e.textContent.trim()); return { total: all.length, invisible: all.filter(e => c(e) < .1).length, sample: all.filter(e => c(e) < .1).slice(0, 3).map(e => e.textContent.trim().slice(0, 40)) }; });
    console.log(mode, u, JSON.stringify(hidden));
    await p.close();
  }
  await b.close();
})();

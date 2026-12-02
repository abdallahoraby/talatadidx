const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const OUT = path.join(__dirname, 'shots');
const sleep = ms => new Promise(r => setTimeout(r, ms));
const pages = [['home-final','/'],['all-on-x','/all-on-x/'],['magnetix','/magnetix-guided-surgery/'],['temporary','/temporary-restorations-immediate-transitional/'],['chairside','/chairside-assistance/'],['final','/final-restorations/'],['photogrammetry','/photogrammetry/'],['restorative','/restorative-solutions/'],['crowns','/crowns-bridges/'],['implant','/implant-supported-restorations/'],['night-guards','/night-guards-splints/'],['veneers','/veneers/'],['removables','/removable-restorations/']];
const only = process.argv[2] ? process.argv[2].split(',') : null;
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'it-' + Date.now()) });
  for (const [n, u] of pages) {
    if (only && !only.includes(n)) continue;
    const res = {}; const errs = [];
    let p = await b.newPage(); p.on('pageerror', e => errs.push(e.message));
    await p.setViewport({ width: 1440, height: 900 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    res.videos = await p.evaluate(() => [...document.querySelectorAll('video')].map(v => ({ src: (v.currentSrc || '').split('/').pop(), auto: v.autoplay, muted: v.muted, pi: v.playsInline, paused: v.paused, ready: v.readyState, ctl: v.controls, poster: !!v.poster })));
    try {
      await p.click('[data-mega-trigger]'); await sleep(500);
      res.mega = await p.evaluate(() => { const t = document.querySelector('[data-mega-trigger]'); const pnl = document.getElementById(t.getAttribute('aria-controls')); const r = pnl && pnl.getBoundingClientRect(); return { exp: t.getAttribute('aria-expanded'), vis: !!pnl && getComputedStyle(pnl).visibility !== 'hidden' && getComputedStyle(pnl).display !== 'none' && r.height > 0, links: pnl ? [...pnl.querySelectorAll('a')].map(a => a.textContent.trim().replace(/\s+/g, ' ').slice(0, 30) + '=>' + (a.getAttribute('href') || '').replace('http://localhost:8080', '')) : [] }; });
      if (n === 'all-on-x') await p.screenshot({ path: path.join(OUT, 'int-mega-1440.png') });
      await p.keyboard.press('Escape'); await sleep(300);
      res.megaEsc = await p.evaluate(() => document.querySelector('[data-mega-trigger]').getAttribute('aria-expanded'));
    } catch (e) { res.megaErr = e.message; }
    const st = await p.$('[data-search-toggle]');
    if (st) { await st.click(); await sleep(400); res.search = await p.evaluate(() => { const pn = document.querySelector('[data-search-panel]'); const i = pn && pn.querySelector('input'); const f = pn && pn.querySelector('form'); return { vis: !!pn && pn.getBoundingClientRect().height > 0, focus: document.activeElement === i, action: f && f.action }; }); await p.keyboard.press('Escape'); await sleep(300); }
    res.systems = await p.evaluate(async () => { const it = [...document.querySelectorAll('[data-systems-item]')]; if (!it.length) return null; const out = []; for (const i of it) { const t = i.querySelector('[data-systems-trigger]'); t.click(); await new Promise(r => setTimeout(r, 600)); const pn = i.querySelector('[data-systems-panel]'); out.push(`${t.textContent.trim().replace(/\s+/g, ' ').slice(0, 25)} exp=${t.getAttribute('aria-expanded')} h=${pn ? Math.round(pn.getBoundingClientRect().height) : '-'} open=${document.querySelectorAll('[data-systems-trigger][aria-expanded=true]').length}`); } return out; });
    res.accordion = await p.evaluate(async () => { const it = [...document.querySelectorAll('[data-accordion-item]')]; if (!it.length) return null; const out = []; for (const i of it.slice(0, 3)) { const t = i.querySelector('[data-accordion-trigger]'); t.click(); await new Promise(r => setTimeout(r, 600)); const pn = i.querySelector('[data-accordion-panel]'); out.push(`${t.textContent.trim().slice(0, 25)} exp=${t.getAttribute('aria-expanded')} h=${pn ? Math.round(pn.getBoundingClientRect().height) : '-'}`); } return out; });
    res.videoPlay = await p.evaluate(async () => { const out = []; for (const btn of [...document.querySelectorAll('[data-video-play],[data-video-trigger]')].slice(0, 4)) { btn.scrollIntoView(); btn.click(); await new Promise(r => setTimeout(r, 1800)); const w = btn.closest('[data-video-wrapper],[data-video-hub],section'); const v = w && w.querySelector('video,iframe'); out.push(`${(btn.getAttribute('aria-label') || btn.textContent).trim().replace(/\s+/g, ' ').slice(0, 40)} -> ${v ? v.tagName + ' ' + (v.tagName === 'VIDEO' ? ('paused=' + v.paused + ' t=' + v.currentTime.toFixed(1) + ' src=' + (v.currentSrc || '').split('/').pop()) : (v.src || '').slice(0, 70)) : 'no player'}`); } return out; });
    res.compare = await p.evaluate(() => { const h = document.querySelector('[data-compare-handle]'); if (!h) return null; return { tag: h.tagName, role: h.getAttribute('role'), tab: h.tabIndex, label: h.getAttribute('aria-label'), val: h.getAttribute('aria-valuenow') }; });
    if (res.compare) { const h = await p.$('[data-compare-handle]'); await h.focus(); await p.keyboard.press('ArrowRight'); await p.keyboard.press('ArrowRight'); await sleep(200); res.compareAfter = await p.evaluate(() => { const h = document.querySelector('[data-compare-handle]'); return h.getAttribute('aria-valuenow') + ' style=' + h.getAttribute('style'); }); }
    if (await p.$('[data-hover-item]')) { const its = await p.$$('[data-hover-item]'); await its[1].hover(); await sleep(700); res.hover = await p.evaluate(() => [...document.querySelectorAll('[data-hover-item]')].map(i => Math.round(i.getBoundingClientRect().width)).join(',')); }
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' }); res.focus = [];
    for (let i = 0; i < 10; i++) { await p.keyboard.press('Tab'); res.focus.push(await p.evaluate(() => { const e = document.activeElement; const s = getComputedStyle(e); const vis = (s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) > 0) || s.boxShadow !== 'none'; return (e.getAttribute('aria-label') || e.textContent || e.tagName).trim().replace(/\s+/g, ' ').slice(0, 18) + (vis ? '' : '[NO-RING]'); })); }
    await p.close();
    p = await b.newPage(); p.on('pageerror', e => errs.push(e.message));
    await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    res.mHeader = await p.evaluate(() => { const h = document.querySelector('header'); const t = document.querySelector('[data-mobile-nav-toggle]'); const r = t.getBoundingClientRect(); return { sw: document.documentElement.scrollWidth, headerW: Math.round(h.scrollWidth), toggle: `${Math.round(r.left)}-${Math.round(r.right)}` }; });
    try {
      await p.tap('[data-mobile-nav-toggle]'); await sleep(700);
      res.mMenu = await p.evaluate(() => { const t = document.querySelector('[data-mobile-nav-toggle]'); const m = document.getElementById(t.getAttribute('aria-controls')); const r = m.getBoundingClientRect(); return { exp: t.getAttribute('aria-expanded'), label: t.getAttribute('aria-label'), vis: r.height > 0 && getComputedStyle(m).visibility !== 'hidden', h: Math.round(r.height), scrollLock: getComputedStyle(document.body).overflow + '/' + getComputedStyle(document.documentElement).overflow, disc: document.querySelectorAll('[data-mobile-disclosure]').length }; });
      if (n === 'all-on-x') await p.screenshot({ path: path.join(OUT, 'int-mobile-menu-390.png') });
      const d = await p.$('[data-mobile-disclosure] button');
      if (d) { await d.tap(); await sleep(600); res.mDisc = await p.evaluate(() => { const x = document.querySelector('[data-mobile-disclosure]'); const bt = x.querySelector('button'); return 'exp=' + bt.getAttribute('aria-expanded') + ' visibleLinks=' + [...x.querySelectorAll('a')].filter(a => a.getBoundingClientRect().height > 0).length; }); }
      if (n === 'all-on-x') await p.screenshot({ path: path.join(OUT, 'int-mobile-menu-open-390.png') });
      await p.keyboard.press('Escape'); await sleep(400);
      res.mEsc = await p.evaluate(() => document.querySelector('[data-mobile-nav-toggle]').getAttribute('aria-expanded'));
    } catch (e) { res.mErr = e.message; }
    await p.close();
    res.errs = errs; console.log('=== ' + n + '\n' + JSON.stringify(res));
  }
  await b.close();
})();

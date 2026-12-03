const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const D = 'file:///C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v3/';
const LONE = 'file:///' + path.join(os.tmpdir(), 'claude/lone/home.html').split(String.fromCharCode(92)).join('/');
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'c3-' + Date.now()) });
  const out = {};
  // 5. Video: home.html alone (no media folder), normal and with reduced motion; loops past the end.
  for (const rm of [false, true]) {
    const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
    if (rm) await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
    await p.goto(LONE, { waitUntil: 'load', timeout: 120000 }); await new Promise(r => setTimeout(r, 4000));
    out['video alone' + (rm ? ' reduced-motion' : '')] = await p.evaluate(() => { const v = document.querySelector('.hero-video'); return { playing: !v.paused, hidden: v.hidden, t: +v.currentTime.toFixed(1), src: (v.currentSrc || '').slice(0, 22) }; });
    if (!rm) { await new Promise(r => setTimeout(r, 25000)); out['video after 29s (loop)'] = await p.evaluate(() => { const v = document.querySelector('.hero-video'); return { playing: !v.paused, t: +v.currentTime.toFixed(1) }; }); }
    await p.close();
  }
  // 2. Header at tablet/phone vs desktop.
  for (const w of [1440, 1024, 768, 390]) {
    const p = await b.newPage(); await p.setViewport({ width: w, height: 900 });
    await p.goto(D + 'photogrammetry.html', { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 1200));
    const s = await p.evaluate(() => ({ account: getComputedStyle(document.querySelector('#masthead .hdr-account')).display, theme: getComputedStyle(document.querySelector('#masthead .hdr-theme')).display, burger: getComputedStyle(document.querySelector('[data-mobile-nav-toggle]')).display }));
    if (w <= 1024) {
      await p.click('[data-mobile-nav-toggle]'); await new Promise(r => setTimeout(r, 600));
      s.burgerItem = await p.evaluate(() => { const a = document.querySelector('#mobile-menu .mobile-account__link'); const r = a.getBoundingClientRect(); return [a.textContent, a.getAttribute('href'), getComputedStyle(a).backgroundColor, Math.round(r.width), Math.round(r.height)]; });
      if (w === 390) await p.screenshot({ path: 'v3-burger-390.png' });
    }
    out['header ' + w] = s; await p.close();
  }
  // 1 & 7. Cards at rest and on hover.
  for (const [f, sel] of [['all-on-x.html', '.agency-card'], ['final-restorations.html', '.sg-card']]) {
    const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
    await p.goto(D + f, { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 1500));
    const probe = () => p.evaluate(sel => { const c = document.querySelector(sel); const bg = c.querySelector('.sg-card__bg, .agency-card__image'); return { active: c.className.includes('--active'), bgOpacity: bg ? getComputedStyle(bg).opacity : null, cardBg: getComputedStyle(c).backgroundColor }; }, sel);
    await p.evaluate(sel => { document.documentElement.style.scrollBehavior = 'auto'; document.querySelector(sel).scrollIntoView({ block: 'center', behavior: 'instant' }); }, sel); await new Promise(r => setTimeout(r, 1500));
    await p.mouse.move(2, 2); await new Promise(r => setTimeout(r, 600));
    const rest = await probe();
    const c = await p.evaluate(sel => { const r = document.querySelector(sel).getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; }, sel);
    await p.mouse.move(...c); await new Promise(r => setTimeout(r, 800));
    out[f + ' first card'] = { rest, hover: await probe() }; await p.close();
  }
  // 3 & 4. Menu featured image and label.
  const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
  await p.goto(D + 'home.html', { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 1500));
  const t = await p.evaluate(() => { const r = document.querySelector('[data-mega-trigger]').getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; });
  await p.mouse.move(...t); await new Promise(r => setTimeout(r, 400));
  const c2 = await p.evaluate(() => { const e = [...document.querySelectorAll('.mega-category')].find(x => x.textContent.trim() === 'All on X solutions'); const r = e.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; });
  await p.mouse.move(...c2); await new Promise(r => setTimeout(r, 500));
  await p.screenshot({ path: 'v3-menu.png', clip: { x: 0, y: 0, width: 1440, height: 470 } });
  out.menu = await p.evaluate(() => ({ labels: [...document.querySelectorAll('.mega-category-panel:not(.hidden) .mega-link')].slice(0, 5).map(a => a.textContent.trim()), testimonialsLink: document.querySelector('a.text-link').textContent.trim() }));
  console.log(JSON.stringify(out, null, 1));
  await b.close();
})();

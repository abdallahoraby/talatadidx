const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const D = 'file:///C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v2/';
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'it-' + Date.now()) });
  const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
  const errs = []; p.on('pageerror', e => errs.push(e.message));
  const center = s => p.evaluate(s => { const e = [...document.querySelectorAll(s.sel)].find(x => !s.text || x.textContent.trim() === s.text); document.documentElement.style.scrollBehavior = 'auto'; e.scrollIntoView({ block: 'center', behavior: 'instant' }); const r = e.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; }, s);
  await p.goto(D + 'home.html', { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 2000));
  // Mega menu
  await p.evaluate(() => scrollTo(0, 0)); await new Promise(r => setTimeout(r, 500));
  await p.mouse.move(...await center({ sel: '[data-mega-trigger]', text: 'Solutions' })); await new Promise(r => setTimeout(r, 500));
  await p.mouse.move(...await center({ sel: '.mega-category', text: 'All on X solutions' })); await new Promise(r => setTimeout(r, 500));
  const menu = await p.evaluate(() => ({ open: !document.querySelector('[data-mega-panel]').classList.contains('hidden'), links: [...document.querySelectorAll('.mega-category-panel:not(.hidden) .mega-link')].map(a => a.getAttribute('href')) }));
  await p.screenshot({ path: 'file-menu.png', clip: { x: 0, y: 0, width: 1440, height: 470 } });
  // Testimonial arrows
  await p.mouse.move(5, 500);
  const nx = await center({ sel: '[aria-label="Next testimonial"]' }); await new Promise(r => setTimeout(r, 800));
  await p.mouse.move(...nx); await new Promise(r => setTimeout(r, 300)); const hoverShown = await p.evaluate(() => getComputedStyle(document.querySelector('[aria-label="Next testimonial"] .arrow-hover')).display); await p.mouse.click(...nx); await new Promise(r => setTimeout(r, 900));
  const tr = await p.evaluate(() => document.querySelector('.testimonial-carousel [data-v2-carousel-track]').style.transform);
  const hoverBg = await p.evaluate(() => getComputedStyle(document.querySelector('[aria-label="Next testimonial"] .arrow-hover')).display);
  // Contact menu
  const t = await center({ sel: '.contact-toggle' }); await p.mouse.click(...t); await new Promise(r => setTimeout(r, 400));
  const fab = await p.evaluate(() => document.querySelector('.home-v2-contact-menu').classList.contains('is-open'));
  // Reveal animations ran
  const revealed = await p.evaluate(() => [document.querySelectorAll('[data-fade-up].is-visible').length, document.querySelectorAll('[data-fade-up]').length, document.querySelectorAll('.heading-word').length]);
  // Navigate via menu link to Chairside and test the photo zoom
  await p.goto(D + 'chairside-assistance.html', { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 2000));
  const z = await center({ sel: '.sp-image-zoom' }); await new Promise(r => setTimeout(r, 1200)); await p.mouse.move(...z); await new Promise(r => setTimeout(r, 800));
  const zoom = await p.evaluate(() => [getComputedStyle(document.querySelector('.sp-image-zoom img')).transform, getComputedStyle(document.querySelector('.sp-image-zoom')).overflow, document.body.classList.contains('has-glossy-header')]);
  // Temporary restorations button
  await p.goto(D + 'temporary-restorations.html', { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 2000));
  const bt = await p.evaluate(() => { const a = [...document.querySelectorAll('.pw-card a')].find(x => /Explore Photogrammetry/.test(x.textContent)); return a.getAttribute('href') + ' | ' + a.className.includes('hover:bg-secondary-500'); });
  console.log(JSON.stringify({ menu, testimonialAfterNext: tr, arrowHoverShown: hoverShown, fabOpen: fab, revealed, chairsideZoom: zoom, tempButton: bt, jsErrors: errs }));
  await b.close();
})();

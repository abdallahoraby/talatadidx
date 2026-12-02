// node audit.js -> per page/width JSON findings + full-page screenshots in ./shots
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const OUT = path.join(__dirname, 'shots'); fs.mkdirSync(OUT, { recursive: true });
const pages = [['home-final','/'],['all-on-x','/all-on-x/'],['magnetix','/magnetix-guided-surgery/'],['temporary','/temporary-restorations-immediate-transitional/'],['chairside','/chairside-assistance/'],['final','/final-restorations/'],['photogrammetry','/photogrammetry/'],['restorative','/restorative-solutions/'],['crowns','/crowns-bridges/'],['implant','/implant-supported-restorations/'],['night-guards','/night-guards-splints/'],['veneers','/veneers/'],['removables','/removable-restorations/'],['home-v2','/home-v2-concept/']];
const widths = (process.argv[2] || '1440,768,390').split(',').map(Number);
const only = process.argv[3] ? process.argv[3].split(',') : null;
const results = {};
async function audit(b, name, url, W) {
  const p = await b.newPage();
  await p.setViewport({ width: W, height: 900, isMobile: W < 768, hasTouch: W < 768 });
  const cons = [], net = [];
  p.on('console', m => { if (['error', 'warning'].includes(m.type())) cons.push(m.type() + ': ' + m.text().slice(0, 200)); });
  p.on('pageerror', e => cons.push('pageerror: ' + e.message.slice(0, 200)));
  p.on('response', r => { if (r.status() >= 400) net.push(r.status() + ' ' + r.url()); });
  p.on('requestfailed', r => net.push('FAILED ' + r.url() + ' ' + (r.failure() || {}).errorText));
  const t0 = Date.now();
  await p.goto('http://localhost:8080' + url, { waitUntil: 'networkidle2', timeout: 120000 });
  const loadMs = Date.now() - t0;
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); await new Promise(r => setTimeout(r, 600)); });
  const info = await p.evaluate((W) => {
    const vis = e => { const s = getComputedStyle(e); const r = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0; };
    const desc = e => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className ? '.' + e.className.trim().split(/\s+/).slice(0, 2).join('.') : '');
    const sec = e => { const s = e.closest('section,header,footer,[class*=module]'); return s ? desc(s) : ''; };
    const name = e => (e.getAttribute('aria-label') || e.getAttribute('aria-labelledby') && (document.getElementById(e.getAttribute('aria-labelledby')) || {}).textContent || e.textContent || e.getAttribute('title') || [...e.querySelectorAll('img[alt]')].map(i => i.alt).join('') || [...e.querySelectorAll('svg title')].map(t => t.textContent).join('') || '').trim();
    const out = {};
    out.h = document.documentElement.scrollHeight; out.sw = document.documentElement.scrollWidth;
    // overflow offenders (not clipped by an ancestor)
    const off = [];
    document.querySelectorAll('body *').forEach(e => { const r = e.getBoundingClientRect(); if (r.width > 0 && r.right > W + 2 && getComputedStyle(e).position !== 'fixed') { let a = e.parentElement, clip = false; while (a && a !== document.body) { if (getComputedStyle(a).overflowX !== 'visible') { clip = true; break; } a = a.parentElement; } if (!clip) off.push(desc(e) + ' right=' + Math.round(r.right) + ' in ' + sec(e)); } });
    out.overflow = off.slice(0, 8); out.overflowN = off.length;
    out.brokenImg = [...document.images].filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).map(i => i.currentSrc || i.src);
    out.noAlt = [...document.images].filter(i => !i.hasAttribute('alt')).map(i => (i.currentSrc || i.src).split('/').pop() + ' in ' + sec(i));
    out.h1 = [...document.querySelectorAll('h1')].map(h => h.textContent.trim().replace(/\s+/g, ' ').slice(0, 60));
    // heading skips
    const hs = [...document.querySelectorAll('h1,h2,h3,h4,h5,h6')].filter(vis); let prev = 0; out.headingSkips = [];
    hs.forEach(h => { const l = +h.tagName[1]; if (prev && l > prev + 1) out.headingSkips.push(`h${prev}->h${l} "${h.textContent.trim().replace(/\s+/g, ' ').slice(0, 40)}"`); prev = l; });
    // links
    const links = [...document.querySelectorAll('a')];
    out.deadLinks = links.filter(a => vis(a) && (!a.getAttribute('href') || a.getAttribute('href') === '#' || a.getAttribute('href').startsWith('javascript'))).map(a => `"${name(a).replace(/\s+/g, ' ').slice(0, 40)}" href=${a.getAttribute('href')} in ${sec(a)}`);
    out.hrefs = [...new Set(links.map(a => a.href).filter(h => h.startsWith('http')))];
    out.noName = [...document.querySelectorAll('a,button,[role=button]')].filter(e => vis(e) && !name(e)).map(e => desc(e) + ' in ' + sec(e));
    out.blankTarget = links.filter(a => a.target === '_blank' && !/noopener|noreferrer/.test(a.rel)).length;
    // forms
    out.unlabeled = [...document.querySelectorAll('input,select,textarea')].filter(i => i.type !== 'hidden' && vis(i) && !(i.labels && i.labels.length) && !i.getAttribute('aria-label') && !i.getAttribute('aria-labelledby')).map(i => desc(i) + ' placeholder=' + i.placeholder);
    out.forms = [...document.querySelectorAll('form')].map(f => (f.getAttribute('action') || '(none)') + ' ' + f.method);
    // ids
    const ids = {}; document.querySelectorAll('[id]').forEach(e => ids[e.id] = (ids[e.id] || 0) + 1); out.dupIds = Object.entries(ids).filter(([, n]) => n > 1).map(([k, n]) => k + 'x' + n);
    // video
    out.videos = [...document.querySelectorAll('video,iframe')].map(v => v.tagName + ' src=' + ((v.currentSrc || v.src || (v.querySelector('source') || {}).src || '')).split('/').pop().slice(0, 60) + ' poster=' + (v.poster ? 'y' : 'n'));
    // small tap targets on mobile
    if (W < 768) out.smallTaps = [...document.querySelectorAll('a,button')].filter(vis).filter(e => { const r = e.getBoundingClientRect(); return (r.width < 24 || r.height < 24) && !e.closest('p,li p'); }).map(e => desc(e) + ` ${Math.round(e.getBoundingClientRect().width)}x${Math.round(e.getBoundingClientRect().height)} "${name(e).slice(0, 20)}"`).slice(0, 12);
    // tiny text
    out.tinyText = [...new Set([...document.querySelectorAll('body *')].filter(e => e.childNodes.length && [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim()) && vis(e) && parseFloat(getComputedStyle(e).fontSize) < 12).map(e => desc(e) + ' ' + getComputedStyle(e).fontSize))].slice(0, 8);
    out.lang = document.documentElement.lang; out.title = document.title;
    out.metaDesc = !!document.querySelector('meta[name=description]');
    out.counts = { accordion: document.querySelectorAll('[data-accordion-item]').length, systems: document.querySelectorAll('[data-systems-item]').length, hover: document.querySelectorAll('[data-hover-item]').length, carousel: document.querySelectorAll('[data-carousel-track]').length, compare: document.querySelectorAll('[data-compare-slider]').length, videoHub: document.querySelectorAll('[data-video-hub]').length, expandable: document.querySelectorAll('[data-expandable-card]').length };
    return out;
  }, W);
  info.loadMs = loadMs; info.console = [...new Set(cons)]; info.net = [...new Set(net)];
  await p.setViewport({ width: W, height: Math.min(info.h, 16000), isMobile: W < 768, hasTouch: W < 768 });
  await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
  await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('.title-reveal__word').forEach(e => { e.style.filter = 'none'; e.style.opacity = 1; e.style.transform = 'none'; }); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 6000); }))); await new Promise(r => setTimeout(r, 700)); });
  await p.screenshot({ path: path.join(OUT, `${name}-${W}.png`), fullPage: true });
  await p.close();
  return info;
}
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'qa2-' + Date.now()) });
  for (const [n, u] of pages) { if (only && !only.includes(n)) continue; for (const W of widths) { try { results[`${n}@${W}`] = await audit(b, n, u, W); process.stdout.write(`${n}@${W} ok\n`); } catch (e) { results[`${n}@${W}`] = { error: e.message }; console.log(n, W, e.message); } } }
  fs.writeFileSync(path.join(__dirname, 'results.json'), JSON.stringify(results, null, 1));
  await b.close();
})();

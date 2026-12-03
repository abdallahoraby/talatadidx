// node audit-b3.js [widths] [pages] -> Batch 3 advanced audit: writes results-b3.json and shots-b3/
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const OUT = path.join(__dirname, 'shots-b3'); fs.mkdirSync(OUT, { recursive: true });
const pages = [['guided-surgery', '/guided-surgery-solutions/'], ['cbct', '/cbct-scan-analysis/'], ['ismile', '/ismile-clear-aligners/'], ['mobile-lab', '/mobile-lab-support/'], ['ai-planning', '/3ddx-ai-planning/'], ['digital-design', '/digital-design-services/']];
const widths = (process.argv[2] || '1440,768,390').split(',').map(Number);
const only = process.argv[3] ? process.argv[3].split(',') : null;
const results = {};
const REVEAL = '*,*::before,*::after{transition:none!important;animation:none!important}';
async function audit(b, name, url, W) {
  const p = await b.newPage();
  await p.setViewport({ width: W, height: 900, isMobile: W < 768, hasTouch: W < 768 });
  const cons = [], net = [], reqs = [];
  p.on('console', m => { if (['error', 'warning'].includes(m.type())) cons.push(m.type() + ': ' + m.text().slice(0, 200)); });
  p.on('pageerror', e => cons.push('pageerror: ' + e.message.slice(0, 200)));
  p.on('response', async r => {
    if (r.status() >= 400) net.push(r.status() + ' ' + r.url());
    try { const len = +(r.headers()['content-length'] || 0) || (await r.buffer()).length; reqs.push({ u: r.url(), t: r.request().resourceType(), kb: Math.round(len / 1024), cc: r.headers()['cache-control'] || '', enc: r.headers()['content-encoding'] || '' }); } catch (e) {}
  });
  p.on('requestfailed', r => net.push('FAILED ' + r.url() + ' ' + (r.failure() || {}).errorText));
  await p.evaluateOnNewDocument(() => {
    window.__cls = 0; window.__lcp = 0;
    new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) window.__cls += e.value; }).observe({ type: 'layout-shift', buffered: true });
    new PerformanceObserver(l => { for (const e of l.getEntries()) { window.__lcp = e.startTime; window.__lcpEl = e.element ? (e.element.tagName + ' ' + (e.url || '').split('/').pop()) : ''; } }).observe({ type: 'largest-contentful-paint', buffered: true });
  });
  const t0 = Date.now();
  await p.goto('http://localhost:8080' + url, { waitUntil: 'networkidle2', timeout: 120000 });
  const loadMs = Date.now() - t0;
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); await new Promise(r => setTimeout(r, 600)); });
  const info = await p.evaluate((W) => {
    const vis = e => { const s = getComputedStyle(e); const r = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0; };
    const desc = e => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className ? '.' + e.className.trim().split(/\s+/).slice(0, 2).join('.') : '');
    const sec = e => { const s = e.closest('section,header,footer,[class*=module]'); return s ? desc(s) : ''; };
    const name = e => (e.getAttribute('aria-label') || e.textContent || e.getAttribute('title') || [...e.querySelectorAll('img[alt]')].map(i => i.alt).join('') || '').trim();
    const txt = e => e.textContent.trim().replace(/\s+/g, ' ');
    const main = document.querySelector('main') || document.body;
    const inMain = e => main.contains(e) && !e.closest('header,footer');
    const out = {};
    out.h = document.documentElement.scrollHeight; out.sw = document.documentElement.scrollWidth;
    const off = [];
    document.querySelectorAll('body *').forEach(e => { const r = e.getBoundingClientRect(); if (r.width > 0 && r.right > W + 2 && getComputedStyle(e).position !== 'fixed') { let a = e.parentElement, clip = false; while (a && a !== document.body) { if (getComputedStyle(a).overflowX !== 'visible') { clip = true; break; } a = a.parentElement; } if (!clip) off.push(desc(e) + ' right=' + Math.round(r.right) + ' in ' + sec(e)); } });
    out.overflow = off.slice(0, 8);
    out.brokenImg = [...document.images].filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).map(i => i.currentSrc || i.src);
    out.noAlt = [...document.images].filter(i => !i.hasAttribute('alt')).map(i => (i.currentSrc || i.src).split('/').pop() + ' in ' + sec(i));
    out.emptyAlt = [...document.images].filter(i => inMain(i) && i.getAttribute('alt') === '' && vis(i) && i.getBoundingClientRect().width > 160).map(i => (i.currentSrc || i.src).split('/').pop() + ' ' + Math.round(i.getBoundingClientRect().width));
    out.alts = [...new Set([...document.images].filter(i => inMain(i) && i.alt).map(i => i.alt))].slice(0, 40);
    // oversized images: natural vs displayed (at DPR 1)
    out.oversize = [...document.images].filter(i => inMain(i) && vis(i) && i.naturalWidth > 2.2 * i.getBoundingClientRect().width).map(i => (i.currentSrc || i.src).split('/').pop() + ` ${i.naturalWidth}->${Math.round(i.getBoundingClientRect().width)}`);
    out.imgNoDims = [...document.images].filter(i => inMain(i) && !(i.getAttribute('width') && i.getAttribute('height'))).map(i => (i.currentSrc || i.src).split('/').pop()).slice(0, 12);
    out.lazyAboveFold = [...document.images].filter(i => i.loading === 'lazy' && i.getBoundingClientRect().top < 900 && vis(i)).map(i => (i.currentSrc || i.src).split('/').pop());
    out.h1 = [...document.querySelectorAll('h1')].map(txt).map(s => s.slice(0, 80));
    const hs = [...document.querySelectorAll('h1,h2,h3,h4,h5,h6')].filter(vis); let prev = 0; out.headingSkips = [];
    hs.forEach(h => { const l = +h.tagName[1]; if (prev && l > prev + 1) out.headingSkips.push(`h${prev}->h${l} "${txt(h).slice(0, 40)}"`); prev = l; });
    out.outline = hs.filter(inMain).map(h => h.tagName + ' ' + txt(h).slice(0, 60));
    out.emptyHeadings = hs.filter(h => !txt(h)).map(desc);
    const links = [...document.querySelectorAll('a')];
    out.deadLinks = links.filter(a => vis(a) && inMain(a) && (!a.getAttribute('href') || a.getAttribute('href') === '#' || a.getAttribute('href').startsWith('javascript'))).map(a => `"${name(a).replace(/\s+/g, ' ').slice(0, 40)}"`);
    out.hrefs = [...new Set(links.map(a => a.href).filter(h => h.startsWith('http')))];
    out.mainLinks = [...new Set(links.filter(a => inMain(a) && vis(a)).map(a => `${name(a).replace(/\s+/g, ' ').slice(0, 40)} => ${(a.getAttribute('href') || '').replace('http://localhost:8080', '')}`))];
    out.noName = [...document.querySelectorAll('a,button,[role=button],summary')].filter(e => vis(e) && !name(e)).map(e => desc(e) + ' in ' + sec(e));
    out.genericLinks = links.filter(a => vis(a) && inMain(a) && /^(learn more|read more|click here|explore more|more)$/i.test(name(a))).length;
    out.blankTarget = links.filter(a => a.target === '_blank' && !/noopener|noreferrer/.test(a.rel)).length;
    out.unlabeled = [...document.querySelectorAll('input,select,textarea')].filter(i => i.type !== 'hidden' && vis(i) && !(i.labels && i.labels.length) && !i.getAttribute('aria-label') && !i.getAttribute('aria-labelledby')).map(i => desc(i) + ' placeholder=' + i.placeholder);
    const ids = {}; document.querySelectorAll('[id]').forEach(e => ids[e.id] = (ids[e.id] || 0) + 1); out.dupIds = Object.entries(ids).filter(([, n]) => n > 1).map(([k, n]) => k + 'x' + n);
    out.badAria = [...document.querySelectorAll('[aria-controls],[aria-labelledby],[aria-describedby]')].filter(e => ['aria-controls', 'aria-labelledby', 'aria-describedby'].some(a => { const v = e.getAttribute(a); return v && !v.split(/\s+/).every(i => document.getElementById(i)); })).map(desc);
    out.landmarks = { main: document.querySelectorAll('main').length, nav: document.querySelectorAll('nav').length, skip: !!document.querySelector('a[href^="#"][class*=skip],.skip-link') };
    out.videos = [...document.querySelectorAll('video,iframe')].map(v => v.tagName + ' src=' + ((v.currentSrc || v.src || '')).split('/').pop().slice(0, 60) + ' poster=' + (v.poster ? 'y' : 'n'));
    if (W < 768) out.smallTaps = [...document.querySelectorAll('a,button,summary')].filter(vis).filter(e => inMain(e)).filter(e => { const r = e.getBoundingClientRect(); return (r.width < 24 || r.height < 24) && !e.closest('p,li p'); }).map(e => desc(e) + ` ${Math.round(e.getBoundingClientRect().width)}x${Math.round(e.getBoundingClientRect().height)} "${name(e).slice(0, 20)}"`).slice(0, 12);
    out.tinyText = [...new Set([...document.querySelectorAll('body *')].filter(e => inMain(e) && [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim()) && vis(e) && parseFloat(getComputedStyle(e).fontSize) < 12).map(e => getComputedStyle(e).fontSize + ' "' + txt(e).slice(0, 30) + '"'))].slice(0, 10);
    // contrast on text with solid ancestor background (images/gradients flagged as unknown and skipped)
    const parse = c => { const m = c.match(/[\d.]+/g); return m ? m.map(Number) : [0, 0, 0, 0]; };
    const lum = ([r, g, b]) => { const f = v => { v /= 255; return v <= .03928 ? v / 12.92 : ((v + .055) / 1.055) ** 2.4; }; return .2126 * f(r) + .7152 * f(g) + .0722 * f(b); };
    const cr = (a, b) => { const [l, d] = [lum(a), lum(b)].sort((x, y) => y - x); return (l + .05) / (d + .05); };
    const low = new Set();
    [...document.querySelectorAll('body *')].filter(e => inMain(e) && vis(e) && [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim())).forEach(e => {
      const s = getComputedStyle(e); const fg = parse(s.color); if ((fg[3] ?? 1) < 1 && fg.length > 3) return;
      let a = e, bg = null; while (a) { const st = getComputedStyle(a); if (st.backgroundImage !== 'none') return; const c = parse(st.backgroundColor); if (c.length < 4 || c[3] > .99) { bg = c; break; } if (c[3] > 0) return; a = a.parentElement; }
      if (!bg) bg = [255, 255, 255];
      const size = parseFloat(s.fontSize), bold = +s.fontWeight >= 700; const need = size >= 24 || (size >= 18.66 && bold) ? 3 : 4.5; const v = cr(fg, bg);
      if (v < need) low.add(`${v.toFixed(2)} ${s.color} on ${bg.slice(0, 3)} ${size}px "${txt(e).slice(0, 34)}"`);
    });
    out.lowContrast = [...low].slice(0, 12);
    // SEO
    const m = n => (document.querySelector(n) || {}).content;
    out.seo = { lang: document.documentElement.lang, title: document.title, desc: m('meta[name=description]'), robots: m('meta[name=robots]'), canonical: (document.querySelector('link[rel=canonical]') || {}).href, ogTitle: m('meta[property="og:title"]'), ogDesc: m('meta[property="og:description"]'), ogImage: m('meta[property="og:image"]'), twitter: m('meta[name="twitter:card"]'), jsonld: [...document.querySelectorAll('script[type="application/ld+json"]')].map(s => { try { const j = JSON.parse(s.textContent); return (j['@graph'] || [j]).map(x => x['@type']).join(','); } catch (e) { return 'INVALID'; } }), favicon: !!document.querySelector('link[rel~=icon]') };
    out.perf = { cls: +window.__cls.toFixed(3), lcpMs: Math.round(window.__lcp), lcpEl: window.__lcpEl, dom: document.querySelectorAll('*').length, fcp: Math.round((performance.getEntriesByName('first-contentful-paint')[0] || {}).startTime || 0), ttfb: Math.round(performance.getEntriesByType('navigation')[0].responseStart) };
    out.placeholderText = [...document.querySelectorAll('main *')].filter(e => [...e.childNodes].some(n => n.nodeType === 3 && /lorem|to be confirmed|tbd|todo|placeholder/i.test(n.textContent))).map(txt).map(s => s.slice(0, 80));
    return out;
  }, W);
  info.loadMs = loadMs; info.console = [...new Set(cons)]; info.net = [...new Set(net)];
  const sum = (f) => reqs.filter(f).reduce((a, r) => a + r.kb, 0);
  info.weight = { totalKB: sum(() => 1), imgKB: sum(r => r.t === 'image'), jsKB: sum(r => r.t === 'script'), cssKB: sum(r => r.t === 'stylesheet'), fontKB: sum(r => r.t === 'font'), videoKB: sum(r => r.t === 'media'), n: reqs.length };
  info.biggest = reqs.slice().sort((a, b) => b.kb - a.kb).slice(0, 6).map(r => `${r.kb}KB ${r.t} ${r.u.split('/').pop().slice(0, 50)}`);
  info.third = [...new Set(reqs.filter(r => !r.u.startsWith('http://localhost') && !r.u.startsWith('data:')).map(r => new URL(r.u).host))];
  info.uncompressed = reqs.filter(r => ['script', 'stylesheet', 'document'].includes(r.t) && !r.enc && r.kb > 20).map(r => r.kb + 'KB ' + r.u.split('/').pop().slice(0, 40));
  await p.setViewport({ width: W, height: Math.min(info.h, 16000), isMobile: W < 768, hasTouch: W < 768 });
  await p.addStyleTag({ content: REVEAL });
  await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('.title-reveal__word').forEach(e => { e.style.filter = 'none'; e.style.opacity = 1; e.style.transform = 'none'; }); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 6000); }))); await new Promise(r => setTimeout(r, 700)); });
  await p.screenshot({ path: path.join(OUT, `${name}-${W}.png`), fullPage: true });
  await p.close();
  return info;
}
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'qa3-' + Date.now()) });
  for (const [n, u] of pages) { if (only && !only.includes(n)) continue; for (const W of widths) { try { results[`${n}@${W}`] = await audit(b, n, u, W); console.log(`${n}@${W} ok`); } catch (e) { results[`${n}@${W}`] = { error: e.message }; console.log(n, W, e.message); } } }
  fs.writeFileSync(path.join(__dirname, 'results-b3.json'), JSON.stringify(results, null, 1));
  await b.close();
})();

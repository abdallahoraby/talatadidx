// node interact-b3.js -> Batch 3 interactions: menu, FAQ, services accordion, keyboard, link status, suspects from text-b3.js
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const OUT = path.join(__dirname, 'screenshots', '2026-11-01'); fs.mkdirSync(OUT, { recursive: true });
const BASE = 'http://localhost:8080';
const sleep = ms => new Promise(r => setTimeout(r, ms));
const pages = { gs: '/guided-surgery-solutions/', cbct: '/cbct-scan-analysis/', ismile: '/ismile-clear-aligners/', lab: '/mobile-lab-support/', ai: '/3ddx-ai-planning/', dd: '/digital-design-services/' };
const reveal = p => p.evaluate(() => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); });
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'ib-' + Date.now()) });
  const open = async (u, W, mobile) => { const p = await b.newPage(); await p.setViewport({ width: W, height: 900, isMobile: !!mobile, hasTouch: !!mobile }); await p.goto(BASE + u, { waitUntil: 'networkidle2' }); return p; };

  // Mega menu
  let p = await open(pages.gs, 1440);
  await p.click('[data-mega-trigger]'); await sleep(500);
  console.log('MEGA', JSON.stringify(await p.evaluate(() => { const t = document.querySelector('[data-mega-trigger]'); const pn = document.getElementById(t.getAttribute('aria-controls')); return { exp: t.getAttribute('aria-expanded'), links: [...pn.querySelectorAll('a')].map(a => a.textContent.trim().replace(/\s+/g, ' ').slice(0, 34) + ' => ' + (a.getAttribute('href') || '').replace('http://localhost:8080', '') + (a.getAttribute('aria-current') ? ' [current]' : '')) }; })));
  await p.screenshot({ path: path.join(OUT, 'mega-menu-1440.png') });
  await p.close();

  // Mobile menu
  p = await open(pages.cbct, 390, true);
  await p.tap('[data-mobile-nav-toggle]'); await sleep(700);
  console.log('MOBILE-MENU', JSON.stringify(await p.evaluate(() => { const t = document.querySelector('[data-mobile-nav-toggle]'); const m = document.getElementById(t.getAttribute('aria-controls')); return { exp: t.getAttribute('aria-expanded'), lock: getComputedStyle(document.body).overflow, links: [...m.querySelectorAll('a')].map(a => a.textContent.trim().replace(/\s+/g, ' ').slice(0, 34) + ' => ' + (a.getAttribute('href') || '').replace('http://localhost:8080', '')) }; })));
  await p.close();

  // iSmile FAQ with real clicks and keyboard
  for (const W of [1440, 390]) {
    p = await open(pages.ismile, W, W < 768); await reveal(p);
    const info = await p.evaluate(() => { const l = document.querySelector('[data-hf-faq]'); const bs = [...l.querySelectorAll('button')]; return { n: bs.length, tag: bs[0] && bs[0].tagName, attrs: bs.map(x => x.getAttribute('aria-expanded') + '/' + x.getAttribute('aria-controls')), hiddenA: [...l.querySelectorAll('.hf-faq__a')].map(a => { const s = getComputedStyle(a); return `${Math.round(a.getBoundingClientRect().height)}:${s.visibility}:${a.getAttribute('aria-hidden')}:${a.hasAttribute('inert')}`; }) }; });
    console.log('FAQ initial', W, JSON.stringify(info));
    const bs = await p.$$('[data-hf-faq] button');
    for (let i = 0; i < bs.length; i++) {
      await bs[i].evaluate(e => e.scrollIntoView({ block: 'center' })); await bs[i].click(); await sleep(600);
      console.log('FAQ click', W, i, JSON.stringify(await p.evaluate(i => { const its = [...document.querySelectorAll('[data-hf-faq] .hf-faq__item')]; const it = its[i]; const a = it.querySelector('.hf-faq__a'); const inner = it.querySelector('.hf-faq__a-inner'); return { openCount: its.filter(x => x.classList.contains('is-open')).length, thisOpen: it.classList.contains('is-open'), exp: it.querySelector('button').getAttribute('aria-expanded'), h: Math.round(a.getBoundingClientRect().height), innerSH: inner.scrollHeight, text: inner.textContent.trim().slice(0, 60) }; }, i)));
    }
    await p.keyboard.press('Shift'); await bs[0].focus(); await p.keyboard.press('Enter'); await sleep(500);
    console.log('FAQ keyboard Enter', await p.evaluate(() => document.querySelector('[data-hf-faq] button').getAttribute('aria-expanded')));
    await p.keyboard.press('Space'); await sleep(500);
    console.log('FAQ keyboard Space', await p.evaluate(() => document.querySelector('[data-hf-faq] button').getAttribute('aria-expanded')));
    await p.close();
  }

  // Digital Design accordion
  for (const W of [1440, 1280, 768, 390]) {
    p = await open(pages.dd, W, W < 768); await reveal(p);
    const ds = await p.$$('details.svc-acc');
    console.log('ACC', W, 'n=' + ds.length, await p.evaluate(() => [...document.querySelectorAll('details.svc-acc')].map(d => d.open + ':' + d.querySelector('summary').textContent.trim().replace(/\s+/g, ' ').slice(0, 24)).join(' | ')));
    for (let i = 0; i < ds.length; i++) {
      const s = await ds[i].$('summary'); await s.evaluate(e => e.scrollIntoView({ block: 'start' })); await sleep(100);
      const was = await ds[i].evaluate(d => d.open); if (!was) { await s.click(); await sleep(500); }
      const m = await ds[i].evaluate(d => { const r = d.getBoundingClientRect(); const kids = [...d.querySelectorAll('p,li,h3,h4,strong,img')].filter(e => e.getBoundingClientRect().width); const bad = []; for (let a = 0; a < kids.length; a++) for (let c = a + 1; c < kids.length; c++) { if (kids[a].contains(kids[c]) || kids[c].contains(kids[a])) continue; const x = kids[a].getBoundingClientRect(), y = kids[c].getBoundingClientRect(); const ox = Math.min(x.right, y.right) - Math.max(x.left, y.left), oy = Math.min(x.bottom, y.bottom) - Math.max(x.top, y.top); if (ox > 8 && oy > 4) bad.push(`"${kids[a].textContent.trim().slice(0, 24)}" x "${kids[c].textContent.trim().slice(0, 24)}" ${Math.round(oy)}`); } return { open: [...document.querySelectorAll('details.svc-acc')].filter(x => x.open).length, h: Math.round(r.height), bad: bad.slice(0, 4), summaryRole: d.querySelector('summary h3,summary h2,summary h4') ? 'heading-in-summary' : 'no-heading', head: d.querySelector('summary').textContent.trim().replace(/\s+/g, ' ').slice(0, 30) }; });
      console.log(' ', W, i, JSON.stringify(m));
      if (m.bad.length) await ds[i].screenshot({ path: path.join(OUT, `dd-accordion-${i}-${W}.png`) });
    }
    await p.close();
  }

  // Hash / keyboard: tab through DD accordion, check focus ring on summary and on FAQ button
  p = await open(pages.dd, 1440); await reveal(p);
  console.log('ACC focus', JSON.stringify(await p.evaluate(() => { const s = document.querySelector('details.svc-acc summary'); s.focus(); const c = getComputedStyle(s); return { active: document.activeElement === s, outline: c.outlineStyle + ' ' + c.outlineWidth + ' ' + c.outlineColor, shadow: c.boxShadow }; })));
  const sm = await p.$('details.svc-acc:nth-of-type(2) summary') || (await p.$$('details.svc-acc summary'))[1];
  await sm.focus(); await p.keyboard.press('Enter'); await sleep(400);
  console.log('ACC Enter', await p.evaluate(() => [...document.querySelectorAll('details.svc-acc')].map(d => d.open).join(',')));
  await p.close();

  // full tab order sample on each page: focusable in main, any invisible or no ring
  for (const [k, u] of Object.entries(pages)) {
    p = await open(u, 1440); await reveal(p); const seen = [];
    await p.evaluate(() => { const m = document.querySelector('main'); m.setAttribute('tabindex', '-1'); m.focus(); });
    for (let i = 0; i < 60; i++) { await p.keyboard.press('Tab'); const r = await p.evaluate(() => { const e = document.activeElement; if (!e || e === document.body || e.closest('footer')) return null; const s = getComputedStyle(e); const rc = e.getBoundingClientRect(); return { t: (e.getAttribute('aria-label') || e.textContent || e.tagName).trim().replace(/\s+/g, ' ').slice(0, 24), ring: (s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) > 0) || s.boxShadow !== 'none', vis: rc.width > 0 && rc.height > 0 && s.visibility !== 'hidden' }; }); if (!r) break; seen.push(r); }
    console.log('TAB', k, seen.length, 'noRing=' + JSON.stringify(seen.filter(s => !s.ring).map(s => s.t)), 'invisible=' + JSON.stringify(seen.filter(s => !s.vis).map(s => s.t)));
    await p.close();
  }

  // suspects
  p = await open(pages.gs, 320);
  console.log('320 offenders', JSON.stringify(await p.evaluate(() => { const out = []; document.querySelectorAll('body *').forEach(e => { const r = e.getBoundingClientRect(); if (r.width && r.right > 321 && getComputedStyle(e).position !== 'fixed') { let a = e.parentElement, c = false; while (a && a !== document.body) { if (getComputedStyle(a).overflowX !== 'visible') { c = true; break; } a = a.parentElement; } if (!c) out.push(e.tagName + '.' + e.className.toString().slice(0, 50) + ' r=' + Math.round(r.right) + ' "' + e.textContent.trim().slice(0, 20) + '"'); } }); return out.slice(0, 10); })));
  await p.close();
  p = await open(pages.cbct, 1440); await reveal(p);
  console.log('CBCT clip', JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('.route-steps li')].map(l => { const r = l.getBoundingClientRect(), s = l.closest('.route-steps').getBoundingClientRect(); return `${Math.round(r.left - s.left)}-${Math.round(r.right - s.left)}/${Math.round(s.width)} y${Math.round(r.bottom - s.bottom)} "${l.textContent.trim().replace(/\s+/g, ' ').slice(0, 30)}"`; }))));
  await p.close();
  p = await open(pages.dd, 768); await reveal(p);
  const hh = await p.evaluateHandle(() => [...document.querySelectorAll('h3')].find(h => /For Clinicians/.test(h.textContent)));
  console.log('DD h3 768', JSON.stringify(await hh.evaluate(h => { const s = getComputedStyle(h); return { sw: h.scrollWidth, cw: h.clientWidth, fs: s.fontSize, ov: s.overflowWrap, w: Math.round(h.getBoundingClientRect().width) }; })));
  await hh.evaluate(h => h.scrollIntoView({ block: 'center' })); await sleep(300); await p.screenshot({ path: path.join(OUT, 'dd-for-clinicians-768.png') });
  console.log('DD final h2', await p.evaluate(() => { const h = [...document.querySelectorAll('h2')].find(h => /Right Design/.test(h.textContent)); return h.innerHTML + ' || innerText=' + h.innerText.replace(/\n/g, '\\n'); }));
  await p.close();
  for (const W of [1440, 768]) { p = await open(pages.dd, W); console.log('DD final h2', W, await p.evaluate(() => { const h = [...document.querySelectorAll('h2')].find(h => /Right Design/.test(h.textContent)); return h.innerText.replace(/\n/g, '\\n'); })); await p.close(); }
  for (const [u, re] of [[pages.ai, /Human-/], [pages.ismile, /Simple Digital/], [pages.cbct, /CBCT Analysis/]]) for (const W of [1440, 768, 390]) { p = await open(u, W); console.log('H', W, await p.evaluate(s => { const h = [...document.querySelectorAll('h1,h2')].find(h => new RegExp(s).test(h.textContent)); const range = document.createRange(); range.selectNodeContents(h); return h.innerText.replace(/\n/g, '\\n') + ' lines=' + Math.round(h.getBoundingClientRect().height / parseFloat(getComputedStyle(h).lineHeight)); }, re.source)); await p.close(); }

  // site alt, header link with no name
  p = await open(pages.gs, 1440);
  console.log('NONAME', await p.evaluate(() => [...document.querySelectorAll('header a')].filter(a => !a.textContent.trim() && !a.getAttribute('aria-label')).map(a => a.outerHTML.slice(0, 200)).join(' ## ')));
  console.log('SRCSET', JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('main img')].slice(0, 4).map(i => ({ src: i.currentSrc.split('/').pop(), srcset: (i.getAttribute('srcset') || '').slice(0, 80), sizes: i.getAttribute('sizes'), fp: i.getAttribute('fetchpriority'), loading: i.loading })))));
  console.log('EXT', await p.evaluate(() => [...document.querySelectorAll('main a[href^=http]')].filter(a => !a.href.includes('localhost')).map(a => a.target + '/' + a.rel).join(' ')));
  await p.close();
  await b.close();
})();

// node crops-b3.js -> full-size evidence crops plus computed-style probes for suspects
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const OUT = path.join(__dirname, 'screenshots', '2026-11-01');
const BASE = 'http://localhost:8080';
const sleep = ms => new Promise(r => setTimeout(r, ms));
const reveal = p => p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await new Promise(r => setTimeout(r, 800)); });
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'cr-' + Date.now()) });
  const open = async (u, W, H = 900) => { const p = await b.newPage(); await p.setViewport({ width: W, height: H }); await p.goto(BASE + u, { waitUntil: 'networkidle2' }); return p; };
  // route card styles: is step text faded?
  let p = await open('/digital-design-services/', 1440);
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } });
  await sleep(1200);
  console.log('route p', JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('.route-steps li')].filter(l => l.querySelector('p')).map(l => { const e = l.querySelector('p:last-of-type') || l.querySelector('p'); let a = e, op = 1, tf = []; while (a && !a.matches('.route-steps')) { const s = getComputedStyle(a); op *= +s.opacity; if (s.transform !== 'none') tf.push(s.transform); if (s.filter !== 'none') tf.push(s.filter); a = a.parentElement; } const s = getComputedStyle(e); return { c: s.color, fs: s.fontSize, fw: s.fontWeight, op, tf: tf.slice(0, 2), t: e.textContent.trim().slice(0, 20) }; }))));
  const li = (await p.$$('.route-steps li'))[1]; await li.evaluate(e => e.scrollIntoView({ block: 'center' })); await sleep(500); await p.screenshot({ path: path.join(OUT, 'dd-route-step2-1440.png'), clip: { x: 720, y: 150, width: 720, height: 600 } });
  console.log('STL text', await p.evaluate(() => [...document.querySelectorAll('main p')].filter(e => /design STL/.test(e.textContent)).map(e => JSON.stringify(e.textContent)).join(' ')));
  await p.close();
  // hero font weights
  p = await open('/cbct-scan-analysis/', 1440);
  console.log('hero p', await p.evaluate(() => { const e = document.querySelector('main p'); const s = getComputedStyle(e); return s.fontSize + ' ' + s.fontWeight + ' ' + s.color + ' "' + e.textContent.slice(0, 30) + '"'; }));
  console.log('weights', await p.evaluate(() => ['Comprehensive CBCT', 'Every report is interpreted', 'Select the evaluations'].map(t => { const e = [...document.querySelectorAll('main p')].find(x => x.textContent.includes(t)); const s = getComputedStyle(e); return t + ': ' + s.fontSize + '/' + s.fontWeight; }).join(' | ')));
  await reveal(p);
  const last = (await p.$$('.route-steps li'))[3]; await last.evaluate(e => e.scrollIntoView({ block: 'center' })); await sleep(400);
  console.log('cbct last', await last.evaluate(l => { const r = l.getBoundingClientRect(), s = l.closest('.route-steps').getBoundingClientRect(); const kids = [...l.querySelectorAll('*')].filter(k => k.getBoundingClientRect().width && k.textContent.trim()); return 'liBottom-sectionBottom=' + Math.round(r.bottom - s.bottom) + ' deepestTextBottom-sectionBottom=' + Math.round(Math.max(...kids.map(k => k.getBoundingClientRect().bottom)) - s.bottom); }));
  await p.close();
  for (const W of [768, 390]) { p = await open('/cbct-scan-analysis/', W); await reveal(p); const l = (await p.$$('.route-steps li'))[3]; await l.evaluate(e => e.scrollIntoView({ block: 'end' })); await sleep(300); console.log('cbct last', W, await l.evaluate(l => { const r = l.getBoundingClientRect(), s = l.closest('.route-steps').getBoundingClientRect(); const kids = [...l.querySelectorAll('*')].filter(k => k.getBoundingClientRect().width && k.textContent.trim()); return 'liBottom-sectionBottom=' + Math.round(r.bottom - s.bottom) + ' text=' + Math.round(Math.max(...kids.map(k => k.getBoundingClientRect().bottom)) - s.bottom); })); await p.screenshot({ path: path.join(OUT, `cbct-route-end-${W}.png`) }); await p.close(); }
  // Guided Surgery delivery tiles at 1024
  p = await open('/guided-surgery-solutions/', 1024); await reveal(p);
  const h = await p.evaluateHandle(() => [...document.querySelectorAll('main p')].find(e => /Have 3DDX manufacture, quality-control, and/.test(e.textContent)));
  await h.evaluate(e => e.scrollIntoView({ block: 'center' })); await sleep(300); await p.screenshot({ path: path.join(OUT, 'gs-delivery-tiles-1024.png') }); await p.close();
  await b.close();
})();

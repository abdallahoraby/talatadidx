// node sbs-b3.js -> Figma left, live right, half scale slices in screenshots/2026-11-01/compare; responsive tiles in .../tiles
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const D = path.join(__dirname, 'screenshots', '2026-11-01'), FIG = path.join(D, 'figma'), CMP = path.join(D, 'compare'), TIL = path.join(D, 'tiles'), SHOTS = path.join(__dirname, 'shots-b3');
[CMP, TIL].forEach(d => fs.mkdirSync(d, { recursive: true }));
const u = f => 'file:///' + f.split(path.sep).join('/');
const names = ['guided-surgery', 'cbct', 'ismile', 'mobile-lab', 'ai-planning', 'digital-design'];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'sb3-' + Date.now()) });
  const p = await b.newPage(); await p.setViewport({ width: 1450, height: 900 });
  const H = path.join(D, '_s.html');
  const wait = () => p.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => i.onload = i.onerror = r))));
  for (const n of names) {
    fs.writeFileSync(H, `<body style="margin:0;display:flex;gap:10px;align-items:flex-start;background:#f0f"><img src="${u(path.join(FIG, n + '.png'))}" style="width:720px"><img src="${u(path.join(SHOTS, n + '-1440.png'))}" style="width:720px"></body>`);
    await p.goto(u(H)); await wait();
    const h = await p.evaluate(() => Math.max(...[...document.images].map(i => i.getBoundingClientRect().height)));
    for (let y = 0, k = 1; y < h; y += 900, k++) await p.screenshot({ path: path.join(CMP, `${n}-${String(k).padStart(2, '0')}.png`), clip: { x: 0, y, width: 1450, height: Math.min(900, h - y) }, captureBeyondViewport: true });
    console.log(n, Math.ceil(h / 900));
  }
  // responsive: columns of a long page laid side by side
  for (const n of names) for (const [W, colW, colH] of [[768, 460, 1500], [390, 300, 1500], [1024, 690, 1500]]) {
    const scale = colW / W;
    const f = path.join(SHOTS, `${n}-${W}.png`);
    fs.writeFileSync(H, `<body style="margin:0"><img src="${u(f)}" style="width:${colW}px;display:block"></body>`);
    await p.goto(u(H)); await wait();
    const h = await p.evaluate(() => document.images[0].getBoundingClientRect().height);
    const cols = Math.floor(1440 / (colW + 10));
    const n2 = Math.ceil(h / colH);
    for (let t = 0, k = 1; t < n2; t += cols, k++) {
      let html = '<body style="margin:0;background:#f0f;display:flex;gap:10px">';
      for (let c = 0; c < cols && t + c < n2; c++) html += `<div style="width:${colW}px;height:${colH}px;overflow:hidden;background:#fff"><img src="${u(f)}" style="width:${colW}px;display:block;margin-top:-${(t + c) * colH}px"></div>`;
      fs.writeFileSync(H, html); await p.goto(u(H)); await wait();
      await p.screenshot({ path: path.join(TIL, `${n}-${W}-${String(k).padStart(2, '0')}.png`), clip: { x: 0, y: 0, width: Math.min(1450, cols * (colW + 10)), height: colH }, captureBeyondViewport: true });
    }
    console.log(n, W, Math.ceil(n2 / cols));
  }
  fs.unlinkSync(H);
  await b.close();
})();

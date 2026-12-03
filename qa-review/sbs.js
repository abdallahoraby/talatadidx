// node qa-review/sbs.js -> side-by-side slices (reference left, live right) at half scale
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const S = path.join(__dirname, 'screenshots'), OUT = path.join(S, 'compare'); fs.mkdirSync(OUT, { recursive: true });
const u = f => 'file:///' + f.split(path.sep).join('/');
const pairs = [['all-on-x','figma/all-on-x.png'],['magnetix','figma/magnetix.png'],['temporary','figma/temporary.png'],['chairside','figma/chairside.png'],['final','figma/final.png'],['photogrammetry','figma/photogrammetry.png'],['home','home-mockup-1440.png'],['home-vs-figma','figma/home.png']];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'sbs-' + Date.now()) });
  const p = await b.newPage(); await p.setViewport({ width: 1450, height: 900 });
  for (const [n, ref] of pairs) {
    const live = n.startsWith('home') ? 'home-1440.png' : n + '-1440.png';
    fs.writeFileSync(path.join(S, "_sbs.html"), `<body style="margin:0;display:flex;gap:10px;align-items:flex-start;background:#f0f"><img id=a src="${u(path.join(S, ref))}" style="width:720px"><img id=b src="${u(path.join(S, live))}" style="width:720px"></body>`); await p.goto(u(path.join(S, "_sbs.html")));
    await p.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => i.onload = r))));
    const H = await p.evaluate(() => Math.max(a.getBoundingClientRect().height, b.getBoundingClientRect().height));
    for (let y = 0, k = 1; y < H; y += 800, k++) await p.screenshot({ path: path.join(OUT, `${n}-${String(k).padStart(2,'0')}.png`), clip: { x: 0, y, width: 1450, height: Math.min(800, H - y) }, captureBeyondViewport: true });
    console.log(n, Math.ceil(H / 800));
  }
  await b.close();
})();

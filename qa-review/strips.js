// node sheet.js name W stripH perSheet -> shots/sheets/name-W-N.png (strips of the full-page shot side by side)
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const [names, W, SH, PER] = [process.argv[2].split(','), +process.argv[3], +process.argv[4], +process.argv[5]];
const S = path.join(__dirname, 'shots'), D = path.join(S, 'sheets'); fs.mkdirSync(D, { recursive: true });
const u = f => 'file:///' + f.split(path.sep).join('/');
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'sh-' + Date.now()) });
  const p = await b.newPage();
  for (const n of names) {
    const img = path.join(S, `${n}-${W}.png`);
    await p.setViewport({ width: 100, height: 100 });
    await p.goto(u(img)); const H = await p.evaluate(() => document.images[0].naturalHeight);
    const strips = Math.ceil(H / SH);
    for (let s = 0, k = 1; s < strips; s += PER, k++) {
      const cols = Math.min(PER, strips - s);
      const html = `<body style="margin:0;background:#f0f;display:flex;gap:10px">` + Array.from({ length: cols }, (_, i) => `<div style="width:${W}px;height:${SH}px;overflow:hidden;position:relative;flex:none"><img src="${u(img)}" style="position:absolute;top:-${(s + i) * SH}px;left:0"></div>`).join('') + '</body>';
      fs.writeFileSync(path.join(D, '_t.html'), html);
      const w = cols * W + (cols - 1) * 10;
      await p.setViewport({ width: w, height: SH });
      await p.goto(u(path.join(D, '_t.html'))); await p.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => i.onload = r))));
      await p.screenshot({ path: path.join(D, `${n}-${W}-${k}.png`) });
    }
    console.log(n, H, strips);
  }
  await b.close();
})();

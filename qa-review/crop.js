// node crop.js name refFile liveFile y h [refScale]  -> full-res side-by-side of one band (y,h in 1440 px)
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const [n, ref, live, y, h] = process.argv.slice(2); const S = path.join(__dirname, 'screenshots'); const u = f => 'file:///' + path.join(S, f).split(path.sep).join('/');
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'crop-' + Date.now()) });
  const p = await b.newPage(); await p.setViewport({ width: 1450, height: 900 });
  const H = +h;
  fs.writeFileSync(path.join(S, '_crop.html'), `<body style="margin:0;background:#f0f"><div style="height:${H}px;overflow:hidden;position:relative"><img src="${u(ref)}" style="width:1440px;position:absolute;top:-${y}px"></div><div style="height:8px"></div><div style="height:${H}px;overflow:hidden;position:relative"><img src="${u(live)}" style="width:1440px;position:absolute;top:-${y}px"></div></body>`);
  await p.goto(u('_crop.html')); await p.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => i.onload = r))));
  fs.mkdirSync(path.join(S, 'detail'), { recursive: true });
  await p.screenshot({ path: path.join(S, 'detail', n + '.png'), clip: { x: 0, y: 0, width: 1440, height: H * 2 + 8 }, captureBeyondViewport: true });
  await b.close();
})();

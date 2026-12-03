// node tools/overlay-backdrop.js <raw image> <out.jpg> <width> <height> "<css background layers>"
// Bakes Figma overlay fills (gradients over a cover photo) into one backdrop image, at 1.5x.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const [src, out, w, h, layers] = process.argv.slice(2);
const data = 'data:image/' + (src.endsWith('png') ? 'png' : 'jpeg') + ';base64,' + fs.readFileSync(src).toString('base64');
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'ov-' + Date.now()) });
	const p = await b.newPage();
	await p.setViewport({ width: +w, height: +h, deviceScaleFactor: 1.5 });
	await p.setContent(`<body style="margin:0"><div style="position:relative;width:${w}px;height:${h}px;overflow:hidden"><img src="${data}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"><div style="position:absolute;inset:0;background:${layers}"></div></div></body>`);
	await p.evaluate(() => document.images[0].decode());
	await p.screenshot({ path: out, type: 'jpeg', quality: 85, clip: { x: 0, y: 0, width: +w, height: +h } });
	await b.close();
})();

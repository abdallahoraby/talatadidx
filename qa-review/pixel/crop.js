// node qa-review/pixel/crop.js <pageKey> <y> <h> [x] [w] [liveY]
// Stacks the same region of the Figma render (top) and the last live capture
// (bottom) at full resolution, for close comparison after pixel-diff.js.
// liveY lets the live crop start elsewhere when earlier sections drift.
// Writes qa-review/pixel/out/<pageKey>-crop.png.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');
const [key, y, h, x = 0, w = 1440, liveY] = process.argv.slice(2);
const Y = +y, H = +h, X = +x, Wd = +w, LY = liveY === undefined ? Y : +liveY;
const data = f => 'data:image/png;base64,' + fs.readFileSync(f).toString('base64');
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
	const p = await b.newPage();
	const out = await p.evaluate(async (fig, live, X, Y, LY, Wd, H) => {
		const load = s => new Promise(r => { const i = new Image(); i.onload = () => r(i); i.src = s; });
		const [A, B] = await Promise.all([load(fig), load(live)]);
		const c = document.createElement('canvas'); c.width = Wd; c.height = H * 2 + 4;
		const x = c.getContext('2d'); x.fillStyle = '#f0f'; x.fillRect(0, 0, c.width, c.height);
		x.drawImage(A, X, Y, Wd, H, 0, 0, Wd, H);
		x.drawImage(B, X, LY, Wd, H, 0, H + 4, Wd, H);
		return c.toDataURL('image/png');
	}, data(path.join(__dirname, 'figma', key + '.png')), data(path.join(__dirname, 'out', key + '-live.png')), X, Y, LY, Wd, H);
	fs.writeFileSync(path.join(__dirname, 'out', key + '-crop.png'), Buffer.from(out.split(',')[1], 'base64'));
	await b.close();
})();

// node tools/to-jpg.js <in.png> [<in2.png> ...]: writes a .jpg (quality 85, white behind any
// transparency) next to each PNG and deletes the PNG. For Figma photo exports that came back as PNG.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs');
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
	const p = await b.newPage();
	for (const src of process.argv.slice(2)) {
		const data = 'data:image/png;base64,' + fs.readFileSync(src).toString('base64');
		const jpg = await p.evaluate(async (d) => {
			const img = new Image();
			await new Promise((r) => { img.onload = r; img.src = d; });
			const c = document.createElement('canvas');
			c.width = img.naturalWidth; c.height = img.naturalHeight;
			const x = c.getContext('2d');
			x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(img, 0, 0);
			return c.toDataURL('image/jpeg', 0.85).split(',')[1];
		}, data);
		const out = src.replace(/\.png$/i, '.jpg');
		fs.writeFileSync(out, Buffer.from(jpg, 'base64'));
		fs.unlinkSync(src);
		console.log(out, (fs.statSync(out).size / 1024 | 0) + 'KB');
	}
	await b.close();
})();

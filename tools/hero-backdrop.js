// node tools/hero-backdrop.js <raw image> <out.jpg> [height=614] [photo opacity=0.4] [gradient end=958] [solid black=105] -> a Batch 3/4 solution hero backdrop (Figma "Navigation Bar" frame):
// black, the photo at 40% (cover), and the black-to-clear gradient over the left 958px. The teal glow is drawn by the hero module itself.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const [src, out, hArg, opArg, endArg, blackArg] = process.argv.slice(2);
const OP = +opArg || 0.4, END = +endArg || 958, BLACK = +blackArg || 105; // Figma photo opacity and the left gradient stops
const H = +hArg || 614; // the Figma hero frame height
const data = 'data:image/' + (src.endsWith('png') ? 'png' : 'jpeg') + ';base64,' + fs.readFileSync(src).toString('base64');
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'hero-' + Date.now()) });
	const p = await b.newPage();
	await p.setViewport({ width: 1440, height: H, deviceScaleFactor: 1.5 });
	await p.setContent(`<body style="margin:0"><div style="position:relative;width:1440px;height:${H}px;overflow:hidden;background:#000"><div style="position:absolute;inset:0;background:rgba(0,0,0,.2)"></div><img src="${data}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:${OP}"><div style="position:absolute;inset:0;background:linear-gradient(to right,#000 0,#000 ${BLACK}px,rgba(0,0,0,0) ${END}px)"></div></div></body>`);
	await p.evaluate(() => document.images[0].decode());
	await p.screenshot({ path: out, type: 'jpeg', quality: 85, clip: { x: 0, y: 0, width: 1440, height: H } });
	await b.close();
})();

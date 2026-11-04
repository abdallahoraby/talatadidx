// node qa-review/pixel/pixel-diff.js <pageKey> [url]
//
// Pixel comparison of a live page with its Figma frame at 1440px.
//   in:  qa-review/pixel/figma/<pageKey>.png  (Figma frame render at scale 1, 1440 wide)
//   out: qa-review/pixel/out/<pageKey>-live.png     full live page, motion off
//        qa-review/pixel/out/<pageKey>-diff.png     red = pixels that differ, faint grey = same
//        qa-review/pixel/out/<pageKey>-sbs-N.png    Figma | live | diff strips, 1000px each
//        qa-review/pixel/out/<pageKey>.json         height drift + mismatch per 100px band
// Pixels differ when any RGB channel is more than THRESH (default 40) apart, so
// antialiasing and JPEG-ish noise don't count; text that moved or changed does.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');

const key = process.argv[2];
const spec = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'figma-spec.json'), 'utf8'));
const url = process.argv[3] || spec.base + spec.pages[key];
const THRESH = +(process.env.THRESH || 40);
const OUT = path.join(__dirname, 'out'); fs.mkdirSync(OUT, { recursive: true });
const figmaPng = path.join(__dirname, 'figma', key + '.png');
const CHROME = ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe'].find(fs.existsSync);

(async () => {
	const b = await puppeteer.launch({ executablePath: CHROME, headless: 'new', args: ['--hide-scrollbars'] });
	const p = await b.newPage();
	await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
	await p.setViewport({ width: 1440, height: 1000 });
	await p.goto(url, { waitUntil: 'networkidle2', timeout: 120000 });
	await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important;caret-color:transparent!important} video{visibility:hidden}' });
	// Walk the page so lazy images load and every reveal runs, then settle at the top.
	await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); await document.fonts.ready; });
	// Reveal states that only clear in view: force them to their end state.
	await p.addStyleTag({ content: '[data-reveal],[data-reveal-item],[data-motion],[data-hf-reveal],.reveal,[style*="opacity: 0"]{opacity:1!important;transform:none!important;filter:none!important}' });
	await new Promise(r => setTimeout(r, 800));
	const h = await p.evaluate(() => document.documentElement.scrollHeight);
	await p.setViewport({ width: 1440, height: h });
	await new Promise(r => setTimeout(r, 1500));
	// Each section's first heading: where it sits live, to find the same heading in Figma.
	const anchors = await p.evaluate(() => [...document.querySelectorAll('.site-main > *, #colophon')].filter(e => e.offsetHeight > 20).map(e => {
		const r = e.getBoundingClientRect(), hd = e.querySelector('h1,h2,h3,p') || e, hr = hd.getBoundingClientRect();
		return { name: (hd.textContent || e.tagName).trim().replace(/\s+/g, ' ').slice(0, 40), top: Math.round(r.top + scrollY), height: Math.round(r.height), hy: Math.round(hr.top + scrollY), hx: Math.max(0, Math.round(hr.left)), hw: Math.min(1440, Math.round(hr.width)) };
	}));
	const livePng = path.join(OUT, key + '-live.png');
	await p.screenshot({ path: livePng, fullPage: true });

	// Compare in a blank page's canvas.
	const toData = f => 'data:image/png;base64,' + fs.readFileSync(f).toString('base64');
	const cmp = await b.newPage();
	await cmp.setViewport({ width: 1440, height: 800 });
	const res = await cmp.evaluate(async (fig, live, THRESH, anchors) => {
		const load = src => new Promise(r => { const i = new Image(); i.onload = () => r(i); i.src = src; });
		const [A, B] = await Promise.all([load(fig), load(live)]);
		// Figma caps an export at 4096px, so a tall frame comes back scaled down: draw it back at 1440 wide.
		const W = 1440, sA = W / A.width, H = Math.max(Math.round(A.height * sA), B.height);
		const ctx = img => { const c = document.createElement('canvas'); c.width = W; c.height = H; const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, W, H); x.drawImage(img, 0, 0, W, Math.round(img.height * W / img.width)); return x.getImageData(0, 0, W, H).data; };
		const a = ctx(A), bb = ctx(B);
		const dc = document.createElement('canvas'); dc.width = W; dc.height = H;
		const dx = dc.getContext('2d'); const d = dx.createImageData(W, H);
		const bands = new Array(Math.ceil(H / 100)).fill(0); let total = 0;
		for (let i = 0; i < a.length; i += 4) {
			const diff = Math.abs(a[i] - bb[i]) > THRESH || Math.abs(a[i + 1] - bb[i + 1]) > THRESH || Math.abs(a[i + 2] - bb[i + 2]) > THRESH;
			if (diff) { d.data[i] = 230; d.data[i + 1] = 30; d.data[i + 2] = 30; total++; bands[Math.floor(i / 4 / W / 100)]++; }
			else { const g = 255 - (255 - (a[i] + a[i + 1] + a[i + 2]) / 3) * 0.15; d.data[i] = d.data[i + 1] = d.data[i + 2] = g; }
			d.data[i + 3] = 255;
		}
		dx.putImageData(d, 0, 0);
		// Figma | live | diff strips.
		const strips = [];
		for (let y = 0; y < H; y += 1000) {
			const s = document.createElement('canvas'); s.width = W * 3 / 2; s.height = 500; const sx = s.getContext('2d');
			sx.fillStyle = '#fff'; sx.fillRect(0, 0, s.width, s.height);
			sx.drawImage(A, 0, y, W, 1000, 0, 0, W / 2, 500);
			sx.drawImage(B, 0, y, W, 1000, W / 2, 0, W / 2, 500);
			sx.drawImage(dc, 0, y, W, 1000, W, 0, W / 2, 500);
			strips.push(s.toDataURL('image/png'));
		}
		// Drift map: for each 100px band of Figma, the vertical shift (±120px) at which
		// the live page matches it best, and the mismatch left at that shift. A jump in
		// the shift between bands is where a section is taller or shorter than Figma;
		// mismatch that stays high after shifting is a real local difference.
		const SW = 360, k = W / SW;
		const gray = (src) => { const g = new Float32Array(SW * H); for (let y = 0; y < H; y++) for (let x = 0; x < SW; x++) { const i = (y * W + Math.floor(x * k)) * 4; g[y * SW + x] = (src[i] + src[i + 1] + src[i + 2]) / 3; } return g; };
		const ga = gray(a), gb = gray(bb);
		const drift = [];
		for (let y0 = 0; y0 < A.height - 100; y0 += 100) {
			let best = { dy: 0, err: Infinity };
			for (let dy = -120; dy <= 120; dy += 2) {
				if (y0 + dy < 0 || y0 + dy + 100 > B.height) continue;
				let err = 0;
				for (let y = 0; y < 100; y += 2) for (let x = 0; x < SW; x += 2) { if (Math.abs(ga[(y0 + y) * SW + x] - gb[(y0 + y + dy) * SW + x]) > THRESH) err++; }
				if (err < best.err || (err === best.err && Math.abs(dy) < Math.abs(best.dy))) best = { dy, err };
			}
			drift.push({ y: y0, dy: best.dy, pct: +(100 * best.err / (50 * SW / 2)).toFixed(1) });
		}
		// Section map: find each live heading strip (40 rows) in Figma within ±400px.
		const sections = anchors.map(an => {
			let best = { dy: 0, err: Infinity };
			const x0 = Math.floor(an.hx / k), x1 = Math.min(SW, Math.ceil((an.hx + Math.max(an.hw, 200)) / k));
			for (let dy = -400; dy <= 400; dy++) {
				const fy = an.hy + dy; if (fy < 0 || fy + 40 > A.height || an.hy + 40 > B.height) continue;
				let err = 0;
				for (let y = 0; y < 40; y += 2) for (let x = x0; x < x1; x++) err += Math.abs(ga[(fy + y) * SW + x] - gb[(an.hy + y) * SW + x]);
				if (err < best.err) best = { dy, err };
			}
			return { ...an, figmaHy: an.hy + best.dy, shift: -best.dy };
		});
		return { sections, drift, figmaH: A.height, liveH: B.height, pct: +(100 * total / (W * H)).toFixed(2), bands: bands.map((n, i) => ({ y: i * 100, pct: +(100 * n / (W * 100)).toFixed(1) })), diff: dc.toDataURL('image/png'), strips };
	}, toData(figmaPng), toData(livePng), THRESH, anchors);
	await b.close();

	const save = (f, du) => fs.writeFileSync(path.join(OUT, f), Buffer.from(du.split(',')[1], 'base64'));
	save(key + '-diff.png', res.diff);
	res.strips.forEach((s, i) => save(`${key}-sbs-${i}.png`, s));
	// shift = live heading y - Figma heading y; a change from one section to the next is the previous section's extra height.
	res.sections.forEach((sec, i) => { sec.heightDelta = i ? sec.shift - res.sections[i - 1].shift : sec.shift; });
	console.log(res.sections.map(x => `  ${String(x.top).padStart(5)} h${String(x.height).padStart(5)}  shift ${String(x.shift).padStart(4)}  (${x.heightDelta >= 0 ? '+' : ''}${x.heightDelta} vs previous)  ${x.name}`).join('\n'));
	const summary = { key, url, sections: res.sections, drift: res.drift, figmaHeight: res.figmaH, liveHeight: res.liveH, heightDrift: res.liveH - res.figmaH, mismatchPct: res.pct, worstBands: res.bands.filter(x => x.pct > 5).sort((x, y) => y.pct - x.pct).slice(0, 15), bands: res.bands };
	fs.writeFileSync(path.join(OUT, key + '.json'), JSON.stringify(summary, null, 1));
	console.log(`${key}: Figma ${res.figmaH}px, live ${res.liveH}px (drift ${summary.heightDrift}), ${res.pct}% pixels differ. Strips: qa-review/pixel/out/${key}-sbs-*.png`);
})();

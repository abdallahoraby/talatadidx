// Asset check: every image / video box on the live page at 1440 against the newest Figma
// frame (figma-assets.json): position, width, height, corner radius and fit (cover/contain).
// Usage: node qa-review/assets/asset-check.js [page-key ...]   (no keys = every page)
// Writes qa-review/assets/report.json and prints the mismatches.
const puppeteer = require('../../themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs');
const path = require('path');

const spec = require('../figma-spec.json');
const fig = JSON.parse(fs.readFileSync(path.join(__dirname, 'figma-assets.json'), 'utf8'));
const urls = { ...spec.pages, 'home-final': '/' };
const keys = process.argv.slice(2).length ? process.argv.slice(2) : Object.keys(fig).filter((k) => k[0] !== '_');
const TOL = 3;

const parse = (s) => (s ? s.split(';').map((r) => {
	const [x, y, w, h, r2, mode, ...name] = r.split(',');
	return { x: +x, y: +y, w: +w, h: +h, r: +r2, mode, name: name.join(',') };
}) : []).filter((f) => !/^Background extensi/.test(f.name) && f.x < 1440 && f.x + f.w <= 1445);

async function collect(page) {
	return page.evaluate(() => {
		const out = [];
		const els = [...document.querySelectorAll('main img, main video, main iframe, main *')];
		const seen = new Set();
		for (const el of els) {
			if (seen.has(el)) continue;
			const cs = getComputedStyle(el);
			const tag = el.tagName.toLowerCase();
			let kind = null;
			if (tag === 'img' || tag === 'video' || tag === 'iframe') kind = tag;
			else if (cs.backgroundImage && cs.backgroundImage.includes('url(') && !cs.backgroundImage.startsWith('linear')) kind = 'bg';
			if (!kind) continue;
			seen.add(el);
			if (cs.display === 'none' || cs.visibility === 'hidden' || +cs.opacity === 0) continue;
			const b = el.getBoundingClientRect();
			if (b.width < 8 || b.height < 8) continue;
			let L = b.left, T = b.top + scrollY, R = b.right, B = b.bottom + scrollY;
			let rad = parseFloat(cs.borderTopLeftRadius) || parseFloat(cs.borderTopRightRadius) || 0;
			let clipR = 0;
			let p = el.parentElement;
			let hidden = false;
			while (p && p !== document.body) {
				const pc = getComputedStyle(p);
				if (pc.display === 'none' || pc.visibility === 'hidden' || +pc.opacity === 0) { hidden = true; break; }
				if (pc.overflow !== 'visible' || pc.overflowX !== 'visible' || pc.clipPath !== 'none') {
					const a = p.getBoundingClientRect();
					const aT = a.top + scrollY, aB = a.bottom + scrollY;
					const nl = Math.max(L, a.left), nt = Math.max(T, aT), nr = Math.min(R, a.right), nb = Math.min(B, aB);
					const pr = parseFloat(pc.borderTopLeftRadius) || parseFloat(pc.borderTopRightRadius) || 0;
					if (pr && Math.abs(nl - a.left) < 2 && Math.abs(nt - aT) < 2 && Math.abs(nr - a.right) < 2 && Math.abs(nb - aB) < 2) clipR = clipR || pr;
					L = nl; T = nt; R = nr; B = nb;
				}
				p = p.parentElement;
			}
			if (hidden || R - L < 8 || B - T < 8) continue;
			const fit = kind === 'bg' ? (cs.backgroundSize === 'contain' ? 'contain' : 'cover') : (cs.objectFit || 'fill');
			const src = (el.currentSrc || el.getAttribute('src') || el.getAttribute('poster') || (cs.backgroundImage.match(/url\("?([^")]+)/) || [])[1] || '').split('/').pop().slice(0, 40);
			const nat = tag === 'img' && el.naturalWidth ? el.naturalWidth / el.naturalHeight : (tag === 'video' && el.videoWidth ? el.videoWidth / el.videoHeight : 0);
			out.push({ x: Math.round(L), y: Math.round(T), w: Math.round(R - L), h: Math.round(B - T), r: Math.round(rad || clipR), kind, fit, src, nat, bw: b.width, bh: b.height, circ: parseFloat(cs.borderTopLeftRadius) >= Math.min(b.width, b.height) / 2 - 1 || cs.borderTopLeftRadius.includes('%') });
		}
		return out;
	});
}

function match(figs, lives) {
	const used = new Set();
	let drift = null;
	const rows = [];
	for (const f of figs.sort((a, b) => a.y - b.y || a.x - b.x)) {
		let best = null, bestCost = Infinity;
		lives.forEach((l, i) => {
			if (used.has(i)) return;
			const dx = Math.abs(l.x - f.x);
			if (dx > 60) return;
			const dy = l.y - f.y;
			const d = drift === null ? Math.abs(dy) : Math.abs(dy - drift);
			if (d > (drift === null ? 900 : 700)) return;
			const cost = 0.25 * d + 2 * dx + 3 * (Math.abs(l.w - f.w) + Math.abs(l.h - f.h));
			if (cost < bestCost) { bestCost = cost; best = i; }
		});
		if (best === null) { rows.push({ f, l: null, issues: ['missing on the live page'] }); continue; }
		used.add(best);
		const l = lives[best];
		drift = drift === null ? l.y - f.y : 0.5 * drift + 0.5 * (l.y - f.y);
		const issues = [];
		if (Math.abs(l.w - f.w) > TOL || Math.abs(l.h - f.h) > TOL) issues.push(`size ${l.w}x${l.h}, Figma ${f.w}x${f.h}`);
		if (Math.abs(l.x - f.x) > TOL) issues.push(`x ${l.x}, Figma ${f.x}`);
		const fCirc = /^Ellipse/.test(f.name);
		if (fCirc ? !l.circ : Math.abs(l.r - f.r) > 1) issues.push(`corners ${l.circ ? 'round' : l.r + 'px'}, Figma ${fCirc ? 'round' : f.r + 'px'}`);
		const wantFit = f.mode === 'FIT' ? 'contain' : (f.mode === 'FIL' ? 'cover' : null);
		const sameAspect = l.nat && Math.abs(l.nat / (l.bw / l.bh) - 1) < 0.03;
		if (wantFit && !sameAspect && l.kind !== 'bg' && l.kind !== 'iframe' && l.fit !== wantFit && !(wantFit === 'cover' && l.fit === 'fill' && Math.abs(l.w / l.h - f.w / f.h) < 0.02)) issues.push(`fit ${l.fit}, Figma ${wantFit}`);
		rows.push({ f, l, issues });
	}
	return rows;
}

(async () => {
	const browser = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new', args: ['--hide-scrollbars'] });
	const report = {};
	for (const key of keys) {
		if (!urls[key]) { console.log(`\n## ${key}: no URL`); continue; }
		const page = await browser.newPage();
		await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
		await page.setViewport({ width: 1440, height: 900 });
		await page.goto(spec.base + urls[key], { waitUntil: 'networkidle2', timeout: 120000 });
		await page.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}[data-reveal],[data-reveal-item],[data-motion]{opacity:1!important;transform:none!important}' });
		await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 80)); } scrollTo(0, 0); });
		await new Promise((r) => setTimeout(r, 800));
		const lives = await collect(page);
		// Figma frames start at the top of the header; the live page has the same 0 origin.
		const rows = match(parse(fig[key]), lives);
		report[key] = rows;
		const bad = rows.filter((r) => r.issues.length);
		console.log(`\n## ${key}: ${rows.length} Figma images, ${bad.length} off`);
		for (const r of bad) console.log(`  - ${r.f.name} @${r.f.x},${r.f.y}: ${r.issues.join('; ')}${r.l ? ` [${r.l.kind} ${r.l.src} @${r.l.x},${r.l.y}]` : ''}`);
		await page.close();
	}
	fs.writeFileSync(path.join(__dirname, 'report.json'), JSON.stringify(report, null, 1));
	await browser.close();
})();

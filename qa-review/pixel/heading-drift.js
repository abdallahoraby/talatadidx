// node qa-review/pixel/heading-drift.js <pageKey> "y text|y text|..."
// Prints live y of each Figma heading (y = top in the Figma frame, text = its first characters)
// and the difference, so you can see which section adds or loses height. Motion off, 1440 wide.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');
const spec = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'figma-spec.json'), 'utf8'));
const [,, key, list] = process.argv;
const items = list.split('|').map(s => { const i = s.indexOf(' '); return { fy: +s.slice(0, i), text: s.slice(i + 1) }; });
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
	const p = await b.newPage(); await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]); await p.setViewport({ width: 1440, height: 1000 });
	await p.goto(spec.base + spec.pages[key], { waitUntil: 'networkidle2', timeout: 120000 });
	await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
	await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 80)); } window.scrollTo(0, 0); await document.fonts.ready; });
	await p.addStyleTag({ content: '[data-reveal],[data-reveal-item],[data-motion],[data-hf-reveal],.reveal,[style*="opacity: 0"]{opacity:1!important;transform:none!important;filter:none!important}' });
	await new Promise(r => setTimeout(r, 600));
	const ys = await p.evaluate(items => {
		const norm = s => s.replace(/\s+/g, ' ').trim().toLowerCase();
		const used = new Set();
		return items.map(it => {
			const t = norm(it.text);
			const el = [...document.querySelectorAll('h1,h2,h3,h4,p,span,div,dt,strong,li')].filter(e => !used.has(e) && e.offsetParent !== null && norm(e.textContent).startsWith(t) && ![...e.children].some(c => norm(c.textContent).startsWith(t)))
				.sort((a, b) => Math.abs(a.getBoundingClientRect().top + scrollY - it.fy) - Math.abs(b.getBoundingClientRect().top + scrollY - it.fy))[0];
			if (!el) return null; used.add(el);
			// Text top: first line box of the element (the line's glyph box, like Figma's text box top).
			const r = document.createRange(); r.selectNodeContents(el); const rc = r.getClientRects()[0] || el.getBoundingClientRect();
			const lh = parseFloat(getComputedStyle(el).lineHeight) || 0, fsz = parseFloat(getComputedStyle(el).fontSize);
			return Math.round(rc.top + scrollY - (lh && rc.height < lh ? (lh - rc.height) / 2 : 0));
		});
	}, items);
	let prev = 0;
	items.forEach((it, i) => { const d = ys[i] == null ? null : ys[i] - it.fy; console.log(`${String(it.fy).padStart(6)} ${ys[i] == null ? '  miss' : String(ys[i]).padStart(6)}  ${d == null ? '' : (d >= 0 ? '+' : '') + d}${d != null && Math.abs(d - prev) >= 4 ? '   <-- ' + (d - prev >= 0 ? '+' : '') + (d - prev) : ''}  ${it.text}`); if (d != null) prev = d; });
	await b.close();
})();

// node qa-review/pixel/live-text.js <pageKey>
//
// Step 1 of the text-by-text Figma check. Collects every visible text run on
// the live page at 1440 (motion off, reveals forced to their end state):
// text, font family, weight, size, line height, letter spacing, colour and
// the run's box on the page. Writes qa-review/pixel/out/<pageKey>-text.json
// and qa-review/pixel/out/<pageKey>-figma-check.js, a read-only use_figma
// script with that data embedded: run it on the page's Figma frame and it
// returns every run whose style or position differs from Figma.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');

const key = process.argv[2];
const spec = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'figma-spec.json'), 'utf8'));
const frames = JSON.parse(fs.readFileSync(path.join(__dirname, 'frames.json'), 'utf8'));
const OUT = path.join(__dirname, 'out'); fs.mkdirSync(OUT, { recursive: true });

(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
	const p = await b.newPage();
	await p.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
	await p.setViewport({ width: 1440, height: 1000 });
	await p.goto(spec.base + spec.pages[key], { waitUntil: 'networkidle2', timeout: 120000 });
	await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
	await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 100)); } window.scrollTo(0, 0); await document.fonts.ready; });
	await p.addStyleTag({ content: '[data-reveal],[data-reveal-item],[data-motion],[data-hf-reveal],.reveal,[style*="opacity: 0"]{opacity:1!important;transform:none!important;filter:none!important}' });
	await new Promise(r => setTimeout(r, 800));
	if (process.env.NO_CHROME) await p.evaluate(() => { window.__noChrome = true; });
	const runs = await p.evaluate(() => {
		const out = [];
		const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
		const seen = new Map();
		for (let t = walker.nextNode(); t; t = walker.nextNode()) {
			const txt = t.textContent.replace(/\s+/g, ' ').trim();
			if (!txt || txt.length < 2 || txt === 'Skip to content') continue;
			const el = t.parentElement;
			if (!el || el.closest('script,style,noscript,svg,[hidden],[aria-hidden="true"] .sr-only,.sr-only,template,#site-navigation .mega-panel,#mobile-menu,[data-search-panel]')) continue;
			const s = getComputedStyle(el);
			if (s.visibility === 'hidden' || s.display === 'none' || +s.opacity === 0) continue;
			const range = document.createRange(); range.selectNodeContents(t);
			const rects = [...range.getClientRects()].filter(r => r.width > 0 && r.height > 0);
			if (!rects.length) continue;
			const x = Math.min(...rects.map(r => r.left)), y = Math.min(...rects.map(r => r.top)) + scrollY;
			const w = Math.max(...rects.map(r => r.right)) - x;
			// NO_CHROME=1 skips the shared header and footer (checked once, not on every page).
			if (window.__noChrome && el.closest('.site-header-wrapper, #colophon')) continue;
			// Title reveals wrap each word in a span: one run per parent (a heading line or colour span).
			const key = el.classList.contains('title-reveal__word') ? el.parentElement : el;
			const prev = seen.get(key);
			const run = { t: txt.slice(0, 120), f: s.fontFamily.split(',')[0].replace(/["']/g, '').trim(), wt: +s.fontWeight, sz: parseFloat(s.fontSize), lh: s.lineHeight === 'normal' ? 'normal' : parseFloat(s.lineHeight), ls: s.letterSpacing === 'normal' ? 0 : parseFloat(s.letterSpacing), c: s.color, x: Math.round(x), y: Math.round(y), w: Math.round(w), lines: new Set(rects.map(r => Math.round(r.top))).size };
			// Several text nodes in one element (around <br>) form one run.
			if (prev) { prev.t = (prev.t + ' ' + run.t).slice(0, 120); if (run.y > prev.y + 4 && key === el) prev.lines += run.lines; prev.w = Math.max(prev.w, run.x + run.w - prev.x); prev.x = Math.min(prev.x, run.x); continue; }
			seen.set(key, run); out.push(run);
		}
		return out;
	});
	await b.close();
	fs.writeFileSync(path.join(OUT, key + '-text.json'), JSON.stringify(runs));
	const tpl = fs.readFileSync(path.join(__dirname, 'figma-text-check.tpl.js'), 'utf8');
	const script = tpl.replace('__FRAME__', JSON.stringify(frames[key])).replace('__RUNS__', JSON.stringify(runs.map(r => [r.t.slice(0, 60), r.f, r.wt, r.sz, r.lh, r.ls, r.c, r.x, r.y, r.w, r.lines])));
	fs.writeFileSync(path.join(OUT, key + '-figma-check.js'), script);
	console.log(`${key}: ${runs.length} text runs, use_figma script ${Math.round(script.length / 1024)} KB -> qa-review/pixel/out/${key}-figma-check.js`);
})();

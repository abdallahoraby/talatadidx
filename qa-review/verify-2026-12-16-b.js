// node qa-review/verify-2026-12-16-b.js — second part of the 2026-12-16 check: before/after slider,
// About scroll frames, Company spacing, articles (errors at 3 widths + Explore more), placeholders, hero heights.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const http = require('http');
const B = 'http://localhost:8080';
const sleep = ms => new Promise(r => setTimeout(r, ms));
const getJSON = u => new Promise((res, rej) => http.get(u, r => { let d = ''; r.on('data', c => d += c); r.on('end', () => res(JSON.parse(d))); }).on('error', rej));
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new', args: ['--hide-scrollbars'] });
	const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
	await p.goto(B + '/', { waitUntil: 'networkidle2' });
	// 19. drag each compare handle to 25% and 75%.
	for (const [i, s] of (await p.$$('[data-compare-slider]')).entries()) {
		await s.evaluate(e => e.scrollIntoView({ block: 'center' })); await sleep(400);
		const out = [];
		for (const f of [0.25, 0.75]) {
			const r = await s.boundingBox(); const h = await s.$('[data-compare-handle]'); const hb = await h.boundingBox();
			await p.mouse.move(hb.x + hb.width / 2, hb.y + hb.height / 2); await p.mouse.down();
			await p.mouse.move(r.x + r.width * f, hb.y + hb.height / 2, { steps: 8 }); await p.mouse.up(); await sleep(300);
			out.push(await s.evaluate((e, f) => {
				const r = e.getBoundingClientRect(); const h = e.querySelector('[data-compare-handle]').getBoundingClientRect();
				const imgs = [...e.querySelectorAll('img')].map(im => { const b = im.getBoundingClientRect(); const cs = getComputedStyle(im); const wrap = im.parentElement.getBoundingClientRect(); return { fit: cs.objectFit, nat: +(im.naturalWidth / im.naturalHeight).toFixed(2), box: +(b.width / b.height).toFixed(2), clip: cs.clipPath !== 'none' ? cs.clipPath : null, wrapW: Math.round(wrap.width) }; });
				return { want: f, handle: +((h.left + h.width / 2 - r.left) / r.width).toFixed(2), imgs };
			}, f));
		}
		console.log('19 slider', i, JSON.stringify(out));
	}
	// 20. About scroll frames canvas.
	const cv = await p.evaluate(async () => { const c = document.querySelector('section canvas'); if (!c) return 'no canvas'; c.scrollIntoView({ block: 'center' }); await new Promise(r => setTimeout(r, 2500)); const x = document.createElement('canvas'); x.width = 40; x.height = 40; const g = x.getContext('2d'); g.drawImage(c, 0, 0, 40, 40); const d = g.getImageData(0, 0, 40, 40).data; let nz = 0; for (let i = 3; i < d.length; i += 4) if (d[i] > 0) nz++; return { w: c.width, h: c.height, paintedPx: nz }; });
	console.log('20 about canvas', JSON.stringify(cv));
	// 13. Company spacing.
	await p.goto(B + '/company/', { waitUntil: 'networkidle2' });
	console.log('13 company', JSON.stringify(await p.evaluate(() => {
		const why = [...document.querySelectorAll('h2')].find(h => /Why 3DDX/i.test(h.textContent)); const ws = why.closest('section');
		const t = document.getElementById('testimonials'); const tsec = t.closest('section') || t;
		const content = s => [...s.querySelectorAll('h1,h2,h3,p,img,a,button,blockquote')].filter(e => e.getBoundingClientRect().height > 0);
		const prev = ws.previousElementSibling; const prevC = content(prev); const wsC = content(ws); const tC = content(tsec);
		const maxB = a => Math.max(...a.map(e => e.getBoundingClientRect().bottom)), minT = a => Math.min(...a.map(e => e.getBoundingClientRect().top));
		return { aboutToWhyHeading: Math.round(why.getBoundingClientRect().top - maxB(prevC)), whyContentToTestimonials: Math.round(minT(tC) - maxB(wsC)), whyPad: getComputedStyle(ws).paddingTop + '/' + getComputedStyle(ws).paddingBottom, tPad: getComputedStyle(tsec).paddingTop, cards: tsec.querySelectorAll('blockquote').length };
	})));
	// 12. Articles.
	const posts = await getJSON(B + '/wp-json/wp/v2/posts?per_page=100&_fields=link,title');
	console.log('12 posts', posts.length);
	for (const po of posts) for (const w of [1440, 768, 390]) {
		const q = await b.newPage(); const errs = [];
		q.on('pageerror', e => errs.push(e.message)); q.on('console', m => m.type() === 'error' && errs.push(m.text())); q.on('response', r => r.status() >= 400 && errs.push(r.status() + ' ' + r.url()));
		await q.setViewport({ width: w, height: 900 }); await q.goto(po.link, { waitUntil: 'networkidle2' });
		const info = await q.evaluate(() => ({ h1: (document.querySelector('h1') || {}).textContent, ov: document.documentElement.scrollWidth - innerWidth, php: /<b>(Warning|Notice|Fatal error)<\/b>/.test(document.documentElement.outerHTML), more: [...document.querySelectorAll('a')].filter(a => a.closest('section') && /Continue|Explore/i.test((a.closest('section').querySelector('h2') || {}).textContent || '')).map(a => a.getAttribute('href')).filter((v, i, s) => v && s.indexOf(v) === i && /localhost/.test(v)).length }));
		if (errs.length || info.ov > 0 || info.php || w === 1440) console.log('12', w, po.link.replace(B, ''), JSON.stringify(info), errs.slice(0, 3).join(' | '));
		await q.close();
	}
	await b.close();
})();

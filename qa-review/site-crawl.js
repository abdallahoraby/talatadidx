// node qa-review/site-crawl.js [pageKeys...]
//
// Full-site functional crawl of every page in figma-spec.json at 1440, 768 and 390:
//   - console errors, uncaught JS errors, failed requests (4xx/5xx/aborted)
//   - PHP warnings/notices printed into the HTML
//   - broken images (<img> that finished loading with no pixels) and broken CSS backgrounds
//   - horizontal overflow (page wider than the viewport)
//   - every link and button (1440 only): where it goes, "#"/empty targets, in-page
//     anchors whose target id is missing, internal URLs that don't answer 200
// Writes qa-review/site-crawl.json and prints a digest.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');
const spec = JSON.parse(fs.readFileSync(path.join(__dirname, 'figma-spec.json'), 'utf8'));
const CHROME = ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe'].find(fs.existsSync);
const BASE = spec.base;
const keys = process.argv.slice(2).length ? process.argv.slice(2) : Object.keys(spec.pages);
const WIDTHS = (process.env.WIDTHS || '1440,768,390').split(',').map(Number);

(async () => {
	const b = await puppeteer.launch({ executablePath: CHROME, headless: 'new', args: ['--hide-scrollbars', '--autoplay-policy=no-user-gesture-required'] });
	const out = {};
	for (const key of keys) {
		const url = BASE + spec.pages[key];
		out[key] = { url, widths: {} };
		for (const w of WIDTHS) {
			const p = await b.newPage();
			const r = { console: [], pageErrors: [], failed: [] };
			p.on('console', m => { if (m.type() === 'error') r.console.push(m.text().slice(0, 300)); });
			p.on('pageerror', e => r.pageErrors.push(String(e.message || e).slice(0, 300)));
			p.on('requestfailed', q => { const u = q.url(); if (!/google-analytics|doubleclick|youtube\.com\/(api|generate_204)|googlevideo|play\.google/.test(u)) r.failed.push(`${q.failure() && q.failure().errorText} ${u}`.slice(0, 300)); });
			p.on('response', s => { if (s.status() >= 400) r.failed.push(`${s.status()} ${s.url()}`.slice(0, 300)); });
			await p.setViewport({ width: w, height: 900 });
			let resp;
			try { resp = await p.goto(url, { waitUntil: 'networkidle2', timeout: 120000 }); } catch (e) { r.pageErrors.push('goto: ' + e.message); }
			r.status = resp ? resp.status() : 0;
			await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 80)); } window.scrollTo(0, 0); });
			await new Promise(r => setTimeout(r, 1200));
			Object.assign(r, await p.evaluate((withLinks) => {
				const html = document.documentElement.outerHTML;
				const php = (html.match(/<b>(Warning|Notice|Deprecated|Fatal error|Parse error)<\/b>:[^<]{0,200}/g) || []).concat(html.match(/(Warning|Notice|Deprecated|Fatal error): .{0,120} in \/var\/www[^<]{0,80}/g) || []);
				const vis = e => { const s = getComputedStyle(e); const rc = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && rc.width > 0 && rc.height > 0; };
				const where = e => { const sec = e.closest('section,header,footer,[id]'); const h = sec && sec.querySelector('h1,h2,h3'); return (sec ? (sec.id || sec.tagName.toLowerCase()) : '') + (h ? ' / ' + h.textContent.trim().replace(/\s+/g, ' ').slice(0, 40) : ''); };
				const brokenImgs = [...document.images].filter(i => i.complete && i.naturalWidth === 0 && (i.currentSrc || i.src)).map(i => (i.currentSrc || i.src) + ' @ ' + where(i));
				const missingAlt = [...document.images].filter(i => !i.hasAttribute('alt')).length;
				const overflow = document.documentElement.scrollWidth - window.innerWidth;
				// Elements that stick out to the right of the viewport (when there is overflow).
				const wide = overflow > 0 ? [...document.querySelectorAll('body *')].filter(e => { const rc = e.getBoundingClientRect(); return rc.right > window.innerWidth + 1 && rc.width > 0 && getComputedStyle(e).position !== 'fixed'; }).slice(0, 6).map(e => e.tagName.toLowerCase() + '.' + String(e.className).split(' ').slice(0, 3).join('.') + ' r=' + Math.round(e.getBoundingClientRect().right)) : [];
				let links = [];
				if (withLinks) {
					links = [...document.querySelectorAll('a, button, [role=button]')].map(e => {
						const tag = e.tagName.toLowerCase();
						const text = (e.textContent || e.getAttribute('aria-label') || e.title || '').trim().replace(/\s+/g, ' ').slice(0, 60) || (e.getAttribute('aria-label') || '');
						const raw = tag === 'a' ? e.getAttribute('href') : null;
						const abs = tag === 'a' && raw !== null ? e.href : null;
						const zone = e.closest('#masthead,header.site-header,.site-header') ? 'header' : e.closest('#colophon,footer') ? 'footer' : 'main';
						let anchorOk = null;
						if (raw && raw.startsWith('#') && raw.length > 1) anchorOk = !!document.getElementById(decodeURIComponent(raw.slice(1)));
						if (abs && abs.split('#')[0] === location.href.split('#')[0] && abs.includes('#') && raw && !raw.startsWith('#')) { const id = abs.split('#')[1]; anchorOk = id ? !!document.getElementById(decodeURIComponent(id)) : null; }
						const btnType = tag === 'button' ? (e.type || '') : '';
						const hasHandler = tag !== 'a' ? !!(e.getAttribute('aria-controls') || e.getAttribute('aria-expanded') !== null || e.dataset && Object.keys(e.dataset).length || e.form || e.onclick) : null;
						return { tag, text, raw, abs, zone, where: where(e), visible: vis(e), anchorOk, btnType, hasHandler, target: e.getAttribute('target') || '' };
					});
				}
				return { php, brokenImgs, missingAlt, overflow, wide, links, title: document.title, h1: [...document.querySelectorAll('h1')].map(h => h.textContent.trim().slice(0, 60)) };
			}, w === 1440));
			// Broken CSS background images: check the URLs inline styles point at.
			r.bgUrls = await p.evaluate(() => [...new Set([...document.querySelectorAll('[style*="background"]')].map(e => (e.getAttribute('style').match(/url\(["']?([^"')]+)/) || [])[1]).filter(Boolean))]);
			out[key].widths[w] = r;
			await p.close();
			process.stderr.write(`${key}@${w} `);
		}
	}
	// Resolve every internal URL once.
	const internal = new Set(), external = new Set();
	for (const k of keys) for (const l of out[k].widths[1440].links) if (l.abs && /^https?:/.test(l.abs)) (l.abs.startsWith(BASE) ? internal : external).add(l.abs.split('#')[0]);
	for (const k of keys) for (const w in out[k].widths) for (const u of out[k].widths[w].bgUrls) internal.add(new URL(u, BASE).href);
	const status = {};
	for (const u of internal) { try { const res = await fetch(u, { redirect: 'manual' }); status[u] = res.status + (res.headers.get('location') ? ' -> ' + res.headers.get('location') : ''); } catch (e) { status[u] = 'ERR ' + e.message; } }
	for (const u of external) { try { const res = await fetch(u, { method: 'GET', redirect: 'follow', signal: AbortSignal.timeout(15000), headers: { 'user-agent': 'Mozilla/5.0 (link check)' } }); status[u] = String(res.status); } catch (e) { status[u] = 'ERR ' + (e.cause && e.cause.code || e.name); } }
	await b.close();
	fs.writeFileSync(path.join(__dirname, 'site-crawl.json'), JSON.stringify({ when: new Date().toISOString(), status, pages: out }, null, 1));

	// Digest.
	const lines = [];
	for (const k of keys) {
		const pg = out[k];
		for (const w in pg.widths) {
			const r = pg.widths[w];
			const bad = [];
			if (r.status !== 200) bad.push('HTTP ' + r.status);
			if (r.php.length) bad.push('PHP: ' + r.php.join(' | '));
			if (r.pageErrors.length) bad.push('JS: ' + r.pageErrors.join(' | '));
			if (r.console.length) bad.push('console: ' + [...new Set(r.console)].join(' | '));
			if (r.failed.length) bad.push('requests: ' + [...new Set(r.failed)].join(' | '));
			if (r.brokenImgs.length) bad.push('broken img: ' + r.brokenImgs.join(' | '));
			if (r.overflow > 0) bad.push(`overflow +${r.overflow}px: ${r.wide.join(', ')}`);
			if (bad.length) lines.push(`${k}@${w}: ` + bad.join('\n    '));
		}
		for (const u of pg.widths[1440].bgUrls) { const s = status[new URL(u, BASE).href]; if (s && !s.startsWith('200')) lines.push(`${k}: background ${u} -> ${s}`); }
		const L = pg.widths[1440].links.filter(l => l.visible || l.zone === 'header');
		for (const l of L) {
			if (l.tag === 'a') {
				if (l.raw === null || l.raw === '' || l.raw === '#') lines.push(`${k}: DEAD LINK "${l.text}" (${l.zone}: ${l.where}) href=${JSON.stringify(l.raw)}`);
				else if (l.anchorOk === false) lines.push(`${k}: MISSING ANCHOR "${l.text}" -> ${l.raw} (${l.where})`);
				else if (l.abs && status[l.abs.split('#')[0]] && !/^(200|301 -> |302 -> )/.test(status[l.abs.split('#')[0]])) lines.push(`${k}: BAD LINK "${l.text}" -> ${l.abs} = ${status[l.abs.split('#')[0]]} (${l.where})`);
			} else if (l.tag === 'button' && l.btnType !== 'submit' && !l.hasHandler && l.visible) lines.push(`${k}: BUTTON WITHOUT ACTION? "${l.text}" (${l.where})`);
		}
	}
	console.log(lines.join('\n'));
	console.log(`\n${keys.length} pages x ${WIDTHS.length} widths, ${internal.size} internal and ${external.size} external URLs checked.`);
})();

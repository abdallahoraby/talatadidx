// node qa-review/link-audit.js
//
// Link audit of every published page (from the WP REST API) at 1440:
//   - every <a> (visible or hidden, so the mega menu and mobile menu are included), every <form action>,
//     every [data-href]/[data-url]/[data-calendly] value, and <iframe src>
//   - zone: header (top bar, nav, mega menu), mobile-menu, footer, main (+ nearest section heading)
//   - flags: "#", empty/missing href, javascript:, lorem/example/placeholder, in-page anchor without a target,
//     internal URL that doesn't answer 200 (with redirects), external URL that fails or answers >= 400
// Writes qa-review/link-audit.json (raw) for the report.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path'), http = require('http'), https = require('https');
const CHROME = ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe'].find(fs.existsSync);
const BASE = 'http://localhost:8080';

function getJSON(u) { return new Promise((res, rej) => http.get(u, r => { let d = ''; r.on('data', c => d += c); r.on('end', () => { try { res(JSON.parse(d)); } catch (e) { rej(e); } }); }).on('error', rej)); }
function status(u, hops = 0) {
	return new Promise(res => {
		let mod; try { mod = new URL(u).protocol === 'https:' ? https : http; } catch (e) { return res({ code: 'bad-url' }); }
		const q = mod.request(u, { method: 'GET', timeout: 15000, headers: { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131 Safari/537.36', Accept: 'text/html,*/*' } }, r => {
			r.resume();
			if (r.statusCode >= 300 && r.statusCode < 400 && r.headers.location && hops < 6) return status(new URL(r.headers.location, u).href, hops + 1).then(x => res({ ...x, via: (x.via || 0) + 1, final: x.final || new URL(r.headers.location, u).href }));
			res({ code: r.statusCode });
		});
		q.on('timeout', () => { q.destroy(); res({ code: 'timeout' }); });
		q.on('error', e => res({ code: e.code || 'error' }));
		q.end();
	});
}

(async () => {
	const pages = await getJSON(BASE + '/wp-json/wp/v2/pages?per_page=100&status=publish&_fields=id,slug,link,title');
	const posts = await getJSON(BASE + '/wp-json/wp/v2/posts?per_page=100&_fields=id,slug,link,title');
	const list = [...pages, ...posts].map(p => ({ id: p.id, url: p.link, title: p.title.rendered.replace(/&#038;|&amp;/g, '&') }));
	const b = await puppeteer.launch({ executablePath: CHROME, headless: 'new', args: ['--hide-scrollbars', '--autoplay-policy=no-user-gesture-required'] });
	const out = { pages: [], checked: {} };
	for (const pg of list) {
		const p = await b.newPage();
		await p.setViewport({ width: 1440, height: 900 });
		let code = 0;
		try { const r = await p.goto(pg.url, { waitUntil: 'networkidle2', timeout: 120000 }); code = r ? r.status() : 0; } catch (e) { code = 'goto: ' + e.message; }
		await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 50)); } });
		await new Promise(r => setTimeout(r, 800));
		const links = await p.evaluate(() => {
			const vis = e => { const s = getComputedStyle(e); const rc = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && rc.width > 0 && rc.height > 0; };
			const zoneOf = e => {
				if (e.closest('.mega-menu,[class*=mega],[data-mega]')) return 'mega-menu';
				if (e.closest('nav[aria-label="Primary mobile"],[class*=mobile-menu],[id*=mobile-menu],[class*=offcanvas],[class*=drawer]')) return 'mobile-menu';
				if (e.closest('#masthead,header.site-header,.site-header,body > header')) return 'header';
				if (e.closest('#colophon,footer')) return 'footer';
				return 'main';
			};
			const where = e => { const sec = e.closest('section,[data-module],[id]'); const h = sec && sec.querySelector('h1,h2,h3'); return (h ? h.textContent.trim().replace(/\s+/g, ' ').slice(0, 50) : (sec && sec.id) || ''); };
			const txt = e => ((e.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 70) || e.getAttribute('aria-label') || e.title || (e.querySelector('img') && ('[img] ' + (e.querySelector('img').alt || e.querySelector('img').src.split('/').pop()))) || '').slice(0, 80);
			const res = [];
			document.querySelectorAll('a').forEach(e => {
				const raw = e.getAttribute('href');
				let anchorOk = null;
				const abs = raw !== null ? e.href : null;
				if (abs && abs.includes('#') && abs.split('#')[0] === location.href.split('#')[0]) { const id = abs.split('#')[1]; anchorOk = id ? !!document.getElementById(decodeURIComponent(id)) : null; }
				res.push({ kind: 'a', zone: zoneOf(e), where: where(e), text: txt(e), raw, abs, visible: vis(e), anchorOk, target: e.target || '' });
			});
			document.querySelectorAll('form').forEach(f => res.push({ kind: 'form', zone: zoneOf(f), where: where(f), text: (f.querySelector('[type=submit],button') || {}).textContent ? f.querySelector('[type=submit],button').textContent.trim().slice(0, 50) : '(form)', raw: f.getAttribute('action'), abs: f.getAttribute('action') ? f.action : null, visible: vis(f) }));
			document.querySelectorAll('[data-href],[data-url],[data-calendly],[data-calendly-url],[data-video],[data-src-video]').forEach(e => { for (const k of ['href', 'url', 'calendly', 'calendlyUrl', 'video', 'srcVideo']) if (k in e.dataset) res.push({ kind: 'data-' + k, zone: zoneOf(e), where: where(e), text: txt(e), raw: e.dataset[k], abs: e.dataset[k], visible: vis(e) }); });
			document.querySelectorAll('iframe[src]').forEach(e => res.push({ kind: 'iframe', zone: zoneOf(e), where: where(e), text: e.title || '', raw: e.getAttribute('src'), abs: e.src, visible: vis(e) }));
			document.querySelectorAll('button').forEach(e => { if (/book|schedule|demo|download|subscribe|shop|buy|learn|watch|play/i.test(e.textContent) && !e.form && !e.getAttribute('aria-controls') && !Object.keys(e.dataset).length && !e.onclick) res.push({ kind: 'button-no-action?', zone: zoneOf(e), where: where(e), text: txt(e), raw: null, abs: null, visible: vis(e) }); });
			return res;
		});
		const lorem = await p.evaluate(() => (document.body.innerText.match(/lorem ipsum/gi) || []).length);
		out.pages.push({ ...pg, code, lorem, links });
		await p.close();
		process.stdout.write('.');
	}
	await b.close();
	// Check every unique http(s) target once.
	const urls = new Set();
	out.pages.forEach(pg => pg.links.forEach(l => { if (l.abs && /^https?:/.test(l.abs)) urls.add(l.abs.split('#')[0]); }));
	const arr = [...urls];
	console.log('\nchecking', arr.length, 'urls');
	for (let i = 0; i < arr.length; i += 8) {
		await Promise.all(arr.slice(i, i + 8).map(async u => { out.checked[u] = await status(u); }));
	}
	fs.writeFileSync(path.join(__dirname, 'link-audit.json'), JSON.stringify(out, null, 1));
	console.log('done');
})();

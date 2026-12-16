// node qa-review/verify-2026-12-16.js
//
// Functional check of Aia's 2026-12-16 requests on the local site (Docker :8080, Mailpit :8025):
// forms + success overlays + Mailpit, newsletter pills, header tab highlight (with a menu open),
// mega menu captions/images, testimonials, before/after slider, videos and video links.
// Prints one line per check (PASS/FAIL) and writes qa-review/verify-2026-12-16.json.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path'), http = require('http');
const CHROME = ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe'].find(fs.existsSync);
const B = 'http://localhost:8080';
const TAG = 'qa' + Date.now();
const results = [];
const log = (ok, item, msg) => { results.push({ ok, item, msg }); console.log((ok ? 'PASS ' : 'FAIL ') + item + ': ' + msg); };
const sleep = ms => new Promise(r => setTimeout(r, ms));
const getJSON = u => new Promise((res, rej) => http.get(u, r => { let d = ''; r.on('data', c => d += c); r.on('end', () => { try { res(JSON.parse(d)); } catch (e) { rej(e); } }); }).on('error', rej));
async function mail(q) { await sleep(1500); const j = await getJSON('http://localhost:8025/api/v1/search?query=' + encodeURIComponent(q)); return j.messages || []; }
async function overlay(p) {
	return p.evaluate(() => {
		const el = [...document.querySelectorAll('[role=dialog],[aria-modal=true],.success-overlay,[data-success-overlay]')].find(e => { const s = getComputedStyle(e); const r = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0; });
		return el ? el.innerText.replace(/\s+/g, ' ').trim().slice(0, 160) : '';
	});
}

(async () => {
	const b = await puppeteer.launch({ executablePath: CHROME, headless: 'new', args: ['--autoplay-policy=no-user-gesture-required', '--hide-scrollbars'] });
	const page = async (u, w = 1440) => { const p = await b.newPage(); p.errs = []; p.on('pageerror', e => p.errs.push(e.message)); await p.setViewport({ width: w, height: 900 }); await p.goto(B + u, { waitUntil: 'networkidle2', timeout: 120000 }); return p; };

	// 8. iSmile Schedule a Demo.
	{
		const p = await page('/ismile-clear-aligners/');
		const f = await p.$('form:has(input[name=demo_date])');
		const days = await f.$$('button[aria-label*=","]');
		await days[Math.min(3, days.length - 1)].click();
		const times = await f.$$('button.rounded-full[aria-pressed]');
		await times[1].click();
		const vals = await f.evaluate(f => ({ d: f.demo_date.value, t: f.demo_time.value, z: f.demo_zone.value, pressedTime: [...f.querySelectorAll('button.rounded-full[aria-pressed=true]')].length }));
		log(!!(vals.d && vals.t), '8 iSmile date/time', JSON.stringify(vals));
		await f.$eval('input[name=name]', (e, v) => e.value = v, 'QA Demo ' + TAG);
		await f.$eval('input[name=email]', (e, v) => e.value = v, TAG + '-demo@example.com');
		await Promise.all([p.waitForNavigation({ waitUntil: 'networkidle2' }), f.$eval('button[type=submit]', e => e.click())]);
		await sleep(800);
		const ov = await overlay(p);
		log(/scheduled/i.test(ov), '8 iSmile popup', ov || '(no visible dialog) url=' + p.url());
		const m = await mail(TAG + '-demo@example.com');
		log(m.length > 0, '8 iSmile email', m.length ? `to ${m[0].To.map(t => t.Address)} subj "${m[0].Subject}" "${m[0].Snippet.slice(0, 120)}"` : 'none in Mailpit');
		await p.close();
	}

	// 18. Contact Us + Promotions Claim an offer.
	for (const [u, sel, fill] of [
		['/contact-us/', 'form#contact-1', async f => { await f.$eval('[name=name]', (e, v) => e.value = v, 'QA Contact ' + TAG); await f.$eval('[name=email]', (e, v) => e.value = v, TAG + '-contact@example.com'); await f.$eval('[name=message]', e => e.value = 'QA verification message'); }],
		['/promotions/', 'form:has(select[name=offer])', async f => { await f.$eval('[name=name]', (e, v) => e.value = v, 'QA Offer ' + TAG); await f.$eval('[name=email]', (e, v) => e.value = v, TAG + '-offer@example.com'); await f.$eval('[name=practice]', e => e.value = 'QA practice'); await f.$eval('select[name=offer]', e => e.selectedIndex = 1); await f.$eval('[name=consent]', e => e.checked = true); }],
	]) {
		const p = await page(u);
		const f = await p.$(sel);
		await fill(f);
		await Promise.all([p.waitForNavigation({ waitUntil: 'networkidle2' }), f.$eval('button[type=submit]', e => e.click())]);
		await sleep(800);
		const ov = await overlay(p);
		log(/Thank you! Your message has been sent/i.test(ov), '18 popup ' + u, ov || '(none) url=' + p.url());
		const empty = await p.$eval(sel, f => [...f.querySelectorAll('input[type=text],input[type=email],input[type=tel],textarea')].every(e => !e.value));
		log(empty, '18 form reset ' + u, empty ? 'fields empty' : 'fields still filled');
		const tag = u === '/contact-us/' ? '-contact' : '-offer';
		const m = await mail(TAG + tag + '@example.com');
		log(m.length > 0 && m[0].To.some(t => t.Address === 'aia.mahmoud@flairstech.com'), '18 email ' + u, m.length ? `to ${m[0].To.map(t => t.Address)} "${m[0].Subject}"` : 'none');
		await p.close();
	}

	// 9. Newsletter (footer on Home, Promotions box).
	for (const [u, sel] of [['/', '#footer-newsletter'], ['/promotions/', '#promo-newsletter']]) {
		const p = await page(u);
		const email = `${TAG}-${sel.slice(1)}@example.com`;
		await p.$eval(sel + ' input[type=email]', (e, v) => e.value = v, email);
		const before = p.url();
		await p.$eval(sel + ' button[type=submit]', e => e.click());
		await sleep(3000);
		const txt = await p.$eval(sel, f => f.innerText.replace(/\s+/g, ' ').trim());
		const btn = await p.$eval(sel + ' button[type=submit]', e => ({ t: e.innerText.trim(), bg: getComputedStyle(e).backgroundColor }));
		log(/Thanks for subscribing/i.test(txt) && /Subscribed/i.test(btn.t) && p.url() === before, '9 subscribe ' + sel, `"${txt}" button "${btn.t}" ${btn.bg} reload=${p.url() !== before}`);
		results.push({ item: '9 email', email });
		await p.close();
	}

	// 13. Testimonials.
	{
		const p = await page('/');
		const t = await p.evaluate(() => { const s = [...document.querySelectorAll('section')].find(s => /testimonial/i.test(s.className + s.id + (s.querySelector('h2') || {}).textContent)); if (!s) return null; const names = new Set([...s.querySelectorAll('[data-slide],[data-spotlight-item],article,li')].map(e => e.innerText.trim().split('\n')[0]).filter(Boolean)); const btn = [...s.querySelectorAll('a')].find(a => /testimonial/i.test(a.textContent)); return { slides: s.querySelectorAll('[data-slide],[data-spotlight-item]').length, names: names.size, btn: btn && btn.getAttribute('href') }; });
		log(!!t && t.btn && t.btn.includes('/company/#testimonials'), '13 Home testimonials', JSON.stringify(t));
		await p.close();
		const c = await page('/company/');
		const ct = await c.evaluate(() => {
			const h2s = [...document.querySelectorAll('h2')];
			const why = h2s.find(h => /Why 3DDX/i.test(h.textContent));
			const secOf = e => e && e.closest('section');
			const ws = secOf(why), prev = ws && ws.previousElementSibling, tes = document.getElementById('testimonials');
			const top = e => e.getBoundingClientRect().top + scrollY, bot = e => e.getBoundingClientRect().bottom + scrollY;
			const pad = e => parseFloat(getComputedStyle(e).paddingTop);
			return { why: !!why, testimonials: !!tes, afterWhy: !!(tes && ws && (ws.compareDocumentPosition(tes) & 4)), slides: tes ? tes.querySelectorAll('[data-slide],[data-spotlight-item]').length : 0, arrows: tes ? tes.querySelectorAll('button[aria-label*=rev],button[aria-label*=ext]').length : 0, allBtn: tes ? [...tes.querySelectorAll('a')].some(a => /All Testimonials/i.test(a.textContent)) : null, gapAboveWhy: prev ? Math.round(top(ws) - bot(prev) + pad(ws)) : null, whyPadTop: ws ? pad(ws) : null, gapBeforeTestimonials: tes && ws ? Math.round(top(tes) - bot(ws)) + '+' + pad(tes.closest('section') || tes) : null };
		});
		log(ct.why && ct.testimonials && ct.afterWhy && ct.arrows > 0, '13 Company testimonials', JSON.stringify(ct));
		await c.close();
	}

	// 14 + 15. Header highlight and mega menu.
	{
		for (const u of ['/', '/promotions/', '/company/', '/guided-surgery-solutions/', '/education-hub/', '/faq/', '/contact-us/']) {
			const p = await page(u);
			const count = () => p.evaluate(() => {
				const tabs = [...document.querySelectorAll('#masthead nav [aria-haspopup], #masthead nav > ul > li > a, #masthead nav > ul > li > button, #masthead .mega-trigger, #masthead [data-mega-trigger]')].filter(e => e.getBoundingClientRect().width > 0);
				const uniq = [...new Set(tabs)];
				const sty = uniq.map(e => { const s = getComputedStyle(e); return { t: e.textContent.trim().replace(/\s+/g, ' ').slice(0, 20), k: s.color + '|' + s.backgroundColor + '|' + s.borderBottomColor + '|' + s.fontWeight }; });
				const freq = {}; sty.forEach(s => freq[s.k] = (freq[s.k] || 0) + 1);
				const common = Object.entries(freq).sort((a, b) => b[1] - a[1])[0];
				return { n: uniq.length, lit: sty.filter(s => s.k !== (common && common[0])).map(s => s.t) };
			});
			const c0 = await count();
			const trig = await p.$('#masthead nav [aria-haspopup], #masthead [aria-expanded]');
			let c1 = null;
			if (trig) { await trig.hover(); await sleep(600); c1 = await count(); }
			log(c0.lit.length <= 1 && (!c1 || c1.lit.length <= 1), '14 tabs ' + u, `closed lit=${JSON.stringify(c0.lit)} of ${c0.n}; menu open lit=${JSON.stringify(c1 && c1.lit)}`);
			await p.close();
		}
		const p = await page('/guided-surgery-solutions/');
		const mm = await p.evaluate(() => {
			const panels = [...document.querySelectorAll('#masthead .mega-menu, #masthead [data-mega-panel], #masthead .mega-panel')];
			const cap = [...document.querySelectorAll('#masthead *')].filter(e => e.children.length === 0 && /Jump right in/i.test(e.textContent)).length;
			const imgs = [...document.querySelectorAll('#masthead img')].filter(i => /mega-menu/.test(i.src)).length;
			const labels = [...document.querySelectorAll('#masthead .mega-link')].map(a => a.textContent.trim().replace(/\s+/g, ' '));
			const notTitle = labels.filter(l => l.split(' ').some(w => /^[a-z]/.test(w) && !['and', 'or', 'of', 'to', 'for', 'the', 'a', 'in', 'on', 'iSmile', 'with', 'vs'].includes(w)));
			const sel = [...document.querySelectorAll('#masthead .mega-link')].filter(a => a.getAttribute('aria-current') === 'page' || /current|selected|active/.test(a.className)).map(a => a.textContent.trim() + ' ' + getComputedStyle(a).color);
			return { panels: panels.length, captions: cap, images: imgs, labels: labels.length, notTitleCase: notTitle.slice(0, 8), selected: sel };
		});
		log(mm.captions > 0 && mm.images > 0 && !mm.notTitleCase.length, '15 mega menu', JSON.stringify(mm));
		await p.close();
	}

	// 19 + 20. Home slider and videos.
	{
		const p = await page('/');
		await sleep(2500);
		const v = await p.evaluate(() => [...document.querySelectorAll('video')].map(v => ({ cls: v.className.slice(0, 30), src: (v.currentSrc || '').split('/').pop(), ready: v.readyState, paused: v.paused, t: +v.currentTime.toFixed(1), err: v.error && v.error.code })));
		log(v.length && v.filter(x => x.src).every(x => !x.err), '20 Home videos', JSON.stringify(v));
		const hero = v.find(x => /hero/.test(x.cls));
		log(!!hero && hero.ready >= 2 && !hero.paused && hero.t > 0, '20 Home hero playing', JSON.stringify(hero));
		// About video: scroll it into view, then check it can play.
		const about = await p.evaluate(async () => { const vids = [...document.querySelectorAll('video')].filter(v => !/hero/.test(v.className)); const out = []; for (const x of vids) { x.scrollIntoView({ block: 'center' }); await new Promise(r => setTimeout(r, 1500)); try { await x.play(); } catch (e) {} await new Promise(r => setTimeout(r, 1200)); out.push({ src: (x.currentSrc || '').split('/').pop(), ready: x.readyState, t: +x.currentTime.toFixed(1), err: x.error && x.error.code }); } return out; });
		log(about.length > 0 && about.every(a => a.src && a.ready >= 2 && !a.err), '20 About video', JSON.stringify(about));
		const sl = await p.evaluate(async () => {
			const out = [];
			for (const r of document.querySelectorAll('input[type=range]')) {
				const box = r.closest('[class*=compare],[data-compare],figure,div');
				r.value = 30; r.dispatchEvent(new Event('input', { bubbles: true }));
				await new Promise(x => setTimeout(x, 200));
				const imgs = [...box.querySelectorAll('img')].map(i => { const rc = i.getBoundingClientRect(); const s = getComputedStyle(i); return { fit: s.objectFit, w: Math.round(rc.width), h: Math.round(rc.height), nr: +(i.naturalWidth / i.naturalHeight).toFixed(2), rr: +(rc.width / rc.height).toFixed(2), clip: s.clipPath }; });
				const handle = box.querySelector('[class*=handle],[data-handle]');
				const br = box.getBoundingClientRect();
				out.push({ imgs, handleX: handle ? Math.round((handle.getBoundingClientRect().left + handle.getBoundingClientRect().width / 2 - br.left) / br.width * 100) : null });
			}
			return out;
		});
		const stretched = sl.flatMap(s => s.imgs).filter(i => i.fit !== 'cover' && Math.abs(i.nr - i.rr) > 0.05);
		log(sl.length > 0 && !stretched.length, '19 before/after', JSON.stringify(sl).slice(0, 600));
		log(!p.errs.length, '22 Home JS errors', p.errs.join(' | ') || 'none');
		await p.close();
	}

	// 17. Video links.
	for (const [u, min] of [['/workflow-hub/', 12], ['/education-hub/', 3], ['/webinars-articles/', 1], ['/implant-supported-restorations/', 1]]) {
		const p = await page(u);
		const links = await p.evaluate(() => [...new Set([...document.querySelectorAll('a[href*="youtu"], [data-video-play], [data-video-url], [data-youtube]')].filter(e => !e.closest('#colophon,footer,#masthead,.utility-bar') && !/channel\//.test(e.getAttribute('href') || '')).map(e => e.getAttribute('href') || e.dataset.videoUrl || e.dataset.youtube || ''))]);
		const yt = links.filter(l => /youtu/.test(l));
		const empty = links.filter(l => !/youtu|\.mp4/.test(l));
		// Click the first one: a lightbox with a YouTube iframe, or a new tab.
		let opened = '';
		const first = await p.$('[data-video-play], a[href*="youtube.com/watch"], a[href*="youtu.be"], a[href*="youtube.com/shorts"]');
		if (first) {
			const newTab = new Promise(r => b.once('targetcreated', t => r(t.url())));
			await first.evaluate(e => e.scrollIntoView({ block: 'center' }));
			await first.click();
			opened = await Promise.race([newTab, sleep(2500).then(() => '')]);
			if (!opened) opened = await p.evaluate(() => { const f = [...document.querySelectorAll('iframe')].find(f => /youtube/.test(f.src) && f.getBoundingClientRect().width > 0); return f ? 'lightbox ' + f.src.slice(0, 80) : ''; });
		}
		log(yt.length >= min && !empty.length && !!opened, '17 videos ' + u, `${yt.length} YouTube links (need ${min}); placeholders ${JSON.stringify(empty)}; first click -> ${opened || 'nothing'}`);
		await p.close();
	}

	fs.writeFileSync(path.join(__dirname, 'verify-2026-12-16.json'), JSON.stringify({ tag: TAG, results }, null, 1));
	await b.close();
})().catch(e => { console.error(e); process.exit(1); });

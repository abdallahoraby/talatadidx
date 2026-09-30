// Builds one shareable HTML file of a page of the local site, as part of a
// folder of all the new pages (copied from all-on-x-review/build-share.js).
// Usage: node build-share.js <out.html> <page URL> [pages.json]
//
// For the folder: links to the other new pages point at their HTML files
// (pages.json maps each page path to its file), and self-hosted videos over
// 4 MB are saved beside the page in media/ instead of being embedded.
//
// On top of the MagnetiX version: only the CSS rules the page can use are
// kept (a rule stays if it matches the page, or if the classes/attributes it
// needs are toggled by the page's own scripts), only the fonts the page uses
// are embedded, the YouTube video opens on YouTube (embeds are refused from
// file://), and the home link points to the live site.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs');
const os = require('os');
const path = require('path');

const PAGE = process.argv[3] || 'http://localhost:8080/all-on-x/';
const out = process.argv[2] || 'all-on-x.html';
const LIVE = 'https://3ddiagnostix.com/';
const PAGES = process.argv[4] ? JSON.parse(fs.readFileSync(process.argv[4], 'utf8')) : {};
// HOSTED=1: the folder will be served from a web address, where YouTube plays in the page,
// so the video hub and video showcase keep their in-page players (no file:// fallbacks).
const HOSTED = !!process.env.HOSTED;

(async () => {
	const browser = await puppeteer.launch({
		executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
		headless: true,
		userDataDir: path.join(os.tmpdir(), 'chrome-build-' + Date.now()),
	});
	const page = await browser.newPage();
	// Server markup only: the theme JS is inlined later and runs in the shared file.
	await page.setRequestInterception(true);
	let loading = true;
	page.on('request', (r) => (loading && /build\/index\.js|wp-emoji/.test(r.url()) ? r.abort() : r.continue()));
	await page.setViewport({ width: 1440, height: 900 });
	await page.goto(PAGE, { waitUntil: 'networkidle0', timeout: 120000 });
	loading = false;

	const report = await page.evaluate(async (LIVE, PAGES, HOSTED) => {
		const log = { images: [], skipped: [], media: [] };
		const isLocal = (u) => /^https?:\/\/localhost(:\d+)?\//.test(u);
		const abs = (u) => new URL(u, location.href).href;
		const blobToDataUrl = (blob) => new Promise((r) => { const fr = new FileReader(); fr.onload = () => r(fr.result); fr.readAsDataURL(blob); });
		const fetchData = async (u) => blobToDataUrl(await (await fetch(u)).blob());

		// 1. Drop WordPress plumbing: emoji, REST/oEmbed/RSD links, speculation rules.
		document.querySelectorAll('link[rel="alternate"], link[rel="https://api.w.org/"], link[rel="EditURI"], link[rel="shortlink"], link[rel="canonical"], link[rel="profile"], script[type="speculationrules"], script#wp-emoji-settings, script[type="module"], #wpadminbar, link#admin-bar-css, style#admin-bar-inline-css').forEach((n) => n.remove());
		document.querySelectorAll('script:not([src])').forEach((s) => { if (/emoji|wp\.i18n|_wpemojiSettings/.test(s.textContent)) s.remove(); });

		// Video hub: opened from disk, YouTube refuses embeds (error 153), so the
		// theme script leaves the big stage alone and cards open YouTube in a new
		// tab. Give the stage the first video's thumbnail and make its play
		// button open that video too, instead of an empty grey box.
		const stage = HOSTED ? null : document.querySelector('[data-video-stage]');
		const firstCard = document.querySelector('[data-video-item][href^="http"]');
		if (stage && firstCard) {
			const thumb = document.createElement('img');
			thumb.src = firstCard.getAttribute('data-video-poster') || '';
			thumb.alt = '';
			thumb.className = 'absolute inset-0 h-full w-full object-cover';
			stage.prepend(thumb);
			const play = stage.querySelector('[data-video-play]');
			if (play) {
				play.setAttribute('href', firstCard.getAttribute('href'));
				play.setAttribute('target', '_blank');
				play.setAttribute('rel', 'noopener noreferrer');
				play.removeAttribute('tabindex');
				play.removeAttribute('aria-disabled');
			}
		}

		// Video showcase: from disk YouTube refuses embeds, so the featured video
		// and the "in action" thumbnail just open their YouTube links in a new
		// tab instead of being taken over by the theme script.
		if (!HOSTED) document.querySelectorAll('[data-video-play][href^="http"], [data-video-modal][href^="http"]').forEach((a) => {
			a.removeAttribute('data-video-play');
			a.removeAttribute('data-video-modal');
			a.setAttribute('target', '_blank');
			a.setAttribute('rel', 'noopener noreferrer');
		});

		// 2. Displayed size per image URL (CSS px at 1440), for 2x re-encoding.
		const need = new Map();
		const bump = (u, w, h) => {
			if (!u || !isLocal(u)) return;
			const k = u.split('?')[0];
			const cur = need.get(k) || { w: 0, h: 0 };
			need.set(k, { w: Math.max(cur.w, w), h: Math.max(cur.h, h) });
		};
		document.querySelectorAll('img').forEach((img) => { const r = img.getBoundingClientRect(); bump(abs(img.getAttribute('src') || ''), r.width, r.height); });
		document.querySelectorAll('*').forEach((el) => {
			const bg = getComputedStyle(el).backgroundImage;
			const m = bg && bg.match(/url\("?([^")]+)"?\)/);
			if (m) { const r = el.getBoundingClientRect(); bump(abs(m[1]), r.width, r.height); }
		});
		// Video posters / card thumbnails used by the video hub script.
		document.querySelectorAll('[data-video-poster], video[poster]').forEach((el) => {
			const u = el.getAttribute('data-video-poster') || el.getAttribute('poster');
			if (!u) return; // empty poster (e.g. a video hub item without its own)
			const r = el.getBoundingClientRect();
			bump(abs(u), Math.max(r.width, 1280), Math.max(r.height, 602));
		});

		// 3. Encode each image once: SVG as-is, rasters as WebP at <= 2x displayed size.
		const cache = new Map();
		const encode = async (u) => {
			const k = abs(u).split('?')[0];
			if (cache.has(k)) return cache.get(k);
			let data;
			if (/\.svg$/i.test(k)) {
				data = await fetchData(k);
			} else {
				const img = new Image();
				img.src = k;
				await img.decode();
				const want = need.get(k) || { w: img.naturalWidth / 2, h: img.naturalHeight / 2 };
				const scale = Math.min(1, Math.max((2 * want.w) / img.naturalWidth, (2 * want.h) / img.naturalHeight, 0.05));
				const c = document.createElement('canvas');
				c.width = Math.max(1, Math.round(img.naturalWidth * scale));
				c.height = Math.max(1, Math.round(img.naturalHeight * scale));
				c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
				data = c.toDataURL('image/webp', 0.85);
				log.images.push({ url: k.replace(location.origin, ''), from: img.naturalWidth + 'x' + img.naturalHeight, to: c.width + 'x' + c.height, kb: Math.round((data.length * 3) / 4 / 1024) });
			}
			cache.set(k, data);
			return data;
		};

		for (const img of document.querySelectorAll('img[src]')) {
			const u = abs(img.getAttribute('src'));
			img.removeAttribute('srcset');
			img.removeAttribute('sizes');
			// Keep loading="eager": the theme's hover zoom skips eager (hero) images by that attribute.
			if (img.getAttribute('loading') !== 'eager') img.removeAttribute('loading');
			if (isLocal(u)) img.setAttribute('src', await encode(u));
		}
		for (const el of document.querySelectorAll('[data-video-poster]')) {
			if (!el.getAttribute('data-video-poster')) continue;
			const u = abs(el.getAttribute('data-video-poster'));
			if (isLocal(u)) el.setAttribute('data-video-poster', await encode(u));
		}
		for (const el of document.querySelectorAll('[style*="url("]')) {
			let st = el.getAttribute('style');
			for (const m of [...st.matchAll(/url\(['"]?([^'")]+)['"]?\)/g)]) {
				const u = abs(m[1]);
				if (isLocal(u)) st = st.replace(m[1], await encode(u));
			}
			el.setAttribute('style', st);
		}

		// 4. Self-hosted videos: small ones embedded, big ones (the home hero,
		// 32 MB) saved beside the page in media/ and linked relatively.
		for (const v of document.querySelectorAll('video')) {
			if (v.getAttribute('poster') && isLocal(abs(v.getAttribute('poster')))) v.setAttribute('poster', await encode(v.getAttribute('poster')));
			for (const s of v.querySelectorAll('source[src]')) {
				const u = abs(s.getAttribute('src'));
				if (!isLocal(u)) continue;
				const head = await fetch(u, { method: 'HEAD' });
				if (+head.headers.get('content-length') > 4 * 1024 * 1024) {
					const name = u.split('?')[0].split('/').pop();
					log.media.push({ url: u, name });
					s.setAttribute('src', 'media/' + name);
				} else {
					s.setAttribute('src', await fetchData(u));
				}
			}
		}

		// 5. Theme stylesheet: inline only the rules this page can use, with the
		// fonts it uses embedded. A rule is kept if it matches the page, or if
		// every class/attribute/id it needs is on the page or toggled by the
		// page's scripts (open accordion, scrolled header, reveal states...).
		const jsParts = [];
		for (const s of document.querySelectorAll('script')) {
			if (!s.src) { jsParts.push(s.textContent); continue; }
			if (isLocal(abs(s.src)) && !/wp-emoji|wp-includes/.test(s.src)) jsParts.push(await (await fetch(abs(s.src))).text());
		}
		const jsText = jsParts.join('\n');
		const domClasses = new Set();
		const domAttrs = new Set();
		const domIds = new Set();
		const usedFamilies = new Set();
		document.querySelectorAll('*').forEach((el) => {
			el.classList.forEach((c) => domClasses.add(c));
			for (const a of el.attributes) domAttrs.add(a.name);
			if (el.id) domIds.add(el.id);
			getComputedStyle(el).fontFamily.split(',').forEach((f) => usedFamilies.add(f.trim().replace(/['"]/g, '').toLowerCase()));
		});
		const unesc = (t) => t.replace(/\\(.)/g, '$1');
		const known = (t, set) => set.has(t) || jsText.includes(t);
		const selectorUsable = (sel) => {
			try { if (document.querySelector(sel)) return true; } catch (e) { /* not valid here */ }
			const bare = sel.replace(/::?[\w-]+(\((?:[^()]|\([^()]*\))*\))?/g, '').trim();
			try { if (bare && document.querySelector(bare)) return true; } catch (e) { /* fall through */ }
			// Escaped ".", "[" and "#" belong to a class name (e.g. placeholder:text-[#004257]), not to the selector.
			const classes = [...sel.matchAll(/(?<!\\)\.((?:\\.|[\w-])+)/g)].map((m) => unesc(m[1]));
			const attrs = [...sel.matchAll(/(?<!\\)\[([\w-]+)/g)].map((m) => m[1]);
			const ids = [...sel.matchAll(/(?<!\\)#((?:\\.|[\w-])+)/g)].map((m) => unesc(m[1]));
			if (!classes.length && !attrs.length && !ids.length) return false;
			return classes.every((c) => known(c, domClasses)) && attrs.every((a) => known(a, domAttrs)) && ids.every((i) => known(i, domIds));
		};
		// Split a selector list on its top-level commas only: skip escaped characters
		// (Tailwind arbitrary values such as bg-[linear-gradient(...)] carry escaped
		// commas and brackets) and commas inside :is() / :not() and the like.
		const splitSelectors = (text) => {
			const parts = [];
			let depth = 0;
			let cur = '';
			for (let i = 0; i < text.length; i++) {
				const c = text[i];
				if (c === '\\') { cur += c + (text[i + 1] || ''); i++; continue; }
				if (c === '(') depth++;
				else if (c === ')') depth--;
				if (c === ',' && depth === 0) { parts.push(cur); cur = ''; continue; }
				cur += c;
			}
			parts.push(cur);
			return parts;
		};
		const pruneRules = (rules) => {
			let kept = '';
			for (const r of rules) {
				if (r instanceof CSSStyleRule) {
					const sels = splitSelectors(r.selectorText).map((x) => x.trim()).filter(selectorUsable);
					if (sels.length) kept += sels.join(',') + '{' + r.style.cssText + '}';
				} else if (r instanceof CSSFontFaceRule) {
					const fam = r.style.getPropertyValue('font-family').replace(/['"]/g, '').trim().toLowerCase();
					if (usedFamilies.has(fam)) kept += r.cssText;
				} else if (r instanceof CSSMediaRule || r instanceof CSSSupportsRule) {
					const inner = pruneRules(r.cssRules);
					if (inner) kept += (r instanceof CSSMediaRule ? '@media ' : '@supports ') + r.conditionText + '{' + inner + '}';
				} else {
					kept += r.cssText;
				}
			}
			return kept;
		};
		for (const l of document.querySelectorAll('link[rel="stylesheet"]')) {
			const href = abs(l.getAttribute('href'));
			if (!isLocal(href)) { log.skipped.push(href); continue; }
			let css = await (await fetch(href)).text();
			const before = css.length;
			// Resolve relative url()s first: a constructed sheet has no base URL.
			const sheet = new CSSStyleSheet();
			sheet.replaceSync(css.replace(/url\((['"]?)(?!data:)([^'")]+)\1\)/g, (m, q, u) => 'url("' + new URL(u, href).href + '")'));
			css = pruneRules(sheet.cssRules);
			log.css = (log.css || []).concat({ href: href.replace(location.origin, ''), kbBefore: Math.round(before / 1024), kbAfter: Math.round(css.length / 1024) });
			for (const m of [...css.matchAll(/url\(([^)]+)\)/g)]) {
				const raw = m[1].replace(/['"]/g, '');
				if (raw.startsWith('data:')) continue;
				const u = new URL(raw, href).href;
				if (isLocal(u)) css = css.split(m[0]).join('url(' + (/\.svg$/i.test(u.split('?')[0]) ? await fetchData(u) : /\.woff2?$/i.test(u.split('?')[0]) ? await fetchData(u) : await encode(u)) + ')');
			}
			const st = document.createElement('style');
			st.id = l.id || '';
			st.textContent = css;
			l.replaceWith(st);
		}

		// WordPress's own inline styles: the emoji one goes, the block-library and
		// global-styles ones are pruned like the theme sheet.
		for (const st of document.querySelectorAll('style[id$="-inline-css"]')) {
			if (/emoji/.test(st.id)) { st.remove(); continue; }
			const sheet = new CSSStyleSheet();
			sheet.replaceSync(st.textContent);
			const before = st.textContent.length;
			st.textContent = pruneRules(sheet.cssRules);
			log.css.push({ href: '#' + st.id, kbBefore: Math.round(before / 1024), kbAfter: Math.round(st.textContent.length / 1024) });
			if (!st.textContent) st.remove();
		}

		// Templates' own <style> blocks (e.g. the home page's card arrow) can
		// point at theme files too: embed those.
		for (const st of document.querySelectorAll('style')) {
			let css = st.textContent;
			for (const m of [...css.matchAll(/url\((['"]?)(?!data:)([^'")]+)\1\)/g)]) {
				const u = abs(m[2]);
				if (isLocal(u)) css = css.split(m[0]).join('url("' + (/\.svg$/i.test(u.split('?')[0]) ? await fetchData(u) : await encode(u)) + '")');
			}
			st.textContent = css;
		}

		// 6. Theme script: inline.
		for (const s of document.querySelectorAll('script[src]')) {
			const u = abs(s.getAttribute('src'));
			if (!isLocal(u)) continue;
			if (/wp-emoji|wp-includes/.test(u)) { s.remove(); continue; }
			const js = await (await fetch(u)).text();
			const ns = document.createElement('script');
			if (s.id) ns.id = s.id;
			ns.textContent = js.replace(/<\/script/gi, '<\\/script');
			s.replaceWith(ns);
		}

		// 7. Links: nothing may point at localhost in a shared file.
		document.querySelectorAll('[href]').forEach((a) => {
			const h = a.getAttribute('href');
			if (!h || h.startsWith('#') || !isLocal(abs(h))) return;
			// Pages in the folder link to each other's files; anything else
			// (not built yet) goes nowhere.
			const url = new URL(abs(h));
			const file = PAGES[url.pathname];
			a.setAttribute('href', file ? file + url.hash : url.pathname === '/' ? LIVE : '#');
		});
		document.querySelectorAll('form[action]').forEach((f) => { if (isLocal(abs(f.getAttribute('action')))) f.setAttribute('action', '#'); });

		// Anything local left over?
		const html = document.documentElement.outerHTML;
		log.leftovers = [...new Set((html.match(/https?:\/\/localhost[^"'\s)<]*/g) || []))];
		return log;
	}, LIVE, PAGES, HOSTED);

	for (const m of report.media) {
		const dir = path.join(path.dirname(path.resolve(out)), 'media');
		fs.mkdirSync(dir, { recursive: true });
		const file = path.join(dir, m.name);
		if (!fs.existsSync(file)) fs.writeFileSync(file, Buffer.from(await (await fetch(m.url)).arrayBuffer()));
	}

	// Drop HTML comments (they can hold commented-out localhost markup).
	const html = '<!DOCTYPE html>\n' + (await page.evaluate(() => {
		const w = document.createTreeWalker(document, NodeFilter.SHOW_COMMENT);
		const cs = [];
		while (w.nextNode()) cs.push(w.currentNode);
		cs.forEach((c) => c.remove());
		return document.documentElement.outerHTML;
	}));
	fs.writeFileSync(out, html);
	await browser.close().catch(() => {});
	console.log(JSON.stringify(report, null, 1));
	console.log('bytes', fs.statSync(out).size);
})();

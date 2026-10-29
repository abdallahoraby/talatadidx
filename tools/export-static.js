// node tools/export-static.js OUT_DIR
// Exports the Batch 2 pages from the local site (http://localhost:8080) as
// static HTML that runs on its own: the theme CSS/JS, fonts and every image
// are copied next to the pages and referenced relatively, links between the
// exported pages point at each other, and every other site link becomes '#'.
// The theme JS is kept, so the animations, menus and accordions still work.
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const SITE = 'http://localhost:8080';
const OUT = path.resolve(process.argv[2] || 'exports/batch2-static');
const PAGES = [
	['restorative-solutions', 'Restorative Solutions'],
	['crowns-bridges', 'Crowns & Bridges'],
	['implant-supported-restorations', 'Implant-Supported Restorations'],
	['night-guards-splints', 'Night Guards & Splints'],
	['veneers', 'Veneers'],
	['removable-restorations', 'Removable Restorations'],
];
const slugs = new Set(PAGES.map(([s]) => s));

const assets = new Map(); // absolute URL (no query) -> relative path

function assetPath(url) {
	const clean = url.split(/[?#]/)[0];
	if (assets.has(clean)) return assets.get(clean);
	const u = new URL(clean);
	let rel;
	if (u.pathname.includes('/themes/threeddx/build/')) {
		rel = 'assets/' + u.pathname.split('/themes/threeddx/build/')[1];
	} else {
		const base = path.posix.basename(u.pathname);
		const hash = crypto.createHash('md5').update(clean).digest('hex').slice(0, 6);
		rel = `assets/media/${hash}-${base}`;
	}
	assets.set(clean, rel);
	return rel;
}

function rewriteLink(href) {
	if (!href.startsWith(SITE)) return href;
	const p = new URL(href).pathname.replace(/^\/|\/$/g, '');
	if ('' === p) return 'index.html';
	if (slugs.has(p)) return `${p}.html`;
	if (p.startsWith('wp-content/')) return assetPath(href);
	return '#';
}

async function download(url, rel) {
	const dest = path.join(OUT, rel);
	fs.mkdirSync(path.dirname(dest), { recursive: true });
	const res = await fetch(url);
	if (!res.ok) throw new Error(`${res.status} ${url}`);
	fs.writeFileSync(dest, Buffer.from(await res.arrayBuffer()));
}

function exportHtml(html) {
	// Drop WordPress head extras that point back at the local site.
	html = html.replace(/<link\b(?![^>]*rel=['"]stylesheet['"])[^>]*>\s*/g, '');
	html = html.replace(/<script id="wp-emoji-settings"[\s\S]*?<\/script>\s*<script type="module">[\s\S]*?<\/script>\s*/g, '');
	html = html.replace(/<style id="wp-emoji-styles-inline-css">[\s\S]*?<\/style>\s*/g, '');
	html = html.replace(/<script type="speculationrules">[\s\S]*?<\/script>\s*/g, '');
	html = html.replace(/<script type="application\/ld\+json"[\s\S]*?<\/script>\s*/g, '');
	html = html.replace(/<meta (property|name)="(og|twitter):[^>]*>\s*/g, '');
	// Full-size src only: srcset/sizes would point at resized copies we don't ship.
	html = html.replace(/\s(srcset|sizes)=(["'])[^"']*\2/g, '');
	html = html.replace(/\sloading=(["'])lazy\1/g, ' loading="eager"');
	// Links and asset references.
	html = html.replace(/\b(href|src|poster|action)=(["'])(http:\/\/localhost:8080[^"']*)\2/g, (m, a, q, u) => `${a}=${q}${rewriteLink(u)}${q}`);
	// A url() held in a CSS custom property resolves against the stylesheet that uses it (assets/index.css), so it is written relative to assets/.
	html = html.replace(/(--[\w-]+:\s*)url\((['"]?)(http:\/\/localhost:8080[^'")]+)\2\)/g, (m, prop, q, u) => `${prop}url(${q}${assetPath(u).replace(/^assets\//, '')}${q})`);
	html = html.replace(/url\((['"]?)(http:\/\/localhost:8080[^'")]+)\1\)/g, (m, q, u) => `url(${q}${assetPath(u)}${q})`);
	html = html.replace(/(["'])http:\/\/localhost:8080\/?\1/g, '$1index.html$1');	return html;
}

(async () => {
	fs.mkdirSync(OUT, { recursive: true });
	for (const [slug] of PAGES) {
		const html = await (await fetch(`${SITE}/${slug}/`)).text();
		fs.writeFileSync(path.join(OUT, `${slug}.html`), exportHtml(html));
		console.log('page', slug);
	}
	for (const [url, rel] of assets) await download(url, rel);
	// The theme's own fonts are embedded in the copied CSS as data: URIs, so
	// text sets exactly as on the site wherever the pages are hosted.
	const cssFile = path.join(OUT, 'assets/index.css');
	if (fs.existsSync(cssFile)) {
		const fontDir = path.join(__dirname, '../themes/threeddx/build');
		const css = fs.readFileSync(cssFile, 'utf8').replace(/url\((fonts\/[^)]+\.woff2)\)/g, (m, f) => `url(data:font/woff2;base64,${fs.readFileSync(path.join(fontDir, f)).toString('base64')})`);
		fs.writeFileSync(cssFile, css);
	}
	const leftovers = PAGES.flatMap(([s]) => (fs.readFileSync(path.join(OUT, `${s}.html`), 'utf8').match(/localhost:8080[^"'\s)]*/g) || []).map((m) => `${s}: ${m}`));
	console.log('assets', assets.size, 'leftover local refs', leftovers.length);
	leftovers.slice(0, 20).forEach((l) => console.log('  ', l));
})();

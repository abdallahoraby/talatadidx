// node tools/export-static.js OUT_DIR
// Exports the Home page and the Batch 1, 2, 3 and 4 pages from the local site (http://localhost:8080) as
// static HTML that runs on its own: the theme CSS/JS, fonts and every image
// are copied next to the pages and referenced relatively, links between the
// exported pages point at each other, and every other site link becomes '#'.
// The theme JS is kept, so the animations, menus and accordions still work.
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const SITE = 'http://localhost:8080';
const OUT = path.resolve(process.argv[2] || 'exports/all-batches-static');
// [slug, title, batch]; inline-static.js lists them by batch in index.html.
const PAGES = [
	['home-final', 'Home', 'Home'],
	['all-on-x', 'All-on-X Solutions', 'Batch 1'],
	['magnetix-guided-surgery', 'MagnetiX Guided Surgery', 'Batch 1'],
	['photogrammetry', 'Photogrammetry', 'Batch 1'],
	['temporary-restorations-immediate-transitional', 'Temporary Restorations', 'Batch 1'],
	['final-restorations', 'Final Restorations', 'Batch 1'],
	['chairside-assistance', 'Chairside Assistance', 'Batch 1'],
	['restorative-solutions', 'Restorative Solutions', 'Batch 2'],
	['crowns-bridges', 'Crowns & Bridges', 'Batch 2'],
	['implant-supported-restorations', 'Implant-Supported Restorations', 'Batch 2'],
	['night-guards-splints', 'Night Guards & Splints', 'Batch 2'],
	['veneers', 'Veneers', 'Batch 2'],
	['removable-restorations', 'Removable Restorations', 'Batch 2'],
	['digital-solutions', 'Digital Solutions Hub', 'Batch 3'],
	['guided-surgery-solutions', 'Guided Surgery Solutions', 'Batch 3'],
	['cbct-scan-analysis', 'CBCT Scan Analysis', 'Batch 3'],
	['ismile-clear-aligners', 'iSmile Clear Aligners', 'Batch 3'],
	['mobile-lab-support', 'Mobile Lab Support', 'Batch 3'],
	['3ddx-ai-planning', '3DDX AI Planning', 'Batch 3'],
	['digital-design-services', 'Digital Design Services', 'Batch 3'],
	['equipment-solutions', 'Equipment Hub', 'Batch 4'],
	['scanning-solutions', 'Scanning Solutions', 'Batch 4'],
	['guided-surgery-kits', 'Guided Surgery Kits', 'Batch 4'],
	['aox-kit', 'AOX Kit', 'Batch 4'],
	['3d-printing-solutions', '3D Printing Solutions', 'Batch 4'],
	['education-hub', 'Education Hub', 'Batch 4'],
	['webinars-articles', 'Webinars & Articles', 'Batch 4'],
	['workflow-hub', 'Workflow Hub', 'Batch 4'],
	['all-on-x-guide', 'Article: All-on-X Guide (with steps)', 'Batch 4'],
	['all-on-x-guide-long-form', 'Article: All-on-X Guide (long-form)', 'Batch 4'],
	['company', 'Company', 'Batch 4'],
	['contact-us', 'Contact Us', 'Contact Us & FAQ'],
	['faq', 'FAQ', 'Contact Us & FAQ'],
	['promotions', 'Promotions & Specials', 'Batch 5'],
	['b2b-solutions', 'B2B Solutions', 'Batch 5'],
	['privacy-policy', 'Privacy Policy', 'Legal'],
	['terms-and-conditions', 'Terms and Conditions', 'Legal'],
	['license', 'License', 'Legal'],
	['all-on-x-a-complete-guide-to-full-arch-guided-surgery', 'Article: All-on-X guide', 'Articles'],
];
module.exports = { PAGES };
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
	// Root-relative links (menu items that point at a page section, e.g. /company/#industry-partners).
	if (href.startsWith('/') && !href.startsWith('//')) href = SITE + href;
	if (!href.startsWith(SITE)) return href;
	const u = new URL(href);
	const p = u.pathname.replace(/^\/|\/$/g, '');
	if ('' === p) return 'home-final.html' + u.hash;
	if (slugs.has(p)) return `${p}.html${u.hash}`;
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
	// A scroll frame sequence (Home "About"): data-hf-frames is a folder of fNNN.webp; copy every frame.
	html = html.replace(/data-hf-frames="(http:\/\/localhost:8080[^"]+\/)" data-count="(\d+)"/g, (m, dir, count) => {
		const rel = `assets/frames/${path.posix.basename(dir)}/`;
		for (let i = 0; i < +count; i++) assets.set(`${dir}f${String(i).padStart(3, '0')}.webp`, `${rel}f${String(i).padStart(3, '0')}.webp`);
		return `data-hf-frames="${rel}" data-count="${count}"`;
	});
	// Contact form: a static page has no server behind it, so the form shows a note instead of posting.
	html = html.replace(/<input type="hidden" name="return" value="[^"]*">/g, '');
	html = html.replace(/action="http:\/\/localhost:8080\/wp-admin\/admin-post\.php"/g, `action="#" onsubmit="event.preventDefault();alert('This is a static preview: the form sends messages from the live site.')"`);
	// Links and asset references.
	html = html.replace(/\b(href|src|poster|action)=(["'])(http:\/\/localhost:8080[^"']*)\2/g, (m, a, q, u) => `${a}=${q}${rewriteLink(u)}${q}`);
	html = html.replace(/\bhref=(["'])(\/(?!\/)[^"']*)\1/g, (m, q, u) => `href=${q}${rewriteLink(u)}${q}`);
	// A url() held in a CSS custom property resolves against the stylesheet that uses it (assets/index.css), so it is written relative to assets/.
	html = html.replace(/(--[\w-]+:\s*)url\((['"]?)(http:\/\/localhost:8080[^'")]+)\2\)/g, (m, prop, q, u) => `${prop}url(${q}${assetPath(u).replace(/^assets\//, '')}${q})`);
	html = html.replace(/url\((['"]?)(http:\/\/localhost:8080[^'")]+)\1\)/g, (m, q, u) => `url(${q}${assetPath(u)}${q})`);
	// The same inside an attribute, where esc_attr wrote the quotes as &#039;.
	html = html.replace(/url\(&#039;(http:\/\/localhost:8080[^&)]+)&#039;\)/g, (m, u) => `url(&#039;${assetPath(u)}&#039;)`);
	html = html.replace(/(["'])http:\/\/localhost:8080\/?\1/g, '$1home-final.html$1');
	return html;
}

if (require.main === module) (async () => {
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

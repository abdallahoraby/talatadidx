// node tools/inline-static.js IN_DIR OUT_DIR
// Turns the export from export-static.js into one self-contained HTML file per
// page: the stylesheet and script are inlined and every image becomes a data:
// URI, so each file opens on its own (double-click, email, any host).
const fs = require('fs');
const path = require('path');

const IN = path.resolve(process.argv[2] || 'exports/batch2-static');
const OUT = path.resolve(process.argv[3] || 'exports/batch2-standalone');
const MIME = { '.jpg': 'image/jpeg', '.jpeg': 'image/jpeg', '.png': 'image/png', '.svg': 'image/svg+xml', '.webp': 'image/webp', '.gif': 'image/gif' };

const dataUri = (rel) => {
	const file = path.join(IN, rel);
	return `data:${MIME[path.extname(file).toLowerCase()] || 'application/octet-stream'};base64,${fs.readFileSync(file).toString('base64')}`;
};

fs.mkdirSync(OUT, { recursive: true });
const css = fs.readFileSync(path.join(IN, 'assets/index.css'), 'utf8');
// `</script` inside the bundle would end the inline tag early.
const js = fs.readFileSync(path.join(IN, 'assets/index.js'), 'utf8').replace(/<\/script/gi, '<\\/script');

for (const file of fs.readdirSync(IN).filter((f) => f.endsWith('.html') && f !== 'index.html')) {
	let html = fs.readFileSync(path.join(IN, file), 'utf8');
	html = html.replace(/<link[^>]*href=['"]assets\/index\.css['"][^>]*>/, () => `<style id="threeddx-style">${css}</style>`);
	html = html.replace(/<script id="threeddx-script-js" src="assets\/index\.js"><\/script>/, () => `<script id="threeddx-script-js">${js}</script>`);
	// Images in attributes, inline styles and CSS custom properties (which were written relative to assets/).
	html = html.replace(/(["'(])(?:assets\/)?(media\/[^"')]+)(?=["')])/g, (m, q, rel) => q + dataUri(`assets/${rel}`));
	// The hub link in the header and breadcrumbs points at the page list, which isn't part of the standalone set.
	html = html.replace(/href="index\.html"/g, 'href="restorative-solutions.html"');
	fs.writeFileSync(path.join(OUT, file), html);
	console.log(file, (fs.statSync(path.join(OUT, file)).size / 1048576).toFixed(1) + 'MB', 'leftover asset refs', (html.match(/assets\//g) || []).length);
}

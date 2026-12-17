// node tools/inline-static.js IN_DIR OUT_DIR
// Turns the export from export-static.js into one self-contained HTML file per
// page: the stylesheet and script are inlined and every image becomes a data:
// URI, so each file opens on its own (double-click, email, any host). Also
// writes index.html, a page list grouped by batch that links to every file.
const fs = require('fs');
const path = require('path');
const { PAGES } = require('./export-static.js');

const IN = path.resolve(process.argv[2] || 'exports/all-batches-static');
const OUT = path.resolve(process.argv[3] || 'exports/all-batches-standalone');
const MIME = { '.jpg': 'image/jpeg', '.jpeg': 'image/jpeg', '.png': 'image/png', '.svg': 'image/svg+xml', '.webp': 'image/webp', '.gif': 'image/gif', '.mp4': 'video/mp4', '.webm': 'video/webm', '.pdf': 'application/pdf' };

const dataUri = (rel) => {
	const file = path.join(IN, rel);
	return `data:${MIME[path.extname(file).toLowerCase()] || 'application/octet-stream'};base64,${fs.readFileSync(file).toString('base64')}`;
};

fs.mkdirSync(OUT, { recursive: true });
const css = fs.readFileSync(path.join(IN, 'assets/index.css'), 'utf8');
// `</script` inside the bundle would end the inline tag early.
const js = fs.readFileSync(path.join(IN, 'assets/index.js'), 'utf8').replace(/<\/script/gi, '<\\/script');

for (const [slug] of PAGES) {
	const file = `${slug}.html`;
	let html = fs.readFileSync(path.join(IN, file), 'utf8');
	html = html.replace(/<link[^>]*href=['"]assets\/index\.css['"][^>]*>/, () => `<style id="threeddx-style">${css}</style>`);
	html = html.replace(/<script id="threeddx-script-js" src="assets\/index\.js"><\/script>/, () => `<script id="threeddx-script-js">${js}</script>`);
	// Images in attributes, inline styles and CSS custom properties (which were written relative to assets/).
	html = html.replace(/(["'(]|&#039;)(?:assets\/)?(media\/[^"')&]+)(?=["')&])/g, (m, q, rel) => q + dataUri(`assets/${rel}`));
	// A scroll frame sequence: the frames go inline as window.threeddxFrames[folder], which home-final.js reads.
	const frames = {};
	html = html.replace(/data-hf-frames="(assets\/frames\/[^"]+\/)" data-count="(\d+)"/g, (m, dir, count) => {
		frames[dir] = Array.from({ length: +count }, (_, i) => dataUri(`${dir}f${String(i).padStart(3, '0')}.webp`));
		return m;
	});
	if (Object.keys(frames).length) {
		html = html.replace('<script id="threeddx-script-js">', () => `<script>window.threeddxFrames=${JSON.stringify(frames)};</script><script id="threeddx-script-js">`);
	}
	fs.writeFileSync(path.join(OUT, file), html);
	console.log(file, (fs.statSync(path.join(OUT, file)).size / 1048576).toFixed(1) + 'MB', 'leftover asset refs', (html.match(/assets\//g) || []).length);
}

// Page list for the team: one card per page, grouped by batch.
const groups = [...new Set(PAGES.map((p) => p[2]))];
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
const list = groups.map((g) => `<section><h2>${g}</h2><ul>${PAGES.filter((p) => p[2] === g).map(([s, t]) => `<li><a href="${s}.html">${esc(t)}</a></li>`).join('')}</ul></section>`).join('\n');
fs.writeFileSync(path.join(OUT, 'index.html'), `<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>3DDX pages</title>
<style>
body{margin:0;background:#F9FAFB;color:#032B3C;font:16px/1.4 Inter,system-ui,sans-serif}
main{max-width:960px;margin:0 auto;padding:56px 24px}
h1{font-size:40px;line-height:1.2;margin:0 0 8px}
p{color:#525252;margin:0 0 40px}
h2{font-size:14px;letter-spacing:.08em;text-transform:uppercase;color:#00A1D5;margin:32px 0 12px}
ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
a{display:block;padding:16px 20px;border:1px solid #E6E6E6;border-radius:16px;background:#fff;color:inherit;text-decoration:none;font-weight:500}
a:hover{border-color:#00A1D5;color:#00A1D5}
</style></head>
<body><main><h1>3DDX pages</h1><p>Each page is one self-contained HTML file with the site's design and animations. Videos play from YouTube, so they need an internet connection.</p>
${list}
</main></body></html>
`);
console.log('index.html', PAGES.length, 'pages');

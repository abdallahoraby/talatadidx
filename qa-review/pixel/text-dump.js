// node qa-review/pixel/text-dump.js [keys...]
// Saves every page's full text (all of body's text, hidden panels included, normalised)
// to out/<key>-alltext.txt, for text-hash-compare.js (see figma-text-hash.tpl.js).
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');
const spec = JSON.parse(fs.readFileSync(path.join(__dirname, '..', 'figma-spec.json'), 'utf8'));
const frames = JSON.parse(fs.readFileSync(path.join(__dirname, 'frames.json'), 'utf8'));
const OUT = path.join(__dirname, 'out');
const keys = process.argv.slice(2).length ? process.argv.slice(2) : Object.keys(frames);
const norm = s => s.replace(/[\u00a0\u2028\u2029\s]+/g, ' ').replace(/[\u2018\u2019\u02bc]/g, "'").replace(/[\u201c\u201d]/g, '"').replace(/[\u2013\u2014]/g, '-').replace(/\u2026/g, '...').trim().toLowerCase();
(async () => {
	const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
	const texts = {};
	for (const k of keys) {
		const p = await b.newPage(); await p.setViewport({ width: 1440, height: 1000 });
		await p.goto(spec.base + spec.pages[k], { waitUntil: 'networkidle2', timeout: 120000 });
		const t = await p.evaluate(() => { const parts = []; const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT); for (let n = w.nextNode(); n; n = w.nextNode()) { if (n.nodeType === 1) { if (/^(SCRIPT|STYLE|NOSCRIPT|TEMPLATE)$/.test(n.tagName)) { /* skip subtree */ const nx = n.nextSibling; } if (/^(BR|P|DIV|LI|H\d|SPAN|A|BUTTON)$/.test(n.tagName)) parts.push(' '); const ph = n.getAttribute && (n.getAttribute('placeholder') || (n.tagName === 'INPUT' && n.type !== 'hidden' ? n.value : '') || (n.tagName === 'OPTION' ? '' : '')); if (ph) parts.push(' ' + ph + ' '); continue; } if (n.parentElement && n.parentElement.closest('script,style,noscript,template')) continue; parts.push(n.textContent); } return parts.join(''); });
		// Inline spans inside a word would get a stray space: keep both forms.
		const a = norm(t);
		texts[k] = a + ' || ' + a.replace(/ (?=[a-z0-9'.,:;!?%)])/g, '');
		fs.writeFileSync(path.join(OUT, k + '-alltext.txt'), a);
		await p.close();
	}
	await b.close();
	console.log(`${keys.length} pages written to qa-review/pixel/out/<key>-alltext.txt`);
})();

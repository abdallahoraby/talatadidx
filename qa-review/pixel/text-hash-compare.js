// node qa-review/pixel/text-hash-compare.js
// Compares Figma text-layer hashes (out/figma-hashes-*.json, made by a read-only
// use_figma script, see textcheck notes in the QA report) with every word-aligned
// substring of the live page text (out/<key>-alltext.txt from text-dump.js).
// Prints, per page, the Figma layers (index + hash) whose text is not on the page.
const fs = require('fs'), path = require('path');
const OUT = path.join(__dirname, 'out');
const h = s => { let x = 0x811c9dc5; for (let i = 0; i < s.length; i++) { x ^= s.charCodeAt(i); x = Math.imul(x, 0x01000193) >>> 0; } return x.toString(36); };
const f1 = JSON.parse(fs.readFileSync(path.join(OUT, 'figma-hashes-1.json'), 'utf8'));
const f2 = JSON.parse(fs.readFileSync(path.join(OUT, 'figma-hashes-2.json'), 'utf8'));
const H = f1.H, F = f1.F; delete f1.H; delete f1.F;
const all = { ...f1, ...f2 };
const res = {};
for (const [k, str] of Object.entries(all)) {
	const layers = str.split(' ').flatMap(t => t === 'H' ? H.split(' ') : t === 'F' ? F.split(' ') : [t]);
	const a = fs.readFileSync(path.join(OUT, k + '-alltext.txt'), 'utf8');
	const set = new Set();
	for (const L of [a, a.replace(/ (?=[a-z0-9'.,:;!?%)])/g, ''), a.replace(/ ([.,:;!?%)])/g, '$1')]) {
		const starts = [0]; for (let i = 0; i < L.length; i++) if (L[i] === ' ') starts.push(i + 1);
		for (const s of starts) { let e = L.indexOf(' ', s); while (true) { const end = e === -1 ? L.length : e; if (end - s > 400) break; set.add(h(L.slice(s, end))); if (e === -1) break; e = L.indexOf(' ', e + 1); } }
	}
	const miss = [];
	layers.forEach((l, i) => { const parts = l.split('+'); const bad = parts.filter(p => !set.has(p)); if (bad.length) miss.push(i + ':' + (bad.length === parts.length ? l : l + '(' + bad.length + '/' + parts.length + ')')); });
	res[k] = { layers: layers.length, missing: miss };
	console.log(`${k}: ${layers.length} layers, ${miss.length} not found`);
}
fs.writeFileSync(path.join(OUT, 'text-missing.json'), JSON.stringify(res));

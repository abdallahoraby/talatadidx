// node qa-review/pixel/thin.js <pageKey>: prints a compact RUNS array from
// out/<pageKey>-figma-check.js (no breadcrumb/header runs, text cut to 40
// chars, at most two runs in a row with the same style), to paste into
// figma-text-check.tpl.js.
const fs = require('fs'), path = require('path');
const s = fs.readFileSync(path.join(__dirname, 'out', process.argv[2] + '-figma-check.js'), 'utf8');
const R = JSON.parse(s.match(/const RUNS = (\[.*\]);/)[1]).filter(r => r[8] >= 190);
const out = []; let prev = '', n = 0;
for (const r of R) {
	const k = r.slice(1, 7).join('|');
	if (k === prev) { if (++n >= 2) continue; } else { prev = k; n = 0; }
	out.push(r.map(v => typeof v === 'string' ? v.slice(0, 40).replace(/^rgb\((.*)\)$/, '$1').replace(/ /g, v.startsWith('rgb') ? '' : ' ') : v));
}
console.log(out.length, JSON.stringify(out));

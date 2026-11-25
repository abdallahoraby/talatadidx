// Read-only use_figma script for the full-site text check (QA pass 2026-11-25).
// Paste into use_figma (file 9BZbDsPn0IL0fq2rfGlkft) with IDS set to up to ~19 frames from
// frames.json. It returns, per page, a hash of every visible text layer (normalised,
// lowercased; long layers split into sentence chunks joined with "+"), about 1KB per page.
// The shared header/footer runs come back as "H" and "F". Save the result as
// out/figma-hashes-1.json / -2.json (add "H" and "F" keys to -1), run text-dump.js and
// text-hash-compare.js, then fetch the text of the few missing layers by index.
const IDS = { /* key: 'frame id', ... */ };
const WS = new RegExp('[\\u00a0\\u2028\\u2029\\s]+', 'g'), Q1 = new RegExp('[\\u2018\\u2019\\u02bc]', 'g'), Q2 = new RegExp('[\\u201c\\u201d]', 'g'), D = new RegExp('[\\u2013\\u2014]', 'g'), E = new RegExp('\\u2026', 'g');
const norm = s => s.replace(WS, ' ').replace(Q1, "'").replace(Q2, '"').replace(D, '-').replace(E, '...').trim().toLowerCase();
const h = s => { let x = 0x811c9dc5; for (let i = 0; i < s.length; i++) { x ^= s.charCodeAt(i); x = Math.imul(x, 0x01000193) >>> 0; } return x.toString(36); };
const chunks = s => { if (s.length <= 380) return [s]; const out = []; let cur = ''; for (const w of s.split(' ')) { cur += (cur ? ' ' : '') + w; if (/[.!?:;]$/.test(w) || cur.length > 300) { out.push(cur); cur = ''; } } if (cur) out.push(cur); return out.filter(c => c.length > 1); };
const H = '1vscxzr h0cmak e88i7r 1e4ovpa 1vhfh4n 1b9xwos fw5dds 16un2vv eir9it 7of1iw', F = '13cyocd 1vbjeai 1unpi6u 1cq7abn 1b9xwos 1mhgqdq 1obpnhx 1n11k6i vb2rqq eir9it qua1gx 1g5kk7v fqjymi 49ulen fs0l35 2ac4ec 1oijnrv e88i7r 1f7cimy';
const page = await figma.getNodeByIdAsync('7:94'); await figma.setCurrentPageAsync(page);
const res = {};
for (const [k, id] of Object.entries(IDS)) {
	const f = await figma.getNodeByIdAsync(id);
	const shown = n => { for (let x = n; x && x !== f; x = x.parent) if (x.visible === false || x.opacity === 0) return false; return true; };
	const arr = [];
	for (const t of f.findAllWithCriteria({ types: ['TEXT'] })) { if (!shown(t)) continue; const s = norm(t.characters); if (s.length < 2) continue; arr.push(chunks(s).map(h).join('+')); }
	res[k] = arr.join(' ').replace(H, 'H').replace(F, 'F');
}
return res;

const page = await figma.getNodeByIdAsync('7:94'); await figma.setCurrentPageAsync(page);
const W = { light: 300, regular: 400, medium: 500, semibold: 600, 'semi bold': 600, bold: 700, extrabold: 800, 'extra bold': 800 };
const norm = s => s.replace(/[ \u200b\s]+/g, ' ').trim().toLowerCase();
const vis = n => { for (let p = n; p && p.type !== 'PAGE'; p = p.parent) if (p.visible === false || p.opacity === 0) return false; return true; };
const parse = c => { const m = c.match(/[\d.]+/g).map(Number); return [m[0], m[1], m[2], m.length > 3 ? m[3] : 1]; };
const near = (a, b, t) => Math.abs(a - b) <= t;
const result = {};
for (const [FRAME, RUNS] of Object.entries(DATA)) {
	const frame = await figma.getNodeByIdAsync(FRAME); const fb = frame.absoluteBoundingBox; const C = [];
	for (const n of frame.findAllWithCriteria({ types: ['TEXT'] })) {
		if (!vis(n) || !n.absoluteBoundingBox) continue; const bb = n.absoluteBoundingBox;
		const segs = n.getStyledTextSegments(['fontName', 'fontSize', 'lineHeight', 'letterSpacing', 'fills']);
		const st = sg => { const f = (sg.fills || []).find(f => f.type === 'SOLID' && f.visible !== false); const lh = sg.lineHeight.unit === 'PIXELS' ? sg.lineHeight.value : sg.lineHeight.unit === 'PERCENT' ? sg.fontSize * sg.lineHeight.value / 100 : 'auto'; const ls = sg.letterSpacing.unit === 'PIXELS' ? sg.letterSpacing.value : sg.fontSize * sg.letterSpacing.value / 100; return { f: sg.fontName.family, wt: W[sg.fontName.style.toLowerCase().replace(/ ?italic/, '')] || sg.fontName.style, sz: sg.fontSize, lh, ls, c: f ? [Math.round(f.color.r * 255), Math.round(f.color.g * 255), Math.round(f.color.b * 255), +((f.opacity ?? 1) * n.opacity).toFixed(2)] : null }; };
		const base = { x: bb.x - fb.x, y: bb.y - fb.y, w: bb.width, al: n.textAlignHorizontal };
		C.push({ ...base, t: norm(n.characters), s: st(segs[0]) });
		if (segs.length > 1) for (const sg of segs) { const t = norm(sg.characters); if (t.length > 1) C.push({ ...base, t, s: st(sg), seg: true }); }
	}
	const out = [], un = []; let pd = null;
	for (const [t, f, wt, sz, lh, ls, c, x, y] of RUNS) {
		const tn = norm(t); let pool = C.filter(k => k.t === tn); let partial = false;
		if (!pool.length) { partial = true; pool = C.filter(k => tn.length > 6 && k.t.startsWith(tn)); }
		if (!pool.length) { un.push(t); continue; }
		pool.sort((a, b) => (b.seg ? 1 : 0) - (a.seg ? 1 : 0) || (Math.abs(a.y - y) + Math.abs(a.x - x)) - (Math.abs(b.y - y) + Math.abs(b.x - x)));
		const k = pool[0], s = k.s, is = [];
		if (s.f !== f) is.push(`font ${f}->${s.f}`); if (s.wt !== wt) is.push(`wt ${wt}->${s.wt}`); if (!near(s.sz, sz, 0.5)) is.push(`size ${sz}->${s.sz}`);
		if (s.lh !== 'auto' && !near(s.lh, lh, 0.6)) is.push(`lh ${lh}->${+s.lh.toFixed(1)}`); if (!near(s.ls, ls, 0.1)) is.push(`ls ${ls}->${+s.ls.toFixed(2)}`);
		if (s.c) { const L = parse(c); if (!near(L[0], s.c[0], 4) || !near(L[1], s.c[1], 4) || !near(L[2], s.c[2], 4) || !near(L[3], s.c[3], 0.03)) is.push(`color ${L.join(',')}->${s.c.join(',')}`); }
		if (!k.seg && !partial) { if (!near(x, k.x, 2) && k.al === 'LEFT') is.push(`x ${x}->${Math.round(k.x)}`); const dy = y - k.y; if (pd !== null && Math.abs(dy - pd) > 3) is.push(`dy ${Math.round(dy - pd)} @${y}`); pd = dy; }
		if (is.length) out.push(`${t} | ${is.join('; ')}`);
	}
	result[frame.name] = { runs: RUNS.length, unmatched: un, out };
}
return result;

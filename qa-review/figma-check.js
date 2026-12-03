// node figma-check.js [pageKeys] -> compares live pages with the Figma values in figma-spec.json
//
// Two parts, both at the spec's width (1440):
//   1. Spec checks: each selector's computed styles and box size against the
//      Figma value (px tolerance 0.5 unless the check sets "tol").
//   2. Real fonts: for every visible text element, the font Chrome actually
//      rendered (CDP CSS.getPlatformFontsForNode) against the first declared
//      family. Catches a font that is declared but never loaded (Poppins fell
//      back to Inter for weeks without anyone noticing).
// Writes figma-check-results.json and figma-check-report.md next to this file.
// Exit code 1 when anything fails, so it can gate a commit or CI step.
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), path = require('path');

const spec = JSON.parse(fs.readFileSync(path.join(__dirname, 'figma-spec.json'), 'utf8'));
const only = process.argv[2] ? process.argv[2].split(',') : null;
const pageKeys = Object.keys(spec.pages).filter(k => !only || only.includes(k));
const CHROME = ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe'].find(fs.existsSync);
const NO_MOTION = '*,*::before,*::after{transition:none!important;animation:none!important}';

function appliesTo(check, key) {
	if (check.pages === '*') return true;
	const list = typeof check.pages === 'string' && check.pages.startsWith('@') ? spec.groups[check.pages.slice(1)] : check.pages;
	return (list || []).includes(key);
}

// Compares one measured value with the Figma one. Numbers within tolerance, the rest as strings.
function compare(prop, actual, expected, tol) {
	if (actual === undefined || actual === null) return 'missing';
	if (typeof expected === 'number') {
		const n = prop === 'letterSpacing' && actual === 'normal' ? 0 : parseFloat(actual);
		return Number.isFinite(n) && Math.abs(n - expected) <= tol ? null : String(actual);
	}
	if (prop === 'fontFamily') return actual === expected ? null : actual;
	return String(actual).replace(/\s+/g, ' ') === expected ? null : String(actual);
}

async function checkPage(browser, key) {
	const p = await browser.newPage();
	await p.setViewport({ width: spec.width, height: 1000 });
	await p.goto(spec.base + spec.pages[key], { waitUntil: 'networkidle2', timeout: 120000 });
	// FC_INJECT="css" adds CSS to every page, to prove a check catches a regression.
	await p.addStyleTag({ content: NO_MOTION + (process.env.FC_INJECT || '') });
	// Scroll through so lazy content and reveal states settle, then back to the top (the header's resting state).
	await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 80)); } window.scrollTo(0, 0); await document.fonts.ready; await new Promise(r => setTimeout(r, 500)); });

	const checks = spec.checks.filter(c => appliesTo(c, key));
	const measured = await p.evaluate(checks => {
		const vis = e => { const s = getComputedStyle(e), r = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0; };
		const box = ['width', 'height', 'left'];
		return checks.map(c => {
			let els = [...document.querySelectorAll(c.selector)].filter(vis);
			if (!c.all) els = els.slice(0, 1);
			return els.map(e => {
				const s = getComputedStyle(e), r = e.getBoundingClientRect(), v = {};
				for (const prop of Object.keys(c.expect)) {
					if (prop === 'tol') continue;
					if (box.includes(prop)) v[prop] = prop === 'left' ? r.left : r[prop];
					else if (prop === 'fontFamily') v[prop] = s.fontFamily.split(',')[0].trim().replace(/^["']|["']$/g, '');
					else v[prop] = s[prop];
				}
				return { text: (e.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 40), v };
			});
		});
	}, checks);

	const results = checks.map((c, i) => {
		const tol = c.expect.tol ?? 0.5;
		const els = measured[i];
		if (!els.length) return { name: c.name, figma: c.figma, status: c.optional || c.pages === '*' ? 'n/a' : 'fail', issues: ['selector matched nothing: ' + c.selector] };
		const issues = [];
		for (const el of els) {
			for (const [prop, exp] of Object.entries(c.expect)) {
				if (prop === 'tol') continue;
				const bad = compare(prop, el.v[prop], exp, tol);
				if (bad !== null) issues.push(`${prop}: ${bad} → ${exp}${el.text ? ` ("${el.text}")` : ''}`);
			}
		}
		return { name: c.name, figma: c.figma, status: issues.length ? 'fail' : 'pass', checked: els.length, issues: [...new Set(issues)] };
	});

	// Real rendered fonts, through the DevTools protocol.
	const cdp = await p.target().createCDPSession();
	await cdp.send('DOM.enable'); await cdp.send('CSS.enable');
	const { root } = await cdp.send('DOM.getDocument', { depth: -1 });
	const marker = 'data-fc-' + Date.now();
	const declared = await p.evaluate(marker => {
		const out = [];
		const vis = e => { const s = getComputedStyle(e), r = e.getBoundingClientRect(); return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0; };
		let n = 0;
		for (const e of document.querySelectorAll('body *')) {
			if (!vis(e) || e.closest('svg,script,style,noscript')) continue;
			const own = [...e.childNodes].some(t => t.nodeType === 3 && t.textContent.trim());
			if (!own) continue;
			e.setAttribute(marker, String(n));
			const tag = e.tagName.toLowerCase() + (typeof e.className === 'string' && e.className ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '');
			out.push({ i: n++, family: getComputedStyle(e).fontFamily.split(',')[0].trim().replace(/^["']|["']$/g, ''), tag, text: e.textContent.trim().replace(/\s+/g, ' ').slice(0, 30) });
		}
		return out;
	}, marker);
	const { nodeIds } = await cdp.send('DOM.querySelectorAll', { nodeId: root.nodeId, selector: `[${marker}]` });
	const fallbacks = {};
	for (const nodeId of nodeIds) {
		const { attributes } = await cdp.send('DOM.getAttributes', { nodeId });
		const idx = +attributes[attributes.indexOf(marker) + 1];
		const d = declared[idx];
		if (!d || /^(sans-serif|serif|monospace|system-ui|-apple-system)$/i.test(d.family)) continue;
		let fonts;
		try { ({ fonts } = await cdp.send('CSS.getPlatformFontsForNode', { nodeId })); } catch (e) { continue; }
		if (!fonts || !fonts.length) continue;
		const main = fonts.slice().sort((a, b) => b.glyphCount - a.glyphCount)[0].familyName;
		// Platform names can carry a face name ("Poppins Medium"; the fontsource Space Grotesk 700 file is named "Light" but draws bold), so match the family prefix.
		if (!main.toLowerCase().replace(/\s+/g, '').startsWith(d.family.toLowerCase().replace(/\s+/g, ''))) {
			const k = `${d.family} → rendered as ${main}`;
			(fallbacks[k] = fallbacks[k] || []).push(`${d.tag} "${d.text}"`);
		}
	}
	await p.close();
	return { key, results, fallbacks };
}

(async () => {
	const browser = await puppeteer.launch({ executablePath: CHROME, headless: 'new' });
	const all = [];
	for (const key of pageKeys) {
		try { all.push(await checkPage(browser, key)); process.stdout.write('.'); } catch (e) { all.push({ key, error: e.message }); process.stdout.write('x'); }
	}
	await browser.close();

	fs.writeFileSync(path.join(__dirname, 'figma-check-results.json'), JSON.stringify(all, null, 1));
	const date = new Date().toISOString().slice(0, 10);
	let failCount = 0, passCount = 0;
	const lines = [`# Figma style check, ${date}`, '', `Live pages at ${spec.width}px against figma-spec.json. Rerun: \`node qa-review/figma-check.js [pageKeys]\`.`, ''];
	for (const pg of all) {
		lines.push(`## ${pg.key}`, '');
		if (pg.error) { lines.push(`- ERROR: ${pg.error}`, ''); failCount++; continue; }
		const fails = pg.results.filter(r => r.status === 'fail');
		passCount += pg.results.filter(r => r.status === 'pass').length;
		failCount += fails.length + Object.keys(pg.fallbacks).length;
		if (!fails.length && !Object.keys(pg.fallbacks).length) lines.push(`All ${pg.results.filter(r => r.status === 'pass').length} checks pass; every font renders as declared.`);
		for (const r of fails) lines.push(`- **${r.name}**${r.figma ? ` (Figma ${r.figma})` : ''}: ${r.issues.slice(0, 6).join('; ')}${r.issues.length > 6 ? `; +${r.issues.length - 6} more` : ''}`);
		for (const [k, els] of Object.entries(pg.fallbacks)) lines.push(`- **Font fallback: ${k}** on ${els.length} element(s), e.g. ${els.slice(0, 3).join(', ')}`);
		lines.push('');
	}
	lines.splice(4, 0, `**${passCount} passed, ${failCount} failed.**`, '');
	fs.writeFileSync(path.join(__dirname, 'figma-check-report.md'), lines.join('\n'));
	console.log(`\n${passCount} passed, ${failCount} failed -> qa-review/figma-check-report.md`);
	process.exit(failCount ? 1 : 0);
})();

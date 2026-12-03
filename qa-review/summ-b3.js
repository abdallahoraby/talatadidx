// node summ-b3.js -> compact digest of results-b3.json
const r = require('./results-b3.json');
const keys = Object.keys(r);
for (const k of keys) {
  const x = r[k]; if (x.error) { console.log(k, 'ERROR', x.error); continue; }
  const flat = { h: x.h, sw: x.sw, overflow: x.overflow, brokenImg: x.brokenImg, noAlt: x.noAlt, emptyAlt: x.emptyAlt, h1: x.h1, headingSkips: x.headingSkips, emptyHeadings: x.emptyHeadings, noName: x.noName, unlabeled: x.unlabeled, dupIds: x.dupIds, badAria: x.badAria, smallTaps: x.smallTaps, tinyText: x.tinyText, lowContrast: x.lowContrast, console: x.console, net: x.net, perf: x.perf, weight: x.weight, loadMs: x.loadMs, lazyAboveFold: x.lazyAboveFold, oversize: x.oversize, imgNoDims: x.imgNoDims };
  for (const f in flat) if (Array.isArray(flat[f]) && !flat[f].length) delete flat[f];
  console.log('=== ' + k + '\n' + JSON.stringify(flat));
}
for (const k of keys.filter(k => k.endsWith('@1440'))) {
  const x = r[k];
  console.log('--- ' + k + '\nSEO ' + JSON.stringify(x.seo) + '\nlandmarks ' + JSON.stringify(x.landmarks) + '\nthird ' + x.third + '\nbiggest ' + x.biggest.join(' | ') + '\nuncompressed ' + x.uncompressed.join(' | ') + '\ndead ' + x.deadLinks.join(' | ') + '\nplaceholder ' + x.placeholderText.join(' | ') + '\nvideos ' + x.videos.join(' | ') + '\noutline\n  ' + x.outline.join('\n  ') + '\nlinks\n  ' + x.mainLinks.join('\n  '));
}

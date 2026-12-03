// node links-b3.js -> status of every URL found by audit-b3.js, plus sitemap/robots and title/description lengths
const r = require('./results-b3.json');
(async () => {
  const urls = [...new Set(Object.values(r).flatMap(x => x.hrefs || []))].map(u => u.split('#')[0]);
  const seen = new Set();
  for (const u of urls) {
    if (seen.has(u)) continue; seen.add(u);
    try { const res = await fetch(u, { redirect: 'manual', signal: AbortSignal.timeout(20000) }); if (res.status !== 200) console.log(res.status, u, res.headers.get('location') || ''); } catch (e) { console.log('ERR', u, e.message); }
  }
  console.log('checked', seen.size);
  for (const u of ['http://localhost:8080/robots.txt', 'http://localhost:8080/sitemap_index.xml', 'http://localhost:8080/page-sitemap.xml', 'http://localhost:8080/favicon.ico']) {
    const res = await fetch(u); const t = await res.text(); console.log(res.status, u, u.includes('page-sitemap') ? ['guided-surgery-solutions', 'cbct-scan-analysis', 'ismile-clear-aligners', 'mobile-lab-support', '3ddx-ai-planning', 'digital-design-services'].map(s => s + ':' + t.includes(s)).join(' ') : t.slice(0, 200).replace(/\s+/g, ' '));
  }
  for (const k of Object.keys(r).filter(k => k.endsWith('@1440'))) console.log(k, 'title', r[k].seo.title.length, 'desc', r[k].seo.desc.length, 'ogImage', r[k].seo.ogImage);
})();

// On each hosted page, clicks every YouTube video link and checks that a YouTube player opens in the page.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const B = process.argv[2] || 'http://localhost:8093/';
const files = ['home.html', 'magnetix-guided-surgery.html', 'photogrammetry.html', 'temporary-restorations.html', 'final-restorations.html', 'chairside-assistance.html', 'all-on-x.html'];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new', userDataDir: path.join(os.tmpdir(), 'yt-' + Date.now()) });
  for (const f of files) {
    const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
    await p.goto(B + f, { waitUntil: 'networkidle2', timeout: 120000 });
    const n = await p.evaluate(() => [...document.querySelectorAll('a[href*="youtu"]')].filter(a => [...a.attributes].some(x => x.name.startsWith('data-video'))).length);
    const results = [];
    for (let i = 0; i < n; i++) {
      const info = await p.evaluate(async i => {
        const a = [...document.querySelectorAll('a[href*="youtu"]')].filter(a => [...a.attributes].some(x => x.name.startsWith('data-video')))[i];
        document.documentElement.style.scrollBehavior = 'auto'; a.scrollIntoView({ block: 'center', behavior: 'instant' }); await new Promise(r => setTimeout(r, 600));
        const r = a.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2, href: a.getAttribute('href').slice(0, 45), attrs: [...a.attributes].filter(x => x.name.startsWith('data-video')).map(x => x.name).join(',') };
      }, i);
      const before = p.browser().pages ? (await b.pages()).length : 0;
      await p.mouse.click(info.x, info.y); await new Promise(r => setTimeout(r, 2500));
      const after = (await b.pages()).length;
      const frames = await p.evaluate(() => [...document.querySelectorAll('iframe')].filter(f => /youtube/.test(f.src) && f.offsetWidth > 0).map(f => f.src.slice(0, 60) + ' ' + f.offsetWidth + 'x' + f.offsetHeight));
      results.push({ link: info.href, via: info.attrs, playerInPage: frames.length > 0, frame: frames[0] || null, newTabOpened: after > before });
      await p.keyboard.press('Escape'); await new Promise(r => setTimeout(r, 400));
      for (const extra of (await b.pages()).slice(before)) if (extra !== p) await extra.close();
    }
    if (n) { await p.screenshot({ path: 'yt-' + f.replace('.html', '') + '.png' }); }
    console.log(f, n ? JSON.stringify(results, null, 0) : 'no YouTube videos');
    await p.close();
  }
  await b.close();
})();

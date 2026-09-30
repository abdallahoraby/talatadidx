// Clicks through the Solutions mega menu on every v3 page and reports where each link goes.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path'), fs = require('fs');
const DIR = 'C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v3/';
const files = ['home.html', 'magnetix-guided-surgery.html', 'photogrammetry.html', 'temporary-restorations.html', 'final-restorations.html', 'chairside-assistance.html', 'all-on-x.html'];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'nv-' + Date.now()) });
  for (const f of files) {
    const p = await b.newPage(); await p.setViewport({ width: 1440, height: 900 });
    const errs = []; p.on('pageerror', e => errs.push(e.message.slice(0, 100)));
    await p.goto('file:///' + DIR + f, { waitUntil: 'load' }); await new Promise(r => setTimeout(r, 1500));
    const res = await p.evaluate(() => {
      const panel = document.querySelector('[data-mega-panel]');
      const tabs = [...document.querySelectorAll('#site-navigation .mega-tab')].map(t => t.textContent.trim() + (t.tagName === 'A' ? '→' + t.getAttribute('href') : ''));
      const cats = [...panel.querySelectorAll('.mega-category')].map(c => c.querySelector('span').textContent.trim() + (c.tagName === 'A' ? '→' + c.getAttribute('href') : ''));
      const links = [...panel.querySelectorAll('.mega-link, .mega-links__title')].filter(a => a.tagName === 'A').map(a => a.textContent.trim() + '→' + a.getAttribute('href'));
      const logo = document.querySelector('.site-branding a').getAttribute('href');
      const mobile = [...document.querySelectorAll('#mobile-menu a')].map(a => a.textContent.trim() + '→' + a.getAttribute('href')).filter(x => !x.endsWith('→#'));
      return { tabs, cats, links, logo, mobile };
    });
    // Real clicks: open Solutions, hover All on X, click Photogrammetry.
    const pt = async (sel, text) => p.evaluate((sel, text) => { const e = [...document.querySelectorAll(sel)].find(x => x.textContent.trim() === text); const r = e.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2, r.width > 0 && getComputedStyle(e).visibility !== 'hidden']; }, sel, text);
    const s = await pt('[data-mega-trigger]', 'Solutions'); await p.mouse.move(s[0], s[1]); await new Promise(r => setTimeout(r, 400));
    const open = await p.evaluate(() => !document.querySelector('[data-mega-panel]').classList.contains('hidden'));
    const c = await pt('.mega-category', 'All on X solutions'); await p.mouse.move(s[0], s[1] + 60); await p.mouse.move(c[0], c[1]); await new Promise(r => setTimeout(r, 400));
    const l = await pt('.mega-link', 'Photogrammetry');
    let landed = null;
    try { await Promise.all([p.waitForNavigation({ timeout: 5000 }), p.mouse.click(l[0], l[1])]); landed = p.url().split('/').pop(); } catch (e) { landed = 'NO NAVIGATION (' + p.url().split('/').pop() + ')'; }
    const missing = [...new Set([...res.cats, ...res.links, ...res.mobile, 'logo→' + res.logo].map(x => x.split('→')[1]).filter(h => h && h.endsWith('.html')))].filter(h => !fs.existsSync(DIR + h));
    console.log(`\n== ${f}  panelOpens=${open} realClick→ ${landed}  missingTargets=${JSON.stringify(missing)} errors=${JSON.stringify(errs)}`);
    console.log('  logo→' + res.logo + ' | tabs: ' + res.tabs.join(', '));
    console.log('  categories: ' + res.cats.join(' | '));
    console.log('  panel links: ' + res.links.join(' | '));
    console.log('  mobile: ' + res.mobile.join(' | '));
    await p.close();
  }
  await b.close();
})();

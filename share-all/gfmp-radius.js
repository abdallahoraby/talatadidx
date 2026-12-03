// Wraps the "Guided Full Mouth Photogrammetry" photo in a 32px rounded frame that clips its hover zoom.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), os = require('os'), path = require('path');
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'gr-' + Date.now()) });
  for (const d of ['3ddx-html-pages-v3', '3ddx-html-pages-v3-hosted']) {
    const file = 'C:/Users/aia.mahmoud/Desktop/3DDX/' + d + '/photogrammetry.html';
    const p = await b.newPage(); await p.setJavaScriptEnabled(false);
    await p.goto('file:///' + file, { waitUntil: 'domcontentloaded', timeout: 120000 });
    const r = await p.evaluate(() => {
      const h = [...document.querySelectorAll('h2')].find(e => /Guided Full Mouth Photogrammetry/i.test(e.textContent));
      const img = h && [...h.closest('section').querySelectorAll('img')].find(i => i.classList.contains('rounded-[32px]'));
      if (!img) return 'image not found';
      if (img.parentElement.classList.contains('gfmp-photo-frame')) return 'already wrapped';
      const frame = document.createElement('div');
      frame.className = 'gfmp-photo-frame';
      // The frame carries the image's 32px corners and clips the hover zoom to them (isolation keeps Safari clipping the transformed image).
      frame.setAttribute('style', 'border-radius:32px;overflow:hidden;isolation:isolate');
      img.replaceWith(frame); frame.append(img);
      return 'wrapped';
    });
    const html = '<!DOCTYPE html>\n' + await p.evaluate(() => document.documentElement.outerHTML);
    fs.writeFileSync(file, html);
    console.log(d, r);
    await p.close();
  }
  await b.close();
})();

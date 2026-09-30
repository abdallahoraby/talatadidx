// Applies the requested HTML-only changes to the pages in 3ddx-html-pages-v3 (a copy of v2).
// The DOM is edited with JavaScript switched off, so the saved markup is the file's own, not a rendered state.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), os = require('os'), path = require('path');
const DIR = process.env.V3DIR || 'C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v3';
const featuredPng = 'data:image/png;base64,' + fs.readFileSync(path.join(__dirname, 'featured-new.png')).toString('base64');
const heroWebm = 'data:video/webm;base64,' + fs.readFileSync(path.join(__dirname, 'hero.webm')).toString('base64');
const files = fs.readdirSync(DIR).filter(f => f.endsWith('.html'));
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'v3-' + Date.now()) });
  // 3. New featured product image, as WebP at 2x its displayed width (223px).
  const enc = await b.newPage();
  const featured = await enc.evaluate(async (src) => { const i = new Image(); i.src = src; await i.decode(); const w = 446, h = Math.round(i.naturalHeight * w / i.naturalWidth); const c = document.createElement('canvas'); c.width = w; c.height = h; c.getContext('2d').drawImage(i, 0, 0, w, h); return c.toDataURL('image/webp', 0.85); }, featuredPng);
  await enc.close();
  for (const f of files) {
    const file = path.join(DIR, f);
    const p = await b.newPage();
    await p.setJavaScriptEnabled(false);
    await p.setRequestInterception(true);
    p.on('request', r => (r.url().startsWith('file:') || r.url().startsWith('data:')) ? r.continue() : r.abort());
    await p.goto('file:///' + file.split(String.fromCharCode(92)).join('/'), { waitUntil: 'domcontentloaded', timeout: 120000 });
    const log = await p.evaluate((f, featured, heroWebm) => {
      const log = [];
      // 1. All-on-X: card 01 no longer wears its hover state by default.
      document.querySelectorAll('.agency-card--active').forEach(e => { e.classList.remove('agency-card--active'); log.push('1 card 01 default state removed'); });
      // 7. Final Restorations: "Why Clinicians Choose 3DDX", first card no longer highlighted by default (the gradient stays on hover).
      if (f === 'final-restorations.html') document.querySelectorAll('.sg-card--active').forEach(e => { e.classList.remove('sg-card--active'); log.push('7 first card highlight removed'); });
      // 2. Header below 1100px (burger menu): no My account button or light/dark icon; My account moves into the burger menu.
      const head = document.querySelector('#masthead');
      const right = head && head.querySelector(':scope > div.flex.shrink-0');
      if (right) {
        const acct = [...right.querySelectorAll('a')].find(a => a.textContent.trim() === 'My account');
        const sun = right.querySelector('span[aria-hidden="true"].rounded-full');
        if (acct) acct.classList.add('hdr-account');
        if (sun) sun.classList.add('hdr-theme');
        const list = document.querySelector('#mobile-menu nav > ul');
        if (acct && list && !list.querySelector('.mobile-account')) {
          const li = document.createElement('li'); li.className = 'mobile-account pb-4 pt-4';
          const a = document.createElement('a'); a.href = acct.getAttribute('href') || '#';
          if (acct.getAttribute('target')) { a.target = acct.getAttribute('target'); a.rel = 'noopener noreferrer'; }
          a.className = 'mobile-account__link'; a.textContent = 'My account';
          li.append(a); list.append(li);
        }
        const st = document.createElement('style'); st.id = 'v3-header-responsive';
        st.textContent = '#masthead .hdr-theme{display:none!important}@media (max-width:1099px){#masthead .hdr-account{display:none!important}}'
          + '.mobile-account__link{display:flex;min-height:52px;align-items:center;justify-content:center;border-radius:8px;background:#f2701d;color:#fff;font-size:18px;font-weight:600;line-height:1.4;transition:background-color .2s}'
          + '.mobile-account__link:hover{background:#e0620f}';
        document.head.append(st);
        log.push('2 header: account ' + !!acct + ', theme icon ' + !!sun + ', burger item added');
      }
      // 3. Mega menu featured product image.
      document.querySelectorAll('.mega-featured__image').forEach(i => { i.src = featured; log.push('3 featured image'); });
      // 4. Menu label.
      document.querySelectorAll('a').forEach(a => { if (a.textContent.trim() === 'Temp. restoration') { a.textContent = 'Temporary Restorations'; log.push('4 renamed'); } });
      if (f === 'home.html') {
        // 5. Hero video: a WebM copy embedded in the page, so it plays even when home.html is opened on its own; the MP4 in media/ stays as a fallback.
        const v = document.querySelector('.hero-video');
        if (v && !v.querySelector('source[type="video/webm"]')) { const s = document.createElement('source'); s.src = heroWebm; s.type = 'video/webm'; v.prepend(s); log.push('5 webm embedded'); }
        // It also keeps playing when the computer asks for reduced motion (it is muted and decorative).
        const sc = document.createElement('script'); sc.id = 'v3-hero-video';
        sc.textContent = "window.addEventListener('load',function(){var v=document.querySelector('.hero-video');if(!v)return;var go=function(){v.hidden=false;v.muted=true;var p=v.play();if(p&&p.catch)p.catch(function(){});};go();var m=window.matchMedia('(prefers-reduced-motion: reduce)');if(m.addEventListener)m.addEventListener('change',function(){setTimeout(go,0);});});";
        document.body.append(sc);
        // 6. Testimonials link label.
        document.querySelectorAll('a.text-link').forEach(a => { for (const n of a.childNodes) if (n.nodeType === 3 && /Read clinician testimonials/.test(n.textContent)) { n.textContent = n.textContent.replace('Read clinician testimonials', 'Read all testimonials'); log.push('6 label'); } });
      }
      return log;
    }, f, featured, heroWebm);
    const html = '<!DOCTYPE html>\n' + await p.evaluate(() => document.documentElement.outerHTML);
    fs.writeFileSync(file, html);
    console.log(f, [...new Set(log)].map(x => x + ' x' + log.filter(y => y === x).length).join('; '));
    await p.close();
  }
  await b.close();
})();

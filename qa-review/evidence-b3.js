// node evidence-b3.js -> element-level evidence shots for the Batch 3 report (viewport set to page height so reveals and lazy images are in place)
const puppeteer = require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');
const os = require('os'), path = require('path');
const OUT = path.join(__dirname, 'screenshots', '2026-11-01');
const jobs = [
  ['/digital-design-services/', 768, 'For Clinicians With', 'article,div[class*=rounded]', 'dd-for-clinicians-768.png'],
  ['/guided-surgery-solutions/', 1024, 'Have 3DDX manufacture, quality-control, and', 'li', 'gs-delivery-tiles-1024.png'],
  ['/3ddx-ai-planning/', 768, 'Approve & Proceed', 'div[class*=rounded]', 'ai-tile-768.png'],
  ['/3ddx-ai-planning/', 1440, 'Dentist Validation & Doctor Approval', 'li', 'ai-step4-1440.png'],
  ['/digital-design-services/', 1440, 'Our Team Creates the Design', 'li', 'dd-step2-1440.png'],
  ['/guided-surgery-solutions/', 390, 'Digital Guide Design', 'section', 'gs-delivery-band-390.png'],
  ['/cbct-scan-analysis/', 390, 'Receive Your Report', 'li', 'cbct-step4-390.png'],
  ['/mobile-lab-support/', 1440, 'Ready to Bring the', 'section', 'lab-cta-1440.png'],
];
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(os.tmpdir(), 'ev-' + Date.now()) });
  for (const [u, W, text, up, file] of jobs) {
    const p = await b.newPage(); await p.setViewport({ width: W, height: 900 });
    await p.goto('http://localhost:8080' + u, { waitUntil: 'networkidle2' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
    await p.evaluate(async () => { document.querySelectorAll('[data-scroll-heading],[data-fade-up],[data-fade-stagger],[data-stagger-list]').forEach(e => e.classList.add('is-visible', 'is-sharp')); document.querySelectorAll('.title-reveal').forEach(e => e.classList.add('title-reveal--in-view')); document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); await Promise.all([...document.images].map(i => i.complete ? 0 : new Promise(r => { i.onload = i.onerror = r; setTimeout(r, 4000); }))); });
    const h = await p.evaluate(() => document.documentElement.scrollHeight); await p.setViewport({ width: W, height: Math.min(h, 16000) }); await new Promise(r => setTimeout(r, 600));
    const box = await p.evaluate((text, up) => { const e = [...document.querySelectorAll('main h1,main h2,main h3,main h4,main p')].find(x => x.textContent.replace(/\s+/g, ' ').includes(text)); let c = e.closest(up) || e; let r = c.getBoundingClientRect(); return { x: Math.max(0, r.left - 16), y: r.top + scrollY - 16, width: Math.min(r.width + 32, innerWidth), height: Math.min(r.height + 32, 1100) }; }, text, up);
    await p.screenshot({ path: path.join(OUT, file), clip: box });
    console.log(file, JSON.stringify(box));
    await p.close();
  }
  await b.close();
})();

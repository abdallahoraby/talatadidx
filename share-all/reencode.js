// Re-encodes the home hero video to WebM (VP9) in Chrome with MediaRecorder, at a lower bitrate.
const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core');
const fs = require('fs'), os = require('os'), path = require('path');
const SRC = 'file:///C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v2/media/3ddx-website-header-2026.mp4';
const OUT = path.join(__dirname, 'hero.webm');
const BPS = +process.argv[2] || 3000000;
(async () => {
  const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new', userDataDir: path.join(os.tmpdir(), 're-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required', '--allow-file-access-from-files'] });
  const p = await b.newPage();
  await p.goto('file:///C:/Users/aia.mahmoud/Desktop/3DDX/3ddx-html-pages-v2/README.txt');
  const b64 = await p.evaluate(async (SRC, BPS) => {
    const v = document.createElement('video'); v.src = SRC; v.muted = true; v.playsInline = true; document.body.append(v);
    await new Promise(r => v.addEventListener('loadeddata', r, { once: true }));
    const stream = v.captureStream(30);
    const mime = MediaRecorder.isTypeSupported('video/webm;codecs=vp9') ? 'video/webm;codecs=vp9' : 'video/webm';
    const rec = new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: BPS });
    const chunks = []; rec.ondataavailable = e => e.data.size && chunks.push(e.data);
    const done = new Promise(r => rec.onstop = r);
    v.currentTime = 0; rec.start(1000); await v.play();
    await new Promise(r => v.addEventListener('ended', r, { once: true }));
    rec.stop(); await done;
    const blob = new Blob(chunks, { type: 'video/webm' });
    const buf = new Uint8Array(await blob.arrayBuffer()); let s = ''; for (let i = 0; i < buf.length; i += 32768) s += String.fromCharCode.apply(null, buf.subarray(i, i + 32768));
    return [mime, btoa(s)];
  }, SRC, BPS);
  fs.writeFileSync(OUT, Buffer.from(b64[1], 'base64'));
  console.log(b64[0], fs.statSync(OUT).size);
  await b.close();
})();

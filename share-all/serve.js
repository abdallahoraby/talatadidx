// Minimal static server for testing the hosted folder: node serve.js <dir> <port>
const http = require('http'), fs = require('fs'), path = require('path');
const [dir, port] = [process.argv[2], +process.argv[3] || 8093];
const types = { '.html': 'text/html; charset=utf-8', '.mp4': 'video/mp4', '.txt': 'text/plain' };
http.createServer((req, res) => {
  let p = decodeURIComponent(req.url.split('?')[0]); if (p.endsWith('/')) p += 'index.html';
  const f = path.join(dir, p); if (!f.startsWith(path.resolve(dir)) || !fs.existsSync(f)) { res.writeHead(404); return res.end(); }
  const st = fs.statSync(f), type = types[path.extname(f)] || 'application/octet-stream', range = req.headers.range;
  if (range) { const [s, e] = range.replace('bytes=', '').split('-'); const start = +s, end = e ? +e : st.size - 1; res.writeHead(206, { 'Content-Type': type, 'Content-Range': `bytes ${start}-${end}/${st.size}`, 'Accept-Ranges': 'bytes', 'Content-Length': end - start + 1 }); return fs.createReadStream(f, { start, end }).pipe(res); }
  res.writeHead(200, { 'Content-Type': type, 'Content-Length': st.size, 'Accept-Ranges': 'bytes' }); fs.createReadStream(f).pipe(res);
}).listen(port, () => console.log('serving', dir, 'on', port));

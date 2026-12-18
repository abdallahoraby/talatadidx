// node hero-sbs.js [keys...] : today's Figma header (rows 0-707) over the live page's first 707px
// at 1440, saved as out/figma-1218/hero-<key>.png (half scale), with the share of differing pixels.
const puppeteer=require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');const fs=require('fs'),path=require('path');
const O=path.join(__dirname,'out');const URLS=JSON.parse(fs.readFileSync(path.join(O,'figma-1218','urls.json')));
const keys=process.argv.slice(2).length?process.argv.slice(2):Object.keys(URLS);const H=+(process.env.H||707),Y=+(process.env.Y||0),LY=+(process.env.LY||Y);
(async()=>{const b=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:'new',args:['--hide-scrollbars']});const p=await b.newPage();await p.emulateMediaFeatures([{name:'prefers-reduced-motion',value:'reduce'}]);await p.setViewport({width:1440,height:900});
for(const k of keys){const fp=path.join(O,'figma-1218',k+'.png');if(!fs.existsSync(fp)||!URLS[k])continue;
 await p.goto(URLS[k],{waitUntil:'networkidle2',timeout:120000});await p.addStyleTag({content:'*,*::before,*::after{transition:none!important;animation:none!important}[data-reveal],[data-reveal-item],[data-motion]{opacity:1!important;transform:none!important;clip-path:none!important}'});
 await p.evaluate(async(ly)=>{document.querySelectorAll('img').forEach(i=>i.loading='eager');for(let y=0;y<ly+1500;y+=500){scrollTo(0,y);await new Promise(r=>setTimeout(r,60));}scrollTo(0,0);},LY);await new Promise(r=>setTimeout(r,1500));
 const live=await p.screenshot({clip:{x:0,y:LY,width:1440,height:H},captureBeyondViewport:true,encoding:'base64'});
 const r=await p.evaluate(async(fb,lb,Y,H)=>{const load=s=>new Promise(ok=>{const i=new Image();i.onload=()=>ok(i);i.src=s;});const f=await load(fb),l=await load(lb);const c=document.createElement('canvas');c.width=1440;c.height=H*2+60;const x=c.getContext('2d');x.fillStyle='#f0f';x.fillRect(0,0,1440,c.height);
  x.drawImage(f,0,Y,1440,H,0,24,1440,H);x.drawImage(l,0,0,1440,H,0,H+54,1440,H);const a=x.getImageData(0,24,1440,H).data,bb=x.getImageData(0,H+54,1440,H).data;let n=0,t=0;for(let i=0;i<a.length;i+=8){const px=(i/4)%1440,py=Math.floor(i/4/1440);if(px<820||py<107)continue;t++;if(Math.abs(a[i]-bb[i])>40||Math.abs(a[i+1]-bb[i+1])>40||Math.abs(a[i+2]-bb[i+2])>40)n++;}
  x.fillStyle='#000';x.font='bold 18px sans-serif';x.fillText('FIGMA TODAY y'+Y,8,18);x.fillText('LIVE',8,H+48);const s=document.createElement('canvas');s.width=720;s.height=Math.round(c.height/2);s.getContext('2d').drawImage(c,0,0,720,s.height);return {pct:Math.round(n/t*1000)/10,url:s.toDataURL('image/png')};},'data:image/png;base64,'+fs.readFileSync(fp).toString('base64'),'data:image/png;base64,'+live,Y,H);
 fs.writeFileSync(path.join(O,'figma-1218',(process.env.P||'hero')+'-'+k+'.png'),Buffer.from(r.url.split(',')[1],'base64'));console.log(k,r.pct+'%');}
await b.close();})();

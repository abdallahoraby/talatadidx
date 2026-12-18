// node qa-review/pixel/fig-diff.js : compares out/figma-1218/<k>.png (now) with yesterday's
// render (out/figma-1216b or out/figma-1216) and prints, per frame, the changed row ranges
// (top-aligned and bottom-aligned, so a height change shows where it happens). Writes
// out/figma-1218/diff-<k>.png (old | new | red diff) for frames that changed.
const puppeteer=require('C:/Users/aia.mahmoud/Desktop/3DDX/talatadidx/themes/threeddx/node_modules/puppeteer-core');const fs=require('fs'),path=require('path');
const O=path.join(__dirname,'out');const NEW=path.join(O,'figma-1218');
(async()=>{const b=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:'new'});const p=await b.newPage();await p.goto('about:blank');const res={};
for(const f of fs.readdirSync(NEW).filter(f=>f.endsWith('.png')&&!f.startsWith('diff-'))){const k=f.replace('.png','');let old=[path.join(O,'figma-1216b',f),path.join(O,'figma-1216',f)].find(fs.existsSync);if(k==='home-new'||k==='home-clone')old=path.join(O,'figma-1216b','home-final.png');if(!old){res[k]='no baseline';continue;}
 const r=await p.evaluate(async(a,bb)=>{const load=s=>new Promise((ok,no)=>{const i=new Image();i.onload=()=>ok(i);i.onerror=no;i.src=s;});const A=await load(a),B=await load(bb);
  const W=1440;const sc=w=>W/w;const ha=Math.round(A.height*sc(A.width)),hb=Math.round(B.height*sc(B.width));
  const grab=(I,h)=>{const c=document.createElement('canvas');c.width=W;c.height=h;const x=c.getContext('2d');x.drawImage(I,0,0,W,h);return x.getImageData(0,0,W,h).data;};const da=grab(A,ha),db=grab(B,hb);
  const rows=(off)=>{const h=Math.min(ha,hb),bad=[];for(let y=0;y<h;y++){const ya=off?ha-h+y:y,yb=off?hb-h+y:y;let n=0;for(let xx=0;xx<W;xx+=2){const i=(ya*W+xx)*4,j=(yb*W+xx)*4;if(Math.abs(da[i]-db[j])>40||Math.abs(da[i+1]-db[j+1])>40||Math.abs(da[i+2]-db[j+2])>40)n++;}bad.push(n>3);}return bad;};
  const rng=(bad,base)=>{const out=[];let s=-1;for(let y=0;y<=bad.length;y++){if(bad[y]&&s<0)s=y;if(!bad[y]&&s>=0){if(out.length&&s-out[out.length-1][1]<60)out[out.length-1][1]=y;else out.push([s,y]);s=-1;}}return out.map(([s,e])=>(s+base)+'-'+(e+base));};
  const top=rows(false),bot=rows(true);return {ha,hb,top:rng(top,0).slice(0,12),bot:rng(bot,Math.max(0,hb-Math.min(ha,hb))).slice(0,12),topN:top.filter(Boolean).length,botN:bot.filter(Boolean).length};
 },'data:image/png;base64,'+fs.readFileSync(old).toString('base64'),'data:image/png;base64,'+fs.readFileSync(path.join(NEW,f)).toString('base64'));
 res[k]=r;console.log(k,'old h',r.ha,'new h',r.hb,'| changed rows top-aligned',r.topN,r.top.join(' '),'| bottom-aligned',r.botN,r.bot.join(' '));}
fs.writeFileSync(path.join(NEW,'diff.json'),JSON.stringify(res,null,1));await b.close();})();

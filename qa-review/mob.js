const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core'); const os=require('os'),path=require('path');
const pages=['/all-on-x/','/magnetix-guided-surgery/','/temporary-restorations-immediate-transitional/','/chairside-assistance/','/final-restorations/','/photogrammetry/','/home-v2-concept/'];
(async()=>{const b=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,userDataDir:path.join(os.tmpdir(),'mb-'+Date.now())});
for(const u of pages){const p=await b.newPage();await p.setViewport({width:390,height:844,isMobile:true,hasTouch:true});await p.goto('http://localhost:8080'+u,{waitUntil:'networkidle2'});
const r=await p.evaluate(()=>{const out=[];document.querySelectorAll('body *').forEach(e=>{const r=e.getBoundingClientRect();if(r.width>0&&r.right>392&&getComputedStyle(e).position!=='fixed'){let a=e.parentElement,clipped=false;while(a&&a!==document.body){const o=getComputedStyle(a).overflowX;if(o!=='visible'){clipped=true;break}a=a.parentElement}if(!clipped)out.push(e.tagName+'.'+String(e.className).split(' ').slice(0,3).join('.')+' r='+Math.round(r.right)+' '+(e.closest('header')?'[header]':''))}});return {sw:document.documentElement.scrollWidth,n:out.length,top:out.slice(0,6)}});
console.log(u,JSON.stringify(r));await p.close();}
await b.close();})();

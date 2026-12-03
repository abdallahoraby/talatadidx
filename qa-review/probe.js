const puppeteer = require('../themes/threeddx/node_modules/puppeteer-core'); const os=require('os'),path=require('path');
(async()=>{const b=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,userDataDir:path.join(os.tmpdir(),'pr-'+Date.now())});
const p=await b.newPage();await p.setViewport({width:1440,height:900});await p.goto('http://localhost:8080'+process.argv[2],{waitUntil:'networkidle2'});
console.log(await p.evaluate(new Function('return ('+process.argv[3]+')')()));await b.close();})();

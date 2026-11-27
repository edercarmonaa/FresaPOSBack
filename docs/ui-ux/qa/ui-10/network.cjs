const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8104',result={scope:'Cold local loading with every external URL blocked; this is not a complete offline POS workflow.',cases:[],errors:[]};
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 try{for(const id of ['home','ui-04-login','ui-04-account','ui-07a-products-list','ui-07b-list','ui-07c-open','ui-07d-summary','ui-08a-open']){
  const context=await browser.newContext({viewport:{width:1366,height:768}}),requests=[],blocked=[];
  await context.route('**/*',r=>{const url=r.request().url();requests.push(url);if(!url.startsWith(origin+'/')||r.request().method()!=='GET'){blocked.push(url);return r.abort();}return r.continue()});
  const page=await context.newPage();page.on('pageerror',e=>result.errors.push(e.message));page.on('console',m=>{if(m.type()==='error')result.errors.push(m.text())});
  await page.goto(origin+'/after-'+id+'.html',{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);
  const state=await page.evaluate(()=>({title:!!document.querySelector('main h1'),font:document.fonts.check('14px Inter'),compiler:!!document.querySelector('script[src*="tailwindcss/browser"]'),localCSS:[...document.styleSheets].some(x=>x.href?.endsWith('/css/ui/tailwind.css')),fontSize:getComputedStyle(document.documentElement).fontSize}));
  result.cases.push({id,requests,blocked,...state});await context.close();
 }}finally{await browser.close()}
 fs.writeFileSync('docs/ui-ux/evidencias/ui-10/network.json',JSON.stringify(result,null,2));console.log(JSON.stringify({cases:result.cases.length,externalRequests:result.cases.reduce((n,x)=>n+x.blocked.length,0),errors:result.errors}));
})().catch(e=>{console.error(e);process.exitCode=1});

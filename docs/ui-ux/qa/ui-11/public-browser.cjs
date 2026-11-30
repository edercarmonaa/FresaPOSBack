const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8080',out='docs/ui-ux/evidencias/ui-11',result={scope:'Public and unauthenticated HTTP/browser checks on the existing local app; GET only, no credentials, business forms or real financial operations.',checks:[],errors:[],engines:[]};
(async()=>{
 for(const [engine,executablePath] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
  const browser=await chromium.launch({executablePath,headless:true});result.engines.push({engine,version:browser.version()});
  try{
   const context=await browser.newContext({viewport:{width:1366,height:768},colorScheme:'dark'});
   await context.route('**/*',r=>{if(r.request().method()!=='GET'||!r.request().url().startsWith(origin+'/')){result.errors.push({engine,blocked:r.request().url()});return r.abort();}return r.continue()});
   const page=await context.newPage();page.on('pageerror',e=>result.errors.push({engine,message:e.message}));page.on('console',m=>{if(m.type()==='error')result.errors.push({engine,message:m.text()})});
   for(const route of ['/','/login']){
    const response=await page.goto(origin+route,{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);
    for(const theme of ['light','dark','auto']){
     await page.selectOption('[data-ui-theme-select]',theme);await page.waitForTimeout(220);
     const state=await page.evaluate(()=>({theme:document.documentElement.dataset.uiTheme,main:document.querySelectorAll('main').length,compiler:[...document.scripts].some(x=>x.src.includes('tailwindcss/browser')),localCSS:[...document.styleSheets].some(x=>x.href?.endsWith('/css/ui/tailwind.css')),font:document.fonts.check('14px Inter'),overflow:document.documentElement.scrollWidth>innerWidth+1}));
     result.checks.push({engine,route,theme,status:response.status(),...state,pass:response.ok()&&state.theme===(theme==='auto'?'dark':theme)&&state.main===1&&!state.compiler&&state.localCSS&&state.font&&!state.overflow});
     await page.screenshot({path:path.join(out,`${engine}-public-${route==='/'?'home':'login'}-${theme}-1366.png`),fullPage:true});
    }
   }
   for(const route of ['/account','/admin','/auth/password','/admin/catalog/categories','/admin/catalog/products','/admin/sales/reasons','/cash','/pos','/reports']){
    const response=await context.request.get(origin+route,{maxRedirects:0}),location=response.headers().location||'';
    result.checks.push({engine,route,guest:true,status:response.status(),redirectsToLogin:location.endsWith('/login'),pass:[302,303].includes(response.status())&&location.endsWith('/login')});
   }
   for(const route of ['/api/v1/users','/api/v1/catalog/products','/api/v1/sales']){
    const response=await context.request.get(origin+route,{headers:{Accept:'application/json'},maxRedirects:0});
    result.checks.push({engine,route,guest:true,status:response.status(),pass:[401,403,404].includes(response.status())});
   }
   await context.close();
  }finally{await browser.close()}
 }
 fs.writeFileSync(out+'/public-browser.json',JSON.stringify(result,null,2));console.log(JSON.stringify({checks:result.checks.length,failures:result.checks.filter(x=>!x.pass),errors:result.errors}));
})().catch(e=>{console.error(e);process.exitCode=1});

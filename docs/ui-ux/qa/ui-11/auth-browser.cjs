const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8106',out='docs/ui-ux/evidencias/ui-11',result={scope:'Isolated SQL Server test database. Fixture administrator; real Livewire login and web session, read-only account/admin/password views, logout. No PIN, password, role, sales or cash mutations through the browser.',checks:[],errors:[],engines:[]};
(async()=>{
 for(const [engine,executablePath] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
  const browser=await chromium.launch({executablePath,headless:true});result.engines.push({engine,version:browser.version()});
  try{const context=await browser.newContext({viewport:{width:1366,height:768}});
   await context.route('**/*',route=>{const request=route.request(),url=request.url();if(!url.startsWith(origin+'/'))return route.abort();if(request.method()==='GET')return route.continue();const pathname=new URL(url).pathname;if(request.method()==='POST'&&(['/login','/logout'].includes(pathname)||/^\/livewire-[a-f0-9]+\/update$/.test(pathname)))return route.continue();result.errors.push({engine,blocked:pathname});return route.abort()});
   const page=await context.newPage();page.on('pageerror',e=>result.errors.push({engine,message:e.message}));page.on('console',m=>{if(m.type()==='error')result.errors.push({engine,message:m.text()})});
   await page.goto(origin+'/login',{waitUntil:'networkidle'});await page.locator('#username').fill('ui11.fixture');await page.locator('#password').fill('Ui11Changed!123');
   await page.locator('form[wire\\:submit="login"] button[type=submit]').click();await page.waitForURL(origin+'/account',{timeout:30000});await page.waitForLoadState('networkidle');
   result.checks.push({engine,action:'real Livewire login',pass:page.url()===origin+'/account'});
   for(const route of ['/account','/admin','/auth/password']){
    const response=await page.goto(origin+route,{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);
    for(const theme of ['light','dark','auto']){
     await page.selectOption('[data-ui-theme-select]',theme);await page.waitForTimeout(220);const state=await page.evaluate(()=>({main:document.querySelectorAll('main').length,overflow:document.documentElement.scrollWidth>innerWidth+1,localCSS:[...document.styleSheets].some(x=>x.href?.endsWith('/css/ui/tailwind.css'))}));
     result.checks.push({engine,route,theme,status:response.status(),pathMatches:page.url()===origin+route,...state,pass:response.ok()&&page.url()===origin+route&&state.main===1&&!state.overflow&&state.localCSS});
     await page.screenshot({path:path.join(out,`${engine}-authenticated-${route.slice(1).replaceAll('/','-')}-${theme}-1366.png`),fullPage:true});
    }
   }
   await page.goto(origin+'/account',{waitUntil:'networkidle'});await page.locator('form[action$="/logout"] button').click();await page.waitForURL(origin+'/login');await page.goto(origin+'/account',{waitUntil:'networkidle'});result.checks.push({engine,action:'logout then protected route',pass:page.url()===origin+'/login'});
   await context.close();
  }finally{await browser.close()}
 }
 fs.writeFileSync(out+'/auth-browser.json',JSON.stringify(result,null,2));console.log(JSON.stringify({checks:result.checks.length,failures:result.checks.filter(x=>!x.pass),errors:result.errors}));
})().catch(e=>{fs.writeFileSync(out+'/auth-browser-error.json',JSON.stringify({message:e.message},null,2));console.error(e);process.exitCode=1});

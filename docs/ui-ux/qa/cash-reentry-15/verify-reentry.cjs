const fs=require('node:fs'),path=require('node:path'),http=require('node:http');
const {chromium}=require(path.resolve('.tools/node_modules/playwright'));
const root=process.cwd(),phase=process.argv[2]||'after',out=path.join(root,'docs/ui-ux/qa/cash-reentry-15/browser',phase);fs.mkdirSync(out,{recursive:true});
const server=http.createServer((req,res)=>{
 if(req.method!=='GET'){res.writeHead(405);return res.end();}
 const url=decodeURIComponent(new URL(req.url,'http://127.0.0.1:8118').pathname);
 let file=url.startsWith('/qa/')?path.join(root,'.tools/cash-summary-details-fixtures',url.slice(4)):path.join(root,'public',url);
 if(/\/livewire-[^/]+\/livewire\.js/.test(url))file=path.join(root,'vendor/livewire/livewire/dist/livewire.js');
 if(!file.startsWith(root+path.sep)||!fs.existsSync(file)||!fs.statSync(file).isFile()){res.writeHead(404);return res.end();}
 res.writeHead(200,{'Content-Type':({'.html':'text/html','.css':'text/css','.js':'text/javascript','.woff2':'font/woff2','.svg':'image/svg+xml'})[path.extname(file)]||'application/octet-stream'});fs.createReadStream(file).pipe(res);
});
const result={scope:'Fixtures Blade sin sesión, SQL ni hidratación Livewire. Reproduce reemplazos DOM de un diálogo abierto y comprueba su estado modal nativo real.',engines:[],checks:[],errors:[]};
const check=(name,passed,details)=>result.checks.push({name,passed:!!passed,...details});
const settled=page=>page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(()=>requestAnimationFrame(resolve)))));
const geometry=page=>page.locator('[data-cash-summary-dialog]').evaluate(d=>{const r=d.getBoundingClientRect(),a=d.querySelector('article'),footer=d.querySelector('.ui-cash-summary-footer').getBoundingClientRect();return{modal:d.matches(':modal'),x:r.x,y:r.y,right:r.right,bottom:r.bottom,viewportWidth:innerWidth,viewportHeight:innerHeight,footerBottom:footer.bottom,articleScrollable:a.scrollHeight>a.clientHeight,position:getComputedStyle(d).position}});
(async()=>{await new Promise(r=>server.listen(8118,'127.0.0.1',r));try{
for(const [engine,exe] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
 const browser=await chromium.launch({executablePath:exe,headless:true});result.engines.push({engine,version:browser.version()});
 try{const context=await browser.newContext();await context.route('**/*',r=>r.request().method()==='GET'&&r.request().url().startsWith('http://127.0.0.1:8118/')?r.continue():r.abort());const page=await context.newPage();page.on('pageerror',e=>result.errors.push({engine,message:e.message}));
 for(const width of engine==='chrome'?[1366,390,320]:[1366,390])for(const theme of ['light','dark']){
  const details={engine,width,theme};await page.setViewportSize({width,height:724});await page.goto('http://127.0.0.1:8118/qa/after-closed.html',{waitUntil:'load'});await page.evaluate(()=>document.fonts.ready);await page.selectOption('[data-ui-theme-select]',theme);
  await settled(page);check('Recovered receipt stays closed on entry without an explicit event',!await page.locator('[data-cash-summary-dialog]').evaluate(d=>d.open),details);
  await page.evaluate(()=>{window.scrollTo(0,600);document.querySelector('.cash-closing').dispatchEvent(new CustomEvent('cash-session-closed',{bubbles:true}));});await settled(page);
  const fields=await page.locator('[data-closing-receipt]').evaluate(e=>Object.fromEntries([...e.querySelectorAll('dt')].map(dt=>[dt.textContent,dt.nextElementSibling.textContent])));
  check('User names and both dates formatted with seconds',fields['Usuario de apertura']==='Ana apertura'&&fields['Usuario de cierre']==='Eder cierre'&&fields.Apertura==='2026-11-27 12:00:00'&&fields.Cierre==='2026-11-27 18:00:00',{...details,fields});
  let g=await geometry(page);check('Confirmed closing opens a modal inside viewport',g.modal&&g.y>=0&&g.bottom<=g.viewportHeight+1,{...details,geometry:g});
  await page.evaluate(()=>{const d=document.querySelector('[data-cash-summary-dialog]');d.replaceWith(d.cloneNode(true));});await settled(page);
  g=await geometry(page);check('Replaced open dialog is restored to native modal',g.modal,{...details,geometry:g});check('Replacement keeps header footer and dialog inside viewport',g.x>=0&&g.y>=0&&g.right<=g.viewportWidth+1&&g.bottom<=g.viewportHeight+1&&g.footerBottom<=g.viewportHeight+1,{...details,geometry:g});
  await page.screenshot({path:path.join(out,`${engine}-${theme}-${width}.png`),fullPage:false});
  await page.evaluate(()=>document.querySelector('.ui-cash-module').replaceWith(document.querySelector('.ui-cash-module').cloneNode(true)));await settled(page);
  g=await geometry(page);check('Parent replacement preserves visible modal and closing tab',g.modal&&await page.locator('.cash-closing').isVisible(),{...details,geometry:g});
  check('Only one working tab bar after parent replacement',await page.locator('.ui-cash-module > .ui-cash-tabs').count()===1,details);
  const close=page.locator('.ui-cash-summary-footer [data-cash-summary-close]');if(phase==='before') await close.evaluate(e=>e.click()); else await close.click();await settled(page);check('Close button closes without reopening',!await page.locator('[data-cash-summary-dialog]').evaluate(d=>d.open),details);
  await page.evaluate(()=>document.querySelector('.cash-closing').dispatchEvent(new CustomEvent('cash-closing-summary-ready',{bubbles:true})));await settled(page);
  check('History summary also opens natively',await page.locator('[data-cash-summary-dialog]').evaluate(d=>d.matches(':modal')),details);
  await page.keyboard.press('Escape');await settled(page);check('Escape closes and releases scroll lock',!await page.locator('[data-cash-summary-dialog]').evaluate(d=>d.open)&&!await page.locator('html').evaluate(d=>d.hasAttribute('data-cash-summary-open')),details);
 }
 }finally{await browser.close();}
}
}finally{server.close();fs.writeFileSync(path.join(out,'summary.json'),JSON.stringify(result,null,2));}
const failed=result.checks.filter(c=>!c.passed);console.log(JSON.stringify({checks:result.checks.length,failed,errors:result.errors,engines:result.engines},null,2));process.exitCode=failed.length||result.errors.length?1:0;
})().catch(e=>{server.close();console.error(e);process.exitCode=1});

const fs=require('node:fs'),path=require('node:path'),http=require('node:http');
const {chromium}=require(path.resolve('.tools/node_modules/playwright'));
const root=process.cwd(),out=path.join(root,'docs/ui-ux/qa/catalog-modals-14/browser');fs.mkdirSync(out,{recursive:true});
const server=http.createServer((req,res)=>{
 if(req.method!=='GET'){res.writeHead(405);return res.end();}
 const url=decodeURIComponent(new URL(req.url,'http://127.0.0.1:8119').pathname);
 if(url==='/qa-image.svg'){res.writeHead(200,{'Content-Type':'image/svg+xml'});return res.end('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><rect width="160" height="160" fill="#fbbf24"/><text x="40" y="85" font-size="24">QA</text></svg>');}
 let file=url.startsWith('/qa/')?path.join(root,'.tools/catalog-modal-fixtures',url.slice(4)):path.join(root,'public',url);
 if(/\/livewire-[^/]+\/livewire\.js/.test(url))file=path.join(root,'vendor/livewire/livewire/dist/livewire.js');
 if(!file.startsWith(root+path.sep)||!fs.existsSync(file)||!fs.statSync(file).isFile()){res.writeHead(404);return res.end();}
 res.writeHead(200,{'Content-Type':({'.html':'text/html','.css':'text/css','.js':'text/javascript','.woff2':'font/woff2','.svg':'image/svg+xml'})[path.extname(file)]||'application/octet-stream'});fs.createReadStream(file).pipe(res);
});
const result={scope:'Fixtures Blade sin sesión real, SQL ni hidratación Livewire. Se simula la inserción y retirada del formulario por el servidor, sin guardar datos. Persistencia y permisos reales se prueban en PHPUnit SQL.',engines:[],checks:[],errors:[]};
const check=(name,passed,details)=>result.checks.push({name,passed:!!passed,...details});
const settled=page=>page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(()=>requestAnimationFrame(resolve)))));
(async()=>{await new Promise(r=>server.listen(8119,'127.0.0.1',r));try{
for(const [engine,exe] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
 const browser=await chromium.launch({executablePath:exe,headless:true});result.engines.push({engine,version:browser.version()});
 try{const context=await browser.newContext();await context.route('**/*',r=>r.request().method()==='GET'&&r.request().url().startsWith('http://127.0.0.1:8119/')?r.continue():r.abort());const page=await context.newPage();page.on('pageerror',e=>result.errors.push({engine,message:e.message}));
 for(const width of engine==='chrome'?[1366,390,320]:[1366,390])for(const theme of ['light','dark'])for(const kind of ['products','categories'])for(const state of ['create','edit']){
  const details={engine,width,theme,kind,state};await page.setViewportSize({width,height:844});await page.goto(`http://127.0.0.1:8119/qa/after-${kind}-list.html`,{waitUntil:'load'});await page.evaluate(()=>document.fonts.ready);await page.selectOption('[data-ui-theme-select]',theme);await settled(page);
  check('Listing initially has no dialog',await page.locator('[data-catalog-dialog]').count()===0,details);
  const opener=state==='create'?page.getByRole('button',{name:kind==='products'?'Crear producto':'Crear categoría',exact:true}):page.locator('.ui-catalog-module button').filter({hasText:/^Editar$/}).first();
  await opener.click();await page.evaluate(async({kind,state})=>{const html=await(await fetch(`/qa/after-${kind}-${state}.html`)).text();const parsed=new DOMParser().parseFromString(html,'text/html');document.querySelector('.ui-catalog-module').replaceWith(document.importNode(parsed.querySelector('.ui-catalog-module'),true));},{kind,state});await settled(page);
  let dialog=page.locator('[data-catalog-dialog]');check('Server form opens as native modal and focuses name',await dialog.evaluate(d=>d.matches(':modal')&&document.activeElement===d.querySelector('input')),details);
  check('Correct create or edit title',await page.locator('#catalog-form-title').textContent()===(kind==='products'?(state==='create'?'Nuevo producto':'Editar producto'):(state==='create'?'Nueva categoría':'Editar categoría')),details);
  check('Save and cancel retain server actions',await dialog.locator('form').getAttribute('wire:submit')==='save'&&await dialog.locator('button').filter({hasText:/^Cancelar$/}).getAttribute('wire:click')==='closeForm',details);
  const g=await dialog.evaluate(d=>{const r=d.getBoundingClientRect(),h=d.querySelector('h2').getBoundingClientRect(),f=d.querySelector('form>.ui-admin-actions').getBoundingClientRect(),body=d.querySelector('.ui-catalog-dialog-fields');return{x:r.x,y:r.y,right:r.right,bottom:r.bottom,viewportWidth:innerWidth,viewportHeight:innerHeight,headerTop:h.top,footerBottom:f.bottom,horizontal:body.scrollWidth>body.clientWidth+1,small:[...d.querySelectorAll('button,input:not([type="checkbox"]),select,textarea')].some(n=>n.getBoundingClientRect().height<43)}});
  check('Dialog header footer and controls fit viewport',g.x>=0&&g.y>=0&&g.right<=width+1&&g.bottom<=844+1&&g.headerTop>=0&&g.footerBottom<=844+1&&!g.horizontal&&!g.small,{...details,geometry:g});
  check('Validation errors visible inside modal',await dialog.locator('[data-catalog-modal-errors]').count()===(state==='edit'?1:0),details);
  if(kind==='products')check('Category search and image upload remain inside modal',await dialog.locator('#product-category-search').isVisible()&&await dialog.locator('#product-image').count()===1,details);
  const cancel=dialog.getByRole('button',{name:'Cancelar',exact:true});await cancel.focus();await page.keyboard.press('Tab');check('Tab cycles to first input',await dialog.locator('input').first().evaluate(e=>document.activeElement===e),details);await page.keyboard.press('Shift+Tab');check('Shift Tab cycles to cancel',await cancel.evaluate(e=>document.activeElement===e),details);
  await page.screenshot({path:path.join(out,`${engine}-${theme}-${width}-${kind}-${state}.png`),fullPage:false});
  await page.evaluate(()=>{window.qaCancelClicks=0;const d=document.querySelector('[data-catalog-dialog]');[...d.querySelectorAll('button')].find(b=>b.getAttribute('wire:click')==='closeForm').addEventListener('click',()=>window.qaCancelClicks++);});await page.keyboard.press('Escape');check('Escape requests server cancellation before dismissal',await page.evaluate(()=>window.qaCancelClicks===1&&document.querySelector('[data-catalog-dialog]').matches(':modal')),details);
  await page.evaluate(()=>{const d=document.querySelector('[data-catalog-dialog]');d.replaceWith(d.cloneNode(true));});await settled(page);check('Replaced open dialog recovers modal state',await dialog.evaluate(d=>d.matches(':modal')),details);
  await page.evaluate(()=>document.querySelector('[data-catalog-dialog]').remove());await settled(page);
  check('Server close restores focus and releases scroll',await page.evaluate(()=>!document.documentElement.hasAttribute('data-catalog-modal-open')&&document.activeElement?.getAttribute('aria-haspopup')==='dialog'),details);
 }
 }finally{await browser.close();}
}
}finally{server.close();fs.writeFileSync(path.join(out,'summary.json'),JSON.stringify(result,null,2));}
const failed=result.checks.filter(c=>!c.passed);console.log(JSON.stringify({checks:result.checks.length,failed,errors:result.errors,engines:result.engines},null,2));process.exitCode=failed.length||result.errors.length?1:0;
})().catch(e=>{server.close();console.error(e);process.exitCode=1});

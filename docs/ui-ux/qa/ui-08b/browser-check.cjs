const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8102',out='docs/ui-ux/evidencias/ui-08b';
const result={scope:'Fixtures Blade ficticias, sin SQL ni hidratación Livewire; controles nativos y temas; no se ejecutan acciones de negocio.',engines:[],screens:[],checks:[],contrast:[],performance:[],errors:[],violations:[]};
const check=(name,passed)=>{result.checks.push({name,passed:!!passed});if(!passed)result.violations.push(name)};
const sizes=[[2560,1440],[1920,1080],[1366,768],[1024,768],[768,1024],[390,844],[320,844]];
async function geometry(p){return p.evaluate(()=>({overflow:document.documentElement.scrollWidth>innerWidth+1,small:[...document.querySelectorAll('main button,main input,main select,main textarea,main a')].filter(e=>e.getClientRects().length&&getComputedStyle(e).visibility!=='hidden').filter(e=>{let r=e.getBoundingClientRect();return r.width<43||r.height<43}).map(e=>e.id||e.textContent.trim())}))}
async function settle(p){await p.evaluate(()=>document.fonts.ready);await p.waitForTimeout(200)}
async function contrast(p,selectors){return p.evaluate(selectors=>{
 const ctx=document.createElement('canvas').getContext('2d',{willReadFrequently:true}),lum=v=>{ctx.clearRect(0,0,1,1);ctx.fillStyle=v;ctx.fillRect(0,0,1,1);return [...ctx.getImageData(0,0,1,1).data].slice(0,3).map(x=>x/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4).reduce((a,x,i)=>a+x*[.2126,.7152,.0722][i],0)},bg=e=>{for(let n=e;n;n=n.parentElement){let v=getComputedStyle(n).backgroundColor;if(v!=='rgba(0, 0, 0, 0)'&&v!=='transparent')return v}return '#fff'};
 return selectors.map(([selector,property='color',minimum=4.5])=>{let e=document.querySelector(selector),s=getComputedStyle(e),foreground=s[property],background=bg(e),l=[lum(foreground),lum(background)].sort((a,b)=>b-a);return{selector,property,foreground,background,ratio:(l[0]+.05)/(l[1]+.05),minimum}});
},selectors)}
async function prepare(c){await c.route('**/*',r=>{const q=r.request();if(q.method()!=='GET'||![origin+'/','https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18'].some(x=>q.url().startsWith(x))){result.errors.push('Blocked '+q.method()+' '+new URL(q.url()).origin);return r.abort()}return r.continue()});c.on('page',p=>{p.on('pageerror',e=>result.errors.push(e.message));p.on('console',m=>{if(m.type()==='error')result.errors.push(m.text())})})}
const matrix={'checkout-panel':'mixed','sale-actions-panel':'remove','discount-panel':'percent','correction-panel':'confirm'};
const additional={
 'checkout-panel':['idle','cash','submitted','pending','error','zero','receipt','receipt-zero'],
 'sale-actions-panel':['idle','cancel','no-reasons','submitted','pending','error','read-only','closed','result'],
 'discount-panel':['idle','fixed','removing','submitted','error','closed','zero'],
 'correction-panel':['idle','read-only','reopen','add','quantity','item-note','note','remove','no-reasons','discount','discount-remove','no-difference','refund','discard','submitted','error','history','no-confirm','no-discount','long']
};
(async()=>{
for(const [engine,exe] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
 const browser=await chromium.launch({executablePath:exe,headless:true});result.engines.push({engine,version:browser.version()});
 try{
 const c=await browser.newContext();await prepare(c);const p=await c.newPage();
 for(const [width,height] of engine==='chrome'?sizes:[[1366,768],[390,844]]){
  await p.setViewportSize({width,height});
  for(const [panel,state] of Object.entries(matrix)){
   await p.goto(`${origin}/after-${panel}-${state}.html`,{waitUntil:'networkidle'});
   for(const theme of ['light','dark']){
    await p.selectOption('[data-ui-theme-select]',theme);await settle(p);const g=await geometry(p),screenshot=`${engine}-${panel}-${theme}-${width}.png`;
    result.screens.push({engine,state:panel+'-'+state,theme,width,height,screenshot,...g});if(g.overflow||g.small.length)result.violations.push({screenshot,...g});await p.screenshot({path:path.join(out,screenshot),fullPage:true});
   }
  }
 }
 if(engine==='chrome'){
  await p.setViewportSize({width:390,height:844});
  for(const [panel,states] of Object.entries(additional))for(const state of states){
   await p.goto(`${origin}/after-${panel}-${state}.html`,{waitUntil:'networkidle'});
   for(const theme of ['light','dark']){await p.selectOption('[data-ui-theme-select]',theme);await settle(p);const g=await geometry(p);check(`${panel} ${state} ${theme} geometry`,!g.overflow&&!g.small.length);await p.screenshot({path:path.join(out,`${panel}-${state}-${theme}-390.png`),fullPage:true})}
  }
  for(const [panel,state,selectors] of [
   ['checkout-panel','mixed',[['.ui-finance-panel'],['.ui-finance-panel .pos-muted'],['.ui-finance-panel button[type=submit]'],['.ui-finance-panel .pos-label'],['#checkout-applied-0','borderTopColor',3]]],
   ['sale-actions-panel','error',[['.ui-finance-panel .pos-error']]],
   ['correction-panel','refund',[['.ui-finance-panel .pos-notice'],['.ui-finance-panel .pos-error'],['.ui-finance-panel .pos-id']]],
   ['discount-panel','percent',[['.ui-finance-panel .pos-totals']]]
  ]){
   await p.goto(`${origin}/after-${panel}-${state}.html`,{waitUntil:'networkidle'});
   for(const theme of ['light','dark']){await p.selectOption('[data-ui-theme-select]',theme);await settle(p);result.contrast.push({state:panel+'-'+state,theme,pairs:await contrast(p,selectors)});
    check(panel+' '+theme+' resolves theme above legacy wrapper',await p.locator('.ui-finance-panel').evaluate((e,t)=>getComputedStyle(e).backgroundColor===(t==='dark'?'rgb(27, 40, 59)':'rgb(248, 250, 252)'),theme));
   }
  }
  await p.goto(`${origin}/after-checkout-panel-mixed.html`,{waitUntil:'networkidle'});check('cash and noncash fields have native labels',await p.locator('.ui-finance-panel input,.ui-finance-panel select').evaluateAll(es=>es.length>0&&es.every(e=>e.labels.length>0)));
  check('cash received and transfer reference remain separate',await p.locator('#checkout-received-0').count()===1&&await p.locator('#checkout-reference-1').count()===1);
  check('four decimal values remain unchanged',await p.locator('.pos-totals').innerText().then(t=>t.includes('$90.0000')&&t.includes('$10.0000')));
  await p.goto(`${origin}/after-checkout-panel-pending.html`,{waitUntil:'networkidle'});check('pending fieldset remains disabled',await p.locator('fieldset').first().evaluate(e=>e.disabled&&[...e.querySelectorAll('input,select,button')].every(c=>c.matches(':disabled'))));check('pending confirmation remains disabled',await p.locator('button[type=submit]').isDisabled());check('pending query stays enabled',await p.getByRole('button',{name:'Consultar estado del cobro',exact:true}).isEnabled());
  await p.goto(`${origin}/after-discount-panel-submitted.html`,{waitUntil:'networkidle'});check('submitted discount inputs remain frozen',await p.locator('#discount-type').isDisabled()&&await p.locator('#discount-value').isDisabled());check('same-intent discount confirmation stays available',await p.locator('button[type=submit]').isEnabled());
  await p.goto(`${origin}/after-correction-panel-refund.html`,{waitUntil:'networkidle'});check('refund confirmation remains blocked',await p.locator('button[type=submit]').isDisabled());
  await p.goto(`${origin}/after-correction-panel-no-confirm.html`,{waitUntil:'networkidle'});check('missing close permission disables prepare confirmation',await p.getByRole('button',{name:'Revisar y confirmar corrección',exact:true}).isDisabled());
  await p.goto(`${origin}/after-correction-panel-history.html`,{waitUntil:'networkidle'});const summary=p.locator('summary').first();await summary.focus();await p.keyboard.press('Enter');check('history opens with keyboard',await summary.evaluate(e=>e.parentElement.open));check('summary has visible focus',await summary.evaluate(e=>parseFloat(getComputedStyle(e).outlineWidth)>=3));await p.screenshot({path:path.join(out,'history-expanded-390.png'),fullPage:true});
  await p.setViewportSize({width:320,height:844});await p.goto(`${origin}/after-correction-panel-long.html`,{waitUntil:'networkidle'});check('large amounts reflow at 320',!(await geometry(p)).overflow);await p.evaluate(()=>document.documentElement.style.fontSize='200%');check('200 percent text reflows at 320',!(await geometry(p)).overflow);await p.screenshot({path:path.join(out,'large-amount-text-200-320.png'),fullPage:true});
  await p.emulateMedia({colorScheme:'dark',reducedMotion:'reduce'});await p.goto(`${origin}/after-checkout-panel-mixed.html`,{waitUntil:'networkidle'});await p.selectOption('[data-ui-theme-select]','auto');check('automatic dark theme',await p.locator('html').getAttribute('data-ui-theme')==='dark');check('reduced motion',await p.locator('html').getAttribute('data-ui-motion')==='reduced');
  const blocked=await browser.newContext({viewport:{width:320,height:844}});await prepare(blocked);await blocked.addInitScript(()=>Object.defineProperty(window,'localStorage',{get(){throw new DOMException('Blocked','SecurityError')}}));const bp=await blocked.newPage();await bp.goto(`${origin}/after-checkout-panel-mixed.html`,{waitUntil:'networkidle'});await bp.selectOption('[data-ui-theme-select]','dark');check('blocked storage still supports dark theme',await bp.locator('html').getAttribute('data-ui-theme')==='dark'&&!(await geometry(bp)).overflow);await blocked.close();
  await p.setViewportSize({width:1366,height:768});for(const phase of ['before','after']){await p.goto(`${origin}/${phase}-checkout-panel-mixed.html`,{waitUntil:'networkidle'});await p.selectOption('[data-ui-theme-select]','light');await settle(p);await p.screenshot({path:path.join(out,phase+'-checkout-1366.png'),fullPage:true})}
 }
 await c.close();
 }finally{await browser.close()}
}
if(result.errors.length)result.violations.push({errors:result.errors});if(result.contrast.some(x=>x.pairs.some(y=>y.ratio<y.minimum)))result.violations.push('contrast');fs.writeFileSync(path.join(out,'browser-results.json'),JSON.stringify(result,null,2));console.log(JSON.stringify({screens:result.screens.length,checks:result.checks.length,violations:result.violations}));if(result.violations.length)process.exitCode=1;
})().catch(e=>{result.execution_error=e.stack;fs.writeFileSync(path.join(out,'browser-results.json'),JSON.stringify(result,null,2));console.error(e);process.exitCode=1});

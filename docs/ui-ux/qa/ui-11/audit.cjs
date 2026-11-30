const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const cases=JSON.parse(fs.readFileSync('docs/ui-ux/qa/ui-09/cases.json','utf8')),origin='http://127.0.0.1:8105',out='docs/ui-ux/evidencias/ui-11';
const result={scope:'119 referencias sin SQL ni sesión operativa. No se ejecutan formularios ni acciones de negocio. Comprobaciones DOM y de estilo propias, sin certificación WCAG.',engines:[],matrix:[],findings:[],checks:[],errors:[]};
const sizes=[[2560,1440],[1920,1080],[1366,768],[1024,768],[768,1024],[390,844],[320,844]];
async function inspect(p){return p.evaluate(()=>{
 const visible=e=>!!e.getClientRects().length&&getComputedStyle(e).visibility!=='hidden',text=e=>(e?.textContent||'').replace(/\s+/g,' ').trim(),name=e=>e.getAttribute('aria-label')||(e.getAttribute('aria-labelledby')||'').split(/\s+/).map(id=>text(document.getElementById(id))).join(' ').trim()||[...(e.labels||[])].map(text).join(' ').trim()||e.getAttribute('title')||(['BUTTON','A','SUMMARY'].includes(e.tagName)?text(e):'');
 const controls=[...document.querySelectorAll('main button,main a,main input:not([type=hidden]),main select,main textarea,main summary')].filter(visible);
 const small=controls.filter(e=>{const target=e.matches('input[type=checkbox],input[type=radio]')&&e.labels?.length?e.labels[0]:e;const b=target.getBoundingClientRect();return b.width<43||b.height<43}).map(e=>e.id||name(e));
 const unlabelled=controls.filter(e=>!name(e)).map(e=>e.outerHTML.slice(0,200));
 const ids=[...document.querySelectorAll('[id]')].map(e=>e.id),duplicateIds=[...new Set(ids.filter((id,i)=>ids.indexOf(id)!==i))];
 const missingRefs=[];for(const e of document.querySelectorAll('[aria-labelledby],[aria-describedby],[aria-controls]'))for(const attr of ['aria-labelledby','aria-describedby','aria-controls'])for(const id of (e.getAttribute(attr)||'').split(/\s+/).filter(Boolean))if(!document.getElementById(id))missingRefs.push({element:e.id||e.tagName,attribute:attr,id});
 const images=[...document.querySelectorAll('img')].filter(visible).filter(e=>!e.hasAttribute('alt')).map(e=>e.src);
 const tables=[...document.querySelectorAll('main table')].filter(visible).map(e=>({headers:e.querySelectorAll('th').length,unscoped:[...e.querySelectorAll('th')].filter(h=>!h.hasAttribute('scope')).length}));
 const canvas=document.createElement('canvas'),ctx=canvas.getContext('2d',{willReadFrequently:true}),lum=c=>{ctx.clearRect(0,0,1,1);ctx.fillStyle=c;ctx.fillRect(0,0,1,1);const v=[...ctx.getImageData(0,0,1,1).data];if(v[3]!==255)return null;return v.slice(0,3).map(x=>x/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4).reduce((a,x,i)=>a+x*[.2126,.7152,.0722][i],0)},bg=e=>{for(let n=e;n;n=n.parentElement){const c=getComputedStyle(n).backgroundColor;if(c!=='rgba(0, 0, 0, 0)'&&c!=='transparent')return c}return '#fff'};
 const contrast=[],seen=new Set();for(const e of document.querySelectorAll('main :is(h1,h2,h3,p,label,a,button,summary,dt,dd,th,.pos-id,.pos-muted,.ui-muted)')){
  if(!visible(e)||e.matches(':disabled')||e.closest('[aria-hidden=true]')||!text(e)||e.children.length&&![...e.childNodes].some(n=>n.nodeType===3&&n.textContent.trim()))continue;
  const s=getComputedStyle(e),foreground=s.color,background=bg(e),large=parseFloat(s.fontSize)>=24||(parseFloat(s.fontSize)>=18.66&&parseFloat(s.fontWeight)>=700),minimum=large?3:4.5,key=[foreground,background,minimum].join('|');if(seen.has(key))continue;seen.add(key);const a=lum(foreground),b=lum(background);if(a===null||b===null)continue;contrast.push({tag:e.tagName,class:e.className,text:text(e).slice(0,100),foreground,background,ratio:(Math.max(a,b)+.05)/(Math.min(a,b)+.05),minimum});
 }
 return {overflow:document.documentElement.scrollWidth>innerWidth+1,small,unlabelled,duplicateIds,missingRefs,images,tables,h1:document.querySelectorAll('main h1').length,main:document.querySelectorAll('main').length,language:document.documentElement.lang,contrastFailures:contrast.filter(x=>x.ratio+.01<x.minimum),contrastPairs:contrast.length};
})}
async function prepare(c){await c.route('**/*',r=>{const q=r.request();if(q.method()!=='GET'||!q.url().startsWith(origin+'/')&&!q.url().startsWith('https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18'))return r.abort();return r.continue()});c.on('page',p=>{p.on('pageerror',e=>result.errors.push(e.message));p.on('console',m=>{if(m.type()==='error')result.errors.push(m.text())})})}
(async()=>{
for(const [engine,exe] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
 const browser=await chromium.launch({executablePath:exe,headless:true});result.engines.push({engine,version:browser.version()});
 try{const context=await browser.newContext();await prepare(context);const p=await context.newPage();
 for(const item of engine==='chrome'?cases:cases.filter(x=>x.representative)){
  await p.goto(`${origin}/after-${item.id}.html`,{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);
  const dimensions=engine==='edge'?[[1366,768],[390,844]]:item.representative?sizes:[[1366,768],[768,1024],[320,844]];
  for(const [width,height] of dimensions){await p.setViewportSize({width,height});for(const theme of ['light','dark']){
   await p.selectOption('[data-ui-theme-select]',theme);await p.waitForTimeout(220);const observation=await inspect(p);const record={engine,id:item.id,width,height,theme,...observation};result.matrix.push(record);
   if(observation.overflow||observation.small.length||observation.unlabelled.length||observation.duplicateIds.length||observation.missingRefs.length||observation.images.length||observation.contrastFailures.length||observation.h1!==1||observation.main!==1)result.findings.push(record);
   if(item.representative&&[1366,320].includes(width)){const file=`${engine}-${item.id}-${theme}-${width}.png`;await p.screenshot({path:path.join(out,file),fullPage:true})}
  }}
  fs.writeFileSync(path.join(out,'audit-progress.json'),JSON.stringify({engine,id:item.id,observations:result.matrix.length,findings:result.findings.length}));
 }
 await context.close();}finally{await browser.close()}
}
fs.writeFileSync(path.join(out,'audit-results.json'),JSON.stringify(result,null,2));console.log(JSON.stringify({observations:result.matrix.length,findings:result.findings.length,errors:[...new Set(result.errors)]}));
})().catch(e=>{result.execution_error=e.stack;fs.writeFileSync(path.join(out,'audit-results.json'),JSON.stringify(result,null,2));console.error(e);process.exitCode=1});


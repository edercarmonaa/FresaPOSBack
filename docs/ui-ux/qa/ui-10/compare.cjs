const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const cases=JSON.parse(fs.readFileSync('docs/ui-ux/qa/ui-09/cases.json','utf8')),origin='http://127.0.0.1:8104',out='docs/ui-ux/evidencias/ui-10';
const result={scope:'Static QA references; selected computed properties and rectangles. No SQL, authenticated session or business actions.',comparisons:[],errors:[],screenshots:[],engines:[]};
const shotIds=new Set(['home','ui-04-login','ui-04-account','ui-07d-sales']);
async function inspect(page){return page.evaluate(()=>[...document.querySelectorAll('body *')].map(el=>{const r=el.getBoundingClientRect(),s=getComputedStyle(el);return {tag:el.tagName,id:el.id,cls:el.getAttribute('class'),rect:[r.x,r.y,r.width,r.height].map(x=>Math.round(x*100)/100),style:Object.fromEntries(['display','position','fontFamily','fontSize','fontWeight','lineHeight','color','backgroundColor','borderColor','borderWidth','padding','margin','gap','textAlign','overflow','boxSizing','width','height','visibility'].map(k=>[k,s[k]]))}}))}
(async()=>{
 fs.mkdirSync(out,{recursive:true});
 for(const [engine,executablePath] of [['chrome','C:/Program Files/Google/Chrome/Application/chrome.exe'],['edge','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]){
  const browser=await chromium.launch({executablePath,headless:true}),selection=engine==='chrome'?cases:cases.filter(x=>x.representative);let index=0;
  result.engines.push({engine,version:browser.version()});
  try{await Promise.all(Array.from({length:3},async()=>{
   const context=await browser.newContext();let phase='before',activeId='';
   await context.route('**/*',route=>{
    const url=route.request().url();
    if(route.request().method()!=='GET'||!url.startsWith(origin+'/')&&!(phase==='before'&&url==='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18')){result.errors.push({engine,phase,id:activeId,blocked:url});return route.abort();}
    return route.continue();
   });
   const page=await context.newPage();page.on('pageerror',e=>result.errors.push({engine,phase,id:activeId,message:e.message}));page.on('console',m=>{if(m.type()==='error')result.errors.push({engine,phase,id:activeId,message:m.text()})});
   while(index<selection.length){const item=selection[index++];activeId=item.id;const sizes=engine==='edge'?[[1366,768],[320,844]]:item.representative?[[1366,768],[768,1024],[320,844]]:[[1366,768],[320,844]],before={};
    for(phase of ['before','after']){
     await page.goto(origin+'/'+phase+'-'+item.id+'.html',{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);
     for(const [width,height] of sizes){await page.setViewportSize({width,height});for(const theme of ['light','dark']){
      await page.selectOption('[data-ui-theme-select]',theme);await page.waitForTimeout(240);
      const key=width+'-'+theme,current=await inspect(page);
      if(phase==='before')before[key]=current;
      else{const differences=before[key].flatMap((x,i)=>JSON.stringify(x)===JSON.stringify(current[i])?[]:[{index:i,before:x,after:current[i]}]);if(current.length!==before[key].length)differences.push({element_count:[before[key].length,current.length]});result.comparisons.push({engine,id:item.id,width,height,theme,elements:current.length,differences});}
      if((item.representative&&width===1366&&engine==='chrome')||(shotIds.has(item.id)&&width===320)){
       const file=`${engine}-${phase}-${item.id}-${theme}-${width}.png`;await page.screenshot({path:path.join(out,file),fullPage:true,animations:'disabled',caret:'hide'});result.screenshots.push(file);
      }
     }}
    }
    fs.writeFileSync(path.join(out,'comparison-progress.json'),JSON.stringify({engine,finished:result.comparisons.length,last:item.id,differences:result.comparisons.filter(x=>x.differences.length).length}));
   }
   await context.close();
  }));}finally{await browser.close()}
 }
 fs.writeFileSync(path.join(out,'comparison.json'),JSON.stringify(result,null,2));
 console.log(JSON.stringify({comparisons:result.comparisons.length,elements:result.comparisons.reduce((s,x)=>s+x.elements,0),differences:result.comparisons.filter(x=>x.differences.length).length,errors:result.errors,screenshots:result.screenshots.length}));
})().catch(e=>{console.error(e);process.exitCode=1});

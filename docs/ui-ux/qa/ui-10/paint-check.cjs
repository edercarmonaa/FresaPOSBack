const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const out='docs/ui-ux/evidencias/ui-10',result={scope:'Diagnostic of four screenshot pairs with 19 changed pixels: all standard computed CSS properties and exact rectangles, including pseudo-elements.',checks:[]};
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 try{const context=await browser.newContext(),page=await context.newPage();
 for(const [id,theme,width,height] of [['ui-07d-payments','dark',1366,768],['ui-07d-products','light',1366,768],['ui-07d-sales','light',320,844],['ui-07d-summary','dark',1366,768]]){
  await page.setViewportSize({width,height});const phases={};
  for(const phase of ['before','after']){
   await page.goto(`http://127.0.0.1:8104/${phase}-${id}.html`,{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);await page.selectOption('[data-ui-theme-select]',theme);await page.waitForTimeout(300);
   phases[phase]=await page.evaluate(()=>[...document.querySelectorAll('body *')].map(el=>{const rect=el.getBoundingClientRect();return {rect:[rect.x,rect.y,rect.width,rect.height],styles:['','::before','::after'].map(pseudo=>{const style=getComputedStyle(el,pseudo||null);return Object.fromEntries([...style].filter(k=>!k.startsWith('--')).map(k=>[k,style.getPropertyValue(k)]))})}}));
  }
  const differences=phases.before.flatMap((x,i)=>JSON.stringify(x)===JSON.stringify(phases.after[i])?[]:[{index:i,before:x,after:phases.after[i]}]);
  result.checks.push({id,theme,width,elements:phases.before.length,differences});
 }
 await context.close();}finally{await browser.close()}
 fs.writeFileSync(out+'/paint-check.json',JSON.stringify(result,null,2));console.log(JSON.stringify({checks:result.checks.length,differences:result.checks.filter(x=>x.differences.length).length}));
})().catch(e=>{console.error(e);process.exitCode=1});

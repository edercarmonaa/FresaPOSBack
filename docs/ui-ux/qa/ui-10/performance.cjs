const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8104',out='docs/ui-ux/evidencias/ui-10',ids=['home','ui-04-account','ui-08a-open'];
const result={scope:'Laboratorio de referencias estaticas, sin SQL ni sesion autenticada. Cache vacia por contexto; seis muestras alternadas por fase, caso y perfil. Event Timing sintetico no equivale a INP de campo.',profiles:[{name:'desktop',viewport:{width:1366,height:768},cpu:1,latency:0,download:-1,upload:-1},{name:'constrained',viewport:{width:390,height:844},cpu:4,latency:100,download:209715,upload:96000}],samples:[],errors:[]};
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});result.engine=browser.version();
 try{for(const profile of result.profiles)for(const id of ids)for(let iteration=0;iteration<6;iteration++)for(const phase of iteration%2===0?['before','after']:['after','before']){
  const context=await browser.newContext({viewport:profile.viewport});
  await context.route('**/*',r=>{const url=r.request().url();if(r.request().method()!=='GET'||!url.startsWith(origin+'/')&&!(phase==='before'&&url==='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18')){result.errors.push({profile:profile.name,id,phase,blocked:url});return r.abort();}return r.continue()});
  await context.addInitScript(()=>{
   localStorage.setItem('fresapos.ui.visual.v1',JSON.stringify({theme:'light'}));
   window.__metrics={lcp:null,cls:0,longTasks:[],events:[]};
   new PerformanceObserver(l=>{for(const e of l.getEntries())window.__metrics.lcp=e.startTime}).observe({type:'largest-contentful-paint',buffered:true});
   new PerformanceObserver(l=>{for(const e of l.getEntries())if(!e.hadRecentInput)window.__metrics.cls+=e.value}).observe({type:'layout-shift',buffered:true});
   new PerformanceObserver(l=>{for(const e of l.getEntries())window.__metrics.longTasks.push({start:e.startTime,duration:e.duration})}).observe({type:'longtask',buffered:true});
   new PerformanceObserver(l=>{for(const e of l.getEntries())window.__metrics.events.push({name:e.name,duration:e.duration,interactionId:e.interactionId})}).observe({type:'event',durationThreshold:16,buffered:true});
  });
  const page=await context.newPage();page.on('pageerror',e=>result.errors.push({profile:profile.name,id,phase,message:e.message}));page.on('console',m=>{if(m.type()==='error')result.errors.push({profile:profile.name,id,phase,message:m.text()})});
  const cdp=await context.newCDPSession(page);await cdp.send('Network.enable');await cdp.send('Network.setCacheDisabled',{cacheDisabled:true});await cdp.send('Emulation.setCPUThrottlingRate',{rate:profile.cpu});await cdp.send('Network.emulateNetworkConditions',{offline:false,latency:profile.latency,downloadThroughput:profile.download,uploadThroughput:profile.upload});await cdp.send('Performance.enable');
  await page.goto(`${origin}/${phase}-${id}.html`,{waitUntil:'networkidle'});await page.evaluate(()=>document.fonts.ready);await page.waitForTimeout(400);
  const load=await page.evaluate(()=>({lcp:window.__metrics.lcp,cls:window.__metrics.cls,longTasks:window.__metrics.longTasks,resources:performance.getEntriesByType('resource').map(e=>({name:e.name,transferSize:e.transferSize,encodedBodySize:e.encodedBodySize,decodedBodySize:e.decodedBodySize,duration:e.duration})),navigation:performance.getEntriesByType('navigation').map(e=>({domContentLoaded:e.domContentLoadedEventEnd,load:e.loadEventEnd,transferSize:e.transferSize})),paints:performance.getEntriesByType('paint').map(e=>({name:e.name,start:e.startTime}))}));
  const metrics=Object.fromEntries((await cdp.send('Performance.getMetrics')).metrics.map(x=>[x.name,x.value]));
  // Interacciones visuales reales del navegador; no envian formularios de negocio.
  await page.locator('[data-ui-open-preferences]').click();await page.waitForTimeout(100);const opened=await page.locator('#ui-preferences').evaluate(e=>e.open);await page.keyboard.press('Escape');await page.waitForTimeout(100);
  const interaction=await page.evaluate(()=>({events:window.__metrics.events,closed:!document.querySelector('#ui-preferences').open}));
  result.samples.push({profile:profile.name,id,phase,iteration,...load,metrics:Object.fromEntries(['TaskDuration','ScriptDuration','LayoutDuration','RecalcStyleDuration','JSHeapUsedSize'].map(k=>[k,metrics[k]])),interaction:{opened,...interaction}});
  await context.close();fs.writeFileSync(path.join(out,'performance-progress.json'),JSON.stringify({samples:result.samples.length,profile:profile.name,id,iteration,phase}));
 }
 }finally{await browser.close()}
 fs.writeFileSync(path.join(out,'performance.json'),JSON.stringify(result,null,2));console.log(JSON.stringify({samples:result.samples.length,errors:result.errors,failedInteractions:result.samples.filter(x=>!x.interaction.opened||!x.interaction.closed).length}));
})().catch(e=>{console.error(e);process.exitCode=1});

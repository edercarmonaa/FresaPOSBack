const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const cases=JSON.parse(fs.readFileSync('docs/ui-ux/qa/ui-09/cases.json','utf8')).filter(x=>x.representative),result={checks:[],errors:[]};
(async()=>{const b=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
try{const c=await b.newContext({viewport:{width:320,height:844}}),p=await c.newPage();await c.route('**/*',r=>r.request().method()==='GET'?r.continue():r.abort());p.on('pageerror',e=>result.errors.push(e.message));
for(const item of cases){await p.goto('http://127.0.0.1:8104/after-'+item.id+'.html',{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);await p.evaluate(()=>document.documentElement.style.fontSize='200%');await p.waitForTimeout(220);const data=await p.evaluate(()=>({width:innerWidth,scrollWidth:document.documentElement.scrollWidth,overflow:document.documentElement.scrollWidth>innerWidth+1}));result.checks.push({id:item.id,...data});await p.screenshot({path:'docs/ui-ux/evidencias/ui-10/reflow-'+item.id+'-320.png',fullPage:true})}
await c.close();}finally{await b.close()}
fs.writeFileSync('docs/ui-ux/evidencias/ui-10/reflow-results.json',JSON.stringify(result,null,2));console.log(JSON.stringify({checks:result.checks.length,failures:result.checks.filter(x=>x.overflow),errors:result.errors}));
})().catch(e=>{console.error(e);process.exitCode=1});


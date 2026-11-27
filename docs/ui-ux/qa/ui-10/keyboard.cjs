const fs=require('node:fs'),path=require('node:path'),{chromium}=require(path.resolve('.tools/node_modules/playwright'));
const origin='http://127.0.0.1:8104',output='docs/ui-ux/evidencias/ui-10/keyboard-results.json';
const result={checks:[],errors:[]};const check=(name,pass)=>result.checks.push({name,pass:!!pass});
(async()=>{const b=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
try{const c=await b.newContext({viewport:{width:390,height:844}});await c.route('**/*',r=>r.request().method()==='GET'?r.continue():r.abort());const p=await c.newPage();p.on('pageerror',e=>result.errors.push(e.message));
for(const id of ['home','ui-04-login','ui-04-account','ui-07a-products-list','ui-07b-list','ui-07c-open','ui-07d-summary','ui-08a-open']){
 await p.goto(origin+'/after-'+id+'.html',{waitUntil:'networkidle'});
 await p.locator('.ui-skip-link').focus();await p.keyboard.press('Enter');check(id+' skip link targets main',await p.locator('main').evaluate(e=>e===document.activeElement));
 const preferences=p.locator('[data-ui-open-preferences]');await preferences.focus();await p.keyboard.press('Enter');const dialog=p.locator('#ui-preferences');check(id+' preferences opens',await dialog.evaluate(e=>e.open));
 const nodes=dialog.locator('button,input,select,textarea,a[href]');await nodes.last().focus();await p.keyboard.press('Tab');check(id+' preferences wraps Tab',await nodes.first().evaluate(e=>e===document.activeElement));await p.keyboard.press('Shift+Tab');check(id+' preferences wraps ShiftTab',await nodes.last().evaluate(e=>e===document.activeElement));await p.keyboard.press('Escape');await p.waitForTimeout(60);check(id+' preferences closes and returns focus',await dialog.evaluate(e=>!e.open)&&await preferences.evaluate(e=>e===document.activeElement));
 const toggle=p.locator('[data-ui-menu-toggle]');if(await toggle.isVisible()){
  await toggle.focus();await p.keyboard.press('Enter');const nav=p.locator('#ui-navigation');check(id+' menu opens',await nav.getAttribute('role')==='dialog'&&await toggle.getAttribute('aria-expanded')==='true');check(id+' menu protects main',await p.locator('main').evaluate(e=>e.inert));
  const focusables=nav.locator('a[href],button');await focusables.last().focus();await p.keyboard.press('Tab');check(id+' menu wraps Tab',await focusables.first().evaluate(e=>e===document.activeElement));await p.keyboard.press('Escape');await p.waitForTimeout(60);check(id+' menu closes and returns focus',await toggle.evaluate(e=>e===document.activeElement)&&await p.locator('main').evaluate(e=>!e.inert));
 }
 await p.emulateMedia({colorScheme:'dark',reducedMotion:'reduce'});await p.selectOption('[data-ui-theme-select]','auto');check(id+' automatic theme',await p.locator('html').getAttribute('data-ui-theme')==='dark');check(id+' reduced motion',await p.locator('html').getAttribute('data-ui-motion')==='reduced');
}
await c.close();}finally{await b.close()}
fs.writeFileSync(output,JSON.stringify(result,null,2));console.log(JSON.stringify({checks:result.checks.length,failures:result.checks.filter(x=>!x.pass),errors:result.errors}));
})().catch(e=>{result.execution_error=e.stack;fs.writeFileSync(output,JSON.stringify(result,null,2));console.error(e);process.exitCode=1});


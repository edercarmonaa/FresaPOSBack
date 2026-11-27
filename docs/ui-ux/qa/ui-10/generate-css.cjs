// Herramienta de mantenimiento; no se ejecuta en el servidor de produccion.
const fs=require('node:fs'),path=require('node:path'),crypto=require('node:crypto');
const {chromium}=require(path.resolve('.tools/node_modules/playwright'));
const sha=s=>crypto.createHash('sha256').update(s).digest('hex'),files=[];
function walk(dir){for(const x of fs.readdirSync(dir,{withFileTypes:true})){const p=path.join(dir,x.name);if(x.isDirectory())walk(p);else if(/\.(?:php|js)$/.test(p))files.push(p.replaceAll('\\','/'));}}
for(const root of ['resources/views','Modules','public/js/ui'])walk(root);
const fixtures=fs.readdirSync('docs/ui-ux/qa/ui-09/fixtures').filter(x=>!x.startsWith('pre-')).map(x=>'docs/ui-ux/qa/ui-09/fixtures/'+x),tokens=new Set();
for(const p of [...files,...fixtures])for(const token of fs.readFileSync(p,'utf8').match(/[^<>"'`\s;{}]+/g)||[])tokens.add(token);
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 try{
  const page=await browser.newPage();let compilerHash=null;
  page.on('response',async response=>{if(response.url()==='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18')compilerHash=sha(await response.body());});
  await page.goto('http://127.0.0.1:8104/before-ui-04-account.html',{waitUntil:'networkidle'});
  await page.evaluate(tokens=>{const el=document.createElement('div');el.hidden=true;el.className=tokens.join(' ');document.body.append(el)},[...tokens].sort());
  let css='',last='',stable=0;
  for(let i=0;i<30&&stable<4;i++){await page.waitForTimeout(100);css=(await page.locator('style').allTextContents()).filter(s=>s.startsWith('/*! tailwindcss')).join('\n');stable=css===last?stable+1:0;last=css;}
  if(!css.startsWith('/*! tailwindcss v4.1.18')||stable<4||!compilerHash)throw Error('Compiler output not verified');
  css+='\n';const target='public/css/ui/tailwind.css';
  const metadata={compiler:'@tailwindcss/browser@4.1.18',compiler_source:'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18',compiler_sha256:compilerHash,license:'MIT',license_source:'https://raw.githubusercontent.com/tailwindlabs/tailwindcss/v4.1.18/LICENSE',output:target,output_bytes:Buffer.byteLength(css),output_sha256:sha(css),candidate_count:tokens.size,candidates_sha256:sha([...tokens].sort().join('\n')),inputs:[...files,...fixtures].sort().map(p=>({path:p,sha256:sha(fs.readFileSync(p))}))};
  if(process.argv.includes('--write')){fs.writeFileSync(target,css);fs.writeFileSync('docs/ui-ux/qa/ui-10/css-provenance.json',JSON.stringify(metadata,null,2)+'\n');}
  else if(fs.readFileSync(target,'utf8')!==css)throw Error('CSS is outdated; review candidates and regenerate with --write');
  console.log(JSON.stringify({mode:process.argv.includes('--write')?'write':'check',bytes:metadata.output_bytes,sha256:metadata.output_sha256,inputs:metadata.inputs.length,candidates:tokens.size,compiler_sha256:compilerHash}));
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});

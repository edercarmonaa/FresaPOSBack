const fs=require('node:fs'),path=require('node:path'),{PNG}=require(path.resolve('.tools/node_modules/pngjs'));
const out='docs/ui-ux/evidencias/ui-10';
const comparisons=[];
for(const before of fs.readdirSync(out).filter(x=>x.includes('-before-')&&x.endsWith('.png'))){
 const after=before.replace('-before-','-after-'),a=PNG.sync.read(fs.readFileSync(path.join(out,before))),b=PNG.sync.read(fs.readFileSync(path.join(out,after)));
 let pixels=0;
 if(a.width!==b.width||a.height!==b.height)throw Error('Screenshot geometry differs: '+before);
 for(let i=0;i<a.data.length;i+=4)if(a.data[i]!==b.data[i]||a.data[i+1]!==b.data[i+1]||a.data[i+2]!==b.data[i+2]||a.data[i+3]!==b.data[i+3])pixels++;
 comparisons.push({before,after,width:a.width,height:a.height,changed_pixels:pixels,total_pixels:a.width*a.height});
}
fs.writeFileSync(path.join(out,'pixels.json'),JSON.stringify({method:'Exact RGBA pixel comparison, no threshold or ignored area',comparisons},null,2));
console.log(JSON.stringify({pairs:comparisons.length,nonidentical:comparisons.filter(x=>x.changed_pixels).length,changed_pixels:comparisons.reduce((s,x)=>s+x.changed_pixels,0)}));

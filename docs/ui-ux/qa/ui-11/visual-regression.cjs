const fs=require('node:fs'),path=require('node:path'),{PNG}=require(path.resolve('.tools/node_modules/pngjs'));
const before='docs/ui-ux/evidencias/ui-09',after='docs/ui-ux/evidencias/ui-11',comparisons=[];
for(const file of fs.readdirSync(after).filter(x=>/^(chrome|edge)-/.test(x)&&x.endsWith('.png')&&!x.includes('-public-')&&!x.includes('-authenticated-'))){
 if(!fs.existsSync(path.join(before,file)))throw Error('Historical screenshot unavailable: '+file);
 const a=PNG.sync.read(fs.readFileSync(path.join(before,file))),b=PNG.sync.read(fs.readFileSync(path.join(after,file)));
 let changed=null;
 if(a.width===b.width&&a.height===b.height){changed=0;for(let i=0;i<a.data.length;i+=4)if(a.data[i]!==b.data[i]||a.data[i+1]!==b.data[i+1]||a.data[i+2]!==b.data[i+2]||a.data[i+3]!==b.data[i+3])changed++;}
 comparisons.push({file,before:[a.width,a.height],after:[b.width,b.height],changed_pixels:changed,total_pixels:b.width*b.height});
}
fs.writeFileSync(after+'/visual-regression.json',JSON.stringify({scope:'Exact RGBA comparison to UI-09. Tailwind replacement was separately compared in UI-10; UI-11 changes no application source. No masks or automatic acceptance of differences.',comparisons},null,2));
console.log(JSON.stringify({pairs:comparisons.length,dimensions_changed:comparisons.filter(x=>x.changed_pixels===null).length,nonidentical:comparisons.filter(x=>x.changed_pixels).length,changed_pixels:comparisons.reduce((s,x)=>s+(x.changed_pixels||0),0)}));

const fs=require('node:fs'),path=require('node:path'),{PNG}=require(path.resolve('.tools/node_modules/pngjs')),out='docs/ui-ux/evidencias/ui-10';
const rows=JSON.parse(fs.readFileSync(out+'/pixels.json')).comparisons;
console.log(JSON.stringify({mobile_ids:[...new Set(rows.filter(x=>x.before.endsWith('-320.png')).map(x=>x.before.replace(/^(chrome|edge)-before-/,'').replace(/-(light|dark)-320.png$/,'')))]}));
const details=[];
for(const row of rows.filter(x=>x.changed_pixels)){
 const a=PNG.sync.read(fs.readFileSync(out+'/'+row.before)),b=PNG.sync.read(fs.readFileSync(out+'/'+row.after)),changes=[];
 for(let i=0;i<a.data.length;i+=4)if(a.data.slice(i,i+4).compare(b.data.slice(i,i+4)))changes.push({x:(i/4)%a.width,y:Math.floor(i/4/a.width),before:[...a.data.slice(i,i+4)],after:[...b.data.slice(i,i+4)]});
 details.push({file:row.before,changes});
}
fs.writeFileSync(out+'/pixel-details.json',JSON.stringify(details,null,2));console.log(JSON.stringify(details));

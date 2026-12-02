// Deterministic 3D coordinates, independent of UI. No synthetic study links.
const golden=Math.PI*(3-Math.sqrt(5));
export function universeModel(data){
 const studies=[...data.studies].sort((a,b)=>a.id.localeCompare(b.id)),by=new Map(studies.map(a=>[a.id,a]));
 if(!by.has('EST-000'))throw Error('missing foundation');
 const depth=id=>{let n=0,seen=new Set();while(id!=='EST-000'){if(seen.has(id)||!by.has(id))throw Error('invalid hierarchy');seen.add(id);id=by.get(id).parent;n++}return n};
 const tiers=new Map();for(const a of studies){const d=depth(a.id);if(!tiers.has(d))tiers.set(d,[]);tiers.get(d).push(a)}
 const nodes=[],points=new Map();
 for(const [d,tier] of tiers)for(const [i,a] of tier.entries()){
   const y=1-2*(i+.5)/tier.length,rad=Math.sqrt(1-y*y),angle=i*golden+d*.65,r=d?110+48*d:0;
   const p={id:a.id,type:'study',title:a.title,x:r*rad*Math.cos(angle),y:r*y,z:r*rad*Math.sin(angle),depth:d};nodes.push(p);points.set(p.id,p)
 }
 const edges=[];
 for(const a of studies)if(a.parent&&by.has(a.parent))edges.push({source:a.parent,target:a.id,kind:'hierarchy',label:'Hierarquia editorial'});
 const unique=new Set();for(const e of data.relations||[]){if(!by.has(e.source)||!by.has(e.target)||e.source===e.target||!['documentada','hipotese'].includes(e.kind))continue;
 const key=[e.source,e.target,e.kind,e.label].join('|');if(unique.has(key))continue;unique.add(key);edges.push({...e})}
 const groups=new Map();for(const p of data.ports){if(!by.has(p.owner)||p.state==='discarded')continue;if(!groups.has(p.owner))groups.set(p.owner,[]);groups.get(p.owner).push(p)}
 for(const [owner,ports] of groups){const a=points.get(owner);ports.sort((a,b)=>a.id.localeCompare(b.id));for(const [i,p] of ports.entries()){
   if(p.state==='linked'&&by.has(p.target)&&p.target!==owner){edges.push({source:owner,target:p.target,kind:'linked',label:p.title,portId:p.id});continue}
   const y=1-2*(i+.5)/ports.length,rad=Math.sqrt(1-y*y),angle=i*golden+.45,r=54+Math.floor(i/12)*16;
   nodes.push({id:p.id,type:'port',owner,title:p.title,state:p.state,x:a.x+r*rad*Math.cos(angle),y:a.y+r*y,z:a.z+r*rad*Math.sin(angle)});
   edges.push({source:owner,target:p.id,kind:'port',label:p.title});
 }}
 return {nodes,edges};
}
export function project(p,yaw,pitch,zoom,width,height){
 const x=p.x*Math.cos(yaw)+p.z*Math.sin(yaw),z=-p.x*Math.sin(yaw)+p.z*Math.cos(yaw);
 const y=p.y*Math.cos(pitch)-z*Math.sin(pitch),depth=p.y*Math.sin(pitch)+z*Math.cos(pitch),s=850/Math.max(250,850-depth);
 return {...p,s,depth,sx:width/2+x*s*zoom,sy:height/2+y*s*zoom};
}

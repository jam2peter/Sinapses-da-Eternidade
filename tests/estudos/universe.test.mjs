import test from 'node:test';
import assert from 'node:assert/strict';
import {universeModel,project} from '../../deployments/estudos-organizacao/universe-model.mjs';
test('universe projects only active studies and real relations; open and linked ports differ',()=>{
 const data={studies:[{id:'EST-000',title:'Root',parent:null},{id:'EST-008',title:'Creation',parent:'EST-000'},{id:'EST-024',title:'Fall',parent:'EST-008'}],relations:[{source:'EST-008',target:'EST-024',kind:'hipotese',label:'Known'},{source:'EST-024',target:'EST-999',kind:'documentada',label:'Hidden'}],ports:[{id:'EST-024-P001',owner:'EST-024',state:'open',title:'Open'},{id:'EST-024-P002',owner:'EST-024',state:'linked',target:'EST-008',title:'Linked'},{id:'EST-099-P001',owner:'EST-099',state:'open',title:'Inactive'}]};
 const g=universeModel(data);assert.equal(g.nodes.length,4);assert.equal(g.edges.length,5);assert.equal(g.edges.filter(e=>e.kind==='linked').length,1);assert.deepEqual(g.nodes[0],{id:'EST-000',type:'study',title:'Root',x:0,y:0,z:0,depth:0});
 const p=g.nodes[2];const a=project(p,0,0,1,800,600),b=project(p,1,.5,1,800,600);assert.notDeepEqual([a.sx,a.sy],[b.sx,b.sy]);assert.ok(Number.isFinite(b.sx));
});

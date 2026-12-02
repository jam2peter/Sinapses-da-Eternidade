const $=s=>document.querySelector(s),node=(t,txt='',cls='')=>{const x=document.createElement(t);x.textContent=txt;if(cls)x.className=cls;return x};
const makeLink=(a,standalone=false)=>{const l=node('a',a.id+' · '+a.title);l.href=a.id==='EST-000'?(standalone?'#estudo-central':'#alicerce'):(standalone?'../estudos/':'')+'#estudo/'+a.slug;return l};
// Keep the single navigation entry available even if the graph or API cannot load.
const main=$('#principal');let panel=null,tab=null;
if(main){
 panel=node('section','','syn-network');panel.id='sinapses';panel.hidden=true;
 panel.append(node('h2','Sinapses — Rede de investigação'),node('p','Carregando o Universo neural…'));main.append(panel);
 tab=$('.portal-nav a[href="#mapa"]')||node('a','Sinapses','portal-tab');
 tab.href='#sinapses';tab.textContent='Sinapses';if(!tab.parentNode)$('.portal-nav')?.append(tab);
 for(const a of document.querySelectorAll('.portal-nav a[href="#sinapses"]'))if(a!==tab)a.remove();
 function route(){if(location.hash==='#mapa')history.replaceState(null,'',location.pathname+location.search+'#sinapses');
 const show=location.hash==='#sinapses';
 if(location.hash.startsWith('#estudo/')&&!panel.hidden)return;
 panel.hidden=!show;if(show){for(const e of main.children)if(e!==panel)e.hidden=true;for(const a of document.querySelectorAll('.portal-nav a'))a.removeAttribute('aria-current');tab.setAttribute('aria-current','page');window.scrollTo(0,0)}else tab.removeAttribute('aria-current');}
 window.addEventListener('hashchange',route);route();
}
fetch('../estudos-organizacao/synapses-api.php',{cache:'no-store'}).then(r=>{if(!r.ok)throw Error('sinapses');return r.json()}).then(async data=>{
 const by=new Map(data.studies.map(s=>[s.id,s])),standalone=!$('#principal'),norm=s=>s.normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();
 function card(p){const d=node('article','','syn-port'),summary=node('small',p.id+' · '+data.states[p.state]+' · '+p.kind);d.append(summary,node('h4',p.title),node('p',p.question));const tags=node('div','','syn-tags');for(const t of p.tags)tags.append(node('span',t));d.append(tags);if(p.answer)d.append(node('p',p.answer));if(p.target&&by.has(p.target))d.append(makeLink(by.get(p.target),standalone));if(p.state==='open'||p.state==='investigating'){const b=node('button','Preparar investigação','button button-outline');b.type='button';b.addEventListener('click',()=>{const req=$('#request-topic');if(req){req.value=p.title;$('#request-notes').value=p.id+' — '+p.question+' | Tags: '+p.tags.join(', ');$('#request-dialog').showModal();}else{const a=document.createElement('a');a.href='../estudos/#sinapses';a.click()}});d.append(b)}return d}
 function section(owner){const s=node('section','','syn-article');s.append(node('h2','Sinapses · Portas de derivação'));const ps=data.ports.filter(p=>p.owner===owner);if(!ps.length)s.append(node('p','Nenhuma porta cadastrada neste estudo.'));else for(const p of ps)s.append(card(p));return s;}
 if(main){
   panel.replaceChildren(node('h2','Sinapses — Rede de investigação'),node('p','Cada estudo é um núcleo de conhecimento. Portas representam perguntas, não conclusões. A hierarquia editorial e as ligações entre estudos são distintas.'));
   const filter=node('input');filter.type='search';filter.placeholder='Buscar pergunta, estudo ou tag';filter.setAttribute('aria-label','Buscar sinapses');const state=node('select');state.setAttribute('aria-label','Estado da porta');for(const [k,v] of [['all','Todos os estados'],...Object.entries(data.states).filter(([k])=>k!=='discarded')]){const o=node('option',v);o.value=k;state.append(o)}
   const controls=node('div','','syn-tools');controls.append(filter,state);panel.append(controls);const universe=node('div','','syn-universe-host');panel.append(universe);const result=node('div');panel.append(result);
   try{const {mountUniverse}=await import('./universe-v381.js');mountUniverse(universe,data,{card,makeLink,filter,state});}catch(e){universe.append(node('p','Mapa indisponível. As portas permanecem acessíveis abaixo.'));console.error('universe',e);}
   const tree=node('details','','org-tree');tree.append(node('summary','Árvore hierárquica dos estudos'));
   function branch(id,seen=new Set()){if(seen.has(id)||!by.has(id))return null;const li=node('li');li.append(makeLink(by.get(id)));const children=data.studies.filter(a=>a.parent===id);if(children.length){const list=node('ul');for(const child of children){const item=branch(child.id,new Set(seen).add(id));if(item)list.append(item)}li.append(list)}return li;}
   const roots=node('ul'),root=branch('EST-000');if(root)roots.append(root);tree.append(roots);universe.after(tree);
   function render(){const q=norm(filter.value),rows=data.ports.filter(p=>(state.value==='all'||p.state===state.value)&&norm([p.title,p.question,p.id,...p.tags,by.get(p.owner)?.title||''].join(' ')).includes(q));result.replaceChildren(node('p',rows.length+' portas de investigação'));const groups=new Map();for(const p of rows){if(!groups.has(p.owner))groups.set(p.owner,[]);groups.get(p.owner).push(p)}for(const [id,ps] of groups){const group=node('section','','syn-neuron');group.append(makeLink(by.get(id)));const grid=node('div','','syn-grid');ps.forEach(p=>grid.append(card(p)));group.append(grid);result.append(group)}}
   filter.addEventListener('input',render);state.addEventListener('change',render);render();
   const body=$('#article-content');if(body){const append=()=>{const slug=location.hash.startsWith('#estudo/')?location.hash.slice(8):null;const a=data.studies.find(x=>x.slug===slug);if(a&&body.querySelector('#article-title')&&!body.querySelector('.syn-article'))body.append(section(a.id));};new MutationObserver(append).observe(body,{childList:true});append();}
 }
 const attachFoundation=()=>{const b=$('#estudo-central');if(b&&!b.querySelector('.syn-article'))b.append(section('EST-000'))};const anchor=main?$('#alicerce'):document.body;if(anchor){new MutationObserver(attachFoundation).observe(anchor,{childList:true,subtree:true});attachFoundation();}
}).catch(e=>{if(panel){panel.replaceChildren(node('h2','Sinapses'),node('p','Não foi possível carregar a rede. Recarregue a página para tentar novamente.'));}console.error('synapses_load_failed',e);});

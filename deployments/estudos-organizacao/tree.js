const map=document.getElementById('mapa');
if(map){
 const box=document.createElement('section');box.className='org-tree';const title=document.createElement('h2');title.textContent='Árvore do conhecimento';box.append(title);
 const intro=document.createElement('p');intro.textContent='Hierarquia editorial — a Eternidade é a raiz. As ligações transversais permanecem no mapa.';box.append(intro);map.prepend(box);
 fetch('../estudos-acervo/index.php?view=catalog',{cache:'no-store'}).then(r=>{if(!r.ok)throw Error('catalog');return r.json()}).then(c=>{
  const all=[c.foundation,...c.articles].filter(Boolean),by=new Map(all.map(a=>[a.id,a])),parents=c.organization?.parents||{};
  function branch(id,seen=new Set()){
   if(seen.has(id)||!by.has(id))return null;const next=new Set(seen).add(id),a=by.get(id),li=document.createElement('li'),link=document.createElement('a');link.href=id==='EST-000'?'#alicerce':'#estudo/'+a.slug;link.textContent=a.id+' · '+a.title;li.append(link);
   const children=all.filter(x=>x.id!==id&&parents[x.id]===id);if(children.length){const ul=document.createElement('ul');for(const child of children){const row=branch(child.id,next);if(row)ul.append(row)}li.append(ul)}return li;
  }
  const ul=document.createElement('ul'),root=branch('EST-000');if(root)ul.append(root);box.append(ul);
  const alias=()=>{const slug=location.hash.startsWith('#estudo/')?location.hash.slice(8):null;const target=slug&&c.organization?.aliases?.[slug];if(typeof target==='string'&&target!==slug)location.replace('#estudo/'+target);};window.addEventListener('hashchange',alias);alias();
 }).catch(()=>{intro.textContent='Árvore temporariamente indisponível.'});
}

import {universeModel,project} from './universe-model-v381.js';
const NS='http://www.w3.org/2000/svg';
const html=(tag,txt='',cls='')=>{const e=document.createElement(tag);e.textContent=txt;if(cls)e.className=cls;return e};
const svg=(tag,attrs={})=>{const e=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))e.setAttribute(k,String(v));return e};
const norm=s=>String(s).normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();
const style={hierarchy:['#c6ae75','',1.4,'Hierarquia'],documentada:['#69c5b5','',1.7,'Documentada'],hipotese:['#82b5aa','5 5',1.3,'Hipótese'],linked:['#a6d58c','',2.2,'Porta vinculada'],port:['#e9a459','3 5',1.4,'Porta aberta / em estudo']};
export function mountUniverse(host,data,ui){
 const graph=universeModel(data),by=new Map(data.studies.map(a=>[a.id,a])),ports=new Map(data.ports.map(p=>[p.id,p]));
 const css=html('link');css.rel='stylesheet';css.href='../estudos-organizacao/universe-v380.css';document.head.append(css);
 const wrap=html('section','','universe-wrap');host.append(wrap);
 const head=html('div','','universe-head');head.append(html('div','UNIVERSO NEURAL · 3D','universe-kicker'),html('h3','Da Eternidade às novas descobertas'));wrap.append(head);
 const controls=html('div','','universe-controls'),makeButton=(label,fn)=>{const b=html('button',label);b.type='button';b.addEventListener('click',fn);controls.append(b);return b};
 let yaw=.35,pitch=-.22,zoom=1,selected='EST-000',focus=false,showLabels=true,drag=null,w=900,h=560,raf=0;
 const flags={hierarchy:true,documentada:true,hipotese:true,linked:true,port:true};
 const sel=html('select');sel.setAttribute('aria-label','Selecionar estudo no universo');for(const a of data.studies){const o=html('option',a.id+' · '+a.title);o.value=a.id;sel.append(o)}sel.value=selected;controls.append(sel);
 sel.addEventListener('change',()=>choose(sel.value));
 makeButton('−',()=>changeZoom(.85)).setAttribute('aria-label','Afastar');makeButton('+',()=>changeZoom(1.18)).setAttribute('aria-label','Aproximar');
 makeButton('↶',()=>{yaw-=.3;schedule()}).setAttribute('aria-label','Girar esquerda');makeButton('↷',()=>{yaw+=.3;schedule()}).setAttribute('aria-label','Girar direita');
 makeButton('Restaurar',()=>{yaw=.35;pitch=-.22;zoom=1;focus=false;focusButton.setAttribute('aria-pressed','false');schedule()});
 const focusButton=makeButton('Vizinhança',()=>{focus=!focus;focusButton.setAttribute('aria-pressed',String(focus));schedule()});focusButton.setAttribute('aria-pressed','false');
 const labelsButton=makeButton('Rótulos',()=>{showLabels=!showLabels;labelsButton.setAttribute('aria-pressed',String(showLabels));schedule()});labelsButton.setAttribute('aria-pressed','true');
 makeButton('Tela cheia',()=>{if(document.fullscreenElement)document.exitFullscreen?.().catch(()=>{});else if(wrap.requestFullscreen)wrap.requestFullscreen().catch(()=>{});else {wrap.classList.toggle('universe-expanded');schedule()}});
 wrap.append(controls);
 const legend=html('div','','universe-legend');for(const [kind,[color,dash,,label]] of Object.entries(style)){const l=html('label'),check=html('input');check.type='checkbox';check.checked=true;check.addEventListener('change',()=>{flags[kind]=check.checked;schedule()});const sw=svg('svg',{width:24,height:12,'aria-hidden':'true'});sw.append(svg('line',{x1:1,y1:6,x2:23,y2:6,stroke:color,'stroke-width':2,'stroke-dasharray':dash}));l.append(check,sw,document.createTextNode(label));legend.append(l)}wrap.append(legend);
 const viewport=html('div','','universe-viewport'),canvas=svg('svg',{role:'group','aria-label':'Mapa neural tridimensional de estudos e portas',viewBox:'0 0 900 560'});viewport.append(canvas);wrap.append(viewport);
 const hint=html('p','Arraste para girar · use +/− para aproximar · toque em um núcleo ou porta para explorar.','universe-hint');wrap.append(hint);
 const count=html('p','','universe-count');count.setAttribute('role','status');wrap.append(count);
 const detail=html('section','','universe-detail');wrap.append(detail);
 const graphIds=new Set(graph.nodes.map(n=>n.id)),radius=Math.max(150,...graph.nodes.map(p=>Math.hypot(p.x,p.y,p.z)));
 const visiblePorts=()=>{const q=norm(ui.filter.value),state=ui.state.value;return new Set(data.ports.filter(p=>(state==='all'||p.state===state)&&norm([p.id,p.title,p.question,...p.tags,by.get(p.owner)?.title||''].join(' ')).includes(q)).map(p=>p.id))};
 function choose(id){selected=id;sel.value=ports.get(id)?.owner||id;renderDetail();schedule()}
 function changeZoom(m){zoom=Math.max(.45,Math.min(3.5,zoom*m));schedule()}
 function schedule(){if(!raf)raf=requestAnimationFrame(()=>{raf=0;draw()})}
 function renderDetail(){
  detail.replaceChildren();const p=ports.get(selected),a=by.get(p?.owner||selected);if(!a)return;
  const top=html('div','','universe-detail-head');top.append(html('small',a.id),html('h4',a.title),ui.makeLink(a));detail.append(top);
  if(p){detail.append(ui.card(p));return}
  const connections=graph.edges.filter(e=>e.kind!=='port'&&(e.source===a.id||e.target===a.id));const ps=data.ports.filter(p=>p.owner===a.id);
  detail.append(html('p',connections.length+' ligações configuradas / hierárquicas · '+ps.length+' portas de investigação'));
  const rel=html('details');rel.append(html('summary','Conexões do estudo'));for(const e of connections){const other=by.get(e.source===a.id?e.target:e.source);if(!other)continue;const line=html('p'),b=html('button',other.id+' · '+other.title);b.type='button';b.addEventListener('click',()=>choose(other.id));line.append(b,document.createTextNode(' — '+style[e.kind][3]+': '+e.label));rel.append(line)}detail.append(rel);
  const list=html('div','','universe-port-list');for(const p of ps){const b=html('button',p.title+' · '+data.states[p.state]);b.type='button';b.addEventListener('click',()=>choose(p.id));list.append(b)}detail.append(list);
  const admin=html('a','Gerenciar portas no Studio ↗');admin.href='../estudos-admin/?organization=1&synapses=1';detail.append(admin);
 }
 function draw(){
  const width=viewport.clientWidth||900;w=Math.max(320,width);h=Math.max(420,Math.min(650,w*.68));if(document.fullscreenElement===wrap)h=Math.max(420,window.innerHeight-230);canvas.setAttribute('viewBox','0 0 '+w+' '+h);
  const scale=Math.min(w,h)*.40/radius*zoom,active=ports.get(selected)?.owner||selected,visible=visiblePorts(),q=norm(ui.filter.value);
  const matched=new Set(data.studies.filter(a=>norm([a.id,a.title,...a.tags].join(' ')).includes(q)).map(a=>a.id));for(const id of visible){const p=ports.get(id);if(p)matched.add(p.owner)}
  const near=new Set([active]);for(const e of graph.edges){if(e.source===active)near.add(e.target);if(e.target===active)near.add(e.source)}
  const displayed=graph.nodes.filter(n=>(!focus||near.has(n.id)||n.id==='EST-000')&&(n.type==='study'||(flags.port&&visible.has(n.id))));
  const coords=new Map(displayed.map(p=>[p.id,project(p,yaw,pitch,scale,w,h)]));
  const frag=document.createDocumentFragment(),defs=svg('defs');for(const [id,colors] of [['uSphere',['#e9d69b','#6b8858','#183a30']],['uRoot',['#fff2bc','#c4a66a','#385e43']]]){const g=svg('radialGradient',{id,cx:'32%',cy:'28%',r:'78%'});for(const [i,color] of colors.entries())g.append(svg('stop',{offset:[0,.4,1][i],'stop-color':color}));defs.append(g)}frag.append(defs);
  for(let i=0;i<85;i++)frag.append(svg('circle',{cx:(i*137.53+19)%w,cy:(i*79.79+37)%h,r:i%11===0?1.2:.55,fill:'#c2d4b3',opacity:i%11===0?.5:.2}));
  for(const a of [-40,0,40])frag.append(svg('ellipse',{cx:w/2,cy:h/2,rx:Math.min(w,h)*.43*zoom,ry:Math.min(w,h)*.18*zoom,transform:'rotate('+a+' '+w/2+' '+h/2+')',stroke:'#557d65','stroke-opacity':.19,fill:'none'}));
  let edgeCount=0;for(const e of graph.edges){if(!flags[e.kind]||!coords.has(e.source)||!coords.has(e.target)||(e.portId&&!visible.has(e.portId)))continue;const a=coords.get(e.source),b=coords.get(e.target),hit=e.source===active||e.target===active||e.target===selected,st=style[e.kind];const line=svg('line',{x1:a.sx,y1:a.sy,x2:b.sx,y2:b.sy,stroke:st[0],'stroke-width':hit?st[2]+.8:st[2],'stroke-dasharray':st[1],opacity:hit?.92:(q?.12:e.kind==='hierarchy'?.55:.20),'data-edge-kind':e.kind});line.append(svg('title'));line.firstChild.textContent=st[3]+': '+e.label;frag.append(line);edgeCount++}
  const ordered=[...coords.values()].sort((a,b)=>a.depth-b.depth);
  for(const p of ordered){
   const isPort=p.type==='port',root=p.id==='EST-000',hit=p.id===selected||p.id===active,r=isPort?Math.max(4,5*p.s):root?27:Math.max(8,Math.min(17,11*p.s)),match=!q||matched.has(p.owner||p.id);
   const g=svg('g',{transform:'translate('+p.sx+' '+p.sy+')','data-node-id':p.id,role:'button','aria-label':p.id+' · '+p.title,tabindex:0,opacity:match?1:.2,class:'universe-node'});
   const title=svg('title');title.textContent=p.id+' · '+p.title;g.append(title);
   if(hit||root)g.append(svg('circle',{r:r+7,fill:'#e3c47a','fill-opacity':.1,stroke:'#e3c47a','stroke-opacity':.6}));
   g.append(svg('circle',{r,fill:isPort?'#173226':root?'url(#uRoot)':'url(#uSphere)',stroke:isPort?(p.state==='answered'?'#9fcea1':'#e9a459'):'#ddc78d','stroke-width':hit?2:1,'stroke-dasharray':isPort&&p.state!=='answered'?'2 2':''}));
   if(root||isPort){const t=svg('text',{y:root?7:3,'text-anchor':'middle',fill:root?'#fff5da':'#e9a459','font-size':root?26:9});t.textContent=root?'∞':p.state==='answered'?'✓':'+';g.append(t)}
   if(root||hit||(showLabels&&!isPort&&w>=600)||(isPort&&p.owner===active)){const t=svg('text',{y:r+12,'text-anchor':'middle',fill:'#f5e7c7','font-size':root?13:10,class:'universe-label'});t.textContent=root?'ETERNIDADE':p.title.length>27?p.title.slice(0,25)+'…':p.title;g.append(t)}
   g.addEventListener('click',()=>{if(!drag?.moved)choose(p.id)});g.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();choose(p.id)}});frag.append(g);
  }
  canvas.replaceChildren(frag);count.textContent=displayed.filter(n=>n.type==='study').length+' estudos visíveis · '+edgeCount+' ligações · '+displayed.filter(n=>n.type==='port').length+' portas sem vínculo';
 }
 canvas.addEventListener('pointerdown',e=>{if(e.button!==0)return;drag={x:e.clientX,y:e.clientY,moved:false,id:e.pointerId};});
 canvas.addEventListener('pointermove',e=>{if(!drag||drag.id!==e.pointerId)return;const dx=e.clientX-drag.x,dy=e.clientY-drag.y;if(Math.abs(dx)+Math.abs(dy)>2){drag.moved=true;canvas.setPointerCapture(e.pointerId);yaw+=dx*.008;pitch=Math.max(-1.5,Math.min(1.5,pitch+dy*.008));drag.x=e.clientX;drag.y=e.clientY;schedule()}});
 const end=()=>{if(drag?.moved)setTimeout(()=>{drag=null},0);else drag=null};canvas.addEventListener('pointerup',end);canvas.addEventListener('pointercancel',end);
 canvas.addEventListener('wheel',e=>{if(e.ctrlKey||e.metaKey){e.preventDefault();changeZoom(e.deltaY>0?.9:1.1)}},{passive:false});
 ui.filter.addEventListener('input',schedule);ui.state.addEventListener('change',schedule);new ResizeObserver(schedule).observe(viewport);document.addEventListener('fullscreenchange',schedule);
 renderDetail();schedule();
}

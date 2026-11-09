import {shapeDefinition,LENGTH_UNITS,calculate} from '../shared/engines/perimeter.js?v=11';
const NS='http://www.w3.org/2000/svg';
export function visualModel(input,active=null){
 let definition;try{definition=shapeDefinition(input.shape,input.measurement||'radius');}catch{return null;}
 const dimensions=definition.fields.map(([key,name,symbol])=>{const raw=input[key],n=typeof raw==='string'&&raw.trim()!==''?Number(raw):typeof raw==='number'?raw:NaN,valid=Number.isFinite(n)&&n>0&&n<=1e9&&Object.hasOwn(LENGTH_UNITS,input.unit);const compact=valid?(n>=1e6||n<.001?n.toExponential(3).replace(/\.?(0+)(?=e)/,'').replace('e+','e'):String(Number(n.toPrecision(8)))):null;return {key,name,symbol,valid,display:valid?`${compact} ${input.unit}`:'Enter value',active:active===key};});
 let sides=null;if(input.shape==='regular_polygon'){const n=Number(input.sides);sides=Number.isInteger(n)&&n>=3&&n<=100?n:null;}
 let geometryError='';try{const numeric={...input};for(const d of dimensions)numeric[d.key]=Number(input[d.key]);numeric.sides=Number(input.sides);calculate(numeric);}catch(e){geometryError=e.message;}
 return {geometryError,sides,shape:input.shape,name:definition.name,formula:definition.formula,help:definition.help,dimensions,valid:dimensions.every(d=>d.valid)&&!geometryError,active:dimensions.find(d=>d.active)?.name||null};
}
function node(tag,attrs={},text){const el=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));if(text!==undefined)el.textContent=text;return el;}
function line(parent,x1,y1,x2,y2,attrs={}){parent.append(node('line',{x1,y1,x2,y2,...attrs}));}
function dimension(svg,model,key,points,label,rotation=0){
 const d=model.dimensions.find(x=>x.key===key);if(!d)return;
 const group=node('g',{'data-dimension':key,class:`rc-perimeter-dimension${d.active?' is-active':''}${d.valid?'':' is-invalid'}`});
 line(group,...points,{'marker-start':'url(#rc-perimeter-arrow)','marker-end':'url(#rc-perimeter-arrow)'});
 const text=node('text',{x:label[0],y:label[1],'text-anchor':'middle',...(rotation?{transform:`rotate(${rotation} ${label[0]} ${label[1]})`}:{})});text.append(node('tspan',{class:'rc-perimeter-symbol'},d.symbol),node('tspan',{class:'rc-perimeter-value'},` = ${d.valid?d.display:'—'}`));group.append(text);svg.append(group);
}
export function buildSvg(model){
 const svg=node('svg',{viewBox:'0 0 360 270',class:'rc-perimeter-svg',role:'img','aria-labelledby':'rc-perimeter-title rc-perimeter-desc',preserveAspectRatio:'xMidYMid meet'});
 svg.append(node('title',{id:'rc-perimeter-title'},`${model.name}: dimension diagram`),node('desc',{id:'rc-perimeter-desc'},`${model.dimensions.map(d=>`${d.name}: ${d.display}`).join('; ')}. ${model.help} Not to scale.`));
 const defs=node('defs'),marker=node('marker',{id:'rc-perimeter-arrow',viewBox:'0 0 10 10',refX:5,refY:5,markerWidth:5,markerHeight:5,orient:'auto-start-reverse'});marker.append(node('path',{d:'M0 0 L10 5 L0 10 z',fill:'context-stroke'}));defs.append(marker);svg.append(defs);
 const body=node('g',{class:'rc-perimeter-solid'});svg.append(body);
 const polygon=points=>body.append(node('polygon',{points}));
 if(model.shape==='rectangle'){
  body.append(node('rect',{x:70,y:70,width:200,height:120,rx:2}));dimension(svg,model,'length',[70,220,270,220],[170,249]);dimension(svg,model,'width',[300,70,300,190],[324,130],-90);
 }else if(model.shape==='square'){
  body.append(node('rect',{x:100,y:55,width:140,height:140,rx:2}));dimension(svg,model,'side',[100,220,240,220],[170,248]);
 }else if(model.shape==='triangle'){
  polygon('75,195 155,65 275,195');dimension(svg,model,'side_a',[55,181,135,51],[75,112],-58);dimension(svg,model,'side_b',[174,52,294,182],[265,108],47);dimension(svg,model,'side_c',[75,222,275,222],[175,250]);
 }else if(model.shape==='circle'){
  body.append(node('circle',{cx:170,cy:130,r:80}),node('circle',{cx:170,cy:130,r:3,class:'rc-perimeter-center'}));
  if(model.dimensions[0].key==='diameter')dimension(svg,model,'diameter',[90,130,250,130],[170,112]);else dimension(svg,model,'radius',[170,130,250,130],[217,112]);
 }else if(model.shape==='parallelogram'){
  polygon('110,65 280,65 240,190 70,190');dimension(svg,model,'side_a',[70,222,240,222],[155,250]);dimension(svg,model,'side_b',[305,75,265,200],[321,145],-72);
 }else if(model.shape==='rhombus'){
  polygon('180,45 280,130 180,215 80,130');dimension(svg,model,'side',[199,30,299,115],[275,58],40);
 }else if(model.shape==='regular_polygon'){
  const n=model.sides||6,points=Array.from({length:n},(_,i)=>{const t=-Math.PI/2+Math.PI/n+2*Math.PI*i/n;return [180+85*Math.cos(t),130+85*Math.sin(t)];});polygon(points.map(p=>p.join(',')).join(' '));
  const p1=points[0],p2=points[1],mid=[(p1[0]+p2[0])/2,(p1[1]+p2[1])/2];dimension(svg,model,'side',[...p1,...p2],[mid[0]+37,mid[1]+3]);

 }
 return svg;
}
function init(){
 const root=document.querySelector('#calculator-tool[data-engine="perimeter"]');if(!root)return;
 const panel=root.querySelector('.input-panel'),form=root.querySelector('#calculator-inputs');if(!panel||!form||panel.querySelector('.rc-perimeter-visual'))return;
 const figure=document.createElement('figure');figure.className='rc-perimeter-visual';figure.setAttribute('aria-label','Perimeter shape diagram');
 const head=document.createElement('div');head.className='rc-perimeter-visual-head';const name=document.createElement('strong'),toggle=document.createElement('button');toggle.type='button';toggle.textContent='Hide diagram';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-controls','rc-perimeter-drawing');head.append(name,toggle);
 const drawing=document.createElement('div');drawing.id='rc-perimeter-drawing';const image=document.createElement('div'),legend=document.createElement('dl'),formula=document.createElement('p'),caption=document.createElement('p'),status=document.createElement('p');legend.className='rc-perimeter-legend';formula.className='rc-perimeter-formula';caption.className='rc-perimeter-caption';status.className='rc-perimeter-focus';status.setAttribute('role','status');drawing.append(image,legend,formula,caption,status);figure.append(head,drawing);form.before(figure);panel.classList.add('rc-has-perimeter-visual');let active=null;
 function render(){
  const inputs={};for(const el of form.querySelectorAll('input[name],select[name]'))inputs[el.name]=el.value;
  const model=visualModel(inputs,active);image.replaceChildren();legend.replaceChildren();
  if(!model){name.textContent='Shape diagram';caption.textContent='No diagram is available for this shape.';formula.textContent='';status.textContent='';return;}
  name.textContent=model.shape==='regular_polygon'?`${model.name}${model.sides?' ('+model.sides+' sides)':''}`:model.name;image.append(buildSvg(model));legend.dataset.count=String(model.dimensions.length);
  for(const dim of model.dimensions){const div=document.createElement('div');div.dataset.dimensionLabel=dim.key;div.className=`${dim.active?'is-active ':''}${dim.valid?'':'is-invalid'}`;const term=document.createElement('dt'),value=document.createElement('dd');term.textContent=dim.name.includes(` ${dim.symbol}`)?dim.name:`${dim.name} (${dim.symbol})`;value.textContent=dim.display;div.append(term,value);legend.append(div);}
  formula.textContent=model.formula;caption.textContent=`Not to scale. ${model.help}${model.shape==='regular_polygon'&&model.sides===null?' Enter a whole number of sides from 3 to 100; preview shows 6.':''}${model.geometryError?' '+model.geometryError:''}`;const message=model.active?`Editing: ${model.active}`:'';if(status.textContent!==message)status.textContent=message;
 }
 toggle.addEventListener('click',()=>{drawing.hidden=!drawing.hidden;toggle.textContent=drawing.hidden?'Show diagram':'Hide diagram';toggle.setAttribute('aria-expanded',String(!drawing.hidden));});
 form.addEventListener('input',render);form.addEventListener('change',render);form.addEventListener('focusin',e=>{active=e.target.name||null;render();});form.addEventListener('focusout',()=>queueMicrotask(()=>{active=document.activeElement?.form===form?document.activeElement.name:null;render();}));form.addEventListener('reset',()=>setTimeout(()=>{active=null;render();},0));render();
}
if(typeof document!=='undefined')init();

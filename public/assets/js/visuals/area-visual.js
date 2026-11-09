import {shapeDefinition,LENGTH_UNITS} from '../shared/engines/area.js?v=10';
const NS='http://www.w3.org/2000/svg';
export function visualModel(input,active=null){
 let definition;try{definition=shapeDefinition(input.shape,input.measurement||'radius');}catch{return null;}
 const dimensions=definition.fields.map(([key,name,symbol])=>{const raw=input[key],n=typeof raw==='string'&&raw.trim()!==''?Number(raw):typeof raw==='number'?raw:NaN,valid=Number.isFinite(n)&&n>0&&n<=1e9&&Object.hasOwn(LENGTH_UNITS,input.unit);const compact=valid?(n>=1e6||n<.001?n.toExponential(3).replace(/\.?(0+)(?=e)/,'').replace('e+','e'):String(Number(n.toPrecision(8)))):null;return {key,name,symbol,valid,display:valid?`${compact} ${input.unit}`:'Enter value',active:active===key};});
 return {shape:input.shape,name:definition.name,formula:definition.formula,help:definition.help,dimensions,valid:dimensions.every(d=>d.valid),active:dimensions.find(d=>d.active)?.name||null};
}
function node(tag,attrs={},text){const el=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));if(text!==undefined)el.textContent=text;return el;}
function line(parent,x1,y1,x2,y2,attrs={}){parent.append(node('line',{x1,y1,x2,y2,...attrs}));}
function dimension(svg,model,key,points,label,rotation=0){
 const d=model.dimensions.find(x=>x.key===key);if(!d)return;
 const group=node('g',{'data-dimension':key,class:`rc-area-dimension${d.active?' is-active':''}${d.valid?'':' is-invalid'}`});
 line(group,...points,{'marker-start':'url(#rc-area-arrow)','marker-end':'url(#rc-area-arrow)'});
 const text=node('text',{x:label[0],y:label[1],'text-anchor':'middle',...(rotation?{transform:`rotate(${rotation} ${label[0]} ${label[1]})`}:{})});text.append(node('tspan',{class:'rc-area-symbol'},d.symbol),node('tspan',{class:'rc-area-value'},` = ${d.valid?d.display:'—'}`));group.append(text);svg.append(group);
}
export function buildSvg(model){
 const svg=node('svg',{viewBox:'0 0 360 270',class:'rc-area-svg',role:'img','aria-labelledby':'rc-area-title rc-area-desc',preserveAspectRatio:'xMidYMid meet'});
 svg.append(node('title',{id:'rc-area-title'},`${model.name}: dimension diagram`),node('desc',{id:'rc-area-desc'},`${model.dimensions.map(d=>`${d.name}: ${d.display}`).join('; ')}. ${model.help} Not to scale.`));
 const defs=node('defs'),marker=node('marker',{id:'rc-area-arrow',viewBox:'0 0 10 10',refX:5,refY:5,markerWidth:5,markerHeight:5,orient:'auto-start-reverse'});marker.append(node('path',{d:'M0 0 L10 5 L0 10 z',fill:'context-stroke'}));defs.append(marker);svg.append(defs);
 const body=node('g',{class:'rc-area-solid'});svg.append(body);
 const polygon=points=>body.append(node('polygon',{points}));
 if(model.shape==='rectangle'){
  body.append(node('rect',{x:70,y:70,width:200,height:120,rx:2}));dimension(svg,model,'length',[70,220,270,220],[170,249]);dimension(svg,model,'width',[300,70,300,190],[324,130],-90);
 }else if(model.shape==='square'){
  body.append(node('rect',{x:100,y:55,width:140,height:140,rx:2}));dimension(svg,model,'side',[100,220,240,220],[170,248]);
 }else if(model.shape==='triangle'){
  polygon('70,190 170,70 270,190');body.append(node('path',{d:'M170 70 L170 190',class:'rc-area-guide'}),node('path',{d:'M170 180 L180 180 L180 190',class:'rc-area-right-angle'}));dimension(svg,model,'base',[70,218,270,218],[170,247]);dimension(svg,model,'height',[300,70,300,190],[324,130],-90);
 }else if(model.shape==='circle'){
  body.append(node('circle',{cx:170,cy:130,r:80}),node('circle',{cx:170,cy:130,r:3,class:'rc-area-center'}));
  if(model.dimensions[0].key==='diameter')dimension(svg,model,'diameter',[90,130,250,130],[170,112]);else dimension(svg,model,'radius',[170,130,250,130],[217,112]);
 }else if(model.shape==='trapezoid'){
  polygon('110,65 230,65 270,195 70,195');body.append(node('path',{d:'M170 65 L170 195',class:'rc-area-guide'}),node('path',{d:'M170 184 L181 184 L181 195',class:'rc-area-right-angle'}));dimension(svg,model,'parallel_a',[110,42,230,42],[170,25]);dimension(svg,model,'parallel_b',[70,224,270,224],[170,250]);dimension(svg,model,'height',[300,65,300,195],[324,130],-90);
 }else if(model.shape==='parallelogram'){
  polygon('100,70 280,70 240,190 60,190');body.append(node('path',{d:'M100 70 L100 190',class:'rc-area-guide'}),node('path',{d:'M100 179 L111 179 L111 190',class:'rc-area-right-angle'}));dimension(svg,model,'base',[60,220,240,220],[150,248]);dimension(svg,model,'height',[307,70,307,190],[330,130],-90);
 }else if(model.shape==='ellipse'){
  body.append(node('ellipse',{cx:170,cy:130,rx:110,ry:65}),node('path',{d:'M60 130 L280 130 M170 65 L170 195',class:'rc-area-guide'}),node('circle',{cx:170,cy:130,r:3,class:'rc-area-center'}));dimension(svg,model,'semi_a',[170,130,280,130],[230,155]);dimension(svg,model,'semi_b',[170,130,170,65],[148,92]);
 }
 return svg;
}
function init(){
 const root=document.querySelector('#calculator-tool[data-engine="area"]');if(!root)return;
 const panel=root.querySelector('.input-panel'),form=root.querySelector('#calculator-inputs');if(!panel||!form||panel.querySelector('.rc-area-visual'))return;
 const figure=document.createElement('figure');figure.className='rc-area-visual';figure.setAttribute('aria-label','Area shape diagram');
 const head=document.createElement('div');head.className='rc-area-visual-head';const name=document.createElement('strong'),toggle=document.createElement('button');toggle.type='button';toggle.textContent='Hide diagram';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-controls','rc-area-drawing');head.append(name,toggle);
 const drawing=document.createElement('div');drawing.id='rc-area-drawing';const image=document.createElement('div'),legend=document.createElement('dl'),formula=document.createElement('p'),caption=document.createElement('p'),status=document.createElement('p');legend.className='rc-area-legend';formula.className='rc-area-formula';caption.className='rc-area-caption';status.className='rc-area-focus';status.setAttribute('role','status');drawing.append(image,legend,formula,caption,status);figure.append(head,drawing);form.before(figure);panel.classList.add('rc-has-area-visual');let active=null;
 function render(){
  const inputs={};for(const el of form.querySelectorAll('input[name],select[name]'))inputs[el.name]=el.value;
  const model=visualModel(inputs,active);image.replaceChildren();legend.replaceChildren();
  if(!model){name.textContent='Shape diagram';caption.textContent='No diagram is available for this shape.';formula.textContent='';status.textContent='';return;}
  name.textContent=model.name;image.append(buildSvg(model));legend.dataset.count=String(model.dimensions.length);
  for(const dim of model.dimensions){const div=document.createElement('div');div.dataset.dimensionLabel=dim.key;div.className=`${dim.active?'is-active ':''}${dim.valid?'':'is-invalid'}`;const term=document.createElement('dt'),value=document.createElement('dd');term.textContent=dim.name.includes(` ${dim.symbol}`)?dim.name:`${dim.name} (${dim.symbol})`;value.textContent=dim.display;div.append(term,value);legend.append(div);}
  formula.textContent=model.formula;caption.textContent=`Not to scale. ${model.help}${model.valid?'':' Enter positive dimensions and choose a supported unit.'}`;const message=model.active?`Editing: ${model.active}`:'';if(status.textContent!==message)status.textContent=message;
 }
 toggle.addEventListener('click',()=>{drawing.hidden=!drawing.hidden;toggle.textContent=drawing.hidden?'Show diagram':'Hide diagram';toggle.setAttribute('aria-expanded',String(!drawing.hidden));});
 form.addEventListener('input',render);form.addEventListener('change',render);form.addEventListener('focusin',e=>{active=e.target.name||null;render();});form.addEventListener('focusout',()=>queueMicrotask(()=>{active=document.activeElement?.form===form?document.activeElement.name:null;render();}));form.addEventListener('reset',()=>setTimeout(()=>{active=null;render();},0));render();
}
if(typeof document!=='undefined')init();

// Schematic SVGs: dimensions update, shapes are explicitly not drawn to scale.
const NS='http://www.w3.org/2000/svg';
export const SHAPES={
 box:{name:'Rectangular box',fields:[['length','Length','l'],['width','Width','w'],['height','Height','h']],formula:'V = l × w × h',help:'Length, width and perpendicular height.'},
 cube:{name:'Cube',fields:[['side','Side length','s']],formula:'V = s³',help:'All edges have the same side length.'},
 cylinder:{name:'Cylinder',fields:[['radius','Radius','r'],['height','Height','h']],formula:'V = πr²h',help:'Radius goes from the center to the rim; it is half the diameter.'},
 cone:{name:'Cone',fields:[['radius','Radius','r'],['height','Perpendicular height','h']],formula:'V = (πr²h) ÷ 3',help:'Height is perpendicular to the base, not the sloping side.'},
 sphere:{name:'Sphere',fields:[['radius','Radius','r']],formula:'V = (4πr³) ÷ 3',help:'Radius goes from the center to the surface; it is half the diameter.'}
};
const UNITS=['mm','cm','m','in','ft','yd'];
export function visualModel(shape,values,unit,active=null){
 if(!Object.hasOwn(SHAPES,shape))return null;
 const meta=SHAPES[shape],validUnit=UNITS.includes(unit);
 const dimensions=meta.fields.map(([key,name,symbol])=>{
  const raw=values[key],number=typeof raw==='string'&&raw.trim()!==''?Number(raw):typeof raw==='number'?raw:NaN;
  const valid=Number.isFinite(number)&&number>0&&number<=1e9&&validUnit;
  let display='Enter value';
  if(valid){const compact=number>=1e6||number<.001?number.toExponential(3).replace(/\.?(0+)(?=e)/,'').replace('e+','e'):String(Number(number.toPrecision(8)));display=`${compact} ${unit}`;}
  return {key,name,symbol,valid,display,active:active===key};
 });
 return {shape,name:meta.name,dimensions,formula:meta.formula,help:meta.help,valid:dimensions.every(d=>d.valid),active:dimensions.find(d=>d.active)?.name||null};
}
function svgEl(tag,attrs={},text){const el=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));if(text!==undefined)el.textContent=text;return el;}
function line(parent,x1,y1,x2,y2,attrs={}){const el=svgEl('line',{x1,y1,x2,y2,...attrs});parent.append(el);return el;}
function dimension(svg,model,key,points,label,rotation=0){
 const item=model.dimensions.find(d=>d.key===key);if(!item)return;
 const group=svgEl('g',{'data-dimension':key,class:`rc-dimension${item.active?' is-active':''}${!item.valid?' is-invalid':''}`});
 const [x1,y1,x2,y2]=points;
 line(group,x1,y1,x2,y2,{'marker-start':'url(#rc-volume-arrow)','marker-end':'url(#rc-volume-arrow)'});
 const text=svgEl('text',{x:label[0],y:label[1],'text-anchor':'middle',...(rotation?{transform:`rotate(${rotation} ${label[0]} ${label[1]})`}:{})});
 text.append(svgEl('tspan',{class:'rc-dimension-symbol'},item.symbol),svgEl('tspan',{class:'rc-dimension-value'},` = ${item.valid?item.display:'—'}`));group.append(text);svg.append(group);
}
export function buildSvg(model){
 const svg=svgEl('svg',{viewBox:'0 0 360 270',class:'rc-volume-svg',role:'img','aria-labelledby':'rc-volume-svg-title rc-volume-svg-description',preserveAspectRatio:'xMidYMid meet'});
 svg.append(svgEl('title',{id:'rc-volume-svg-title'},`${model.name}: labelled dimensions`),svgEl('desc',{id:'rc-volume-svg-description'},`${model.dimensions.map(d=>`${d.name}: ${d.display}`).join('; ')}. ${model.help} Schematic, not to scale.`));
 const defs=svgEl('defs'),marker=svgEl('marker',{id:'rc-volume-arrow',viewBox:'0 0 10 10',refX:5,refY:5,markerWidth:5,markerHeight:5,orient:'auto-start-reverse'});marker.append(svgEl('path',{d:'M 0 0 L 10 5 L 0 10 z',fill:'context-stroke'}));defs.append(marker);svg.append(defs);
 const shape=svgEl('g',{class:'rc-solid'});svg.append(shape);
 const polygon=(points,cls)=>shape.append(svgEl('polygon',{points,class:cls}));
 if(model.shape==='box'){
  polygon('85,100 130,65 245,65 200,100','face-top');polygon('85,100 200,100 200,200 85,200','face-front');polygon('200,100 245,65 245,165 200,200','face-side');
  shape.append(svgEl('path',{d:'M85 200 L130 165 L245 165 M130 165 L130 65',class:'rc-hidden-edge'}));
  line(shape,85,205,85,232,{class:'rc-extension'});line(shape,200,205,200,232,{class:'rc-extension'});
  dimension(svg,model,'length',[85,225,200,225],[142.5,250]);dimension(svg,model,'width',[218,216,263,181],[284,210],-38);dimension(svg,model,'height',[59,100,59,200],[37,150],-90);
 }else if(model.shape==='cube'){
  polygon('80,80 155,40 230,80 155,120','face-top');polygon('80,80 155,120 155,205 80,165','face-front');polygon('155,120 230,80 230,165 155,205','face-side');
  shape.append(svgEl('path',{d:'M80 165 L155 125 L230 165 M155 125 L155 40',class:'rc-hidden-edge'}));
  dimension(svg,model,'side',[80,185,155,225],[100,249]);
 }else if(model.shape==='cylinder'){
  shape.append(svgEl('path',{d:'M95 65 L95 185 A75 26 0 0 0 245 185 L245 65 Z',class:'face-front'}),svgEl('ellipse',{cx:170,cy:65,rx:75,ry:26,class:'face-top'}),svgEl('path',{d:'M95 185 A75 26 0 0 1 245 185',class:'rc-hidden-edge'}),svgEl('circle',{cx:170,cy:65,r:3,class:'rc-center'}));
  line(shape,250,65,286,65,{class:'rc-extension'});line(shape,250,185,286,185,{class:'rc-extension'});
  dimension(svg,model,'radius',[170,65,245,65],[205,27]);dimension(svg,model,'height',[277,65,277,185],[302,125],-90);
 }else if(model.shape==='cone'){
  shape.append(svgEl('path',{d:'M85 195 L170 40 L255 195 A85 27 0 0 1 85 195 Z',class:'face-front'}),svgEl('path',{d:'M85 195 A85 27 0 0 1 255 195 M170 40 L170 195',class:'rc-hidden-edge'}),svgEl('circle',{cx:170,cy:195,r:3,class:'rc-center'}));
  // Right-angle marker makes perpendicular height distinct from slant height.
  shape.append(svgEl('path',{d:'M170 184 L181 184 L181 195',class:'rc-right-angle'}));
  line(shape,176,40,286,40,{class:'rc-extension'});line(shape,260,195,286,195,{class:'rc-extension'});
  dimension(svg,model,'height',[279,40,279,195],[304,117],-90);dimension(svg,model,'radius',[170,195,255,195],[215,248]);
 }else if(model.shape==='sphere'){
  shape.append(svgEl('circle',{cx:170,cy:136,r:85,class:'face-front'}),svgEl('ellipse',{cx:170,cy:136,rx:85,ry:25,class:'rc-hidden-edge'}),svgEl('ellipse',{cx:170,cy:136,rx:26,ry:85,class:'rc-meridian'}),svgEl('circle',{cx:170,cy:136,r:3,class:'rc-center'}));
  dimension(svg,model,'radius',[170,136,230.104,75.896],[246,48]);
 }
 return svg;
}
function startVisualization(){
 const root=document.querySelector('#calculator-tool[data-engine="volume"]');if(!root)return;
 const form=root.querySelector('#calculator-inputs'),panel=root.querySelector('.input-panel');if(!form||!panel||!form.elements.namedItem('shape')||panel.querySelector('.rc-volume-visual'))return;
 const figure=document.createElement('figure');figure.className='rc-volume-visual';figure.setAttribute('aria-label','Volume shape diagram');
 const header=document.createElement('div');header.className='rc-volume-visual-head';
 const name=document.createElement('strong'),toggle=document.createElement('button');toggle.type='button';toggle.textContent='Hide diagram';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-controls','rc-volume-drawing');header.append(name,toggle);
 const drawing=document.createElement('div');drawing.id='rc-volume-drawing';
 const picture=document.createElement('div');picture.className='rc-volume-picture';const legend=document.createElement('dl');legend.className='rc-volume-legend';
 const formula=document.createElement('p');formula.className='rc-volume-formula';const caption=document.createElement('p');caption.className='rc-volume-caption';
 const status=document.createElement('p');status.className='rc-volume-focus';status.setAttribute('role','status');
 drawing.append(picture,legend,formula,caption,status);figure.append(header,drawing);form.before(figure);panel.classList.add('rc-has-volume-visual');
 let active=null;
 function render(){
  const values={};for(const key of ['length','width','height','radius','side'])values[key]=form.elements.namedItem(key)?.value??'';
  const model=visualModel(form.elements.namedItem('shape').value,values,form.elements.namedItem('unit')?.value,active);
  picture.replaceChildren();legend.replaceChildren();
  if(!model){name.textContent='Shape diagram';caption.textContent='No diagram is available for this shape.';formula.textContent='';status.textContent='';return;}
  name.textContent=model.name;picture.append(buildSvg(model));legend.dataset.count=String(model.dimensions.length);
  for(const dim of model.dimensions){const item=document.createElement('div');item.className=`${dim.active?'is-active ':''}${!dim.valid?'is-invalid':''}`;item.dataset.dimensionLabel=dim.key;const term=document.createElement('dt'),value=document.createElement('dd');term.textContent=`${dim.name} (${dim.symbol})`;value.textContent=dim.display;item.append(term,value);legend.append(item);}
  formula.textContent=model.formula;caption.replaceChildren();const scale=document.createElement('span');scale.textContent='Not to scale. ';const help=document.createElement('span');help.className='rc-volume-help';help.textContent=model.help;const compact=document.createElement('span');compact.className='rc-volume-compact-help';compact.textContent={box:'Use the same unit for every dimension.',cube:'All edges are equal.',cylinder:'r = half the diameter.',cone:'h is perpendicular, not slant height.',sphere:'r = half the diameter.'}[model.shape];caption.append(scale,help,compact);if(!model.valid)caption.append(document.createTextNode(' Enter positive dimensions up to 1 billion and choose a supported unit.'));
  const next=model.active?`Editing: ${model.active}`:'';if(status.textContent!==next)status.textContent=next;
 }
 toggle.addEventListener('click',()=>{drawing.hidden=!drawing.hidden;toggle.textContent=drawing.hidden?'Show diagram':'Hide diagram';toggle.setAttribute('aria-expanded',String(!drawing.hidden));});
 form.addEventListener('input',render);form.addEventListener('change',render);
 form.addEventListener('focusin',event=>{active=event.target.name||null;render();});
 form.addEventListener('focusout',()=>queueMicrotask(()=>{active=document.activeElement?.form===form?document.activeElement.name:null;render();}));
 form.addEventListener('reset',()=>setTimeout(()=>{active=null;render();},0));render();
}
if(typeof document!=='undefined')startVisualization();

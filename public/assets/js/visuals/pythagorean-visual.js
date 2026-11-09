import {calculate,MODES,LENGTH_UNITS,formatNumber} from '../shared/engines/pythagorean.js?v=12';
const NS='http://www.w3.org/2000/svg';
export function visualModel(input,active=null){
 if(!Object.hasOwn(MODES,input.mode))return null;
 const numeric={mode:input.mode,unit:input.unit};
 for(const key of MODES[input.mode].known){const raw=input[key];numeric[key]=typeof raw==='string'&&raw.trim()!==''?Number(raw):typeof raw==='number'?raw:NaN;}
 let result=null,error='';try{result=calculate(numeric).details;}catch(e){error=e.message;}
 const names={a:'Leg a',b:'Leg b',c:'Hypotenuse c'};
 const dimensions=['a','b','c'].map(key=>{const calculated=key===input.mode,n=result?.[key]??(calculated?NaN:numeric[key]),valid=Number.isFinite(n)&&n>0&&Object.hasOwn(LENGTH_UNITS,input.unit);return {key,name:names[key],symbol:key,calculated,valid,active:active===key&&!calculated,display:valid?`${formatNumber(n)} ${input.unit}`:calculated?'Awaiting inputs':'Enter value'};});
 return {name:'Right triangle',mode:input.mode,formula:MODES[input.mode].formula,dimensions,error,valid:!!result,active:dimensions.find(d=>d.active)?.name||null};
}
function node(tag,attrs={},text){const el=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));if(text!==undefined)el.textContent=text;return el;}
export function buildSvg(model){
 const svg=node('svg',{viewBox:'0 0 360 270',class:'rc-pythagorean-svg',role:'img','aria-labelledby':'rc-pythagorean-title rc-pythagorean-desc'});
 svg.append(node('title',{id:'rc-pythagorean-title'},'Right triangle: legs a and b, hypotenuse c'),node('desc',{id:'rc-pythagorean-desc'},`a and b meet at 90 degrees. c is the sloping hypotenuse. ${model.dimensions.map(d=>`${d.name}${d.calculated?' (calculated)':''}: ${d.display}`).join('; ')}. Not to scale.`));
 const defs=node('defs'),marker=node('marker',{id:'rc-pythagorean-arrow',viewBox:'0 0 10 10',refX:5,refY:5,markerWidth:5,markerHeight:5,orient:'auto-start-reverse'});marker.append(node('path',{d:'M0 0 L10 5 L0 10 z',fill:'context-stroke'}));defs.append(marker);svg.append(defs);
 const body=node('g',{class:'rc-pythagorean-solid'});body.append(node('polygon',{points:'75,60 75,200 275,200'}),node('path',{d:'M75 184 L91 184 L91 200',class:'rc-pythagorean-right-angle'}),node('text',{x:97,y:178,class:'rc-pythagorean-angle'},'90°'),node('text',{x:82,y:88,class:'rc-pythagorean-angle'},'A'),node('text',{x:240,y:192,class:'rc-pythagorean-angle'},'B'));svg.append(body);
 const positions={a:{points:[75,228,275,228],label:[175,252]},b:{points:[48,60,48,200],label:[26,130],rotation:-90},c:{points:[93,38,293,178],label:[214,94],rotation:35}};
 for(const d of model.dimensions){const p=positions[d.key],group=node('g',{'data-dimension':d.key,class:`rc-pythagorean-dimension${d.active?' is-active':''}${d.calculated?' is-calculated':''}${d.valid?'':' is-invalid'}`});
  group.append(node('line',{x1:p.points[0],y1:p.points[1],x2:p.points[2],y2:p.points[3],'marker-start':'url(#rc-pythagorean-arrow)','marker-end':'url(#rc-pythagorean-arrow)'}));
  const text=node('text',{x:p.label[0],y:p.label[1],'text-anchor':'middle',...(p.rotation?{transform:`rotate(${p.rotation} ${p.label[0]} ${p.label[1]})`}:{})});text.append(node('tspan',{class:'rc-pythagorean-symbol'},d.symbol),node('tspan',{class:'rc-pythagorean-value'},` = ${d.valid?d.display:'?'}`));group.append(text);svg.append(group);
 }
 return svg;
}
function init(){
 const root=document.querySelector('#calculator-tool[data-engine="pythagorean"]');if(!root)return;
 const panel=root.querySelector('.input-panel'),form=root.querySelector('#calculator-inputs');if(!panel||!form||panel.querySelector('.rc-pythagorean-visual'))return;
 const figure=document.createElement('figure');figure.className='rc-pythagorean-visual';figure.setAttribute('aria-label','Right triangle diagram');
 const head=document.createElement('div');head.className='rc-pythagorean-visual-head';const name=document.createElement('strong'),toggle=document.createElement('button');toggle.type='button';toggle.textContent='Hide diagram';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-controls','rc-pythagorean-drawing');head.append(name,toggle);
 const drawing=document.createElement('div');drawing.id='rc-pythagorean-drawing';const image=document.createElement('div'),legend=document.createElement('dl'),formula=document.createElement('p'),caption=document.createElement('p'),status=document.createElement('p'),note=document.createElement('p');legend.className='rc-pythagorean-legend';formula.className='rc-pythagorean-formula';caption.className='rc-pythagorean-caption';status.className='rc-pythagorean-focus';status.setAttribute('role','status');note.className='rc-pythagorean-calculated-note';drawing.append(image,legend,formula,note,caption,status);figure.append(head,drawing);form.before(figure);panel.classList.add('rc-has-pythagorean-visual');let active=null;
 function render(){const inputs={};for(const el of form.querySelectorAll('input[name],select[name]'))inputs[el.name]=el.value;const model=visualModel(inputs,active);image.replaceChildren();legend.replaceChildren();
  if(!model){name.textContent='Right triangle';caption.textContent='Choose the missing side.';formula.textContent='';note.textContent='';status.textContent='';return;}
  name.textContent=model.name;image.append(buildSvg(model));legend.dataset.count='3';
  for(const d of model.dimensions){const item=document.createElement('div');item.dataset.dimensionLabel=d.key;item.className=[d.active?'is-active':'',d.calculated?'is-calculated':'',d.valid?'':'is-invalid'].join(' ');const term=document.createElement('dt'),value=document.createElement('dd');term.textContent=d.calculated?`${d.key} (result)`:d.name;value.textContent=d.display;item.append(term,value);legend.append(item);}
  formula.textContent=model.formula;note.textContent=`Side ${model.mode} is calculated from the two entered lengths.`;caption.textContent='Not to scale. For right triangles only.'+(model.error?' '+model.error:'');const message=model.active?'Editing: '+model.active:'';if(status.textContent!==message)status.textContent=message;
 }
 toggle.addEventListener('click',()=>{drawing.hidden=!drawing.hidden;toggle.textContent=drawing.hidden?'Show diagram':'Hide diagram';toggle.setAttribute('aria-expanded',String(!drawing.hidden));});
 form.addEventListener('input',render);form.addEventListener('change',render);form.addEventListener('focusin',e=>{active=e.target.name||null;render();});form.addEventListener('focusout',()=>queueMicrotask(()=>{active=document.activeElement?.form===form?document.activeElement.name:null;render();}));form.addEventListener('reset',()=>setTimeout(()=>{active=null;render();},0));render();
}
if(typeof document!=='undefined')init();

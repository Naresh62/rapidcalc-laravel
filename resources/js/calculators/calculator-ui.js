// Developer-approved modules only; no executable formulas or remote script URLs from admin data.
const loaders={ratio:()=>import('./engines/ratio.js'),percentage:()=>import('./engines/percentage.js'),time:()=>import('./engines/time.js'),'speed-distance-time':()=>import('./engines/speed-distance-time.js'),grade:()=>import('./engines/grade.js'),slope:()=>import('./engines/slope.js'),volume:()=>import('./engines/volume.js')};
const root=document.getElementById('calculator-tool');
if(root){
 const form=document.getElementById('calculator-inputs'),value=document.getElementById('calc-result'),rows=document.getElementById('calc-breakdown'),error=document.getElementById('calc-error'),status=document.getElementById('calc-status');
 const repeaters=[...form.querySelectorAll('[data-repeatable]')];let refresh=()=>{};let serial=0;
 function rowCount(group){return group.querySelector('[data-rows]').children.length;}
 function updateButtons(group){const count=rowCount(group),max=Number(group.dataset.max)||20;group.querySelector('[data-add-row]').disabled=count>=max;for(const b of group.querySelectorAll('[data-remove-row]'))b.disabled=count<=1;group.querySelector('[data-row-count]').textContent=`${count} of ${max} rows`;}
 function addRow(group,initial={}){
  const container=group.querySelector('[data-rows]');if(container.children.length>=(Number(group.dataset.max)||20))return;
  const row=document.createElement('div');row.className='calc-repeat-row';row.dataset.repeatRow='';const key=serial++;
  for(const col of JSON.parse(group.dataset.columns)){
   const wrap=document.createElement('div');wrap.className='calc-repeat-field';const label=document.createElement('label'),input=document.createElement('input');
   input.id=`${group.dataset.name}-${key}-${col.name}`;input.name=`${group.dataset.name}[${key}][${col.name}]`;input.type='number';input.step='any';input.inputMode='decimal';input.dataset.column=col.name;input.required=true;input.value=initial[col.name]??'';
   if(col.min!==undefined)input.min=col.min;if(col.max!==undefined)input.max=col.max;
   label.htmlFor=input.id;label.textContent=col.label;wrap.append(label,input);row.append(wrap);
  }
  const remove=document.createElement('button');remove.type='button';remove.className='subtle-button';remove.dataset.removeRow='';remove.textContent='Remove';remove.setAttribute('aria-label','Remove coursework row');row.append(remove);container.append(row);updateButtons(group);return row;
 }
 function resetGroup(group){group.querySelector('[data-rows]').replaceChildren();for(const seed of JSON.parse(group.dataset.defaults))addRow(group,seed);updateButtons(group);}
 for(const group of repeaters){resetGroup(group);group.querySelector('[data-add-row]').addEventListener('click',()=>{const row=addRow(group);refresh();row?.querySelector('input')?.focus();});group.addEventListener('click',event=>{const button=event.target.closest('[data-remove-row]');if(button&&rowCount(group)>1){button.closest('[data-repeat-row]').remove();updateButtons(group);refresh();}});}
 form.addEventListener('submit',event=>event.preventDefault());
 const load=loaders[root.dataset.engine];
 if(!load)status.textContent='Calculator unavailable.';
 else load().then(engine=>{
  function update(){
   for(const group of form.querySelectorAll('[data-when-name]')){const control=form.elements.namedItem(group.dataset.whenName);const visible=control&&group.dataset.whenValues.split(',').includes(control.value);group.hidden=!visible;for(const field of group.querySelectorAll('input,select'))field.disabled=!visible;}
   try{
    const inputs={};
    for(const field of form.querySelectorAll('input[name],select[name]')){
     if(field.disabled||field.closest('[data-repeatable]'))continue;
     if(field.tagName==='SELECT')inputs[field.name]=field.value;
     else{if(field.value.trim()==='')throw Error('Complete every visible input.');inputs[field.name]=Number(field.value);}
    }
    for(const group of repeaters){inputs[group.dataset.name]=[...group.querySelector('[data-rows]').children].map(row=>{const item={};for(const field of row.querySelectorAll('input[data-column]')){if(field.value.trim()==='')throw Error('Complete each coursework score and weight, or remove the unused row.');item[field.dataset.column]=Number(field.value);}return item;});}
    const result=engine.calculate(inputs);value.textContent=result.value;rows.replaceChildren();
    for(const [label,text] of result.rows){const p=document.createElement('p'),span=document.createElement('span'),strong=document.createElement('strong');span.textContent=label;strong.textContent=text;p.append(span,strong);rows.append(p);}
    error.hidden=true;error.textContent='';status.textContent='';
   }catch(e){value.textContent='—';rows.replaceChildren();status.textContent='Check your inputs.';error.textContent=e.message;error.hidden=false;}
  }
  refresh=update;form.addEventListener('input',update);form.addEventListener('change',update);form.addEventListener('reset',()=>setTimeout(()=>{for(const group of repeaters)resetGroup(group);update();},0));update();
 }).catch(()=>{status.textContent='Calculator assets could not load. Refresh or rebuild production assets.';});
}

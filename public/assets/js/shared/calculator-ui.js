// Developer-approved modules only; no executable formulas or remote script URLs from admin data.
const loaders={compound:()=>import('./engines/compound.js'),pythagorean:()=>import('./engines/pythagorean.js'),perimeter:()=>import('./engines/perimeter.js'),area:()=>import('./engines/area.js'),'date-difference':()=>import('./engines/date-difference.js'),age:()=>import('./engines/age.js'),ratio:()=>import('./engines/ratio.js'),percentage:()=>import('./engines/percentage.js'),time:()=>import('./engines/time.js'),'speed-distance-time':()=>import('./engines/speed-distance-time.js'),grade:()=>import('./engines/grade.js'),slope:()=>import('./engines/slope.js'),volume:()=>import('./engines/volume.js')};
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
 form.noValidate=true;form.addEventListener('submit',event=>{event.preventDefault();refresh();const invalid=form.querySelector('[aria-invalid="true"]');if(invalid)invalid.focus();else document.querySelector('.result-panel')?.scrollIntoView({block:'nearest',behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});});
 const reset=form.querySelector('[type=reset]');const calculate=document.createElement('button');calculate.type='submit';calculate.className='subtle-button';calculate.textContent='Calculate';if(reset)reset.before(calculate);else form.append(calculate);
 // Date defaults come from the visitor's local calendar, never UTC today.
 const now=new Date(),localToday=`${String(now.getFullYear()).padStart(4,'0')}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;
 for(const field of form.querySelectorAll('input[data-default-today]')){field.value=localToday;field.defaultValue=localToday;}
 if(root.dataset.engine==='date-difference'){
  const start=form.elements.namedItem('start_date'),end=form.elements.namedItem('end_date');
  const shortcuts=document.createElement('div');shortcuts.className='date-shortcuts';shortcuts.setAttribute('role','group');shortcuts.setAttribute('aria-label','Date shortcuts');
  const notice=document.createElement('span');notice.className='date-action-status';notice.setAttribute('role','status');
  const localDate=()=>{const d=new Date();return `${String(d.getFullYear()).padStart(4,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;};
  const actions=[['Start: Today','Set start date to today',()=>{start.value=localDate();return 'Start date set to today.';}],['End: Today','Set end date to today',()=>{end.value=localDate();return 'End date set to today.';}],['Swap dates','Swap start and end dates',()=>{const old=start.value;start.value=end.value;end.value=old;return 'Start and end dates swapped.';}]];
  for(const [text,label,act] of actions){const button=document.createElement('button');button.type='button';button.className='subtle-button';button.textContent=text;button.setAttribute('aria-label',label);button.addEventListener('click',()=>{notice.textContent=act();refresh();});shortcuts.append(button);}
  shortcuts.append(notice);const hint=form.querySelector(':scope > .field-note');if(hint)hint.before(shortcuts);else form.append(shortcuts);
  form.addEventListener('reset',()=>{notice.textContent='';});
 }
 const load=loaders[root.dataset.engine];
 if(!load)status.textContent='Calculator unavailable.';
 else load().then(engine=>{
  function update(){
   for(const group of form.querySelectorAll('[data-when-name]')){const control=form.elements.namedItem(group.dataset.whenName);const second=group.dataset.secondName?form.elements.namedItem(group.dataset.secondName):null;const visible=control&&group.dataset.whenValues.split(',').includes(control.value)&&(!group.dataset.secondName||(second&&group.dataset.secondValues.split(',').includes(second.value)));group.hidden=!visible;for(const field of group.querySelectorAll('input,select'))field.disabled=!visible;}
   if(root.dataset.engine==='ratio'){const missing=form.elements.namedItem('mode')?.value==='missing';const unknown=form.elements.namedItem('unknown')?.value;for(const name of ['a','b','d','e']){const field=form.elements.namedItem(name);if(field){const group=field.closest('.calculator-field');if(!group.hidden){field.disabled=missing&&name===unknown;field.placeholder=field.disabled?'Calculated automatically':'';field.setAttribute('aria-label',field.disabled?'Missing value — calculated automatically':(group.querySelector('label')?.textContent||name));}}}}
   if(root.dataset.engine==='age'&&!form.elements.namedItem('birth_date')?.value){value.textContent='—';rows.replaceChildren();status.textContent='Enter your date of birth to calculate your age.';error.hidden=true;error.textContent='';return;}
   try{
    for(const field of form.querySelectorAll('input'))field.removeAttribute('aria-invalid');
    const inputs={};
    for(const field of form.querySelectorAll('input[name],select[name]')){
     if(field.disabled||field.closest('[data-repeatable]'))continue;
     if(field.tagName==='SELECT')inputs[field.name]=field.value;
     else if(field.type==='date'){if(!field.value||!field.validity.valid){field.setAttribute('aria-invalid','true');throw Error('Enter a complete valid '+(form.querySelector('label[for="'+field.id+'"]')?.textContent.trim()||'date')+'.');}inputs[field.name]=field.value;}
     else{if(field.value.trim()===''){if(!field.required)continue;field.setAttribute('aria-invalid','true');throw Error('Enter '+(form.querySelector('label[for="'+field.id+'"]')?.textContent.trim()||field.name)+'.');}if(!field.validity.valid){field.setAttribute('aria-invalid','true');throw Error(field.validationMessage||'Check this input.');}inputs[field.name]=Number(field.value);}
    }
    for(const group of repeaters){inputs[group.dataset.name]=[...group.querySelector('[data-rows]').children].map(row=>{const item={};for(const field of row.querySelectorAll('input[data-column]')){if(field.value.trim()==='')throw Error('Complete each coursework score and weight, or remove the unused row.');item[field.dataset.column]=Number(field.value);}return item;});}
    const result=engine.calculate(inputs);value.textContent=result.value;rows.replaceChildren();
    for(const [label,text] of result.rows){const p=document.createElement('p'),span=document.createElement('span'),strong=document.createElement('strong');span.textContent=label;strong.textContent=text;p.append(span,strong);rows.append(p);}
    error.hidden=true;error.textContent='';status.textContent='';
   }catch(e){value.textContent='—';rows.replaceChildren();status.textContent='Check your inputs.';error.textContent=e.message;error.hidden=false;}
  }
  refresh=update;let timer;form.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(update,180);});form.addEventListener('change',()=>{clearTimeout(timer);update();});form.addEventListener('reset',()=>setTimeout(()=>{for(const group of repeaters)resetGroup(group);update();},0));update();
 }).catch(()=>{status.textContent='This calculator could not load. Refresh the page to try again.';});
}

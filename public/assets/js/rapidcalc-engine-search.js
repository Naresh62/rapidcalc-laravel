(() => {
 'use strict';
 const select=document.querySelector('select[name="engine"]');
 if(!select || !window.HTMLDialogElement || select.multiple)return;
 const options=Array.from(select.options).filter(o=>o.value);
 if(!options.length)return;
 const dialog=document.createElement('dialog');dialog.className='rc-engine-dialog';
 const heading=document.createElement('h2');heading.id='rc-engine-heading';heading.textContent='Choose calculation engine';
 dialog.setAttribute('aria-labelledby',heading.id);
 const close=document.createElement('button');close.type='button';close.className='rc-engine-close';close.textContent='Close';
 const input=document.createElement('input');input.type='search';input.placeholder='Search name or engine ID…';input.setAttribute('aria-label','Search calculation engines');input.autocomplete='off';
 const status=document.createElement('p');status.className='rc-engine-status';status.setAttribute('role','status');
 const list=document.createElement('div');list.className='rc-engine-list';
 const help=document.createElement('p');help.className='rc-engine-help';help.textContent='Select an engine to apply it to this form. Save the calculator to keep your changes.';
 dialog.append(heading,close,input,status,list,help);document.body.append(dialog);
 const trigger=document.createElement('button');trigger.type='button';trigger.className='rc-engine-trigger';trigger.setAttribute('aria-haspopup','dialog');
 const label=document.querySelector('label[for="'+select.id+'"]');
 if(label){label.id=label.id||'rc-engine-field-label';trigger.setAttribute('aria-labelledby',label.id+' rc-engine-selected');label.addEventListener('click',e=>{e.preventDefault();trigger.focus();});}
 const selected=document.createElement('span');selected.id='rc-engine-selected';const icon=document.createElement('span');icon.textContent='⌕';icon.setAttribute('aria-hidden','true');trigger.append(selected,icon);
 select.after(trigger);
 function sync(){selected.textContent=select.selectedOptions[0]?.textContent||'Choose engine';trigger.disabled=select.disabled;}
 function render(){const q=input.value.trim().toLocaleLowerCase();list.replaceChildren();const matches=options.filter(o=>(o.textContent+' '+o.value+' '+(o.parentElement.tagName==='OPTGROUP'?o.parentElement.label:'')).toLocaleLowerCase().includes(q));status.textContent=matches.length+' of '+options.length+' engines';
 for(const option of matches){const button=document.createElement('button');button.type='button';button.className='rc-engine-option';button.disabled=option.disabled || (option.parentElement.tagName==='OPTGROUP' && option.parentElement.disabled);const title=document.createElement('strong');title.textContent=option.textContent;const id=document.createElement('small');id.textContent=option.value;button.append(title,id);if(option.selected){button.classList.add('is-selected');button.setAttribute('aria-label',option.textContent+', selected');}button.addEventListener('click',()=>{if(select.disabled)return;const changed=select.value!==option.value;select.value=option.value;sync();dialog.close();if(changed){select.dispatchEvent(new Event('input',{bubbles:true}));select.dispatchEvent(new Event('change',{bubbles:true}));}});list.append(button);}
 if(!matches.length){const empty=document.createElement('p');empty.textContent='No engines found. Try a different name.';list.append(empty);}}
 trigger.addEventListener('click',()=>{input.value='';render();dialog.showModal();input.focus();});
 close.addEventListener('click',()=>dialog.close());dialog.addEventListener('close',()=>trigger.focus());
 dialog.addEventListener('click',e=>{if(e.target===dialog){const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close();}});
 input.addEventListener('input',render);
 input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();list.querySelector('button:not(:disabled)')?.focus();}if(e.key==='ArrowDown'){e.preventDefault();list.querySelector('button:not(:disabled)')?.focus();}});
 list.addEventListener('keydown',e=>{if(!['ArrowDown','ArrowUp','Home','End'].includes(e.key))return;const buttons=Array.from(list.querySelectorAll('button:not(:disabled)'));const i=buttons.indexOf(document.activeElement);if(i<0)return;e.preventDefault();buttons[e.key==='Home'?0:e.key==='End'?buttons.length-1:Math.max(0,Math.min(buttons.length-1,i+(e.key==='ArrowDown'?1:-1)))]?.focus();});
 select.addEventListener('change',sync);select.form?.addEventListener('reset',()=>setTimeout(sync,0));
 new MutationObserver(sync).observe(select,{attributes:true,attributeFilter:['disabled']});
 select.hidden=true;sync();
})();

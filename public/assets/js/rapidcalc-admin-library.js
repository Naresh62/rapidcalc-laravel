const form=document.querySelector('#rc-admin-bulk');
if(form){
 const rows=[...form.querySelectorAll('[data-rc-row]')],all=form.querySelector('#rc-select-page'),count=form.querySelector('#rc-selected-count'),apply=form.querySelector('#rc-bulk-apply'),action=form.querySelector('#rc-bulk-action'),clear=form.querySelector('#rc-clear-selection'),copy=form.querySelector('#rc-copy-urls'),message=form.querySelector('#rc-bulk-message');
 const selected=()=>rows.filter(r=>r.checked);
 function sync(){const checked=selected();count.textContent=`${checked.length} selected`;all.checked=rows.length>0&&checked.length===rows.length;all.indeterminate=checked.length>0&&checked.length<rows.length;all.disabled=rows.length===0;apply.disabled=checked.length===0||!action.value;clear.disabled=checked.length===0;copy.disabled=checked.length===0||checked.some(r=>!r.dataset.liveUrl);}
 all.addEventListener('change',()=>{for(const row of rows)row.checked=all.checked;message.textContent='';sync();});
 for(const row of rows)row.addEventListener('change',()=>{message.textContent='';sync();});
 action.addEventListener('change',sync);
 clear.addEventListener('click',()=>{for(const row of rows)row.checked=false;message.textContent='Selection cleared.';sync();});
 copy.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(selected().map(r=>r.dataset.liveUrl).join('\n'));message.textContent='Selected live URLs copied.';}catch{message.textContent='Clipboard unavailable. Use the Live links to open and copy URLs.';}});
 form.addEventListener('submit',event=>{const checked=selected();if(!checked.length||!action.value){event.preventDefault();return;}const verb=action.value==='publish'?'Publish':'Move to draft';if(!window.confirm(`${verb}: ${checked.length} selected item(s)? This changes their visibility on the public website.`)){event.preventDefault();return;}apply.disabled=true;apply.textContent='Applying…';});
 sync();
}

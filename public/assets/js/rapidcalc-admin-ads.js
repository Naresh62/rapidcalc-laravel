for(const form of document.querySelectorAll('[data-ad-delete]'))form.addEventListener('submit',event=>{if(!confirm('Remove this ad placement? Public delivery for this placement will stop.'))event.preventDefault();});
const provider=document.querySelector('#ad-provider');
if(provider){const show=()=>{for(const box of document.querySelectorAll('[data-ad-provider]')){box.hidden=box.dataset.adProvider!==provider.value;for(const field of box.querySelectorAll('input,textarea'))field.disabled=box.hidden;}};provider.addEventListener('change',show);show();}

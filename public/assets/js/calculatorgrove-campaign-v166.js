/* Admin-only local preview. Never uploads until the real form is submitted. */
for(const input of document.querySelectorAll('[data-cg-preview-input]')){
 const card=input.closest('.cg-ad-image-card');
 if(!card)continue;
 const original=card.querySelector('[data-cg-saved-image],.cg-ad-image-placeholder');
 if(!original)continue;
 let objectUrl=null;
 const preview=document.createElement('img');preview.alt='Selected image preview';preview.hidden=true;
 original.after(preview);
 input.addEventListener('change',()=>{
  if(objectUrl){URL.revokeObjectURL(objectUrl);objectUrl=null;}
  const file=input.files?.[0];
  if(!file||!['image/jpeg','image/png','image/webp','image/avif'].includes(file.type)||file.size>3*1024*1024){
   preview.hidden=true;preview.removeAttribute('src');original.hidden=false;return;
  }
  objectUrl=URL.createObjectURL(file);
  preview.onload=()=>{original.hidden=true;preview.hidden=false;};
  preview.onerror=()=>{original.hidden=false;preview.hidden=true;};
  preview.src=objectUrl;
 });
 window.addEventListener('pagehide',()=>{if(objectUrl)URL.revokeObjectURL(objectUrl);},{once:true});
}

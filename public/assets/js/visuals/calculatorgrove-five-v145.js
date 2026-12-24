const loaders={
 cashconversioncycle:()=>import('../shared/engines/cashconversioncycle.js?v=145'),
 binomialprobability:()=>import('../shared/engines/binomialprobability.js?v=145'),
 massconcentrationconvert:()=>import('../shared/engines/massconcentrationconvert.js?v=145'),
 coulomblaw:()=>import('../shared/engines/coulomblaw.js?v=145'),
 rainwatercollection:()=>import('../shared/engines/rainwatercollection.js?v=145')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v145-details]'))return;
 const section=document.createElement('section');section.dataset.cgV145Details=engine;section.className='cg-v145-details';
 section.innerHTML='<h2>Calculation details</h2><p role="status" aria-live="polite"></p><ol></ol><button type="button" disabled>Download calculation CSV</button>';
 tool.after(section);const status=section.querySelector('[role=status]'),list=section.querySelector('ol'),button=section.querySelector('button');let current,mod;
 try{mod=await loaders[engine]();}catch(error){status.textContent='Calculation details could not load. Refresh the page and try again.';return;}
 function render(){list.replaceChildren();try{
   const inputs=Object.fromEntries(new FormData(form));const result=mod.calculate(inputs);current=result.details;status.textContent=result.value;
   for(const line of mod.explain(current)){const li=document.createElement('li');li.textContent=line;list.append(li);}button.disabled=false;
 }catch(error){current=null;status.textContent=error instanceof Error?error.message:'Please check the inputs.';button.disabled=true;}}
 form.addEventListener('input',render);form.addEventListener('change',render);form.addEventListener('submit',render);
 form.addEventListener('reset',()=>setTimeout(render,0));
 button.addEventListener('click',()=>{render();if(!current)return;const url=URL.createObjectURL(new Blob([mod.toCsv(current)],{type:'text/csv;charset=utf-8;'}));const a=document.createElement('a');a.href=url;a.download='calculatorgrove-'+engine+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 render();
}
if(typeof document!=='undefined')init();

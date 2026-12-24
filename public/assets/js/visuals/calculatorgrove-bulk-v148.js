const loaders={
 overtimepay:()=>import('../shared/engines/overtimepay.js?v=1481'),
 ptoaccrual:()=>import('../shared/engines/ptoaccrual.js?v=1481'),
 salescommission:()=>import('../shared/engines/salescommission.js?v=1481'),
 evchargingcost:()=>import('../shared/engines/evchargingcost.js?v=1481'),
 cardepreciation:()=>import('../shared/engines/cardepreciation.js?v=1481'),
 cdinterest:()=>import('../shared/engines/cdinterest.js?v=1481'),
 dimensionalweight:()=>import('../shared/engines/dimensionalweight.js?v=1481'),
 rentalyield:()=>import('../shared/engines/rentalyield.js?v=1481'),
 carleasepayment:()=>import('../shared/engines/carleasepayment.js?v=1481'),
 costperhire:()=>import('../shared/engines/costperhire.js?v=1481')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v148-details]'))return;
 tool.closest('.calculator-page')?.classList.add('cg-factory-page');
 const section=document.createElement('section');section.dataset.cgV148Details=engine;section.className='cg-v148-details';
 section.innerHTML='<details><summary>Calculation steps</summary><p role="status" aria-live="polite" hidden></p><ol></ol><button type="button" disabled>Download calculation CSV</button></details>';
 tool.after(section);const status=section.querySelector('[role=status]'),list=section.querySelector('ol'),button=section.querySelector('button');let current,mod;
 try{mod=await loaders[engine]();}catch(error){status.hidden=false;status.textContent='Calculation steps could not load. Refresh the page and try again.';section.querySelector('details').open=true;return;}
 const currency=form.elements.namedItem('currency');
 function labels(){
  if(!currency||!mod.hasMoney)return;
  for(const [name,label] of mod.monetaryFields){
   const field=form.elements.namedItem(name);
   const element=field&&form.querySelector('label[for="'+field.id+'"]');
   if(element)element.textContent=label+' ('+currency.value+')';
  }
 }
 function render(){
  labels();list.replaceChildren();try{
   const inputs=Object.fromEntries(new FormData(form));const result=mod.calculate(inputs);current=result.details;
   status.hidden=true;status.textContent='';
   for(const line of mod.explain(current)){const li=document.createElement('li');li.textContent=line;list.append(li);}button.disabled=false;
  }catch(error){current=null;status.hidden=false;status.textContent=error instanceof Error?error.message:'Please check the inputs.';button.disabled=true;}
 }
 form.addEventListener('input',render);form.addEventListener('change',render);form.addEventListener('submit',render);
 form.addEventListener('reset',()=>setTimeout(render,0));window.addEventListener('rapidcalc:preferences',render);
 button.addEventListener('click',()=>{render();if(!current)return;const url=URL.createObjectURL(new Blob([mod.toCsv(current)],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='calculatorgrove-'+engine+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 render();
}
if(typeof document!=='undefined')init();

const loaders={
 rentaffordability:()=>import('../shared/engines/rentaffordability.js?v=1491'),
 homeequity:()=>import('../shared/engines/homeequity.js?v=1491'),
 mortgagepointsbreakeven:()=>import('../shared/engines/mortgagepointsbreakeven.js?v=1491'),
 mortgageescrow:()=>import('../shared/engines/mortgageescrow.js?v=1491'),
 interestonlypayment:()=>import('../shared/engines/interestonlypayment.js?v=1491'),
 loanoriginationfee:()=>import('../shared/engines/loanoriginationfee.js?v=1491'),
 creditutilization:()=>import('../shared/engines/creditutilization.js?v=1491'),
 creditcardinterest:()=>import('../shared/engines/creditcardinterest.js?v=1491'),
 rentincrease:()=>import('../shared/engines/rentincrease.js?v=1491'),
 grossrentmultiplier:()=>import('../shared/engines/grossrentmultiplier.js?v=1491'),
 roas:()=>import('../shared/engines/roas.js?v=1491'),
 cpm:()=>import('../shared/engines/cpm.js?v=1491'),
 cpc:()=>import('../shared/engines/cpc.js?v=1491'),
 ctr:()=>import('../shared/engines/ctr.js?v=1491'),
 costperlead:()=>import('../shared/engines/costperlead.js?v=1491'),
 customeracquisitioncost:()=>import('../shared/engines/customeracquisitioncost.js?v=1491'),
 averageordervalue:()=>import('../shared/engines/averageordervalue.js?v=1491'),
 conversionrate:()=>import('../shared/engines/conversionrate.js?v=1491'),
 customerlifetimevalue:()=>import('../shared/engines/customerlifetimevalue.js?v=1491'),
 customerschurn:()=>import('../shared/engines/customerschurn.js?v=1491'),
 employeeturnover:()=>import('../shared/engines/employeeturnover.js?v=1491'),
 billableutilization:()=>import('../shared/engines/billableutilization.js?v=1491'),
 laborcost:()=>import('../shared/engines/laborcost.js?v=1491'),
 reorderpoint:()=>import('../shared/engines/reorderpoint.js?v=1491'),
 paymentprocessingfee:()=>import('../shared/engines/paymentprocessingfee.js?v=1491'),
 breakevenroas:()=>import('../shared/engines/breakevenroas.js?v=1491'),
 wallstudcount:()=>import('../shared/engines/wallstudcount.js?v=1491'),
 drywallscrew:()=>import('../shared/engines/drywallscrew.js?v=1491'),
 jointcompound:()=>import('../shared/engines/jointcompound.js?v=1491'),
 baseboard:()=>import('../shared/engines/baseboard.js?v=1491'),
 roofshingles:()=>import('../shared/engines/roofshingles.js?v=1491'),
 roofunderlayment:()=>import('../shared/engines/roofunderlayment.js?v=1491'),
 deckjoistcount:()=>import('../shared/engines/deckjoistcount.js?v=1491'),
 retainingwallblocks:()=>import('../shared/engines/retainingwallblocks.js?v=1491'),
 poolfilltime:()=>import('../shared/engines/poolfilltime.js?v=1491'),
 pipeflow:()=>import('../shared/engines/pipeflow.js?v=1491'),
 sprinklerwateruse:()=>import('../shared/engines/sprinklerwateruse.js?v=1491'),
 insulationrvalue:()=>import('../shared/engines/insulationrvalue.js?v=1491'),
 curtainfabric:()=>import('../shared/engines/curtainfabric.js?v=1491'),
 evchargingtime:()=>import('../shared/engines/evchargingtime.js?v=1491'),
 evcostpermile:()=>import('../shared/engines/evcostpermile.js?v=1491'),
 fuelcostpermile:()=>import('../shared/engines/fuelcostpermile.js?v=1491'),
 annualmileage:()=>import('../shared/engines/annualmileage.js?v=1491'),
 vehicleownershipcost:()=>import('../shared/engines/vehicleownershipcost.js?v=1491'),
 fuelsavings:()=>import('../shared/engines/fuelsavings.js?v=1491'),
 attendancepercentage:()=>import('../shared/engines/attendancepercentage.js?v=1491'),
 typingspeed:()=>import('../shared/engines/typingspeed.js?v=1491'),
 recipescaling:()=>import('../shared/engines/recipescaling.js?v=1491'),
 bakingpanconversion:()=>import('../shared/engines/bakingpanconversion.js?v=1491'),
 photoprintsize:()=>import('../shared/engines/photoprintsize.js?v=1491')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v149-details]'))return;
 tool.closest('.calculator-page')?.classList.add('cg-factory-page');
 const section=document.createElement('section');section.dataset.cgV149Details=engine;section.className='cg-v149-details';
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

const loaders={
 monthlyrecurringrevenue:()=>import('../shared/engines/monthlyrecurringrevenue.js?v=1511'),
 netrevenueretention:()=>import('../shared/engines/netrevenueretention.js?v=1511'),
 cacpayback:()=>import('../shared/engines/cacpayback.js?v=1511'),
 arpu:()=>import('../shared/engines/arpu.js?v=1511'),
 weightedpipeline:()=>import('../shared/engines/weightedpipeline.js?v=1511'),
 salesquota:()=>import('../shared/engines/salesquota.js?v=1511'),
 landedcost:()=>import('../shared/engines/landedcost.js?v=1511'),
 sellthrough:()=>import('../shared/engines/sellthrough.js?v=1511'),
 inventoryshrinkage:()=>import('../shared/engines/inventoryshrinkage.js?v=1511'),
 eoq:()=>import('../shared/engines/eoq.js?v=1511'),
 stockcoverage:()=>import('../shared/engines/stockcoverage.js?v=1511'),
 productreturnrate:()=>import('../shared/engines/productreturnrate.js?v=1511'),
 manufacturingyield:()=>import('../shared/engines/manufacturingyield.js?v=1511'),
 absenteeismrate:()=>import('../shared/engines/absenteeismrate.js?v=1511'),
 emailengagement:()=>import('../shared/engines/emailengagement.js?v=1511'),
 podcastadrevenue:()=>import('../shared/engines/podcastadrevenue.js?v=1511'),
 affiliateearnings:()=>import('../shared/engines/affiliateearnings.js?v=1511'),
 socialengagement:()=>import('../shared/engines/socialengagement.js?v=1511'),
 advertisingfrequency:()=>import('../shared/engines/advertisingfrequency.js?v=1511'),
 moveincost:()=>import('../shared/engines/moveincost.js?v=1511'),
 rentpersquarefoot:()=>import('../shared/engines/rentpersquarefoot.js?v=1511'),
 discounttax:()=>import('../shared/engines/discounttax.js?v=1511'),
 materialwastecost:()=>import('../shared/engines/materialwastecost.js?v=1511'),
 tieredelectricitybill:()=>import('../shared/engines/tieredelectricitybill.js?v=1511'),
 heatpumpcost:()=>import('../shared/engines/heatpumpcost.js?v=1511'),
 applianceenergycomparison:()=>import('../shared/engines/applianceenergycomparison.js?v=1511'),
 waterbill:()=>import('../shared/engines/waterbill.js?v=1511'),
 roadtripcost:()=>import('../shared/engines/roadtripcost.js?v=1511'),
 commutecost:()=>import('../shared/engines/commutecost.js?v=1511'),
 travelbudget:()=>import('../shared/engines/travelbudget.js?v=1511'),
 luggageallowance:()=>import('../shared/engines/luggageallowance.js?v=1511'),
 parkingcost:()=>import('../shared/engines/parkingcost.js?v=1511'),
 mobileplancost:()=>import('../shared/engines/mobileplancost.js?v=1511'),
 pixeldensity:()=>import('../shared/engines/pixeldensity.js?v=1511'),
 imageresize:()=>import('../shared/engines/imageresize.js?v=1511'),
 audiofilesize:()=>import('../shared/engines/audiofilesize.js?v=1511'),
 timelapsemovie:()=>import('../shared/engines/timelapsemovie.js?v=1511'),
 printfilamentcost:()=>import('../shared/engines/printfilamentcost.js?v=1511'),
 paperweight:()=>import('../shared/engines/paperweight.js?v=1511'),
 rolllength:()=>import('../shared/engines/rolllength.js?v=1511'),
 pondliner:()=>import('../shared/engines/pondliner.js?v=1511'),
 grassseed:()=>import('../shared/engines/grassseed.js?v=1511'),
 lawnmowingtime:()=>import('../shared/engines/lawnmowingtime.js?v=1511'),
 roofsurfacearea:()=>import('../shared/engines/roofsurfacearea.js?v=1511'),
 trenchbackfill:()=>import('../shared/engines/trenchbackfill.js?v=1511'),
 poolturnovertime:()=>import('../shared/engines/poolturnovertime.js?v=1511'),
 aquariumwaterchange:()=>import('../shared/engines/aquariumwaterchange.js?v=1511'),
 cartonpacking:()=>import('../shared/engines/cartonpacking.js?v=1511'),
 airchanges:()=>import('../shared/engines/airchanges.js?v=1511'),
 waterheatingenergy:()=>import('../shared/engines/waterheatingenergy.js?v=1511')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v151-details]'))return;
 tool.closest('.calculator-page')?.classList.add('cg-factory-page');
 const section=document.createElement('section');section.dataset.cgV151Details=engine;section.className='cg-v151-details';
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

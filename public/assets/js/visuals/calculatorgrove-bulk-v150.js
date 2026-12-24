const loaders={
 refinancebreakeven:()=>import('../shared/engines/refinancebreakeven.js?v=1501'),
 mortgageclosingcost:()=>import('../shared/engines/mortgageclosingcost.js?v=1501'),
 propertytax:()=>import('../shared/engines/propertytax.js?v=1501'),
 proratedrent:()=>import('../shared/engines/proratedrent.js?v=1501'),
 monthlybudget:()=>import('../shared/engines/monthlybudget.js?v=1501'),
 realreturn:()=>import('../shared/engines/realreturn.js?v=1501'),
 investmentfeeimpact:()=>import('../shared/engines/investmentfeeimpact.js?v=1501'),
 averagestockprice:()=>import('../shared/engines/averagestockprice.js?v=1501'),
 stockprofit:()=>import('../shared/engines/stockprofit.js?v=1501'),
 dividendincome:()=>import('../shared/engines/dividendincome.js?v=1501'),
 pricetosales:()=>import('../shared/engines/pricetosales.js?v=1501'),
 effectiveannualrate:()=>import('../shared/engines/effectiveannualrate.js?v=1501'),
 simplecompoundcomparison:()=>import('../shared/engines/simplecompoundcomparison.js?v=1501'),
 loanpaymentbreakdown:()=>import('../shared/engines/loanpaymentbreakdown.js?v=1501'),
 debtpayoffprogress:()=>import('../shared/engines/debtpayoffprogress.js?v=1501'),
 cashrunway:()=>import('../shared/engines/cashrunway.js?v=1501'),
 monthlycashflow:()=>import('../shared/engines/monthlycashflow.js?v=1501'),
 ebitdamargin:()=>import('../shared/engines/ebitdamargin.js?v=1501'),
 revenueperemployee:()=>import('../shared/engines/revenueperemployee.js?v=1501'),
 salesgrowth:()=>import('../shared/engines/salesgrowth.js?v=1501'),
 profitperorder:()=>import('../shared/engines/profitperorder.js?v=1501'),
 adsenserevenue:()=>import('../shared/engines/adsenserevenue.js?v=1501'),
 pagerpm:()=>import('../shared/engines/pagerpm.js?v=1501'),
 cartabandonment:()=>import('../shared/engines/cartabandonment.js?v=1501'),
 inventoryfillrate:()=>import('../shared/engines/inventoryfillrate.js?v=1501'),
 inventorydays:()=>import('../shared/engines/inventorydays.js?v=1501'),
 safetystock:()=>import('../shared/engines/safetystock.js?v=1501'),
 freelancehourlyrate:()=>import('../shared/engines/freelancehourlyrate.js?v=1501'),
 projectcostestimate:()=>import('../shared/engines/projectcostestimate.js?v=1501'),
 pricepersquarefoot:()=>import('../shared/engines/pricepersquarefoot.js?v=1501'),
 graveldrivewaycost:()=>import('../shared/engines/graveldrivewaycost.js?v=1501'),
 drivewaysealcoat:()=>import('../shared/engines/drivewaysealcoat.js?v=1501'),
 gutterlength:()=>import('../shared/engines/gutterlength.js?v=1501'),
 deckstain:()=>import('../shared/engines/deckstain.js?v=1501'),
 cabinethardware:()=>import('../shared/engines/cabinethardware.js?v=1501'),
 siding:()=>import('../shared/engines/siding.js?v=1501'),
 plywoodsheet:()=>import('../shared/engines/plywoodsheet.js?v=1501'),
 landscapefabric:()=>import('../shared/engines/landscapefabric.js?v=1501'),
 palletlayers:()=>import('../shared/engines/palletlayers.js?v=1501'),
 staircarpet:()=>import('../shared/engines/staircarpet.js?v=1501'),
 laundrycost:()=>import('../shared/engines/laundrycost.js?v=1501'),
 showerwaterusage:()=>import('../shared/engines/showerwaterusage.js?v=1501'),
 solarpayback:()=>import('../shared/engines/solarpayback.js?v=1501'),
 solaroutput:()=>import('../shared/engines/solaroutput.js?v=1501'),
 batteryruntime:()=>import('../shared/engines/batteryruntime.js?v=1501'),
 powerbankcharge:()=>import('../shared/engines/powerbankcharge.js?v=1501'),
 internetdatausage:()=>import('../shared/engines/internetdatausage.js?v=1501'),
 videofilesize:()=>import('../shared/engines/videofilesize.js?v=1501'),
 finalgradeneeded:()=>import('../shared/engines/finalgradeneeded.js?v=1501'),
 fueltankrange:()=>import('../shared/engines/fueltankrange.js?v=1501')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v150-details]'))return;
 tool.closest('.calculator-page')?.classList.add('cg-factory-page');
 const section=document.createElement('section');section.dataset.cgV150Details=engine;section.className='cg-v150-details';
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

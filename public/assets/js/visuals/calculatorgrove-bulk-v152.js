const loaders={
 rentalcashflow:()=>import('../shared/engines/rentalcashflow.js?v=1521'),
 capratevalue:()=>import('../shared/engines/capratevalue.js?v=1521'),
 houseflipprofit:()=>import('../shared/engines/houseflipprofit.js?v=1521'),
 cartradeinequity:()=>import('../shared/engines/cartradeinequity.js?v=1521'),
 vehicleleasebuy:()=>import('../shared/engines/vehicleleasebuy.js?v=1521'),
 stocksplit:()=>import('../shared/engines/stocksplit.js?v=1521'),
 taxequivalentyield:()=>import('../shared/engines/taxequivalentyield.js?v=1521'),
 mortgageoffset:()=>import('../shared/engines/mortgageoffset.js?v=1521'),
 tradecreditdiscount:()=>import('../shared/engines/tradecreditdiscount.js?v=1521'),
 rentsplitroomsize:()=>import('../shared/engines/rentsplitroomsize.js?v=1521'),
 restaurantfoodcost:()=>import('../shared/engines/restaurantfoodcost.js?v=1521'),
 hotelrevpar:()=>import('../shared/engines/hotelrevpar.js?v=1521'),
 restauranttables:()=>import('../shared/engines/restauranttables.js?v=1521'),
 subscriptionproration:()=>import('../shared/engines/subscriptionproration.js?v=1521'),
 receivableaging:()=>import('../shared/engines/receivableaging.js?v=1521'),
 oee:()=>import('../shared/engines/oee.js?v=1521'),
 takt:()=>import('../shared/engines/takt.js?v=1521'),
 defectppm:()=>import('../shared/engines/defectppm.js?v=1521'),
 aitokencost:()=>import('../shared/engines/aitokencost.js?v=1521'),
 cloudstoragecost:()=>import('../shared/engines/cloudstoragecost.js?v=1521'),
 websitebandwidth:()=>import('../shared/engines/websitebandwidth.js?v=1521'),
 videowatchtime:()=>import('../shared/engines/videowatchtime.js?v=1521'),
 rawimagesize:()=>import('../shared/engines/rawimagesize.js?v=1521'),
 backupstorage:()=>import('../shared/engines/backupstorage.js?v=1521'),
 gpa:()=>import('../shared/engines/gpa.js?v=1521'),
 surveysamplesize:()=>import('../shared/engines/surveysamplesize.js?v=1521'),
 abtestuplift:()=>import('../shared/engines/abtestuplift.js?v=1521'),
 surveyresponse:()=>import('../shared/engines/surveyresponse.js?v=1521'),
 scaledrawing:()=>import('../shared/engines/scaledrawing.js?v=1521'),
 tiresize:()=>import('../shared/engines/tiresize.js?v=1521'),
 wheeloffset:()=>import('../shared/engines/wheeloffset.js?v=1521'),
 enginedisplacement:()=>import('../shared/engines/enginedisplacement.js?v=1521'),
 vehiclerpm:()=>import('../shared/engines/vehiclerpm.js?v=1521'),
 fencepickets:()=>import('../shared/engines/fencepickets.js?v=1521'),
 postholeconcrete:()=>import('../shared/engines/postholeconcrete.js?v=1521'),
 boardbatten:()=>import('../shared/engines/boardbatten.js?v=1521'),
 baseballera:()=>import('../shared/engines/baseballera.js?v=1521'),
 baseballwhip:()=>import('../shared/engines/baseballwhip.js?v=1521'),
 basketballts:()=>import('../shared/engines/basketballts.js?v=1521'),
 cricketrequiredrr:()=>import('../shared/engines/cricketrequiredrr.js?v=1521')
};
async function init(){
 const tool=document.querySelector('#calculator-tool'),engine=tool?.dataset.engine,form=tool?.querySelector('#calculator-inputs');
 if(!form||!Object.hasOwn(loaders,engine)||document.querySelector('[data-cg-v152-details]'))return;
 tool.closest('.calculator-page')?.classList.add('cg-factory-page');
 const section=document.createElement('section');section.dataset.cgV152Details=engine;section.className='cg-v152-details';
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

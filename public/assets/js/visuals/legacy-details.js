import {hasEngine,buildExplanation,summaryCsv} from './legacy-details-core.js?v=104';
export function initLegacyDetails(doc=document,Observer=MutationObserver){
 const tool=doc.querySelector('#calculator-tool'),engine=tool?.dataset.engine;
 if(!hasEngine(engine)||doc.querySelector('[data-legacy-details]'))return;
 const form=tool.querySelector('#calculator-inputs'),answer=tool.querySelector('#calc-result'),breakdown=tool.querySelector('#calc-breakdown'),error=tool.querySelector('#calc-error');
 if(!form||!answer||!breakdown)return;
 // V101 used a badge/list class whose layout can be overridden by the site CSS.
 const old=doc.querySelector('[data-percentage-details]');if(engine==='percentage'&&old)old.remove();
 const make=(tag,text,cls)=>{const n=doc.createElement(tag);if(text)n.textContent=text;if(cls)n.className=cls;return n;};
 const panel=make('section',null,'rc-guide rc-guide-example rc-guide-section rc-details-v104');panel.dataset.legacyDetails=engine;
 if(engine==='percentage')panel.dataset.percentageDetails='';
 panel.setAttribute('aria-labelledby','legacy-details-title');
 const header=make('div',null,'rcd-head'),headingBlock=make('div'),title=make('h2','Calculation details');title.id='legacy-details-title';
 const caption=make('p','Understand the inputs, method and result.','rcd-caption');headingBlock.append(title,caption);
 const answerBox=make('div',null,'rcd-answer'),status=make('strong');status.setAttribute('role','status');status.setAttribute('aria-live','polite');answerBox.append(make('span','Result'),status);header.append(headingBlock,answerBox);
 const body=make('div'),actions=make('div',null,'rcd-footer'),download=make('button','Download summary CSV','subtle-button');download.type='button';actions.append(download);panel.append(header,body,actions);tool.after(panel);
 let current=null,pending=false,queued=false,dirty=false;
 function inputs(){return [...form.querySelectorAll('input[name],select[name],textarea[name]')].filter(f=>!f.disabled&&f.type!=='hidden'&&(!['checkbox','radio'].includes(f.type)||f.checked)).map(f=>({name:f.name,value:f.value,label:(f.labels?.[0]?.textContent||f.name).trim(),display:f.tagName==='SELECT'?(f.selectedOptions?.[0]?.textContent||f.value):f.value}));}
 function snapshot(){
  return {engine,value:answer.textContent.trim(),inputs:inputs(),rows:[...breakdown.children].map(row=>[(row.querySelector('span,dt')||row.firstElementChild)?.textContent?.trim()||'',(row.querySelector('strong,dd')||row.lastElementChild)?.textContent?.trim()||'']).filter(([k,v])=>k&&v)};
 }
 function clear(message){current=null;body.replaceChildren();status.textContent=message;download.disabled=true;}
 function render(){
  if(pending){clear('Updating calculation details…');return;}
  const value=answer.textContent.trim();
  if((error&&!error.hidden&&error.textContent.trim())||!value||['—','–','-','__'].includes(value)){clear(error?.textContent.trim()||'Complete the calculation to see its details.');return;}
  const s=snapshot();
  if(!s.rows.length){clear('Waiting for the calculator result.');return;}
  try{
   const explanation=buildExplanation(s);current={snapshot:s,explanation};body.replaceChildren();status.textContent=s.value;caption.textContent=explanation.title+' · calculation breakdown';
   const grid=make('div',null,'rcd-grid'),inputCard=make('section',null,'rcd-card'),methodCard=make('section',null,'rcd-card');
   inputCard.append(make('h3','Your inputs','rcd-label'));
   function values(items){const dl=make('dl',null,'rcd-values');for(const input of items){const row=make('div');row.append(make('dt',input.label),make('dd',input.display??input.value));dl.append(row);}return dl;}
   inputCard.append(values(s.inputs.slice(0,6)));
   if(s.inputs.length>6){const more=make('details',null,'rcd-more');more.append(make('summary',`More inputs (${s.inputs.length-6})`),values(s.inputs.slice(6)));inputCard.append(more);}
   methodCard.append(make('h3',"How it’s calculated",'rcd-label'),make('p',explanation.intro,'rcd-method-intro'));
   const formula=make('div',null,'rcd-formula');formula.append(make('span','Method / formula','rcd-subtitle'),make('div',explanation.method));methodCard.append(formula);
   const worked=s.rows.find(([k])=>/worked calculation|^calculation$|unit conversion/i.test(k));
   const applied=explanation.applied||worked?.[1];
   if(applied){const box=make('div',null,'rcd-formula');box.append(make('span','With your values','rcd-subtitle'),make('div',applied));methodCard.append(box);}
   grid.append(inputCard,methodCard);body.append(grid);
   const excluded=/formula|calculation|method|precision|scope|assumption|estimate|units|unit conversion|calendar|rounding/i;
   const inputLabels=new Set(s.inputs.map(i=>i.label.trim().toLowerCase()));
   const keyRows=s.rows.filter(([k])=>!excluded.test(k)&&!inputLabels.has(k.trim().toLowerCase())),primary=keyRows.slice(0,4),remaining=s.rows.filter(row=>!primary.includes(row)&&row!==worked);
   if(primary.length){const resultSection=make('section',null,'rcd-breakdown'),metrics=make('div',null,'rcd-metrics');resultSection.append(make('h3','Result breakdown','rcd-label'));for(const [label,value]of primary){const metric=make('div',null,'rcd-metric');metric.append(make('span',label),make('strong',value));metrics.append(metric);}resultSection.append(metrics);body.append(resultSection);}
   const more=make('details',null,'rcd-more');more.append(make('summary','More details & assumptions'));
   for(const [label,value]of remaining){const p=make('p');p.append(make('strong',label+': '),make('span',value));more.append(p);}
   more.append(make('p',explanation.note));body.append(more);download.disabled=false;
  }catch(e){clear(e.message);}
 }
 function schedule(){if(queued)return;queued=true;queueMicrotask(()=>{queued=false;render();});}
 const observer=new Observer(()=>{pending=false;dirty=false;schedule();});
 observer.observe(answer,{childList:true,characterData:true,subtree:true});observer.observe(breakdown,{childList:true,characterData:true,subtree:true});if(error)observer.observe(error,{childList:true,characterData:true,subtree:true,attributes:true,attributeFilter:['hidden']});
 function invalidate(){pending=true;dirty=true;clear('Updating calculation details…');}
 // Capture before the existing engine's handlers; its result mutations mark the new snapshot as ready.
 for(const event of ['input','change','reset','submit'])form.addEventListener(event,invalidate,true);
 download.addEventListener('click',()=>{
  if(pending||dirty){clear('Wait for the current calculation to finish.');return;}
  render();if(!current)return;
  const url=URL.createObjectURL(new Blob([summaryCsv(current.snapshot,current.explanation)],{type:'text/csv;charset=utf-8;'}));const a=make('a');a.href=url;a.download=`rapidcalc-${engine}-summary.csv`;doc.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),1000);
 });
 render();return {panel,render,observer};
}
if(typeof document!=='undefined'){if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>initLegacyDetails(),{once:true});else initLegacyDetails();}

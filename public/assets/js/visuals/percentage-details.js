import {calculate} from '../shared/engines/percentage.js';
import {calculationDetails,inputNames,toCsv} from './percentage-details-core.js?v=101';
export function initPercentageDetails(doc=document){
 const tool=doc.querySelector('#calculator-tool[data-engine="percentage"]'),form=tool?.querySelector('#calculator-inputs');
 if(!form||doc.querySelector('[data-percentage-details]'))return;
 const make=(tag,text,cls)=>{const el=doc.createElement(tag);if(text)el.textContent=text;if(cls)el.className=cls;return el;};
 const section=make('section',null,'rc-guide rc-guide-example rc-guide-section');section.dataset.percentageDetails='';section.setAttribute('aria-labelledby','percentage-details-title');
 const heading=make('h2','Calculation details');heading.id='percentage-details-title';
 const status=make('p');status.setAttribute('role','status');status.setAttribute('aria-live','polite');
 const list=make('ol',null,'rc-steps'),note=make('p',null,'field-note'),actions=make('div',null,'button-row'),button=make('button','Download calculation CSV','subtle-button');button.type='button';
 actions.append(button);section.append(heading,status,list,note,actions);tool.after(section);let current=null,timer;
 function render(){
  list.replaceChildren();current=null;
  try{
   const mode=form.elements.namedItem('mode')?.value||'of',raw={mode};
   for(const key of inputNames(mode)){
    const field=form.elements.namedItem(key);if(!field)throw Error('This form is missing a required input.');
    if(field.validity?.badInput)throw Error('Enter a valid number.');raw[key]=field.value;
   }
   current=calculationDetails(raw,calculate);status.textContent=current.label+': '+current.value;
   for(const step of current.steps)list.append(make('li',step));note.textContent=current.note;button.disabled=false;
  }catch(e){status.textContent=e.message;note.textContent='Complete the selected calculation to see its steps.';button.disabled=true;}
 }
 const update=()=>{clearTimeout(timer);render();};
 form.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(render,180);});
 form.addEventListener('change',update);form.addEventListener('submit',update);form.addEventListener('reset',()=>{clearTimeout(timer);timer=setTimeout(render,0);});
 button.addEventListener('click',()=>{update();if(!current)return;const url=URL.createObjectURL(new Blob([toCsv(current)],{type:'text/csv;charset=utf-8;'}));const link=make('a');link.href=url;link.download='rapidcalc-percentage.csv';doc.body.append(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 render();return {section,render};
}
if(typeof document!=='undefined'){if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>initPercentageDetails(),{once:true});else initPercentageDetails();}

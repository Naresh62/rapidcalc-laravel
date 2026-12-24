import {calculate,money} from '../shared/engines/loan.js?v=152';
export function donutModel(details){
 const principal=details.principal,interest=details.actual.interest,total=principal+interest;
 if(!Number.isFinite(total)||principal<=0||interest<0)throw new Error('Invalid repayment totals');
 return {principal,interest,total,principalPercent:principal/total*100,interestPercent:interest/total*100,currency:details.currency,extra:details.extra};
}
export function donutMarkup(m){
 const p=m.principalPercent,i=m.interestPercent;
 return `<figcaption>Repayment mix <small>${m.extra>0?'With current extra payments':'No extra payments'}</small></figcaption><svg viewBox="0 0 120 120" role="img" aria-label="Principal ${p.toFixed(1)} percent; interest ${i.toFixed(1)} percent"><circle cx="60" cy="60" r="46" fill="none" stroke="#24c98f" stroke-width="15"/>${i>0?`<circle cx="60" cy="60" r="46" fill="none" stroke="#4de1ce" stroke-width="15" pathLength="100" stroke-dasharray="${i} ${100-i}" stroke-dashoffset="${-p}" transform="rotate(-90 60 60)"/>`:''}<text x="60" y="57" text-anchor="middle">Principal</text><text x="60" y="75" text-anchor="middle">${p.toFixed(1)}%</text></svg><dl><div><dt>● Principal · ${p.toFixed(1)}%</dt><dd>${money(m.principal,m.currency)}</dd></div><div><dt>● Interest · ${i.toFixed(1)}%</dt><dd>${money(m.interest,m.currency)}</dd></div></dl>`;
}
function init(){
 const root=document.querySelector('#calculator-tool[data-engine="loan"]'),form=root?.querySelector('#calculator-inputs'),primary=root?.querySelector('.result-primary');
 if(!form||!primary||primary.querySelector('.rc-loan-donut'))return;
 const figure=document.createElement('figure');figure.className='rc-loan-donut';figure.hidden=true;primary.append(figure);
 let timer;
 function render(){try{
  const input={};for(const e of form.querySelectorAll('input[name],select[name]')){if(e.disabled)continue;input[e.name]=e.tagName==='SELECT'||e.type==='date'?e.value:e.value.trim()===''?NaN:Number(e.value);}
  figure.innerHTML=donutMarkup(donutModel(calculate(input).details));figure.hidden=false;
 }catch{figure.hidden=true;figure.replaceChildren();}}
 form.addEventListener('input',()=>{figure.hidden=true;clearTimeout(timer);timer=setTimeout(render,180);});
 for(const event of ['change','submit'])form.addEventListener(event,()=>{clearTimeout(timer);render();});
 form.addEventListener('reset',()=>{clearTimeout(timer);setTimeout(render,0);});
 // Wait for the installed controller to initialize the local first-payment date.
 setTimeout(render,0);
}
if(typeof document!=='undefined')init();

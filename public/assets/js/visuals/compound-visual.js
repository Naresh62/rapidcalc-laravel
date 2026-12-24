import {calculate,money,toCsv} from '../shared/engines/compound.js?v=152';
const NS='http://www.w3.org/2000/svg';
function node(tag,attrs={},text){const el=document.createElementNS(NS,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));if(text!==undefined)el.textContent=text;return el;}
const compact=n=>n>=1e12?`${Number((n/1e12).toPrecision(3))}T`:n>=1e9?`${Number((n/1e9).toPrecision(3))}B`:n>=1e6?`${Number((n/1e6).toPrecision(3))}M`:n>=1e3?`${Number((n/1e3).toPrecision(3))}K`:String(Number(n.toPrecision(3)));
export function chartModel(details,index=details.timeline.length-1){
 const points=details.timeline,max=Math.max(1,...points.flatMap(p=>[p.balance,p.invested]))*1.12;
 const x=month=>68+month/details.months*580,y=value=>242-value/max*200;
 const path=key=>points.map((p,i)=>`${i?'L':'M'}${x(p.month).toFixed(3)},${y(p[key]).toFixed(3)}`).join(' ');
 const point=points[Math.min(points.length-1,Math.max(0,Math.round(index)))];
 return {balancePath:path('balance'),investedPath:path('invested'),max,point,markerX:x(point.month),markerY:y(point.balance),ticks:[0,1,2,3,4].map(i=>({value:max*i/4,y:y(max*i/4)})),duration:details.months/12};
}
export function buildChart(details,index){
 const m=chartModel(details,index),svg=node('svg',{viewBox:'0 0 680 300',role:'img','aria-labelledby':'rc-compound-title rc-compound-desc',class:'rc-compound-chart'});
 svg.append(node('title',{id:'rc-compound-title'},'Projected balance and total deposited over time'),node('desc',{id:'rc-compound-desc'},`${details.currency}. Initial investment ${money(details.principal,details.currency)}. Projected balance after ${details.months} months: ${money(details.balance,details.currency)}; total deposited: ${money(details.totalInvested,details.currency)}. Assumes a constant rate; not guaranteed. The yearly table provides the chart values.`));
 for(const t of m.ticks){svg.append(node('line',{x1:68,y1:t.y,x2:648,y2:t.y,class:'rc-compound-grid'}),node('text',{x:58,y:t.y+4,'text-anchor':'end',class:'rc-compound-tick'},compact(t.value)));}
 svg.append(node('text',{x:68,y:19,class:'rc-compound-tick'},details.currency),node('path',{d:m.investedPath,class:'rc-compound-invested',fill:'none'}),node('path',{d:m.balancePath,class:'rc-compound-balance',fill:'none'}));
 for(const year of [0,m.duration/2,m.duration]){const x=68+year/m.duration*580;svg.append(node('text',{x,y:266,'text-anchor':'middle',class:'rc-compound-tick'},String(Number(year.toFixed(2)))));}
 svg.append(node('text',{x:358,y:291,'text-anchor':'middle',class:'rc-compound-tick'},'Years'),node('line',{x1:m.markerX,y1:32,x2:m.markerX,y2:242,class:'rc-compound-marker'}),node('circle',{cx:m.markerX,cy:m.markerY,r:5,class:'rc-compound-dot'}));return svg;
}
function init(){
 const root=document.querySelector('#calculator-tool[data-engine="compound"]');if(!root)return;
 const form=root.querySelector('#calculator-inputs');if(!form||document.querySelector('.rc-compound-growth'))return;
 const section=document.createElement('section');section.className='rc-compound-growth';section.setAttribute('aria-labelledby','rc-compound-heading');
 section.innerHTML='<div class="rc-compound-head"><div><h2 id="rc-compound-heading">See how your balance could grow</h2><p>Explore the projection and compare your deposits with growth.</p></div><button type="button" class="rc-compound-export" disabled>Download yearly CSV</button></div><p class="rc-compound-error" role="status" hidden></p><div class="rc-compound-chart-wrap"></div><div class="rc-compound-legend"><span><i class="rc-compound-balance-key"></i>Projected balance</span><span><i class="rc-compound-invested-key"></i>Total deposited</span></div><label class="rc-compound-slider-label" for="rc-compound-year">Inspect a year / period</label><input id="rc-compound-year" type="range" min="0" max="1" value="1" step="1" disabled><div class="rc-compound-inspect" aria-live="polite"></div><p class="rc-compound-note">Estimate only. Constant assumed rate; excludes fees, tax and inflation. Currency changes the labels, not the amounts. Growth between compounding dates uses an equivalent monthly rate; actual account posting rules may differ.</p><details class="rc-compound-table-details"><summary>View yearly breakdown</summary><div class="rc-compound-table-scroll" tabindex="0" role="region" aria-label="Yearly investment projection"><table><caption>Projected growth by year, with a final partial year when needed</caption><thead><tr><th scope="col">Year / period</th><th scope="col">Starting balance</th><th scope="col">Deposits</th><th scope="col">Interest / growth</th><th scope="col">Ending balance</th></tr></thead><tbody></tbody></table></div></details>';
 root.after(section);
 const chart=section.querySelector('.rc-compound-chart-wrap'),error=section.querySelector('.rc-compound-error'),slider=section.querySelector('input[type=range]'),inspector=section.querySelector('.rc-compound-inspect'),tbody=section.querySelector('tbody'),download=section.querySelector('button');let current=null,timer;
 function inspect(){if(!current)return;const i=Number(slider.value),point=current.timeline[i];chart.replaceChildren(buildChart(current,i));inspector.replaceChildren();
  const values=[['Period',point.month===0?'Start':`${Math.floor(point.month/12)} years${point.month%12?', '+point.month%12+' months':''}`],['Projected balance',money(point.balance,current.currency)],['Total deposited',money(point.invested,current.currency)],['Interest / growth',money(point.growth,current.currency)]];
  for(const [label,value] of values){const p=document.createElement('p'),span=document.createElement('span'),strong=document.createElement('strong');span.textContent=label;strong.textContent=value;p.append(span,strong);inspector.append(p);}
  slider.setAttribute('aria-valuetext',values.map(x=>x.join(': ')).join('. '));
 }
 function render(){
  const values={};for(const el of form.querySelectorAll('input[name],select[name]')){values[el.name]=el.tagName==='SELECT'?el.value:el.value.trim()===''?NaN:Number(el.value);}
  try{current=calculate(values).details;error.hidden=true;error.textContent='';slider.disabled=false;download.disabled=false;slider.max=String(current.timeline.length-1);slider.value=slider.max;inspect();tbody.replaceChildren();
   for(const y of current.yearly){const tr=document.createElement('tr'),h=document.createElement('th');h.scope='row';h.textContent=`${y.year}${y.months===12?'':' ('+y.months+' months)'}`;tr.append(h);for(const n of [y.startBalance,y.contributions,y.growth,y.endBalance]){const td=document.createElement('td');td.textContent=money(n,current.currency);tr.append(td);}tbody.append(tr);}
   section.querySelector('caption').textContent=`${current.currency}: projected yearly breakdown (rounded for display)`;
  }catch(e){current=null;error.textContent=e.message;error.hidden=false;chart.replaceChildren();inspector.replaceChildren();tbody.replaceChildren();slider.disabled=true;download.disabled=true;}
 }
 slider.addEventListener('input',inspect);
 download.addEventListener('click',()=>{clearTimeout(timer);render();if(!current)return;const blob=new Blob([toCsv(current)],{type:'text/csv;charset=utf-8;'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='rapidcalc-compound-interest-'+current.currency+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 form.addEventListener('input',()=>{download.disabled=true;clearTimeout(timer);timer=setTimeout(render,180);});form.addEventListener('change',()=>{clearTimeout(timer);render();});form.addEventListener('reset',()=>setTimeout(render,0));render();
}
if(typeof document!=='undefined')init();

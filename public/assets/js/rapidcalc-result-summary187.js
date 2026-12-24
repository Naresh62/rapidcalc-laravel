// Presentation only: the original result nodes and engine calculations are retained.
const clean = text => String(text).trim().replace(/\s+/g, ' ').replace(/:$/, '').toLowerCase();
const methodLabel = /method|assumption|formula|convention|rounding|precision|anniversary rule|calendar rule/;
const caution = /warning|caution|risk|status|category|classification|interpretation|eligibility|shortfall|deficit|insufficient|cannot|unavailable|invalid|exceeds|no solution|undefined/;
const financial = new Set(['total interest','total payments','total paid','total cost','tax due','monthly payment','net profit','final balance','future value']);
export function chooseRows(engine, rows) {
  if (rows.length < 8) return null;
  const age = engine === 'age';
  const ageKeys = ['birthday today','next birthday','days until next birthday','total days'];
  const main = [], extra = [], methods = [];
  for (let i = 0; i < rows.length; i++) {
    const label = clean(rows[i].label), value = String(rows[i].value);
    const important = caution.test(label) || /insufficient|no solution|cannot calculate|not eligible|invalid input|not available|underweight|overweight|obes|unsafe|warning|high risk/i.test(value) || /^[^0-9]*[−-]\s*(?:[$€£₹]\s*)?\d/.test(value);
    if (important || (age ? ageKeys.includes(label) : i < 4 || financial.has(label))) main.push(i);
    else if (methodLabel.test(label)) methods.push(i);
    else extra.push(i);
  }
  if (!main.length) { main.push(...extra.splice(0,3)); }
  if (extra.length + methods.length < 2) return null;
  if (age) main.sort((a,b) => {
    const aa=ageKeys.indexOf(clean(rows[a].label)), bb=ageKeys.indexOf(clean(rows[b].label));
    return (aa<0 ? -1 : aa)-(bb<0 ? -1 : bb);
  });
  return {main,extra,methods};
}

export function enhanceResults(tool) {
  if (!tool || tool.dataset.rcSummary187 === 'ready') return;
  const rows = tool.querySelector('#calc-breakdown');
  if (!rows) return;
  tool.dataset.rcSummary187 = 'ready';
  const state = {extra:false, methods:false};
  let printing=false, savedPrint=[];
  rows.addEventListener('toggle', event => {
    const key=event.target?.dataset?.rcResultGroup;
    if (!printing && Object.hasOwn(state,key)) state[key]=event.target.open;
  },true);
  function disclosure(key,label,nodes) {
    const details=document.createElement('details');
    details.className='rc-result-disclosure187';details.dataset.rcResultGroup=key;
    details.open=state[key];
    const summary=document.createElement('summary');summary.textContent=`${label} (${nodes.length})`;
    const body=document.createElement('div');body.className='rc-result-disclosure-body187';
    body.append(...nodes);details.append(summary,body);return details;
  }
  function refresh() {
    const all=Array.from(rows.children);
    // Never reinterpret a custom renderer or rows already grouped by this enhancement.
    if (all.some(node => node.matches('[data-rc-result-group]'))) return;
    const valid=all.every(node => node.tagName==='P' && node.children.length===2 && node.firstElementChild.tagName==='SPAN' && node.lastElementChild.tagName==='STRONG' && !node.querySelector('button,input,select,textarea,iframe,table'));
    const plan=valid ? chooseRows(tool.dataset.engine,all.map(node=>({label:node.querySelector(':scope > span').textContent,value:node.querySelector(':scope > strong').textContent}))) : null;
    observer.disconnect();
    try {
      if (!plan) { delete tool.dataset.rcLongResults;return; }
      tool.dataset.rcLongResults='true';
      const fragment=document.createDocumentFragment();
      fragment.append(...plan.main.map(i=>all[i]));
      if(plan.extra.length)fragment.append(disclosure('extra',tool.dataset.engine==='age'?'More age details':'More result details',plan.extra.map(i=>all[i])));
      if(plan.methods.length)fragment.append(disclosure('methods','Method and assumptions',plan.methods.map(i=>all[i])));
      rows.replaceChildren(fragment);
    } finally { observer.observe(rows,{childList:true,subtree:true,characterData:true}); }
  }
  const observer=new MutationObserver(refresh);
  observer.observe(rows,{childList:true,subtree:true,characterData:true});
  refresh();
  window.addEventListener('beforeprint',()=>{
    printing=true;savedPrint=Array.from(rows.querySelectorAll('[data-rc-result-group]'),d=>[d,d.open]);
    for(const [d] of savedPrint)d.open=true;
  });
  window.addEventListener('afterprint',()=>{
    for(const [d,open] of savedPrint)d.open=open;
    savedPrint=[];setTimeout(()=>{printing=false;},0);
  });
}
if(typeof document!=='undefined') {
  const start=()=>enhanceResults(document.getElementById('calculator-tool'));
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
}

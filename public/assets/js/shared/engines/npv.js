export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(Math.abs(v)<(c==='JPY'?.5:.005)?0:v);}
export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:8}).format(v);
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range. Reduce amounts, periods or the discount assumption.`);return v;};
export function calculate(i){
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const f={annual:1,quarterly:4,monthly:12}[i.frequency];if(!f)throw Error('Choose a cash-flow interval.');const factor=i.currency==='JPY'?1:100;
 const amount=(v,label,negative=false)=>{if(!Number.isFinite(v)||v<(negative?-1e9:0)||v>1e9)throw Error(`${label} must be within the supported ${negative?'plus/minus ':''}one billion range.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return v;};
 const initial=amount(i.initial,'Initial investment'),count=i.periods,rate=i.rate;
 if(!Number.isInteger(count)||count<1||count>30)throw Error('Number of periods must be a whole number from 1 to 30.');if(!Number.isFinite(rate)||rate< -99||rate>1000)throw Error('Effective annual discount rate must be between -99% and 1000%.');
 const logAnnual=Math.log1p(rate/100),periodic=Math.expm1(logAnnual/f)*100;
 let npv=-initial,pvInflow=0,pvOutflow=initial,totalInflow=0,totalOutflow=initial;
 const rows=[{period:0,years:0,cash:-initial,discountFactor:1,pv:-initial,cumulative:-initial}];
 for(let period=1;period<=count;period++){
  const cash=amount(i['cf_'+period],`Cash flow in period ${period}`,true),years=period/f,discountFactor=bounded(Math.exp(-years*logAnnual),'Discount factor'),pv=bounded(cash*discountFactor,'Present value');npv=bounded(npv+pv,'Cumulative NPV');
  if(cash>=0){totalInflow=bounded(totalInflow+cash,'Total inflows');pvInflow=bounded(pvInflow+pv,'PV inflows');}else{totalOutflow=bounded(totalOutflow-cash,'Total outflows');pvOutflow=bounded(pvOutflow-pv,'PV outflows');}
  rows.push({period,years,cash,discountFactor,pv,cumulative:npv});
 }
 const futurePV=bounded(npv+initial,'Future net cash-flow PV'),netCash=totalInflow-totalOutflow,ratio=pvOutflow===0?null:bounded(pvInflow/pvOutflow,'PV inflow/outflow ratio');
 const d={currency:i.currency,initial,count,rate,frequency:i.frequency,periodsPerYear:f,years:count/f,periodic,npv,futurePV,pvInflow,pvOutflow,totalInflow,totalOutflow,netCash,ratio,rows};
 return {value:money(npv,i.currency),rows:[['PV of future net cash flows',money(futurePV,i.currency)],['Initial investment at time zero',money(initial,i.currency)],['PV of positive inflows',money(pvInflow,i.currency)],['PV of all outflows including initial',money(pvOutflow,i.currency)],['Undiscounted net cash result',money(netCash,i.currency)],['PV inflow / outflow ratio',ratio===null?'Undefined: no outflows':`${numeric(ratio)}×`],['Effective annual discount rate',`${numeric(rate)}%`],['Equivalent rate per cash-flow period',`${numeric(periodic)}%`],['Cash-flow horizon',`${count} periods / ${numeric(count/f)} years`]],details:d};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Period','Elapsed years',`Net cash flow (${d.currency})`,'Discount factor',`Present value (${d.currency})`,`Cumulative NPV (${d.currency})`].join(','),...d.rows.map(r=>[r.period,r.years.toPrecision(12),r.cash.toFixed(digits),r.discountFactor.toPrecision(12),r.pv.toFixed(digits),r.cumulative.toFixed(digits)].join(','))].join('\r\n')+'\r\n';}

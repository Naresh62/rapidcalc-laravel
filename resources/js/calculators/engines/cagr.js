export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export function numeric(v){return v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);}
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range.`);return v;};
export function calculate(i){
 if(!['cagr','ending','starting','years'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=i.currency==='JPY'?1:100;
 const amount=(k,label,min)=>{const v=i[k];if(!Number.isFinite(v)||v<min||v>1e12)throw Error(`${label} must be between ${min} and one trillion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-3)throw Error(`${label} must use the currency minor unit.`);return v;};
 let start,end,years,rate,logRate;
 if(i.mode!=='starting')start=amount('start','Starting value',1/factor);
 if(i.mode!=='ending')end=amount('end','Ending value',0);
 if(i.mode!=='years'){years=i.years;if(!Number.isFinite(years)||years<.01||years>100)throw Error('Years must be between 0.01 and 100.');}
 if(i.mode!=='cagr'){rate=i.rate;if(!Number.isFinite(rate)||rate< -99.99||rate>1000)throw Error('Annual rate must be between -99.99% and 1000%.');logRate=Math.log1p(rate/100);}
 if(i.mode==='cagr'){logRate=end===0?-Infinity:(Math.log(end)-Math.log(start))/years;rate=bounded(Math.expm1(logRate)*100,'Annualized rate');}
 else if(i.mode==='ending')end=bounded(Math.exp(Math.log(start)+years*logRate),'Ending value');
 else if(i.mode==='starting'){if(end<=0)throw Error('A positive ending value is needed to solve for starting value.');start=bounded(Math.exp(Math.log(end)-years*logRate),'Starting value');}
 else{
  if(end<=0)throw Error('A positive ending value is needed to solve for years.');
  if(start===end)years=0;
  else{if(logRate===0)throw Error('A zero annual rate cannot change the starting value.');years=(Math.log(end)-Math.log(start))/logRate;if(years<0)throw Error('The target is opposite to the direction of the annual rate.');if(!Number.isFinite(years)||years>100)throw Error('Required duration exceeds the supported 100 years.');}
 }
 const totalReturn=bounded((end/start-1)*100,'Total return'),multiple=bounded(end/start,'Growth multiple'),gain=bounded(end-start,'Gain/loss');
 const times=[0];for(let year=1;year<years;year++)times.push(year);if(years>0)times.push(years);
 const points=times.map((year,index)=>({year,value:index===0?start:index===times.length-1?end:bounded(start*Math.exp(year*logRate),'Projection value')}));
 const rows=points.slice(1).map((p,index)=>({period:index+1,year:p.year,opening:points[index].value,growth:p.value-points[index].value,value:p.value}));
 const value=i.mode==='cagr'?`${numeric(rate)}%`:i.mode==='years'?`${numeric(years)} years`:money(i.mode==='ending'?end:start,i.currency);
 const doubling=rate>0?Math.log(2)/logRate:null,halving=rate<0&&rate> -100?Math.log(.5)/logRate:null;
 const details={mode:i.mode,currency:i.currency,start,end,years,rate,totalReturn,multiple,gain,points,rows,doubling,halving};
 return {value,rows:[['Compound annual growth rate',`${numeric(rate)}%`],['Starting value',money(start,i.currency)],['Ending value',money(end,i.currency)],['Duration',`${numeric(years)} years`],['Total growth / loss',`${numeric(totalReturn)}%`],['Value change',money(gain,i.currency)],['Growth multiple',`${numeric(multiple)}×`],['Doubling time at this rate',doubling===null?'Not applicable':`${numeric(doubling)} years`],['Halving time at this rate',halving===null?'Not applicable':`${numeric(halving)} years`]],details};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Period','Elapsed years',`Opening value (${d.currency})`,`Modeled growth (${d.currency})`,`Ending value (${d.currency})`].join(','),...d.rows.map(r=>[r.period,r.year.toPrecision(12),r.opening.toFixed(digits),r.growth.toFixed(digits),r.value.toFixed(digits)].join(','))].join('\r\n')+'\r\n';}

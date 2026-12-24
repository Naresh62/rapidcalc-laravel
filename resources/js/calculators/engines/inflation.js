export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range. Shorten the period or reduce the rate/amount.`);return v;};
export function calculate(i){
 if(!['future','power','rate'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const precision=i.currency==='JPY'?1:100;
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*precision-Math.round(v*precision))>1e-4)throw Error(`${label} must use the currency minor unit.`);return v;};
 const base=amount('amount','Base amount',i.mode==='rate'?1/precision:0),years=i.years;if(!Number.isFinite(years)||years<0||years>100||(i.mode==='rate'&&years===0))throw Error('Years must be 0–100, and positive when inferring a rate.');
 let rate,logFactor,knownFuture=null;
 if(i.mode==='rate'){knownFuture=amount('future','Known future price',1/precision);logFactor=Math.log(knownFuture)-Math.log(base);rate=bounded(Math.expm1(logFactor/years)*100,'Annualized inflation rate');}
 else{rate=i.rate;if(!Number.isFinite(rate)||rate< -99||rate>1000)throw Error('Annual inflation rate must be between -99% and 1000%.');logFactor=years*Math.log1p(rate/100);}
 const factor=Math.exp(logFactor),priceChange=bounded(Math.expm1(logFactor)*100,'Cumulative price change'),powerChange=bounded(Math.expm1(-logFactor)*100,'Purchasing-power change');
 const future=knownFuture??bounded(base*factor,'Future equivalent price'),power=bounded(base*Math.exp(-logFactor),'Purchasing power');
 const times=[0];for(let y=1;y<years;y++)times.push(y);if(years>0)times.push(years);
 const points=times.map(year=>{const f=years===0?0:logFactor*year/years;return {year,price:bounded(base*Math.exp(f),'Price path'),power:bounded(base*Math.exp(-f),'Power path')};});
 if(points.length>1){points.at(-1).price=future;points.at(-1).power=power;}
 const rows=points.slice(1).map((p,index)=>({period:index+1,...p}));
 const details={currency:i.currency,mode:i.mode,base,years,rate,factor,future,power,priceChange,powerChange,points,rows};
 return {value:i.mode==='future'?money(future,i.currency):i.mode==='power'?money(power,i.currency):`${numeric(rate)}% per year`,rows:[['Future price of today’s base amount',money(future,i.currency)],['Today’s value of fixed future cash',money(power,i.currency)],['Annual inflation / deflation',`${numeric(rate)}%`],['Cumulative price change',`${numeric(priceChange)}%`],['Change in fixed-cash purchasing power',`${numeric(powerChange)}%`],['Price multiplier',`${numeric(factor)}×`],['Time horizon',`${numeric(years)} years`]],details};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Period','Elapsed years',`Future price equivalent (${d.currency})`,`Today purchasing power of fixed cash (${d.currency})`].join(','),...d.rows.map(r=>[r.period,r.year.toPrecision(12),r.price.toFixed(digits),r.power.toFixed(digits)].join(','))].join('\r\n')+'\r\n';}

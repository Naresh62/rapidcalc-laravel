export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);
const bounded=(v,label)=>{if(!Number.isFinite(v)||v<0||v>1e15)throw Error(`${label} exceeds the supported range.`);return v;};
export function calculate(i){
 if(!['interest','principal','rate','time'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');if(!['years','months','weeks','days'].includes(i.unit))throw Error('Choose a time unit.');
 const factor=i.currency==='JPY'?1:100;
 const moneyInput=(key,label)=>{const v=i[key];if(!Number.isFinite(v)||v<0||v>1e9)throw Error(`${label} must be between zero and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return v;};
 const dayBasis=['days','weeks'].includes(i.unit)?Number(i.day_basis):365;if(![360,365].includes(dayBasis))throw Error('Choose a 360- or 365-day year.');
 const perYear={years:1,months:12,weeks:dayBasis/7,days:dayBasis}[i.unit];
 let principal,interest,rate,years;
 if(i.mode!=='principal')principal=moneyInput('principal','Principal');if(i.mode!=='interest')interest=moneyInput('interest','Interest amount');
 if(i.mode!=='rate'){rate=i.rate;if(!Number.isFinite(rate)||rate<0||rate>1000)throw Error('Annual rate must be between 0% and 1000%.');}
 if(i.mode!=='time'){if(!Number.isFinite(i.time)||i.time<0)throw Error('Time must be nonnegative and finite.');years=i.time/perYear;if(years>100)throw Error('Time must be 100 years or less.');}
 if(i.mode==='interest')interest=bounded(principal*(rate/100)*years,'Interest');
 else if(i.mode==='principal'){if(rate===0||years===0)throw Error('Positive rate and time are needed to solve a unique principal.');principal=bounded(interest/(rate/100)/years,'Principal');}
 else if(i.mode==='rate'){if(principal===0||years===0)throw Error('Positive principal and time are needed to solve a unique rate.');rate=bounded(interest/principal/years*100,'Annual rate');}
 else{if(principal===0||rate===0)throw Error('Positive principal and rate are needed to solve a unique time.');years=bounded(interest/principal/(rate/100),'Years');if(years>100)throw Error('Required time exceeds 100 years.');}
 const total=bounded(principal+interest,'Final amount'),time=years*perYear;
 const compoundCandidate=principal===0?0:principal*Math.exp(years*Math.log1p(rate/100));
 const compound=Number.isFinite(compoundCandidate)&&compoundCandidate<=1e15?compoundCandidate:null;
 const times=[0];for(let y=1;y<years;y++)times.push(y);if(years>0)times.push(years);
 const points=times.map(y=>({year:y,simple:bounded(principal*(1+rate/100*y),'Projection value'),compound:compound===null?null:principal===0?0:principal*Math.exp(y*Math.log1p(rate/100))}));
 if(points.length>1)points.at(-1).simple=total;
 const rows=points.slice(1).map((p,index)=>({period:index+1,year:p.year,simple:p.simple,interest:p.simple-principal,compound:p.compound}));
 const d={mode:i.mode,currency:i.currency,principal,interest,rate,years,time,unit:i.unit,dayBasis,total,compound,difference:compound===null?null:compound-total,points,rows};
 return {value:i.mode==='interest'?money(interest,i.currency):i.mode==='principal'?money(principal,i.currency):i.mode==='rate'?`${numeric(rate)}% per year`:`${numeric(time)} ${i.unit}`,rows:[['Principal',money(principal,i.currency)],['Simple interest',money(interest,i.currency)],['Final amount',money(total,i.currency)],['Annual simple rate',`${numeric(rate)}%`],['Time in years',numeric(years)],['Time in selected unit',`${numeric(time)} ${i.unit}`],['Annual-compound illustration',compound===null?'Beyond comparison range':money(compound,i.currency)],['Compound illustration minus simple',compound===null?'Unavailable':money(compound-total,i.currency)]],details:d};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Period','Elapsed years',`Simple final value (${d.currency})`,`Simple accumulated interest (${d.currency})`,`Annual-compound illustration (${d.currency})`].join(','),...d.rows.map(r=>[r.period,r.year.toPrecision(12),r.simple.toFixed(digits),r.interest.toFixed(digits),r.compound===null?'':r.compound.toFixed(digits)].join(','))].join('\r\n')+'\r\n';}

export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const money=(v,c='USD')=>new Intl.NumberFormat('en-US',{style:'currency',currency:c}).format(v);
export function calculate(i){
 const currency=i.currency||'USD';if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');
 const get=(key,min,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isFinite(n)||n<min||n>max)throw Error(`Invalid ${key}.`);return n;};
 const amount=get('amount',0,1e9),hours=get('hours',.1,168),days=get('days',1,7),weeks=get('weeks',.1,52),period=i.period;
 if(!Number.isInteger(days))throw Error('Workdays must be a whole number from 1 to 7.');if(hours/days>24)throw Error('Hours per paid workday cannot exceed 24.');
 const factors={annual:1,monthly:12,semimonthly:24,biweekly:26,weekly:weeks,daily:weeks*days,hourly:weeks*hours};
 if(!Object.hasOwn(factors,period))throw Error('Choose a supported pay period.');
 const annual=amount*factors[period];if(!Number.isFinite(annual)||annual>1e12)throw Error('Annual equivalent exceeds supported range.');
 const values={annual,monthly:annual/12,semimonthly:annual/24,biweekly:annual/26,weekly:annual/weeks,daily:annual/(weeks*days),hourly:annual/(weeks*hours)};
 const details={amount,period,hours,days,weeks,currency,annualHours:hours*weeks,hoursPerDay:hours/days,values};
 return {value:money(values.hourly,currency)+'/hour',rows:Object.entries(values).map(([k,v])=>[LABELS[k],money(v,currency)]),details};
}
export const LABELS={annual:'Annual gross pay',monthly:'Monthly average (12/year)',semimonthly:'Twice-monthly equivalent (24/year)',biweekly:'Biweekly equivalent (26/year)',weekly:'Per paid week',daily:'Per paid workday',hourly:'Per paid hour'};
export function toCsv(d){const rows=[['Input amount',d.amount,d.currency],['Input pay period',d.period,''],['Paid hours per week',d.hours,'hours'],['Paid days per week',d.days,'days'],['Paid weeks per year',d.weeks,'weeks'],['Annual paid hours',d.annualHours,'hours'],...Object.entries(d.values).map(([k,v])=>[LABELS[k],v,d.currency])];return 'Metric,Value,Unit\r\n'+rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

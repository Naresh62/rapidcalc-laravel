export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const money=(v,c='USD')=>new Intl.NumberFormat('en-US',{style:'currency',currency:c}).format(v);
export function calculate(i){
 const currency=i.currency||'USD';if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');const scale=currency==='JPY'?1:100;
 const get=(key,max)=>{const v=i[key];if(v===null||v===undefined||String(v).trim()==='')throw Error(`Enter ${key}.`);const n=Number(v);if(!Number.isFinite(n)||n<0||n>max)throw Error(`Invalid ${key}.`);return n;};
 const bill=get('bill',1e9),tax=get('tax',1e9),rate=get('rate',100),people=get('people',10000),basis=i.basis;
 if(people<1||!Number.isInteger(people))throw Error('People must be a whole number from 1 to 10000.');if(!['before','after'].includes(basis))throw Error('Choose the tip basis.');
 const cents=v=>{const n=Math.round(v*scale);if(Math.abs(v*scale-n)>1e-5)throw Error(currency==='JPY'?'Enter whole-yen amounts.':'Enter amounts with at most two decimals.');return n;};
 const billUnits=cents(bill),taxUnits=cents(tax),base=billUnits+(basis==='after'?taxUnits:0),raw=base*rate/100,tipUnits=Math.floor(raw+.5+Number.EPSILON*Math.max(1,raw)*2),totalUnits=billUnits+taxUnits+tipUnits;
 if(!Number.isSafeInteger(totalUnits))throw Error('Result exceeds safe currency precision.');const lowUnits=Math.floor(totalUnits/people),highCount=totalUnits%people,lowCount=people-highCount;
 const details={bill:billUnits/scale,tax:taxUnits/scale,rate,people,basis,currency,tipBase:base/scale,tip:tipUnits/scale,total:totalUnits/scale,low:lowUnits/scale,high:(lowUnits+1)/scale,lowCount,highCount,totalUnits,scale};
 const split=highCount?`${highCount} × ${money(details.high,currency)}; ${lowCount} × ${money(details.low,currency)}`:`${people} × ${money(details.low,currency)}`;
 return {value:money(details.total,currency),rows:[['Tip amount',money(details.tip,currency)],['Tip basis amount',money(details.tipBase,currency)],['Bill including tax',money((billUnits+taxUnits)/scale,currency)],['Equal split with remainder allocated',split]],details};
}
export function toCsv(d){const rows=[['Bill before tax',d.bill,d.currency],['Tax amount',d.tax,d.currency],['Tip percentage',d.rate,'%'],['Tip basis',d.basis,''],['Tip base amount',d.tipBase,d.currency],['Tip amount',d.tip,d.currency],['Total',d.total,d.currency],['People',d.people,'people'],['Lower payment per person',d.low,d.currency],['People paying lower amount',d.lowCount,'people'],['Higher payment per person',d.highCount?d.high:'Not needed',d.currency],['People paying higher amount',d.highCount,'people']];return 'Metric,Value,Unit\r\n'+rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

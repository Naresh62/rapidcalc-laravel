export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const money=(v,c='USD')=>new Intl.NumberFormat('en-US',{style:'currency',currency:c}).format(v);
export function calculate(i){
 const currency=i.currency||'USD';if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');
 const scale=currency==='JPY'?1:100;
 const get=(key,max)=>{const raw=i[key];if(raw===null||raw===undefined||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isFinite(n)||n<0||n>max)throw Error(`Invalid ${key}.`);return n;};
 const price=get('price',1e9),discount=get('discount',100),extra=get('extra',100),quantity=get('quantity',1e6);
 if(quantity<1||!Number.isInteger(quantity))throw Error('Quantity must be a whole number from 1 to 1000000.');
 const units=Math.round(price*scale);if(Math.abs(price*scale-units)>1e-5)throw Error(currency==='JPY'?'Enter a whole-yen price.':'Enter a price with at most two decimals.');
 const round=n=>Math.floor(n+0.5+Number.EPSILON*Math.max(1,n)*2);
 const first=round(units*(1-discount/100)),final=round(first*(1-extra/100));
 const originalUnits=units*quantity;if(!Number.isSafeInteger(originalUnits))throw Error('Total exceeds safe currency precision. Reduce price or quantity.');
 const original=originalUnits/scale,total=final*quantity/scale,savings=(units-final)*quantity/scale;
 const effective=units===0?null:(units-final)/units*100,theoretical=(1-(1-discount/100)*(1-extra/100))*100;
 const details={price:units/scale,discount,extra,quantity,currency,afterFirst:first/scale,finalUnit:final/scale,original,total,savings,effective,theoretical};
 return {value:money(total,currency),rows:[['Original total',money(original,currency)],['After first discount (unit)',money(first/scale,currency)],['Final unit price',money(final/scale,currency)],['Total savings',money(savings,currency)],['Achieved discount',effective===null?'Unavailable (zero original price)':`${Number(effective.toFixed(6))}%`],['Combined discount before rounding',`${Number(theoretical.toFixed(6))}%`]],details};
}
export function toCsv(d){return 'Metric,Value,Unit\r\n'+[['Original unit price',d.price,d.currency],['First discount',d.discount,'%'],['Extra discount',d.extra,'%'],['Quantity',d.quantity,'units'],['After first discount per unit',d.afterFirst,d.currency],['Final unit price',d.finalUnit,d.currency],['Original total',d.original,d.currency],['Final total',d.total,d.currency],['Total savings',d.savings,d.currency],['Achieved discount',d.effective===null?'Unavailable':d.effective,'%'],['Combined before rounding',d.theoretical,'%']].map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

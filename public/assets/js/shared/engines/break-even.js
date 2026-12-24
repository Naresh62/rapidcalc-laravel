export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export function numeric(v){return new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);}
function cash(units,factor){if(units>BigInt(Number.MAX_SAFE_INTEGER)||units< -BigInt(Number.MAX_SAFE_INTEGER))throw Error('The calculated totals exceed supported currency precision. Reduce costs, prices or volume.');return Number(units)/factor;}
const ceilRatio=(a,b)=>Number((a+b-1n)/b);
export function scenario(d,quantity){
 if(!Number.isSafeInteger(quantity)||quantity<0)throw Error('Quantity must be a nonnegative whole number.');const q=BigInt(quantity),p=BigInt(d.priceUnits),v=BigInt(d.variableUnits),f=BigInt(d.fixedUnits);
 return {quantity,revenue:cash(q*p,d.factor),variable:cash(q*v,d.factor),totalCost:cash(f+q*v,d.factor),profit:cash(q*(p-v)-f,d.factor)};
}
export function calculate(i){
 if(!['units','price'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');if(!['month','year','custom'].includes(i.period))throw Error('Choose a cost period.');const factor=i.currency==='JPY'?1:100;
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return Math.round(v*factor);};
 const fixedUnits=amount('fixed','Fixed costs'),variableUnits=amount('variable','Variable cost per unit'),targetUnits=amount('target_profit','Target profit');
 if(!Number.isInteger(i.quantity)||i.quantity<0||i.quantity>1e9)throw Error('Planned sales must be 0–1000000000 whole units.');
 let priceUnits;if(i.mode==='price'){if(i.quantity===0)throw Error('Enter planned sales above zero to solve a unit price.');priceUnits=variableUnits+ceilRatio(BigInt(fixedUnits)+BigInt(targetUnits),BigInt(i.quantity));}else priceUnits=amount('price','Selling price per unit',1/factor);
 const marginUnits=priceUnits-variableUnits,margin=marginUnits/factor,breakEven=marginUnits>0?ceilRatio(BigInt(fixedUnits),BigInt(marginUnits)):fixedUnits===0?0:null;
 const neededUnits=marginUnits>0?ceilRatio(BigInt(fixedUnits)+BigInt(targetUnits),BigInt(marginUnits)):fixedUnits===0&&targetUnits===0?0:null;
 const theoretical=marginUnits>0?fixedUnits/marginUnits:fixedUnits===0?0:null;
 const base={currency:i.currency,factor,mode:i.mode,period:i.period,priceUnits,variableUnits,fixedUnits,price:priceUnits/factor,variable:variableUnits/factor,fixed:fixedUnits/factor,quantity:i.quantity,targetProfit:targetUnits/factor,margin,marginPercent:priceUnits===0?null:marginUnits/priceUnits*100,breakEven,neededUnits,theoretical};
 const forecast=scenario(base,i.quantity),breakEvenSales=breakEven===null?null:scenario(base,breakEven).revenue,safety=breakEven===null?null:i.quantity-breakEven;
 const maxQuantity=Math.ceil(Math.max(1,i.quantity*1.25,(breakEven??0)*1.25,(neededUnits??0)*1.1));
 const quantities=new Set([0,i.quantity,maxQuantity]);for(const q of [breakEven,neededUnits])if(q!==null)for(const multiplier of [.5,.75,1,1.25])quantities.add(Math.ceil(q*multiplier));
 const scenarios=[...quantities].filter(q=>q<=maxQuantity).sort((a,b)=>a-b).map(q=>scenario(base,q));scenario(base,maxQuantity);
 const status=marginUnits>0?'Positive contribution':marginUnits===0?'No contribution toward fixed costs':'Each sale loses money before fixed costs';
 const d={...base,forecast,breakEvenSales,safety,maxQuantity,scenarios,status};
 return {value:i.mode==='price'?money(d.price,i.currency):breakEven===null?'No finite break-even':`${numeric(breakEven)} units${marginUnits<0?' (zero sales only)':''}`,rows:[['Contribution per unit',money(margin,i.currency)],['Contribution margin ratio',d.marginPercent===null?'Not defined':`${numeric(d.marginPercent)}%`],['Whole-unit break-even sales',breakEvenSales===null?'Unavailable':money(breakEvenSales,i.currency)],['Units for target profit',neededUnits===null?'Not attainable at this price':numeric(neededUnits)],['Revenue at planned sales',money(forecast.revenue,i.currency)],['Total cost at planned sales',money(forecast.totalCost,i.currency)],['Profit / loss at planned sales',money(forecast.profit,i.currency)],['Margin of safety',safety===null?'Unavailable':`${numeric(safety)} units`],['Selling price used',money(d.price,i.currency)],['Cost period',i.period==='custom'?'Your chosen common period':`One ${i.period}`]],details:d};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Cost period','Units',`Revenue (${d.currency})`,`Variable costs (${d.currency})`,`Total costs (${d.currency})`,`Profit or loss (${d.currency})`].join(','),...d.scenarios.map(r=>[d.period,r.quantity,...[r.revenue,r.variable,r.totalCost,r.profit].map(v=>v.toFixed(digits))].join(','))].join('\r\n')+'\r\n';}

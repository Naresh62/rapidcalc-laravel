export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export function numeric(v){return v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);}
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range.`);return v;};
function targetSale(costUnits,incomeUnits,target,factor){
 const text=String(target),m=/^(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?$/i.exec(text),fraction=m[3]||'',scale=fraction.length-Number(m[4]||0);
 let numerator=BigInt(m[2]+fraction)*(m[1]?-1n:1n),denominator=1n;
 if(scale>=0)denominator=10n**BigInt(scale);else numerator*=10n**BigInt(-scale);
 const divisor=100n*denominator,needed=BigInt(costUnits)*(divisor+numerator)-BigInt(incomeUnits)*divisor;
 const units=needed<=0n?0n:(needed+divisor-1n)/divisor;
 if(units>BigInt(Number.MAX_SAFE_INTEGER))throw Error('Required sale value exceeds the supported currency precision.');return Number(units)/factor;
}
export function calculate(i){
 if(!['roi','target'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');if(!['none','terminal'].includes(i.annualize))throw Error('Choose an annualization assumption.');
 const factor=i.currency==='JPY'?1:100;
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e12)throw Error(`${label} must be between ${min} and one trillion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-3)throw Error(`${label} must use the currency minor unit.`);return v;};
 const investment=amount('investment','Investment amount',1/factor),buyFees=amount('buy_fees','Purchase fees'),operating=amount('operating','Other costs'),sellFees=amount('sell_fees','Exit fees'),income=amount('income','Other income');
 const costUnits=[investment,buyFees,operating,sellFees].reduce((sum,v)=>sum+Math.round(v*factor),0),totalCost=costUnits/factor;
 let sale,requested=null;
 if(i.mode==='target'){requested=i.target_roi;if(!Number.isFinite(requested)||requested< -100||requested>1e6)throw Error('Target ROI must be between -100% and 1000000%.');sale=targetSale(costUnits,Math.round(income*factor),requested,factor);}
 else sale=amount('sale','Gross final value');
 const receipts=bounded(sale+income,'Total receipts'),profit=bounded(receipts-totalCost,'Net profit/loss'),roi=bounded(profit/totalCost*100,'ROI'),multiple=bounded(receipts/totalCost,'Return multiple'),breakEven=Math.max(0,costUnits-Math.round(income*factor))/factor;
 let annualized=null,years=null;
 if(i.annualize==='terminal'){years=i.years;if(!Number.isFinite(years)||years<.01||years>100)throw Error('Annualization period must be 0.01–100 years.');annualized=receipts===0?-100:bounded(Math.expm1(Math.log(receipts/totalCost)/years)*100,'Annualized proxy');}
 const ledger=[{type:'Outflow',item:'Investment amount',amount:-investment},{type:'Outflow',item:'Purchase fees',amount:-buyFees},{type:'Outflow',item:'Other costs',amount:-operating},{type:'Outflow',item:'Exit fees',amount:-sellFees},{type:'Inflow',item:'Gross final value',amount:sale},{type:'Inflow',item:'Other income',amount:income}];
 const details={mode:i.mode,currency:i.currency,investment,buyFees,operating,sellFees,income,totalCost,sale,requested,receipts,profit,roi,multiple,breakEven,annualized,years,ledger};
 const rows=[['Net profit / loss',money(profit,i.currency)],['Total invested and costs',money(totalCost,i.currency)],['Total value and income received',money(receipts,i.currency)],['Actual simple ROI',`${numeric(roi)}%`],['Return multiple on total cost',`${numeric(multiple)}×`],['Gross final value to break even',money(breakEven,i.currency)],['All fees and other costs',money(buyFees+operating+sellFees,i.currency)],['Annualized endpoint proxy',annualized===null?'Not enabled':`${numeric(annualized)}%`]];
 if(requested!==null)rows.push(['Requested ROI',`${numeric(requested)}%`]);
 return {value:i.mode==='roi'?`${numeric(roi)}%`:money(sale,i.currency),rows,details};
}
export function toCsv(d){return [['Type','Item','Value','Unit'],...d.ledger.map(r=>[r.type,r.item,r.amount.toFixed(d.currency==='JPY'?0:2),d.currency]),['Summary','Net profit or loss',d.profit.toFixed(d.currency==='JPY'?0:2),d.currency],['Summary','Simple ROI',d.roi.toPrecision(12),'Percent'],['Summary','Return multiple',d.multiple.toPrecision(12),'Multiple'],...(d.annualized===null?[]:[['Assumption','All costs at start; all receipts at end',d.years,'Years'],['Summary','Annualized endpoint proxy',d.annualized.toPrecision(12),'Percent']])].map(r=>r.join(',')).join('\r\n')+'\r\n';}

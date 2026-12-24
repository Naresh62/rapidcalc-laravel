export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range. Reduce the amount, duration or rate.`);return v;};
export function calculate(i){
 if(!['simple','discounted'].includes(i.display))throw Error('Choose a payback result.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=i.currency==='JPY'?1:100;
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return v;};
 const investment=amount('investment','Initial investment',1/factor),annual=amount('annual','First-year net cash inflow'),years=i.years,growth=i.growth,discount=i.discount;
 if(!Number.isInteger(years)||years<1||years>100)throw Error('Project life must be 1–100 whole years.');if(!Number.isFinite(growth)||growth< -100||growth>100)throw Error('Annual cash-flow growth must be between -100% and 100%.');if(!Number.isFinite(discount)||discount< -99||discount>1000)throw Error('Annual discount rate must be between -99% and 1000%.');
 let cumulative=0,pvTotal=0,simple=null,discounted=null,simpleYear=null,discountedYear=null;const rows=[],points=[{year:0,simple:-investment,discounted:-investment}],tolerance=Number.EPSILON*8*Math.max(1,investment);
 for(let year=1;year<=years;year++){
  const cash=bounded(annual*(1+growth/100)**(year-1),'Annual cash flow'),pv=bounded(cash*Math.exp(-year*Math.log1p(discount/100)),'Discounted cash flow'),previous=cumulative,previousPv=pvTotal;cumulative=bounded(cumulative+cash,'Cumulative cash flow');pvTotal=bounded(pvTotal+pv,'Cumulative present value');
  if(simple===null&&cash>0&&cumulative+tolerance>=investment){simple=year-1+Math.max(0,Math.min(1,(investment-previous)/cash));simpleYear=year;}
  if(discounted===null&&pv>0&&pvTotal+tolerance>=investment){discounted=year-1+Math.max(0,Math.min(1,(investment-previousPv)/pv));discountedYear=year;}
  const row={year,cash,pv,cumulative,pvTotal,simpleBalance:cumulative-investment,discountedBalance:pvTotal-investment};rows.push(row);points.push({year,simple:row.simpleBalance,discounted:row.discountedBalance});
 }
 const npv=bounded(pvTotal-investment,'NPV'),profit=bounded(cumulative-investment,'Undiscounted net gain'),roi=bounded(profit/investment*100,'Undiscounted ROI'),index=bounded(pvTotal/investment,'Profitability index'),selected=i.display==='simple'?simple:discounted;
 const d={display:i.display,currency:i.currency,investment,annual,years,growth,discount,simple,discounted,simpleYear,discountedYear,cumulative,pvTotal,npv,profit,roi,index,rows,points};
 const period=v=>v===null?`Not recovered within ${years} years`:`${numeric(v)} years (interpolated)`;
 return {value:period(selected),rows:[['Simple payback (approx.)',period(simple)],['Discounted payback (approx.)',period(discounted)],['First full year-end: simple recovery',simpleYear===null?'Not within project life':`Year ${simpleYear}`],['First full year-end: discounted recovery',discountedYear===null?'Not within project life':`Year ${discountedYear}`],['Project net present value',money(npv,i.currency)],['Total net inflows before discounting',money(cumulative,i.currency)],['Undiscounted net gain / loss',money(profit,i.currency)],['Undiscounted total ROI',`${numeric(roi)}%`],['Profitability index (PV / investment)',`${numeric(index)}×`]],details:d};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Year',...['Net inflow','Discounted inflow','Cumulative inflow','Cumulative present value','Cumulative minus investment','Present value minus investment'].map(k=>`${k} (${d.currency})`)].join(','),...d.rows.map(r=>[r.year,...['cash','pv','cumulative','pvTotal','simpleBalance','discountedBalance'].map(k=>r[k].toFixed(digits))].join(','))].join('\r\n')+'\r\n';}

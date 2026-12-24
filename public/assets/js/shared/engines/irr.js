export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(Math.abs(v)<(c==='JPY'?.5:.005)?0:v);}
export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:8}).format(v);
const bounded=(v,label)=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range. Reduce amounts, periods or rates.`);return v;};
function signs(flows){let previous=0,count=0;for(const cash of flows){const s=Math.sign(cash);if(s!==0){if(previous&&s!==previous)count++;previous=s;}}return count;}
function solve(flows,f){
 const changes=signs(flows);if(!flows.some(v=>v>0))return {irr:null,periodIrr:null,residual:null,reason:'No positive inflows; a finite investment IRR is not determined.',changes};
 if(changes!==1)return {irr:null,periodIrr:null,residual:null,reason:'Multiple sign changes: this solver does not select one potentially ambiguous IRR. MIRR remains available.',changes};
 const scale=Math.max(...flows.map(Math.abs)),normalized=flows.map(v=>v/scale);
 const evaluate=s=>{let total=0,correction=0;for(let t=0;t<normalized.length;t++){const term=normalized[t]*Math.exp(-s*t/f)-correction,next=total+term;correction=(next-total)-term;total=next;}return total;};
 let lo=Math.log(.0001),hi=Math.log(10001),a=evaluate(lo),b=evaluate(hi);
 if(a!==0&&b!==0&&Math.sign(a)===Math.sign(b))return {irr:null,periodIrr:null,residual:null,reason:'No unique root bracketed in the supported annual range of -99.99% to 1000000%.',changes};
 let root=evaluate(0)===0?0:a===0?lo:b===0?hi:null;
 if(root===null){for(let k=0;k<160;k++){const mid=(lo+hi)/2;if(mid===lo||mid===hi)break;const value=evaluate(mid);if(value===0){lo=hi=mid;break;}if(Math.sign(value)===Math.sign(a)){lo=mid;a=value;}else hi=mid;}root=(lo+hi)/2;}
 return {irr:Math.expm1(root)*100,periodIrr:Math.expm1(root/f)*100,residual:evaluate(root)*scale,reason:'Single-sign-change cash-flow pattern; bracketed IRR.',changes};
}
export function calculate(i){
 if(!['irr','mirr'].includes(i.display))throw Error('Choose IRR or MIRR as the main result.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const f={annual:1,quarterly:4,monthly:12}[i.frequency];if(!f)throw Error('Choose yearly, quarterly or monthly intervals.');const factor=i.currency==='JPY'?1:100;
 const amount=(v,label,min)=>{if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} is outside its supported amount range.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return v;};
 const initial=amount(i.initial,'Initial investment',1/factor),count=i.periods;if(!Number.isInteger(count)||count<1||count>30)throw Error('Use 1–30 whole future periods.');
 for(const [v,label]of [[i.finance,'Finance rate'],[i.reinvest,'Reinvestment rate']])if(!Number.isFinite(v)||v< -99||v>1000)throw Error(`${label} must be an effective annual rate from -99% to 1000%.`);
 const flows=[-initial];for(let p=1;p<=count;p++)flows.push(amount(i['cf_'+p],`Cash flow ${p}`,-1e9));
 const root=solve(flows,f),financeLog=Math.log1p(i.finance/100),reinvestLog=Math.log1p(i.reinvest/100),rows=[];let pvNegative=0,fvPositive=0,totalCash=0;
 for(let period=0;period<=count;period++){
  const cash=flows[period],years=period/f,pvCost=cash<0?bounded(-cash*Math.exp(-years*financeLog),'PV of negative flow'):0,fvBenefit=cash>0?bounded(cash*Math.exp((count-period)/f*reinvestLog),'Terminal value of positive flow'):0;
  pvNegative=bounded(pvNegative+pvCost,'PV of outflows');fvPositive=bounded(fvPositive+fvBenefit,'Terminal value of inflows');totalCash=bounded(totalCash+cash,'Undiscounted net cash');rows.push({period,years,cash,pvCost,fvBenefit});
 }
 let mirr=fvPositive===0?null:bounded(Math.expm1((Math.log(fvPositive)-Math.log(pvNegative))/(count/f))*100,'Annualized MIRR'),periodMirr=mirr===null?null:Math.expm1((Math.log(fvPositive)-Math.log(pvNegative))/count)*100;
 let mirrReason=fvPositive===0?'No positive inflows.':'Calculated from finance and reinvestment assumptions.';if(mirr!==null&&100+mirr<1e-8){mirr=null;mirrReason='Annualized MIRR is too close to -100% for display precision; per-period MIRR remains available.';}
 const selected=i.display==='irr'?root.irr:mirr,d={display:i.display,currency:i.currency,frequency:i.frequency,periodsPerYear:f,initial,count,years:count/f,finance:i.finance,reinvest:i.reinvest,...root,mirr,mirrReason,periodMirr,pvNegative,fvPositive,totalCash,rows};
 const pct=v=>v===null?'Unavailable':`${numeric(v)}%`;
 return {value:selected===null?(i.display==='irr'?'IRR not assessed / unavailable':'MIRR unavailable'):`${numeric(selected)}% per year`,rows:[['IRR — effective annual',pct(root.irr)],['IRR — per cash-flow period',pct(root.periodIrr)],['MIRR — effective annual',pct(mirr)],['MIRR — per cash-flow period',pct(periodMirr)],['Cash-flow sign changes',String(root.changes)],['PV of outflows at finance rate',money(pvNegative,i.currency)],['Terminal value of inflows at reinvestment rate',money(fvPositive,i.currency)],['Undiscounted net cash result',money(totalCash,i.currency)],['Horizon',`${count} periods / ${numeric(count/f)} years`]],details:d};
}
export function toCsv(d){
 const digits=d.currency==='JPY'?0:2,rows=[['Type','Period','Elapsed years','Net cash flow','PV outflow at finance rate','Terminal FV inflow at reinvestment rate','Metric','Value','Unit']];
 for(const r of d.rows)rows.push(['Cash flow',r.period,r.years.toPrecision(12),r.cash.toFixed(digits),r.pvCost.toFixed(digits),r.fvBenefit.toFixed(digits),'','',d.currency]);
 for(const [metric,value,unit]of [['IRR effective annual',d.irr,'Percent'],['IRR per period',d.periodIrr,'Percent'],['MIRR effective annual',d.mirr,'Percent'],['MIRR per period',d.periodMirr,'Percent'],['Finance effective annual',d.finance,'Percent'],['Reinvestment effective annual',d.reinvest,'Percent'],['IRR status',d.reason,'Text'],['MIRR status',d.mirrReason,'Text']])rows.push(['Summary','','','','','',metric,value===null?'Unavailable':typeof value==='number'?value.toPrecision(12):value,unit]);
 const cell=v=>{const s=String(v);return /[,"\r\n]/.test(s)?'"'+s.replaceAll('"','""')+'"':s;};return rows.map(r=>r.map(cell).join(',')).join('\r\n')+'\r\n';
}

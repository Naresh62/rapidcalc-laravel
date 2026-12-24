const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};
export function calculate(i){
 const purchases=num(i,'purchases',0,1e15),opening=num(i,'opening',0,1e15),closing=num(i,'closing',0,1e15),days=num(i,'days',1,3660,true),average=(opening+closing)/2;
 if(average===0)throw Error('Average trade payables must be positive to calculate turnover.');
 const turnover=purchases/average;if(!Number.isFinite(turnover)||(purchases>0&&turnover===0))throw Error('Turnover exceeds supported range.');
 const paymentDays=turnover===0?null:days/turnover;
 if(paymentDays!==null&&!Number.isFinite(paymentDays))throw Error('Payment period exceeds supported range.');
 const details={purchases,opening,closing,days,average,turnover,paymentDays};
 return {value:fmt(turnover)+' times',rows:[['Net credit purchases',fmt(purchases)],['Average trade payables',fmt(average)],['Days in reporting period',fmt(days)],['Estimated payment period',paymentDays===null?'Not defined (zero credit purchases)':fmt(paymentDays)+' days']],details};
}
export const explain=d=>['Average trade payables = (opening '+fmt(d.opening)+' + closing '+fmt(d.closing)+') ÷ 2 = '+fmt(d.average)+'.','Turnover = net credit purchases '+fmt(d.purchases)+' ÷ average payables '+fmt(d.average)+' = '+fmt(d.turnover)+' times.','Payment period = '+d.days+' days ÷ turnover = '+(d.paymentDays===null?'undefined when turnover is zero':fmt(d.paymentDays)+' days')+'.','Use purchases on credit after relevant returns, and trade-payables balances in the same currency and period. This is an accounting estimate, not individual invoice due dates or financial advice.'];
export const toCsv=d=>csv([['Net credit purchases','Opening payables','Closing payables','Period days','Average trade payables','Turnover times','Estimated payment days'],[d.purchases,d.opening,d.closing,d.days,d.average,d.turnover,d.paymentDays??'Not defined']]);

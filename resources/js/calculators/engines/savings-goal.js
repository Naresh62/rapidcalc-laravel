export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
const limit=v=>{if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error('Projection is too large. Reduce the amounts, duration or return.');return v;};
function project(initial,deposit,q,months,timing){
 let balance=initial,invested=initial;const rows=[],points=[{month:0,balance,invested,growth:0}],yearly=[];
 for(let m=1;m<=months;m++){
  const opening=balance;balance=limit(timing==='begin'?(balance+deposit)*(1+q):balance*(1+q)+deposit);invested+=deposit;
  const growth=balance-opening-deposit,row={month:m,deposit,growth,invested,balance,gain:balance-invested};rows.push(row);points.push(row);
  const k=Math.floor((m-1)/12);if(!yearly[k])yearly[k]={year:k+1,months:0,deposit:0,growth:0};const y=yearly[k];y.months++;y.deposit+=deposit;y.growth+=growth;y.invested=invested;y.balance=balance;y.gain=balance-invested;
 }
 return {balance,invested,gain:balance-invested,rows,points,yearly};
}
export function calculate(i){
 const n=(key,label,min,max)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>max)throw Error(`${label} must be between ${min} and ${max}.`);return v;};
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=i.currency==='JPY'?1:100;
 const initial=n('initial','Current savings',0,1e9),target=n('target','Target amount',1/factor,1e9),monthly=n('monthly','Current monthly saving',0,1e9),rate=n('rate','Annual return',-99,100),term=n('term','Goal timeframe',1/12,600);
 for(const [v,label] of [[initial,'Current savings'],[target,'Target amount'],[monthly,'Monthly saving']])if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);
 if(!['years','months'].includes(i.term_unit))throw Error('Choose years or months.');
 const requested=term*(i.term_unit==='years'?12:1),months=Math.round(requested);if(months<1||months>600||Math.abs(requested-months)>1e-8)throw Error('Goal timeframe must equal 1–600 whole months.');
 if(!['begin','end'].includes(i.timing))throw Error('Choose beginning or end of month.');
 if(!['effective','nominal'].includes(i.convention))throw Error('Choose a valid annual return convention.');
 const q=i.convention==='effective'?Math.expm1(Math.log1p(rate/100)/12):rate/1200;
 const initialFuture=limit(initial*(1+q)**months),unit=project(0,1,q,months,i.timing).balance;
 const raw=Math.max(0,(target-initialFuture)/unit),requiredMonthly=Math.ceil(raw*factor)/factor;
 const current=project(initial,monthly,q,months,i.timing),required=project(initial,requiredMonthly,q,months,i.timing);
 let reachMonth=initial>=target?0:null,balance=initial;
 if(reachMonth===null)for(let m=1;m<=600;m++){balance=i.timing==='begin'?(balance+monthly)*(1+q):balance*(1+q)+monthly;if(balance>=target){reachMonth=m;break;}}
 const gap=target-current.balance,details={currency:i.currency,initial,target,monthly,rate,monthlyRate:q,months,timing:i.timing,convention:i.convention,requiredMonthly,current,required,gap,reachMonth};
 return {value:money(requiredMonthly,i.currency),rows:[['Projected balance with current saving',money(current.balance,i.currency)],['Goal amount at deadline',money(target,i.currency)],[gap>0?'Estimated shortfall':'Estimated surplus',money(Math.abs(gap),i.currency)],['Extra monthly saving needed',money(Math.max(0,requiredMonthly-monthly),i.currency)],['Total invested with current plan',money(current.invested,i.currency)],['Estimated gain / loss with current plan',money(current.gain,i.currency)],['First month-end reaching goal',reachMonth===0?'Already reached today':reachMonth===null?'Not reached within 600 months':`${reachMonth} months`],['Deadline',`${months} months`],['Monthly rate used',`${(q*100).toFixed(4)}%`]],details};
}
export function toCsv(d,mode='yearly',plan='current'){
 if(!['monthly','yearly'].includes(mode)||!['current','required'].includes(plan))throw Error('Choose a valid schedule.');const rows=mode==='monthly'?d[plan].rows:d[plan].yearly,digits=d.currency==='JPY'?0:2;
 return [[mode==='monthly'?'Month':'Saving year',...['Contribution','Growth','Total invested','Balance','Gain or loss'].map(k=>`${k} (${d.currency})`)].join(','),...rows.map(r=>[r.month??r.year,...['deposit','growth','invested','balance','gain'].map(k=>r[k].toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

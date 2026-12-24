export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
const LIMIT=1e15;
function bounded(v){if(!Number.isFinite(v)||Math.abs(v)>LIMIT)throw Error('Projection is too large. Reduce the amounts, duration, return or step-up.');return v;}
export function calculate(i){
 function n(k,label,min,max){const v=i[k];if(!Number.isFinite(v)||v<min||v>max)throw Error(`${label} must be between ${min} and ${max}.`);return v;}
 const age=n('age','Current age',18,90),retire=n('retire','Retirement age',19,100),end=n('end','Plan through age',20,120);
 if(![age,retire,end].every(Number.isInteger))throw Error('Enter ages as whole years.');
 if(!(age<retire&&retire<end))throw Error('Retirement age must follow current age, and plan-through age must follow retirement.');
 const years=retire-age;if(years>50)throw Error('Time until retirement must be 50 years or less.');
 const savings=n('savings','Current retirement savings',0,1e9),monthly=n('monthly','Monthly investment',0,1e9),expenses=n('expenses','Monthly retirement expenses today',0.01,1e9),rate=n('rate','Annual return before retirement',-99,100),post=n('post','Annual return after retirement',-99,100),inflation=n('inflation','Annual inflation',0,50),step=n('step','Annual investment step-up',0,100);
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');
 const factor=i.currency==='JPY'?1:100;
 for(const v of [savings,monthly,expenses])if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error('Amounts must use the selected currency minor unit.');
 const months=years*12,retirementMonths=(end-retire)*12,q=Math.expm1(Math.log1p(rate/100)/12),p=Math.expm1(Math.log1p(post/100)/12),g=Math.expm1(Math.log1p(inflation/100)/12);
 const spending=bounded(expenses*(1+inflation/100)**years);
 // Beginning-of-month withdrawals; each payment grows with monthly inflation.
 let target=0,discounted=spending;
 for(let k=0;k<retirementMonths;k++){target=bounded(target+discounted);if(k+1<retirementMonths)discounted=bounded(discounted*(1+g)/(1+p));}
 let balance=savings,invested=savings,unit=0;const accumulation=[],points=[{month:0,age,balance,phase:'Saving'}];
 for(let m=1;m<=months;m++){
 const contribution=bounded(monthly*(1+step/100)**Math.floor((m-1)/12)),opening=balance;
 balance=bounded(balance*(1+q)+contribution);invested=bounded(invested+contribution);
 unit=bounded(unit*(1+q)+(1+step/100)**Math.floor((m-1)/12));
 const row={month:m,age:age+m/12,contribution,growth:balance-opening-contribution,balance,invested};accumulation.push(row);points.push({...row,phase:'Saving'});
 }
 const projected=balance,currentFuture=bounded(savings*(1+q)**months),requiredMonthly=Math.max(0,(target-currentFuture)/unit),gap=target-projected;
 const ceiling=Math.ceil(requiredMonthly*factor)/factor;
 const retirement=[];let firstShortfall=null,totalUnfunded=0,withdrawal=spending;
 for(let m=1;m<=retirementMonths;m++){
 const opening=balance,paid=Math.min(opening,withdrawal),unfunded=Math.max(0,withdrawal-paid),growth=(opening-paid)*p;
 if(unfunded>Math.max(1e-6,withdrawal*1e-10)&&firstShortfall===null)firstShortfall=retire+(m-1)/12;
 totalUnfunded=bounded(totalUnfunded+unfunded);balance=bounded(Math.max(0,opening-paid+growth));
 const row={month:m,age:retire+(m-1)/12,opening,withdrawal,paid,unfunded,growth,balance};retirement.push(row);points.push({month:months+m,age:retire+m/12,balance,phase:'Retired'});
 if(m<retirementMonths)withdrawal=bounded(withdrawal*(1+g));
 }
 const details={currency:i.currency,age,retire,end,years,months,retirementMonths,savings,monthly,expenses,rate,post,inflation,step,spending,target,projected,invested,gap,requiredMonthly:ceiling,firstShortfall,totalUnfunded,finalBalance:balance,accumulation,retirement,points};
 return {value:money(projected,i.currency),rows:[['Target fund at retirement',money(target,i.currency)],[gap>0?'Estimated fund shortfall':'Estimated surplus',money(Math.abs(gap),i.currency)],['Starting monthly investment needed',money(ceiling,i.currency)],['Extra starting monthly investment needed',money(Math.max(0,ceiling-monthly),i.currency)],['First retirement month’s expenses',money(spending,i.currency)],['Total invested before retirement',money(invested,i.currency)],['Plan funding',`${(projected/target*100).toFixed(1)}% of target`],['First unfunded withdrawal',firstShortfall===null?'None within this model':`Age ${Math.floor(firstShortfall)} years ${Math.round((firstShortfall%1)*12)} months`],['Balance at plan end',money(balance,i.currency)]],details};
}
export function toCsv(d,phase='saving'){
 if(!['saving','retired'].includes(phase))throw Error('Choose saving or retired.');
 const saving=phase==='saving',rows=saving?d.accumulation:d.retirement,keys=saving?['contribution','growth','invested','balance']:['withdrawal','paid','unfunded','growth','balance'],digits=d.currency==='JPY'?0:2;
 return [['Month','Age at '+(saving?'period end':'withdrawal'),...keys.map(k=>`${k} (${d.currency})`)].join(','),...rows.map(row=>[row.month,row.age.toFixed(4),...keys.map(k=>row[k].toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

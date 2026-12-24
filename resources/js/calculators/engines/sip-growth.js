export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export function calculate(i){
 function n(k,label,min,max){const v=i[k];if(!Number.isFinite(v)||v<min||v>max)throw Error(`${label} must be between ${min} and ${max}.`);return v;}
 const monthly=n('monthly','Monthly investment',0,1e9),initial=n('initial','Initial investment',0,1e9),years=n('years','Years',1/12,50),rate=n('rate','Expected annual return',-99,100),step=n('step','Annual step-up',0,100),inflation=n('inflation','Annual inflation',0,50);
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');
 if(!['begin','end'].includes(i.timing))throw Error('Choose beginning or end of month.');
 if(!['effective','nominal'].includes(i.convention))throw Error('Choose a valid annual rate convention.');
 if(monthly===0&&initial===0)throw Error('Enter a monthly or initial investment greater than zero.');
 const factor=i.currency==='JPY'?1:100;
 for(const v of [monthly,initial])if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error('Enter amounts in the selected currency minor unit.');
 const months=Math.round(years*12);if(Math.abs(years*12-months)>1e-8)throw Error('Investment duration must equal whole months.');
 const q=i.convention==='effective'?Math.expm1(Math.log1p(rate/100)/12):rate/1200;
 let balance=initial,invested=initial;const rows=[],points=[{month:0,balance,invested,gain:0}],yearly=[];
 for(let m=1;m<=months;m++){
 const deposit=monthly*(1+step/100)**Math.floor((m-1)/12),opening=balance;
 if(i.timing==='begin')balance=(balance+deposit)*(1+q);else balance=balance*(1+q)+deposit;
 invested+=deposit;
 if(!Number.isFinite(balance)||balance>1e15||invested>1e15)throw Error('Projection exceeds the supported range. Reduce the amount, return, duration or step-up.');
 const growth=balance-opening-deposit;
 const row={month:m,deposit,invested,growth,balance,gain:balance-invested};rows.push(row);points.push(row);
 const y=Math.floor((m-1)/12);if(!yearly[y])yearly[y]={year:y+1,months:0,deposit:0,growth:0};const a=yearly[y];a.months++;a.deposit+=deposit;a.growth+=growth;a.invested=invested;a.balance=balance;a.gain=balance-invested;
 }
 const gain=balance-invested,real=balance/(1+inflation/100)**(months/12);
 const details={currency:i.currency,months,monthly,initial,rate,step,inflation,timing:i.timing,convention:i.convention,monthlyRate:q,balance,invested,gain,real,rows,points,yearly};
 return {value:money(balance,i.currency),rows:[['Total invested',money(invested,i.currency)],['Estimated gain / loss',money(gain,i.currency)],['Value in today’s money',money(real,i.currency)],['Monthly investment in final year',money(rows.at(-1).deposit,i.currency)],['Duration',`${months} months`],['Monthly rate used',`${(q*100).toFixed(4)}%`]],details};
}
export function toCsv(d,mode='yearly'){
 if(!['monthly','yearly'].includes(mode))throw Error('Choose monthly or yearly.');
 const monthly=mode==='monthly',rows=monthly?d.rows:d.yearly,digits=d.currency==='JPY'?0:2;
 return [[monthly?'Month':'Investment year',`Contributions (${d.currency})`,`Growth (${d.currency})`,`Total invested (${d.currency})`,`Balance (${d.currency})`,`Gain or loss (${d.currency})`].join(','),...rows.map(r=>[monthly?r.month:r.year,...[r.deposit,r.growth,r.invested,r.balance,r.gain].map(v=>v.toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

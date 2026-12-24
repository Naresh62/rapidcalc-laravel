export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const digitsFor=currency=>currency==='JPY'?0:2;
export function money(value,currency='USD'){if(!CURRENCIES.includes(currency)||!Number.isFinite(value))throw Error('Choose a supported currency and finite amount.');return new Intl.NumberFormat('en-US',{style:'currency',currency,currencyDisplay:'symbol'}).format(value);}
function number(value,name,min,max){if(!Number.isFinite(value)||value<min||value>max)throw Error(`${name} must be between ${min} and ${max}.`);return value;}
const leap=y=>y%4===0&&(y%100!==0||y%400===0);
const days=(y,m)=>[31,leap(y)?29:28,31,30,31,30,31,31,30,31,30,31][m-1];
export function parseDate(text){const m=typeof text==='string'&&/^(\d{4})-(\d{2})-(\d{2})$/.exec(text);if(!m)throw Error('Enter a valid first payment date.');const y=Number(m[1]),month=Number(m[2]),d=Number(m[3]);if(y<1||y>9999||month<1||month>12||d<1||d>days(y,month))throw Error('Enter a valid first payment date.');return {y,m:month,d};}
export function paymentDate(first,offset){const p=parseDate(first);if(!Number.isInteger(offset)||offset<0)throw Error('Invalid payment offset.');const total=(p.y-1)*12+p.m-1+offset,y=Math.floor(total/12)+1,m=total%12+1;if(y>9999)throw Error('Payment schedule extends beyond year 9999. Choose an earlier first payment date.');return `${String(y).padStart(4,'0')}-${String(m).padStart(2,'0')}-${String(Math.min(p.d,days(y,m))).padStart(2,'0')}`;}
export function monthlyPayment(principal,annualRate,months){const r=annualRate/1200;return r===0?principal/months:principal*r/-Math.expm1(-months*Math.log1p(r));}
function schedule(principalUnits,rate,months,regularUnits,extraUnits,first,factor){
 let balance=principalUnits,interestTotal=0,paidTotal=0,extraTotal=0;const rows=[],points=[{month:0,balance:principalUnits/factor,interest:0}];
 for(let month=1;month<=months&&balance>0;month++){
  const opening=balance,interest=Math.round(balance*rate),due=balance+interest;
  const scheduled=month===months?due:Math.min(regularUnits,due);
  if(scheduled<=interest&&balance>0)throw Error('The rounded monthly payment does not reduce principal. Use a shorter term, lower rate or larger loan amount.');
  const extra=Math.min(extraUnits,due-scheduled),payment=scheduled+extra,principal=payment-interest;balance-=principal;interestTotal+=interest;paidTotal+=payment;extraTotal+=extra;
  rows.push({month,date:paymentDate(first,month-1),opening:opening/factor,payment:payment/factor,principal:principal/factor,interest:interest/factor,extra:extra/factor,balance:balance/factor});points.push({month,balance:balance/factor,interest:interestTotal/factor});
 }
 if(balance!==0)throw Error('Unable to amortize this loan within the selected term.');
 return {months:rows.length,interest:interestTotal/factor,totalPaid:paidTotal/factor,totalExtra:extraTotal/factor,lastPayment:rows.at(-1).payment,payoffDate:rows.at(-1).date,rows,points};
}
export function yearlySchedule(rows){const years=[];for(const r of rows){const i=Math.floor((r.month-1)/12);if(!years[i])years[i]={year:i+1,date:r.date,payment:0,principal:0,interest:0,extra:0,balance:0,months:0};const y=years[i];y.date=r.date;y.payment+=r.payment;y.principal+=r.principal;y.interest+=r.interest;y.extra+=r.extra;y.balance=r.balance;y.months++;}return years;}
export function calculate(input){
 const currency=input.currency===undefined?'USD':input.currency;if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');const factor=10**digitsFor(currency);
 const principal=number(input.principal,'Loan amount',1/factor,1e9),rate=number(input.rate,'Annual interest rate',0,100),term=number(input.term,'Loan term',0,600),extra=number(input.extra,'Extra monthly principal',0,1e9);
 if(!['years','months'].includes(input.term_unit))throw Error('Choose years or months for the term.');
 const requested=term*(input.term_unit==='years'?12:1),months=Math.round(requested);
 if(months<1||months>600||Math.abs(requested-months)>1e-8)throw Error('Loan term must equal 1–600 whole months (up to 50 years).');
 for(const [value,name] of [[principal,'Loan amount'],[extra,'Extra payment']])if(Math.abs(value*factor-Math.round(value*factor))>1e-4)throw Error(`${name} must use ${digitsFor(currency)} decimal places or fewer for ${currency}.`);
 parseDate(input.first_payment);paymentDate(input.first_payment,months-1);
 const principalUnits=Math.round(principal*factor),extraUnits=Math.round(extra*factor),theoretical=monthlyPayment(principal,rate,months),regularUnits=Math.round(theoretical*factor);
 if(regularUnits<=0)throw Error('The rounded monthly payment is below the smallest currency unit. Choose a shorter term or larger loan amount.');
 const base=schedule(principalUnits,rate/1200,months,regularUnits,0,input.first_payment,factor),actual=extraUnits===0?base:schedule(principalUnits,rate/1200,months,regularUnits,extraUnits,input.first_payment,factor);
 const interestSaved=Math.max(0,Math.round((base.interest-actual.interest)*factor)/factor),monthsSaved=base.months-actual.months;
 const comparison=base.points.map((p,i)=>({month:p.month,standard:p.balance,extra:actual.points[Math.min(i,actual.points.length-1)].balance,interestSaved:Math.max(0,p.interest-actual.points[Math.min(i,actual.points.length-1)].interest)}));
 const regularPayment=regularUnits/factor,details={principal,rate,currency,months,regularPayment,plannedPayment:(regularUnits+extraUnits)/factor,extra,firstPayment:input.first_payment,base,actual,interestSaved,monthsSaved,comparison,yearly:yearlySchedule(actual.rows)};
 const rows=[['Planned payment with extra',money(details.plannedPayment,currency)],['Total interest with extra',money(actual.interest,currency)],['Total paid with extra',money(actual.totalPaid,currency)],['Interest without extra',money(base.interest,currency)],['Interest saved',money(interestSaved,currency)],['Paid off sooner',`${monthsSaved} months`],['Estimated payoff date',actual.payoffDate],['Payments with extra',String(actual.months)],['Final payment',money(actual.lastPayment,currency)],['Assumptions','Fixed annual interest rate / 12, monthly payments, extra applied to principal. Excludes fees, tax, insurance and prepayment penalties.']];
 return {value:money(regularPayment,currency),rows,details};
}
export function toCsv(details,mode='monthly'){
 if(!details||!CURRENCIES.includes(details.currency)||!['monthly','yearly'].includes(mode))throw Error('Choose a valid repayment schedule.');
 const rows=mode==='monthly'?details.actual.rows:details.yearly,digits=digitsFor(details.currency),label=mode==='monthly'?'Payment number':'Loan year';
 return [[label,'Due date',`Payment (${details.currency})`,`Principal (${details.currency})`,`Interest (${details.currency})`,`Extra principal (${details.currency})`,`Balance (${details.currency})`].join(','),...rows.map(r=>[r.month??r.year,r.date,...[r.payment,r.principal,r.interest,r.extra,r.balance].map(x=>x.toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

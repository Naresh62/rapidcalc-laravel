import {money,CURRENCIES,digitsFor,parseDate,paymentDate} from './payoff-helpers.js';
export {money,CURRENCIES} from './payoff-helpers.js';
class Unavailable extends Error {}
function simulate(principal,payment,extra,lump,lumpMonth,rate,first,factor){
 let balance=principal,interestTotal=0,totalPaid=0,extraPaid=0,lumpPaid=0;const rows=[],points=[{month:0,balance:principal/factor,interest:0}];
 for(let month=1;month<=600&&balance>0;month++){
  const opening=balance,interest=Math.round(balance*rate),due=balance+interest;
  const regular=Math.min(payment,due),recurring=Math.min(extra,due-regular),oneTime=month===lumpMonth?Math.min(lump,due-regular-recurring):0,paid=regular+recurring+oneTime;
  if(paid<=interest)throw new Unavailable('The payment plan does not reduce principal in month '+month+'. Increase the monthly payment or move an adequate one-time payment to an earlier month.');
  const principalPaid=paid-interest;balance-=principalPaid;interestTotal+=interest;totalPaid+=paid;extraPaid+=recurring;lumpPaid+=oneTime;
  rows.push({month,date:paymentDate(first,month-1),opening:opening/factor,payment:paid/factor,principal:principalPaid/factor,interest:interest/factor,extra:recurring/factor,lump:oneTime/factor,balance:balance/factor});points.push({month,balance:balance/factor,interest:interestTotal/factor});
 }
 if(balance>0)throw new Unavailable('This plan does not finish within the supported 600 months. Increase the payment.');
 return {months:rows.length,interest:interestTotal/factor,totalPaid:totalPaid/factor,extraPaid:extraPaid/factor,lumpPaid:lumpPaid/factor,lastPayment:rows.at(-1).payment,payoffDate:rows.at(-1).date,rows,points};
}
export function calculate(i){
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=10**digitsFor(i.currency);
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use ${digitsFor(i.currency)} decimal places or fewer.`);return Math.round(v*factor);};
 const principal=amount('principal','Current principal balance',1/factor),payment=amount('payment','Regular monthly payment',1/factor),extra=amount('extra','Extra monthly payment'),lump=amount('lump','One-time extra payment');
 if(!Number.isFinite(i.rate)||i.rate<0||i.rate>100)throw Error('Annual interest must be between 0 and 100%.');
 const lumpMonth=lump===0?1:i.lump_month;if(!Number.isInteger(lumpMonth)||lumpMonth<1||lumpMonth>600)throw Error('One-time payment month must be a whole number from 1 to 600.');
 parseDate(i.first_payment);
 const actual=simulate(principal,payment,extra,lump,lumpMonth,i.rate/1200,i.first_payment,factor);
 let base=null,baselineReason='';try{base=simulate(principal,payment,0,0,1,i.rate/1200,i.first_payment,factor);}catch(e){if(!(e instanceof Unavailable))throw e;baselineReason=e.message;}
 const horizon=Math.max(actual.months,base?.months??0),interestSaved=base?Math.max(0,Math.round((base.interest-actual.interest)*factor)/factor):null,monthsSaved=base?base.months-actual.months:null;
 const comparison=Array.from({length:horizon+1},(_,month)=>{const a=actual.points[Math.min(month,actual.months)],b=base?.points[Math.min(month,base.months)];return {month,actual:a.balance,standard:b?.balance??null,interestSaved:b?Math.max(0,(b.interest-a.interest)):null};});
 const yearly=[];for(const row of actual.rows){const index=Math.floor((row.month-1)/12);if(!yearly[index])yearly[index]={year:index+1,date:row.date,months:0,payment:0,principal:0,interest:0,extra:0,lump:0,balance:0};const y=yearly[index];y.date=row.date;y.months++;for(const k of ['payment','principal','interest','extra','lump'])y[k]+=row[k];y.balance=row.balance;}
 const currency=i.currency,d={currency,principal:principal/factor,regularPayment:payment/factor,extra:extra/factor,lump:lump/factor,lumpMonth,rate:i.rate,actual,base,baselineReason,horizon,interestSaved,monthsSaved,comparison,yearly};
 return {value:actual.payoffDate,rows:[['Payments remaining with extra',String(actual.months)],['Total interest with extra',money(actual.interest,currency)],['Total remaining payments',money(actual.totalPaid,currency)],['Regular payment + recurring extra',money((payment+extra)/factor,currency)],['Final payment',money(actual.lastPayment,currency)],['One-time payment actually used',money(actual.lumpPaid,currency)],['Interest saved',base?money(interestSaved,currency):'Baseline unavailable'],['Payments saved',base?String(monthsSaved):'Baseline unavailable'],['Payoff without extra',base?base.payoffDate:'Does not amortize within 600 months']],details:d};
}
export function toCsv(d,mode='monthly'){
 if(!['monthly','yearly'].includes(mode))throw Error('Choose monthly or yearly.');const rows=mode==='monthly'?d.actual.rows:d.yearly,digits=digitsFor(d.currency);
 return [[mode==='monthly'?'Payment number':'Loan year','Due date',...['Payment','Principal','Interest','Recurring extra','One-time extra','Balance'].map(k=>`${k} (${d.currency})`)].join(','),...rows.map(r=>[r.month??r.year,r.date,...['payment','principal','interest','extra','lump','balance'].map(k=>r[k].toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

import {money,CURRENCIES,digitsFor,parseDate,paymentDate} from './credit-card-helpers.js';
export {money,CURRENCIES} from './credit-card-helpers.js';
class UnsupportedPlan extends Error {}
export function minimumDue(opening,interest,percent,floor,rule){
 const due=opening+interest;
 const percentage=rule==='interest-plus'?interest+Math.ceil(opening*percent/100):Math.ceil(due*percent/100);
 return Math.min(due,Math.max(floor,percentage));
}
function simulate(principal,rate,payment,percent,floor,rule,first,factor,minimumOnly=false){
 let balance=principal,totalInterest=0,totalPaid=0;const rows=[],points=[{month:0,balance:principal/factor,interest:0}];
 for(let month=1;month<=600&&balance>0;month++){
  const opening=balance,interest=Math.round(balance*rate),due=balance+interest,minimum=minimumDue(balance,interest,percent,floor,rule),paid=minimumOnly?minimum:Math.min(payment,due);
  if(paid<=interest)throw new UnsupportedPlan('The modeled payment does not reduce principal. Increase the payment or adjust the minimum-payment settings to match your agreement.');
  const principalPaid=paid-interest;balance-=principalPaid;totalInterest+=interest;totalPaid+=paid;
  rows.push({month,date:paymentDate(first,month-1),opening:opening/factor,minimum:minimum/factor,payment:paid/factor,principal:principalPaid/factor,interest:interest/factor,balance:balance/factor});points.push({month,balance:balance/factor,interest:totalInterest/factor});
 }
 if(balance>0)throw new UnsupportedPlan('This plan does not repay the card within the supported 600 months.');
 const yearly=[];for(const row of rows){const index=Math.floor((row.month-1)/12);if(!yearly[index])yearly[index]={year:index+1,date:row.date,months:0,payment:0,principal:0,interest:0,balance:0};const y=yearly[index];y.date=row.date;y.months++;for(const k of ['payment','principal','interest'])y[k]+=row[k];y.balance=row.balance;}
 return {months:rows.length,interest:totalInterest/factor,totalPaid:totalPaid/factor,lastPayment:rows.at(-1).payment,payoffDate:rows.at(-1).date,rows,points,yearly};
}
export function calculate(i){
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=10**digitsFor(i.currency);
 const amount=(k,label,min=1/factor)=>{const v=i[k];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return Math.round(v*factor);};
 const principal=amount('principal','Current card balance'),payment=amount('payment','Fixed monthly payment'),floor=amount('floor','Minimum payment floor');
 if(!Number.isFinite(i.apr)||i.apr<0||i.apr>100)throw Error('Annual percentage rate must be between 0 and 100%.');
 if(!Number.isFinite(i.percent)||i.percent<0||i.percent>100)throw Error('Minimum payment percentage must be between 0 and 100%.');
 if(!['interest-plus','percent-balance'].includes(i.rule))throw Error('Choose a minimum-payment rule.');
 if(!Number.isInteger(i.target_months)||i.target_months<1||i.target_months>600)throw Error('Payoff target must be 1–600 whole months.');
 parseDate(i.first_payment);const rate=i.apr/1200,firstInterest=Math.round(principal*rate),firstMinimum=minimumDue(principal,firstInterest,i.percent,floor,i.rule);
 if(payment<firstMinimum)throw Error(`Your fixed payment is below the modeled first minimum of ${money(firstMinimum/factor,i.currency)}. Increase the payment or check the minimum-payment rule.`);
 const actual=simulate(principal,rate,payment,i.percent,floor,i.rule,i.first_payment,factor);
 let base=null,baselineReason='';try{base=simulate(principal,rate,0,i.percent,floor,i.rule,i.first_payment,factor,true);}catch(e){if(!(e instanceof UnsupportedPlan))throw e;baselineReason=e.message;}
 // Binary search whole currency minor units, enforcing the modeled minimum.
 const finishes=p=>{let b=principal;for(let m=0;m<i.target_months&&b>0;m++)b=Math.max(0,b+Math.round(b*rate)-p);return b===0;};
 let low=firstMinimum,high=principal+firstInterest;while(low<high){const mid=Math.floor((low+high)/2);if(finishes(mid))high=mid;else low=mid+1;}
 const requiredMonthly=low/factor,horizon=Math.max(actual.months,base?.months??0),interestSaved=base?Math.max(0,Math.round((base.interest-actual.interest)*factor)/factor):null,monthsSaved=base?base.months-actual.months:null;
 const comparison=Array.from({length:horizon+1},(_,month)=>({month,actual:actual.points[Math.min(month,actual.months)].balance,minimum:base?.points[Math.min(month,base.months)].balance??null}));
 const currency=i.currency,d={currency,principal:principal/factor,payment:payment/factor,apr:i.apr,percent:i.percent,floor:floor/factor,rule:i.rule,targetMonths:i.target_months,firstMinimum:firstMinimum/factor,actual,base,baselineReason,horizon,interestSaved,monthsSaved,requiredMonthly,comparison};
 return {value:`${actual.months} months`,rows:[['Estimated debt-free date',actual.payoffDate],['Total interest with fixed payment',money(actual.interest,currency)],['Total paid with fixed payment',money(actual.totalPaid,currency)],['Modeled first minimum payment',money(firstMinimum/factor,currency)],['Fixed payment for your target deadline',money(requiredMonthly,currency)],['Extra monthly budget needed for target',money(Math.max(0,requiredMonthly-payment/factor),currency)],['Interest saved vs minimum payments',base?money(interestSaved,currency):'Comparison unavailable'],['Payments saved vs minimum',base?String(monthsSaved):'Comparison unavailable'],['Minimum-only payoff time',base?`${base.months} months`:'Not repayable within 600 months'],['Final fixed-plan payment',money(actual.lastPayment,currency)]],details:d};
}
export function toCsv(d,mode='monthly',plan='fixed'){
 if(!['monthly','yearly'].includes(mode)||!['fixed','minimum'].includes(plan))throw Error('Choose a valid schedule.');const schedule=plan==='fixed'?d.actual:d.base;if(!schedule)throw Error('Minimum-payment schedule is unavailable.');const rows=mode==='monthly'?schedule.rows:schedule.yearly,digits=digitsFor(d.currency);
 return [[mode==='monthly'?'Payment number':'Repayment year','Due date',...['Payment','Principal','Interest','Balance'].map(k=>`${k} (${d.currency})`)].join(','),...rows.map(row=>[row.month??row.year,row.date,...['payment','principal','interest','balance'].map(k=>row[k].toFixed(digits))].join(','))].join('\r\n')+'\r\n';
}

import {calculate as loan,money,CURRENCIES,parseDate} from './auto-loan-core.js';
export {money,CURRENCIES,toCsv} from './auto-loan-core.js';
export function calculate(i){
 const number=(k,label,min=0,max=1e9)=>{const v=i[k];if(!Number.isFinite(v)||v<min||v>max)throw Error(`${label} must be between ${min} and ${max}.`);return v;};
 if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');
 const digits=i.currency==='JPY'?0:2,factor=10**digits;
 const amounts={};for(const [k,label] of [['price','Vehicle price'],['down','Down payment'],['trade','Trade-in value'],['payoff','Trade-in loan payoff'],['rebate','Cash rebate'],['fees','Fees'],['extra','Extra monthly principal']]){amounts[k]=number(k,label);if(Math.abs(i[k]*factor-Math.round(i[k]*factor))>1e-4)throw Error(`${label} must use ${digits} decimal places or fewer.`);}
 const {price,down,trade,payoff,rebate,fees,extra}=amounts;
 if(price<=0)throw Error('Vehicle price must be greater than zero.');
 if(rebate>price)throw Error('Rebate cannot exceed the vehicle price.');
 if(!['full','trade','manual'].includes(i.tax_basis))throw Error('Choose a sales tax calculation method.');
 if(!['before','after'].includes(i.rebate_tax))throw Error('Choose the rebate tax treatment.');
 if(!['financed','upfront'].includes(i.costs))throw Error('Choose whether tax and fees are financed or paid upfront.');
 const rate=number('rate','Annual interest rate',0,100),term=number('term','Loan term',1,120);
 if(!Number.isInteger(term))throw Error('Loan term must use whole months.');
 parseDate(i.first_payment);
 const round=v=>Math.round(v*factor)/factor;
 let tax,taxable=null;
 if(i.tax_basis==='manual'){
  tax=number('manual_tax','Manual sales tax');if(Math.abs(tax*factor-Math.round(tax*factor))>1e-4)throw Error('Manual tax must use the currency minor unit.');
 }else{
  const taxRate=number('tax_rate','Sales tax rate',0,100);
  taxable=Math.max(0,price-(i.tax_basis==='trade'?trade:0)-(i.rebate_tax==='before'?rebate:0));tax=round(taxable*taxRate/100);
 }
 const equity=round(trade-payoff),charges=round(tax+fees),principal=round(price-rebate-equity-down+(i.costs==='financed'?charges:0));
 if(principal<0)throw Error('Down payment and trade equity exceed the amount needed. Reduce the down payment or check the trade-in figures.');
 if(principal>1e9)throw Error('Amount financed exceeds the supported maximum of one billion.');
 const cashDue=round(down+(i.costs==='upfront'?charges:0));
 let d;
 if(principal===0){
  const empty={months:0,interest:0,totalPaid:0,totalExtra:0,lastPayment:0,payoffDate:'No loan',rows:[],points:[{month:0,balance:0,interest:0}]};
  d={principal,rate,currency:i.currency,months:term,regularPayment:0,plannedPayment:0,extra,firstPayment:i.first_payment,base:empty,actual:empty,interestSaved:0,monthsSaved:0,comparison:[{month:0,standard:0,extra:0,interestSaved:0}],yearly:[]};
 }else d=loan({principal,rate,term,term_unit:'months',currency:i.currency,extra,first_payment:i.first_payment}).details;
 Object.assign(d,{price,down,trade,payoff,rebate,fees,tax,taxable,equity,charges,cashDue,costs:i.costs,noLoan:principal===0,purchaseCost:round(price-rebate+charges),totalCash:round(cashDue+d.actual.totalPaid)});
 const rows=[['Amount financed',money(principal,i.currency)],['Cash due at purchase',money(cashDue,i.currency)],['Net trade-in equity',money(equity,i.currency)],['Sales tax estimate',money(tax,i.currency)],['Fees',money(fees,i.currency)],['Planned payment with extra',money(d.plannedPayment,i.currency)],['Total interest with extra',money(d.actual.interest,i.currency)],['Total loan repayments',money(d.actual.totalPaid,i.currency)],['Cash paid upfront + repayments',money(d.totalCash,i.currency)],['Interest saved by extra payments',money(d.interestSaved,i.currency)],['Payments saved',String(d.monthsSaved)],['Estimated payoff',d.actual.payoffDate]];
 return {value:money(d.regularPayment,i.currency),rows,details:d};
}

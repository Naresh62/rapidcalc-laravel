import {calculate as loan,money,CURRENCIES} from './mortgage-core.js';
export {money,CURRENCIES,toCsv} from './mortgage-core.js';
export function calculate(i){
 const check=(v,n,max=1e9)=>{if(!Number.isFinite(v)||v<0||v>max)throw Error(`${n} must be between 0 and ${max}.`);return v;};
 const price=check(i.price,'Home price'),down=check(i.down,'Down payment');
 if(price<=0||down>=price)throw Error('Home price must be positive and down payment must be less than home price.');
 for(const [k,label] of [['tax','Annual property tax'],['insurance','Annual homeowners insurance'],['hoa','Monthly HOA'],['pmi','Monthly mortgage insurance']])check(i[k],label);
 const digits=i.currency==='JPY'?0:2,factor=10**digits;
 for(const k of ['price','down','tax','insurance','hoa','pmi'])if(Math.abs(i[k]*factor-Math.round(i[k]*factor))>1e-4)throw Error(`Amounts must use ${digits} decimal places or fewer.`);
 const principal=Math.round((price-down)*factor)/factor;
 const result=loan({...i,principal}),d=result.details;
 const housing=i.tax/12+i.insurance/12+i.hoa+i.pmi;
 const monthly=d.regularPayment+housing;
 Object.assign(d,{price,down,tax:i.tax,insurance:i.insurance,hoa:i.hoa,pmi:i.pmi,housing,monthly});
 result.value=money(monthly,d.currency);
 result.rows=[['Principal & interest',money(d.regularPayment,d.currency)],['Property tax / month',money(i.tax/12,d.currency)],['Homeowners insurance / month',money(i.insurance/12,d.currency)],['HOA / month',money(i.hoa,d.currency)],['Mortgage insurance / month',money(i.pmi,d.currency)],['Planned monthly cost with extra',money(monthly+i.extra,d.currency)],['Loan amount',money(principal,d.currency)],['Down payment',`${money(down,d.currency)} (${(down/price*100).toFixed(2)}%)`],['Interest with extra',money(d.actual.interest,d.currency)],['Interest saved',money(d.interestSaved,d.currency)],['Paid off sooner',`${d.monthsSaved} months`],['Estimated payoff',d.actual.payoffDate]];
 return result;
}

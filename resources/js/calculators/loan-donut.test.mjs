import assert from 'node:assert/strict';
import {calculate,money} from '../../../public/assets/js/shared/engines/loan.js';
import {donutModel,donutMarkup} from '../../../public/assets/js/visuals/loan-donut.js';
let checks=0;
for(const currency of ['USD','GBP','JPY'])for(const extra of [0,100,1000000])for(const rate of [0,6.5,12]){
 const d=calculate({principal:250000,rate,term:30,term_unit:'years',extra,currency,first_payment:'2026-01-31'}).details,m=donutModel(d),html=donutMarkup(m);
 assert.equal(m.interest,d.actual.interest);assert.equal(m.principal,d.principal);assert.ok(Math.abs(m.total-d.actual.totalPaid)<0.011);assert.ok(Math.abs(m.principalPercent+m.interestPercent-100)<1e-10);assert.ok(!html.includes('NaN'));assert.ok(html.includes(money(m.principal,currency)));if(rate===0){assert.equal(m.principalPercent,100);assert.ok(!html.includes('stroke-dasharray'));}checks++;
}
assert.throws(()=>donutModel({principal:0,actual:{interest:0}}));
console.log(`Loan donut: ${checks} currency/rate/extra scenarios passed.`);

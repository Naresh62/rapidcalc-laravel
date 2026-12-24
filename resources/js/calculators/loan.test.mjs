import assert from 'node:assert/strict';
import fs from 'node:fs';
import {calculate,paymentDate,parseDate,monthlyPayment,money,toCsv,CURRENCIES} from './engines/loan.js';
import {chartModel,buildChart,readInputs} from '../../../public/assets/js/visuals/loan-visual.js';
let checks=0;const near=(a,b,eps=1e-8)=>{checks++;assert.ok(Math.abs(a-b)<=Math.max(eps,Math.abs(b)*2e-13),`${a} != ${b}`);};const equal=(a,b)=>{checks++;assert.deepEqual(a,b);};
const base={principal:250000,rate:6.5,term:30,term_unit:'years',extra:100,currency:'USD',first_payment:'2026-12-31'};
const references=JSON.parse(fs.readFileSync(new URL('./loan-reference.json',import.meta.url),'utf8'));
for(const ref of references){const d=calculate(ref.input).details;near(d.regularPayment,ref.regularPayment);for(const kind of ['base','actual'])for(const key of ['months','interest','totalPaid','lastPayment'])near(d[kind][key],ref[kind][key]);}
for(const principal of [1000,25000,250000])for(const rate of [0,.1,4,19.99])for(const term of [1,12,60,360])for(const extra of [0,50,100000]){
 const d=calculate({...base,principal,rate,term,term_unit:'months',extra}).details;
 equal(d.actual.rows.at(-1).balance,0);equal(d.base.rows.at(-1).balance,0);equal(d.actual.months<=d.base.months,true);equal(d.actual.interest<=d.base.interest,true);
 near(d.regularPayment,Math.round(monthlyPayment(principal,rate,term)*100)/100);
 for(const kind of ['base','actual']){
  const s=d[kind],sum=k=>s.rows.reduce((total,r)=>total+Math.round(r[k]*100),0);
  equal(sum('principal'),Math.round(principal*100));equal(sum('interest'),Math.round(s.interest*100));equal(sum('payment'),Math.round(s.totalPaid*100));
  for(const r of s.rows){equal(Math.round((r.opening-r.principal)*100),Math.round(r.balance*100));equal(Math.round((r.principal+r.interest)*100),Math.round(r.payment*100));equal(r.balance>=0,true);equal(r.extra<=r.principal,true);}
 }
 for(const point of d.comparison){equal(point.extra<=point.standard,true);equal(point.interestSaved>=-1e-8,true);}
 near(d.yearly.reduce((sum,r)=>sum+r.principal,0),principal,1e-5);
 near(d.interestSaved,d.base.interest-d.actual.interest);equal(d.monthsSaved,d.base.months-d.actual.months);
 const chart=chartModel(d);equal(/NaN|Infinity/.test(chart.extra+chart.standard),false);near(chart.point.extra,0);
}
const d=calculate(base).details;near(d.regularPayment,1580.17);near(d.interestSaved,58860.18);equal(d.actual.months,304);equal(d.monthsSaved,56);
const noExtra=calculate({...base,extra:0}).details;equal(noExtra.interestSaved,0);equal(noExtra.monthsSaved,0);
const zero=calculate({...base,principal:12000,rate:0,term:12,term_unit:'months',extra:100}).details;near(zero.regularPayment,1000);near(zero.actual.totalPaid,12000);equal(zero.actual.months,11);near(zero.actual.lastPayment,1000);
const early=calculate({...base,extra:1e9}).details;equal(early.actual.months,1);near(early.actual.totalPaid,early.principal+early.actual.interest);equal(early.actual.rows[0].extra<1e9,true);
for(const cur of CURRENCIES){const x=calculate({...base,currency:cur}).details;equal(money(x.regularPayment,cur).includes(cur),true);for(const mode of ['monthly','yearly']){const csv=toCsv(x,mode);equal(csv.includes('Due date'),true);equal(csv.includes(`Payment (${cur})`),true);equal(csv.trim().split('\r\n').length,(mode==='monthly'?x.actual.rows.length:x.yearly.length)+1);equal(csv.trim().split('\r\n').at(-1).split(',').at(-1),cur==='JPY'?'0':'0.00');}}
for(const changes of [{principal:0},{principal:-1},{principal:1e9+1},{principal:NaN},{principal:'1000'},{rate:-1},{rate:101},{rate:Infinity},{extra:-1},{extra:NaN},{extra:1e9+1},{term:0},{term:601,term_unit:'months'},{term:51},{term:1.2,term_unit:'months'},{term_unit:'weekly'},{currency:'__proto__'},{currency:null},{principal:1.001},{currency:'JPY',extra:1.2},{first_payment:'2026-02-29'},{first_payment:'0000-01-01'},{first_payment:'2026-04-31'},{first_payment:'9999-12-31'},{principal:.01,term:600,term_unit:'months',rate:0},{rate:100,term:50}]){checks++;assert.throws(()=>calculate({...base,...changes}));}
equal(paymentDate('2024-01-31',1),'2024-02-29');equal(paymentDate('2024-01-31',2),'2024-03-31');equal(paymentDate('2023-01-31',1),'2023-02-28');equal(paymentDate('2026-12-31',2),'2027-02-28');equal(paymentDate('0099-12-31',1),'0100-01-31');equal(parseDate('2000-02-29'),{y:2000,m:2,d:29});checks++;assert.throws(()=>parseDate('1900-02-29'));
const input=readInputs({querySelectorAll:()=>[{tagName:'INPUT',type:'date',name:'first_payment',value:'2026-12-31'},{tagName:'INPUT',type:'number',name:'principal',value:'123'},{tagName:'SELECT',name:'currency',value:'GBP'},{tagName:'INPUT',name:'extra',value:''}]});equal(input.first_payment,'2026-12-31');equal(input.principal,123);equal(input.currency,'GBP');equal(Number.isNaN(input.extra),true);
class Element{constructor(tag){this.tag=tag;this.children=[];this.attrs={};}setAttribute(k,v){this.attrs[k]=v;}append(...nodes){this.children.push(...nodes);}set textContent(v){this.text=v;}}
globalThis.document={createElementNS:(_ns,tag)=>new Element(tag)};const flatten=e=>[e,...e.children.flatMap(flatten)],nodes=flatten(buildChart(d,100));equal(nodes.filter(n=>n.tag==='path').length,2);equal(nodes.some(n=>n.tag==='desc'&&n.text.includes('Interest saved')),true);delete globalThis.document;
equal(fs.readFileSync(new URL('./engines/loan.js',import.meta.url),'utf8'),fs.readFileSync(new URL('../../../public/assets/js/shared/engines/loan.js',import.meta.url),'utf8'));
console.log(`Loan calculator: ${checks} assertions passed; includes ${references.length} independent Decimal reference cases.`);

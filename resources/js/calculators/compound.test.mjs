import assert from 'node:assert/strict';
import fs from 'node:fs';
import {calculate,COMPOUNDING,CURRENCIES,money,toCsv} from './engines/compound.js';
import {chartModel,buildChart} from '../../../public/assets/js/visuals/compound-visual.js';
let checks=0;const near=(a,b)=>{checks++;assert.ok(Math.abs(a-b)<=Math.max(1e-8,Math.abs(b)*2e-12),`${a} != ${b}`);};
const base={principal:1000,rate:5,years:10,compound_frequency:'monthly',contribution_frequency:'monthly',contribution_timing:'end',contribution:100,currency:'USD'};
const fail=(changes,pattern)=>{checks++;assert.throws(()=>calculate({...base,...changes}),pattern);};
// Independent cash-flow sum: each deposit is grown from its event time to the end.
function reference(input){const n=COMPOUNDING[input.compound_frequency],annual=n===Infinity?input.rate/100:n*Math.log1p(input.rate/100/n),months=Math.round(input.years*12),every={none:0,monthly:1,quarterly:3,annually:12}[input.contribution_frequency];let value=input.principal*Math.exp(annual*months/12),count=0;
 if(every){for(let when=input.contribution_timing==='beginning'?0:every;when<=(input.contribution_timing==='beginning'?months-1:months);when+=every){value+=input.contribution*Math.exp(annual*(months-when)/12);count++;}}
 return {balance:value,count};
}
for(const compound_frequency of Object.keys(COMPOUNDING))for(const contribution_frequency of ['none','monthly','quarterly','annually'])for(const contribution_timing of ['beginning','end'])for(const rate of [0,5,-10])for(const years of [.5,1,2.5,10]){
 const input={...base,compound_frequency,contribution_frequency,contribution_timing,rate,years},d=calculate(input).details,expected=reference(input);
 near(d.balance,expected.balance);near(d.deposits,expected.count);near(d.totalContributions,expected.count*(contribution_frequency==='none'?0:100));near(d.totalInvested+d.totalGrowth,d.balance);
 near(d.yearly.reduce((sum,y)=>sum+y.contributions,0),d.totalContributions);near(d.yearly.reduce((sum,y)=>sum+y.growth,0),d.totalGrowth);
 near(d.yearly.at(-1).endBalance,d.balance);near(d.timeline.at(-1).balance,d.balance);
 for(const y of d.yearly)near(y.startBalance+y.contributions+y.growth,y.endBalance);
 if(rate===0)near(d.balance,d.totalInvested);
 const model=chartModel(d);checks++;assert.ok(!/NaN|Infinity/.test(model.balancePath+model.investedPath));near(model.point.balance,d.balance);
}
near(calculate({...base,rate:10,years:2,compound_frequency:'annually',contribution_frequency:'none'}).details.balance,1210);
near(calculate({...base,rate:0,years:1}).details.balance,2200);
near(calculate({...base,rate:0,years:.5,contribution_frequency:'annually',contribution_timing:'end'}).details.totalContributions,0);
near(calculate({...base,rate:0,years:.5,contribution_frequency:'annually',contribution_timing:'beginning'}).details.totalContributions,100);
near(calculate({...base,years:1/12,rate:0}).details.balance,1100);
near(calculate({...base,contribution_frequency:'none',contribution:NaN,contribution_timing:'x'}).details.totalContributions,0);
near(calculate({...base,principal:0,contribution:0}).details.balance,0);
near(calculate({...base,principal:0,rate:0,contribution:1e12,years:100}).details.balance,1.2e15);
checks++;assert.ok(calculate({...base,rate:-10}).details.totalGrowth<0);
checks++;assert.ok(calculate({...base,contribution_timing:'beginning'}).details.balance>calculate(base).details.balance);
for(const currency of CURRENCIES){const d=calculate({...base,currency}).details;near(d.balance,calculate(base).details.balance);checks++;assert.ok(money(d.balance,currency).includes(currency));const csv=toCsv(d);checks++;assert.ok(csv.includes(`Starting balance (${currency})`));checks++;assert.equal(csv.trim().split('\r\n').length,11);checks++;assert.equal(csv.trim().split('\r\n').at(-1).split(',')[5],d.balance.toFixed(currency==='JPY'?0:2));}
for(const [key,values] of Object.entries({principal:[-1,1e12+1,NaN,Infinity,'1000',null],contribution:[-1,1e12+1,NaN,Infinity,null],rate:[-51,101,NaN,Infinity,null],years:[0,-1,101,NaN,Infinity,.1]}))for(const value of values)fail({[key]:value},/must be|whole months/);
fail({currency:'<img>'},/currency/);fail({compound_frequency:'__proto__'},/compounding/);fail({contribution_frequency:'constructor'},/contribution frequency/);fail({contribution_timing:'x'},/beginning or end/);fail({principal:1e12,rate:100,years:100},/supported limit/);
const partial=calculate({...base,years:1.5}).details;near(partial.yearly.length,2);near(partial.yearly[1].months,6);
const d=calculate(base).details;near(chartModel(d,0).point.month,0);near(chartModel(d,999).point.month,120);checks++;assert.ok(!/NaN/.test(chartModel(calculate({...base,principal:0,contribution:0}).details).balancePath));
class Element{constructor(tag){this.tag=tag;this.children=[];this.attrs={};}setAttribute(k,v){this.attrs[k]=v;}append(...nodes){this.children.push(...nodes);}set textContent(v){this.text=v;}}
globalThis.document={createElementNS:(_ns,tag)=>new Element(tag)};const flat=e=>[e,...e.children.flatMap(flat)];const nodes=flat(buildChart(d,3));checks++;assert.ok(nodes.some(n=>n.tag==='desc'&&n.text.includes('not guaranteed')));checks++;assert.equal(nodes.filter(n=>n.tag==='path').length,2);checks++;assert.ok(nodes.some(n=>n.tag==='circle'));delete globalThis.document;
checks++;assert.equal(fs.readFileSync(new URL('./engines/compound.js',import.meta.url),'utf8'),fs.readFileSync(new URL('../../../public/assets/js/shared/engines/compound.js',import.meta.url),'utf8'));
console.log(`Compound interest: ${checks} assertions passed.`);

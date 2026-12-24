import assert from 'node:assert/strict';import {evaluateExpression as calc,displayNumber} from './engine.js';
let count=0;const test=(expression,expected)=>{assert.ok(Math.abs(calc(expression)-expected)<=Math.max(1,Math.abs(expected))*1e-12,expression);count++;};const bad=expression=>{assert.throws(()=>calc(expression),expression);count++;};
test('2+3*4',14);test('(2+3)*4',20);test('10÷2+3',8);test('3×4−2',10);test('-2^2',-4);test('(-2)^2',4);test('2^3^2',512);test('2^-2',.25);test('10*-2',-20);test('.5+.25',.75);test('1e-3*1000',1);test('10%',.1);test('200+10%',220);test('200*(1+10%)',220);test('sqrt(81)',9);test('square(12)',144);test('log(1000)',3);test('ln(1)',0);test('inv(4)',.25);test('neg(5)',-5);test('pi',Math.PI);test('sin(30)',Math.sin(Math.PI/6));test('cos(60)',Math.cos(Math.PI/3));test('0^0',1);
for(const expression of ['1/0','inv(0)','sqrt(-1)','log(0)','ln(-2)','2(3)','2pi','unknown(2)','1..2','2+','(2+3','2+3)','alert(1)','Infinity','2;3','1e999','1e308*100','sin()','', '('.repeat(41)+'1'+')'.repeat(41),'1'.repeat(257)])bad(expression);
assert.equal(displayNumber(calc('.1+.2')),'0.3');assert.equal(displayNumber(calc('200*(1+10%)')),'220');count+=2;
console.log(`Homepage calculator: ${count} parser/format scenarios passed.`);

for(const [expression,expected] of [['200-10%',180],['200*10%',20],['200/10%',2000],['200+10%+10%',242],['200+(10%)',220],['200+(5+5)%',220],['200+10%*2',200.2],['200+-10%',180],['0+10%',0],['200+10',210]])test(expression,expected);
for(const principal of [1,10,99.5,200,10000])for(const percent of [0,1,5,10,25,100]){test(`${principal}+${percent}%`,principal*(1+percent/100));test(`${principal}-${percent}%`,principal*(1-percent/100));test(`${principal}*${percent}%`,principal*percent/100);}
console.log('Additional percentage behavior checks passed.');
console.log(`Total: ${count} calculation/error/format checks passed.`);

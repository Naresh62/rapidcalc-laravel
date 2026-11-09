import assert from 'node:assert/strict';
import {calculate,parseDate,monthAnchor,leap} from './engines/date-difference.js';
let count=0;const test=fn=>{fn();count++;};
const calc=(start_date,end_date,end_mode='exclude')=>calculate({start_date,end_date,end_mode});
for(const [s,e,n] of [
 ['2026-11-01','2026-11-08',7],['2026-11-08','2026-11-01',-7],['2026-11-08','2026-11-08',0],
 ['2024-02-28','2024-03-01',2],['1900-02-28','1900-03-01',1],['2000-02-28','2000-03-01',2],
 ['2026-01-31','2026-02-28',28],['2026-01-31','2026-03-30',58],
 ['0001-01-01','0002-01-01',365],['0099-12-31','0100-01-01',1],['9999-12-30','9999-12-31',1],
 ['0001-01-01','9999-12-31',3652058],['2026-03-08','2026-03-09',1],['2026-11-01','2026-11-02',1]
])test(()=>assert.equal(calc(s,e).details.signedDays,n));
for(const [s,e,n] of [['2026-11-01','2026-11-08',8],['2026-11-08','2026-11-01',-8],['2026-11-08','2026-11-08',1],['9999-12-31','9999-12-31',1],['0001-01-01','9999-12-31',3652059]])test(()=>assert.equal(calc(s,e,'include').details.signedDays,n));
for(const [s,e,mode,expected] of [
 ['2026-01-01','2026-02-01','exclude','0 years, 1 month, 0 days'],
 ['2026-01-01','2026-01-31','include','0 years, 1 month, 0 days'],
 ['2026-01-31','2026-02-28','exclude','0 years, 1 month, 0 days'],
 ['2026-01-31','2026-02-28','include','0 years, 1 month, 1 day'],
 ['2006-11-15','2026-03-10','exclude','19 years, 3 months, 23 days'],
 ['2026-11-08','2026-11-01','exclude','−0 years, 0 months, 7 days']
])test(()=>assert.equal(calc(s,e,mode).value,expected));
for(const bad of ['2025-02-29','1900-02-29','2026-04-31','2026-13-01','2026-00-12','2026-01-00','0000-01-01','10000-01-01','','2026-1-01','01/01/2026',null,NaN])test(()=>assert.throws(()=>calc(bad,'2026-11-08')));
test(()=>assert.throws(()=>calc('2026-01-01','2026-01-02','bad')));
// Calendar anchor and direction/inclusive invariants across Gregorian leap centuries.
for(let y=1800;y<=2400;y+=7){
 for(const [m,d] of [[1,31],[2,leap(y)?29:28],[4,30],[12,31]]){
  const s=`${y}-${String(m).padStart(2,'0')}-${d}`,e=`${y+2}-11-08`;
  for(const mode of ['exclude','include'])test(()=>{
   const x=calc(s,e,mode).details,rev=calc(e,s,mode).details;
   assert.equal(x.signedDays,-rev.signedDays);assert.equal(x.totalDays,x.elapsed+(mode==='include'?1:0));
   assert.ok(x.months>=0&&x.months<12&&x.days>=0&&x.days<=31);
   assert.equal(x.anchor+x.days*86400000,x.boundary);
   assert.ok(monthAnchor(parseDate(s),x.wholeMonths+1).getTime()>x.boundary);
  });
 }
}
console.log(`Date Difference: ${count} calendar cases passed; timezone=${Intl.DateTimeFormat().resolvedOptions().timeZone}.`);

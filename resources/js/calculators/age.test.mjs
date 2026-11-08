import assert from 'node:assert/strict';
import {calculate,parseDate,addMonths,isLeap} from './engines/age.js';
let count=0;const test=fn=>{fn();count++;};
const age=(birth_date,as_of_date,leap_policy='feb28')=>calculate({birth_date,as_of_date,leap_policy});
for(const [b,e,expected] of [
 ['2006-11-15','2026-03-10','19 years, 3 months, 23 days'],
 ['2000-06-15','2026-11-08','26 years, 4 months, 24 days'],
 ['2026-11-08','2026-11-08','0 years, 0 months, 0 days'],
 ['2026-01-31','2026-02-28','0 years, 1 month, 0 days'],
 ['2026-01-31','2026-03-30','0 years, 1 month, 30 days'],
 ['2026-01-31','2026-03-31','0 years, 2 months, 0 days'],
 ['2000-02-29','2025-02-28','25 years, 0 months, 0 days'],
 ['2000-02-29','2024-02-29','24 years, 0 months, 0 days'],
 ['0001-01-01','0002-01-01','1 year, 0 months, 0 days'],
 ['0099-12-31','0100-01-01','0 years, 0 months, 1 day'],
 ['9999-12-31','9999-12-31','0 years, 0 months, 0 days']
])test(()=>assert.equal(age(b,e).value,expected));
test(()=>assert.equal(age('2000-02-29','2025-02-28','march1').value,'24 years, 11 months, 30 days'));
test(()=>assert.equal(age('2000-02-29','2025-03-01','march1').value,'25 years, 0 months, 0 days'));
test(()=>assert.equal(age('2000-02-29','2025-03-01','march1').details.untilNext,365));
test(()=>assert.equal(age('2000-02-29','2025-02-27').details.untilNext,1));
test(()=>assert.equal(age('2024-02-28','2024-03-01').details.totalDays,2));
test(()=>assert.equal(age('1900-02-28','1900-03-01').details.totalDays,1));
test(()=>assert.equal(age('2000-02-28','2000-03-01').details.totalDays,2));
test(()=>assert.equal(age('2000-01-01','2026-01-01').details.decimalYears,26));
test(()=>assert.equal(age('2000-01-01','2026-01-01').details.untilNext,365));
test(()=>assert.equal(age('2000-01-01','2026-01-01').details.nearest,26));
for(const [b,e] of [['2025-02-29','2026-01-01'],['1900-02-29','2026-01-01'],['2026-04-31','2026-05-01'],['0000-01-01','2026-01-01'],['10000-01-01','2026-01-01'],['01/02/2000','2026-01-01'],['','2026-01-01'],['2027-01-01','2026-01-01'],['2026-01-01','bad']])test(()=>assert.throws(()=>age(b,e)));
test(()=>assert.throws(()=>age('2000-01-01','2026-01-01','bad')));
for(let y=1800;y<=2400;y+=3){
 for(const [m,d] of [[1,31],[2,isLeap(y)?29:28],[4,30],[12,31]]){
  const birth=`${y}-${String(m).padStart(2,'0')}-${d}`;
  const end=`${y+3}-11-08`;
  for(const policy of ['feb28','march1'])test(()=>{
   const r=age(birth,end,policy),x=r.details;
   assert.ok(x.months>=0&&x.months<12&&x.days>=0&&x.days<=31);
   assert.ok(addMonths(parseDate(birth),x.totalMonths,policy)<=parseDate(end));
   assert.ok(addMonths(parseDate(birth),x.totalMonths+1,policy)>parseDate(end));
   assert.equal(x.totalDays,Math.round((parseDate(end)-parseDate(birth))/86400000));
   assert.ok(x.untilNext>0&&x.untilNext<=366);
   assert.ok(x.decimalYears>=x.years&&x.decimalYears<x.years+1);
  });
 }
}
console.log(`Age calculator: ${count} calendar cases passed; timezone=${Intl.DateTimeFormat().resolvedOptions().timeZone}.`);

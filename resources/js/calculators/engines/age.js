// Calendar dates only. UTC is used internally to avoid DST/time-zone arithmetic.
const DAY=86400000;
export const isLeap=y=>y%4===0&&(y%100!==0||y%400===0);
const monthDays=(y,m)=>[31,isLeap(y)?29:28,31,30,31,30,31,31,30,31,30,31][m-1];
function date(y,m,d){const result=new Date(0);result.setUTCFullYear(y,m-1,d);result.setUTCHours(0,0,0,0);return result;}
export function parseDate(text){
 if(typeof text!=='string'||!/^\d{4}-\d{2}-\d{2}$/.test(text))throw Error('Enter a complete date with a four-digit year.');
 const [y,m,d]=text.split('-').map(Number);
 if(y<1||y>9999||m<1||m>12||d<1||d>monthDays(y,m))throw Error('Enter a real calendar date between years 0001 and 9999.');
 return date(y,m,d);
}
const parts=d=>[d.getUTCFullYear(),d.getUTCMonth()+1,d.getUTCDate()];
const quantity=(n,unit)=>`${n} ${unit}${n===1?'':'s'}`;
const dayDiff=(a,b)=>Math.round((b-a)/DAY);
const display=d=>new Intl.DateTimeFormat('en-GB',{day:'numeric',month:'long',year:'numeric',timeZone:'UTC'}).format(d);
function birthday(birth,year,policy){const [,m,d]=parts(birth);if(m===2&&d===29&&!isLeap(year))return policy==='march1'?date(year,3,1):date(year,2,28);return date(year,m,d);}
export function addMonths(birth,count,policy='feb28'){
 const [year,month,day]=parts(birth),index=year*12+month-1+count,y=Math.floor(index/12),m=index%12+1;
 if(count%12===0)return birthday(birth,y,policy);
 return date(y,m,Math.min(day,monthDays(y,m)));
}
export function calculate({birth_date,as_of_date,leap_policy='feb28'}){
 if(!['feb28','march1'].includes(leap_policy))throw Error('Choose a supported leap-day birthday rule.');
 const birth=parseDate(birth_date),end=parseDate(as_of_date);
 if(birth>end)throw Error('Date of birth must be on or before the age-as-of date.');
 const [by,bm]=parts(birth),[ey,em]=parts(end);
 let totalMonths=(ey-by)*12+em-bm;
 while(totalMonths>0&&addMonths(birth,totalMonths,leap_policy)>end)totalMonths--;
 // Month-end clamping can make the next month boundary occur early.
 while(addMonths(birth,totalMonths+1,leap_policy)<=end)totalMonths++;
 const years=Math.floor(totalMonths/12),months=totalMonths%12,anchor=addMonths(birth,totalMonths,leap_policy);
 const days=dayDiff(anchor,end),totalDays=dayDiff(birth,end),last=birthday(birth,by+years,leap_policy),next=birthday(birth,by+years+1,leap_policy);
 const elapsed=dayDiff(last,end),untilNext=dayDiff(end,next),yearDays=dayDiff(last,next);
 const nearest=elapsed<untilNext?years:years+1;
 const decimalYears=years+elapsed/yearDays;
 const rows=[['Date of birth',display(birth)],['Age as of',display(end)],['Completed years',String(years)],['Total months and days',`${quantity(totalMonths,'month')}, ${quantity(days,'day')}`],['Total weeks and days',`${quantity(Math.floor(totalDays/7),'week')}, ${quantity(totalDays%7,'day')}`],['Total days',String(totalDays)],['Decimal years',decimalYears.toFixed(6)],['Decimal-year method','Completed years + elapsed days since last birthday ÷ days between that birthday and the next.'],['Approximate hours',String(totalDays*24)],['Approximate minutes',String(totalDays*1440)],['Approximate seconds',String(totalDays*86400)],['Time-unit assumption','Hours/minutes/seconds assume 24 hours per calendar day. Birth time, current time and daylight saving are not included.'],['Day of birth',new Intl.DateTimeFormat('en-GB',{weekday:'long',timeZone:'UTC'}).format(birth)],['Age at last birthday',String(years)],['Age at next birthday',String(years+1)],['Age at nearest birthday',String(nearest)],['Next birthday',next.getUTCFullYear()>9999?'Beyond supported input year 9999':display(next)],['Days until next birthday',quantity(untilNext,'day')],['Calendar method','Whole months are anchored to the birth date; short months clamp to their last day. Remaining days start after that month anchor.'],['Leap-day anniversary rule',leap_policy==='march1'?'A 29 February birthday uses 1 March in non-leap years.':'A 29 February birthday uses 28 February in non-leap years.']];
 if(elapsed===0)rows.splice(3,0,['Birthday today',`Turns ${years} today. The next-birthday countdown points to the following year.`]);
 return {value:`${quantity(years,'year')}, ${quantity(months,'month')}, ${quantity(days,'day')}`,rows,details:{years,months,days,totalMonths,totalDays,decimalYears,untilNext,nearest}};
}

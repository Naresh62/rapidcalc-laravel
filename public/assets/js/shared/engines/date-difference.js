// Independent Gregorian date-only arithmetic. UTC is an internal calendar carrier.
const DAY=86400000;
export const leap=y=>y%4===0&&(y%100!==0||y%400===0);
const monthLength=(y,m)=>[31,leap(y)?29:28,31,30,31,30,31,31,30,31,30,31][m-1];
function makeDate(y,m,d){const value=new Date(0);value.setUTCFullYear(y,m-1,d);value.setUTCHours(0,0,0,0);return value;}
export function parseDate(value){
 if(typeof value!=='string'||!/^\d{4}-\d{2}-\d{2}$/.test(value))throw Error('Enter both dates with complete four-digit years.');
 const [y,m,d]=value.split('-').map(Number);
 if(y<1||y>9999||m<1||m>12||d<1||d>monthLength(y,m))throw Error('Use real calendar dates between years 0001 and 9999.');
 return makeDate(y,m,d);
}
const components=d=>[d.getUTCFullYear(),d.getUTCMonth()+1,d.getUTCDate()];
export function monthAnchor(start,n){const [y,m,d]=components(start),index=y*12+m-1+n,year=Math.floor(index/12),month=index%12+1;return makeDate(year,month,Math.min(d,monthLength(year,month)));}
const quantity=(value,unit)=>`${value} ${unit}${value===1?'':'s'}`;
const formatDate=d=>new Intl.DateTimeFormat('en-GB',{year:'numeric',month:'long',day:'numeric',timeZone:'UTC'}).format(d);
const weekday=d=>new Intl.DateTimeFormat('en-GB',{weekday:'long',timeZone:'UTC'}).format(d);
export function calculate({start_date,end_date,end_mode='exclude'}){
 if(!['exclude','include'].includes(end_mode))throw Error('Choose whether to include the end date.');
 const start=parseDate(start_date),end=parseDate(end_date),direction=end<start?-1:1;
 const earlier=direction<0?end:start,later=direction<0?start:end;
 const elapsed=Math.round((later-earlier)/DAY),inclusive=end_mode==='include';
 const totalDays=elapsed+(inclusive?1:0),signedDays=direction*totalDays;
 // Counting both dates is the half-open interval [earlier, later + 1 calendar day).
 const boundary=new Date(later.getTime()+(inclusive?DAY:0));
 const [sy,sm]=components(earlier),[ey,em]=components(boundary);
 let wholeMonths=(ey-sy)*12+em-sm;
 while(wholeMonths>0&&monthAnchor(earlier,wholeMonths)>boundary)wholeMonths--;
 while(monthAnchor(earlier,wholeMonths+1)<=boundary)wholeMonths++;
 const anchor=monthAnchor(earlier,wholeMonths),days=Math.round((boundary-anchor)/DAY),years=Math.floor(wholeMonths/12),months=wholeMonths%12;
 const prefix=direction<0?'−':'';
 const span=`${quantity(years,'year')}, ${quantity(months,'month')}, ${quantity(days,'day')}`;
 const rows=[['Start date',`${formatDate(start)} (${weekday(start)})`],['End date',`${formatDate(end)} (${weekday(end)})`],['Total days',String(signedDays)],['Weeks and days',`${prefix}${quantity(Math.floor(totalDays/7),'week')}, ${quantity(totalDays%7,'day')}`],['Whole months and remaining days',`${prefix}${quantity(wholeMonths,'month')}, ${quantity(days,'day')}`],['Counting rule',inclusive?'Both endpoint dates are counted: elapsed calendar days + 1.':'Elapsed calendar-day difference: the end date is excluded. Same dates give zero.'],['Direction',direction<0?'End is before start. The minus sign indicates the reverse direction; the calendar breakdown uses earlier → later.':elapsed===0?'The selected dates are the same.':'End is after start.'],['Worked calculation',`${elapsed} elapsed days${inclusive?' + 1 included end date':''} = ${totalDays} counted days${direction<0?'; apply minus sign because end precedes start.':'.'}`],['Calendar method','Whole months are anchored to the earlier date. Missing month-end days clamp to the last valid day of that month; remaining days follow that anchor. Inclusive mode moves the chronological end boundary forward by one day.'],['Scope','Gregorian calendar dates only. Weekends and holidays are included. Times of day, time zones and daylight-saving hours are not part of the calculation.']];
 return {value:prefix+span,rows,details:{years,months,days,wholeMonths,totalDays,signedDays,direction,elapsed,inclusive,anchor:anchor.getTime(),boundary:boundary.getTime()}};
}

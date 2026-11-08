const factors={seconds:1,minutes:60,hours:3600,days:86400};
const fmt=n=>String(Number(n.toPrecision(12)));
export function calculate({a,b,operation,a_unit='minutes',b_unit='minutes',precision='second'}){
 if(![a,b].every(Number.isFinite)||a<0||b<0)throw Error('Enter non-negative finite values.');
 if(!['add','subtract','multiply','divide'].includes(operation))throw Error('Choose a valid operation.');
 if(!Object.hasOwn(factors,a_unit)||!Object.hasOwn(factors,b_unit))throw Error('Choose a supported duration unit.');
 if(!['second','millisecond'].includes(precision))throw Error('Choose a supported precision.');
 if(operation==='divide'&&b===0)throw Error('Cannot divide a duration by zero.');
 const first=a*factors[a_unit],second=b*factors[b_unit];
 const raw=operation==='add'?first+second:operation==='subtract'?first-second:operation==='multiply'?first*b:first/b;
 const ticks=Math.round(raw*(precision==='millisecond'?1000:1));if(!Number.isSafeInteger(ticks))throw Error('Duration exceeds the supported numeric range.');
 if(precision==='second'&&!Number.isSafeInteger(ticks*1000))throw Error('Duration exceeds the supported formatting range.');
 const totalSeconds=ticks/(precision==='millisecond'?1000:1),n=Math.abs(ticks)*(precision==='millisecond'?1:1000),days=Math.floor(n/86400000),hours=Math.floor(n%86400000/3600000),minutes=Math.floor(n%3600000/60000),seconds=(n%60000)/1000;
 const unitless=['multiply','divide'].includes(operation);
 return {value:`${ticks<0?'-':''}${days?days+'d ':''}${hours}h ${minutes}m ${fmt(seconds)}s`,rows:[['Total hours',fmt(totalSeconds/3600)],['Total minutes',fmt(totalSeconds/60)],['Total seconds',fmt(totalSeconds)],['Method',`${a} ${a_unit} ${{add:'+',subtract:'−',multiply:'×',divide:'÷'}[operation]} ${b}${unitless?' (unitless factor)':' '+b_unit}`],['Precision',`Rounded to the nearest ${precision}.`],['Scope','Elapsed durations; a day is exactly 24 hours. No clock times, calendar dates, daylight-saving changes or time zones.']]};
}

export function calculate({a,b,operation}) {
 if(![a,b].every(Number.isFinite)||a<0||b<0)throw Error('Enter non-negative finite values.');
 if(!['add','subtract','multiply','divide'].includes(operation))throw Error('Choose a valid operation.');
 if(operation==='divide'&&b===0)throw Error('Cannot divide a duration by zero.');
 const minutes=operation==='add'?a+b:operation==='subtract'?a-b:operation==='multiply'?a*b:a/b;
 const seconds=Math.round(minutes*60);
 if(!Number.isSafeInteger(seconds))throw Error('Duration is too large to calculate reliably.');
 const n=Math.abs(seconds),h=Math.floor(n/3600),m=Math.floor(n%3600/60),s=n%60;
 const sign=seconds<0?'-':'';
 return {value:`${sign}${h}h ${m}m ${s}s`,rows:[['Total minutes',String(Number((seconds/60).toPrecision(12)))],['Total seconds',String(seconds)],['Method',`${a} ${ {add:'+',subtract:'−',multiply:'×',divide:'÷'}[operation]} ${b}; rounded to the nearest second.`],['Scope','Durations only; no dates, time zones or clock-time wrapping.']]};
}

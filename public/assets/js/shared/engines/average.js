export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
export function calculate(i){
 const rawCount=i.count;if(rawCount===null||rawCount===undefined||String(rawCount).trim()==='')throw Error('Choose the number of values.');const count=Number(rawCount);if(!Number.isInteger(count)||count<1||count>30)throw Error('Choose 1 to 30 values.');
 const values=[];for(let n=1;n<=count;n++){const raw=i['value_'+n];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter value ${n}.`);const v=Number(raw);if(!Number.isFinite(v)||Math.abs(v)>1e12)throw Error(`Value ${n} must be finite and between -1 trillion and 1 trillion.`);values.push(Object.is(v,-0)?0:v);}
 // Neumaier compensated summation retains small values during cancellation.
 let sum=0,c=0;for(const v of values){const t=sum+v;c+=Math.abs(sum)>=Math.abs(v)?(sum-t)+v:(v-t)+sum;sum=t;}sum+=c;
 const sorted=[...values].sort((a,b)=>a-b),mean=sum/count,median=count%2?sorted[(count-1)/2]:(sorted[count/2-1]+sorted[count/2])/2;
 const frequency=new Map();for(const v of sorted)frequency.set(v,(frequency.get(v)||0)+1);const maxFrequency=Math.max(...frequency.values()),allEqualFrequency=frequency.size>1&&new Set(frequency.values()).size===1;
 const modes=maxFrequency>1&&!allEqualFrequency?[...frequency].filter(([,n])=>n===maxFrequency).map(([v])=>v):[];
 const modeText=modes.length?modes.map(numeric).join(', '):maxFrequency===1?'No mode (no repeated values)':'No distinct mode (all values equally frequent)';
 const min=sorted[0],max=sorted[count-1],range=max-min,details={values,sorted,count,sum,mean,median,modes,modeText,maxFrequency,min,max,range,frequency:[...frequency]};
 return {value:numeric(mean),rows:[['Median',numeric(median)],['Mode',modeText],['Count',String(count)],['Sum',numeric(sum)],['Minimum',numeric(min)],['Maximum',numeric(max)],['Range',numeric(range)]],details};
}
export function toCsv(d){const rows=[['Statistic','Value'],['Arithmetic mean',d.mean],['Median',d.median],['Mode',d.modeText],['Count',d.count],['Sum',d.sum],['Minimum',d.min],['Maximum',d.max],['Range',d.range],[],['Sorted value','Frequency'],...d.frequency];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

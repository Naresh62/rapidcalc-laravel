export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
export const sum=values=>{let s=0,c=0;for(const v of values){const t=s+v;c+=Math.abs(s)>=Math.abs(v)?(s-t)+v:(v-t)+s;s=t;}return s+c;};
export function calculate(i){
 const kind=i.kind;if(!['sample','population'].includes(kind))throw Error('Choose sample or population.');const rawCount=i.count;if(rawCount===undefined||rawCount===null||String(rawCount).trim()==='')throw Error('Choose a count.');const count=Number(rawCount);if(!Number.isInteger(count)||count<1||count>30)throw Error('Choose 1 to 30 values.');if(kind==='sample'&&count<2)throw Error('Sample standard deviation requires at least two values.');
 const values=[];for(let n=1;n<=count;n++){const raw=i['value_'+n];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter value ${n}.`);const value=Number(raw);if(!Number.isFinite(value)||Math.abs(value)>1e12)throw Error(`Value ${n} is outside the supported range.`);values.push(value);}
 // Center the computation before summing to retain precision for large offsets.
 const origin=values[0],offsets=values.map(v=>v-origin),offsetMean=sum(offsets)/count,mean=origin+offsetMean;
 const rows=values.map((value,n)=>{const deviation=offsets[n]-offsetMean;return {index:n+1,value,deviation,squared:deviation*deviation};});
 const ss=sum(rows.map(r=>r.squared)),denominator=kind==='sample'?count-1:count,variance=ss/denominator,sd=Math.sqrt(variance),details={kind,count,values,rows,mean,sum:sum(values),ss,denominator,variance,sd,min:Math.min(...values),max:Math.max(...values)};
 return {value:numeric(sd),rows:[['Variance',numeric(variance)],['Mean',numeric(mean)],['Count',String(count)],['Sum',numeric(details.sum)],['Sum of squared deviations',numeric(ss)],['Divisor',String(denominator)],['Method',kind==='sample'?'Sample: n − 1':'Population: n']],details};
}
export function toCsv(d){const rows=[['Statistic','Value'],['Method',d.kind],['Count',d.count],['Mean',d.mean],['Sum',d.sum],['Sum of squared deviations',d.ss],['Divisor',d.denominator],['Variance',d.variance],['Standard deviation',d.sd],[],['Observation','Value','Deviation from mean','Squared deviation'],...d.rows.map(r=>[r.index,r.value,r.deviation,r.squared])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

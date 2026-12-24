export const abs=n=>n<0n?-n:n;
export function gcd(a,b){a=abs(a);b=abs(b);while(b){const r=a%b;a=b;b=r;}return a;}
export function calculate(i){
 const rawCount=i.count;if(rawCount===null||rawCount===undefined||String(rawCount).trim()==='')throw Error('Choose the integer count.');const count=Number(rawCount);if(!Number.isInteger(count)||count<2||count>10)throw Error('Choose 2 to 10 integers.');const mode=i.mode??i.result;if(!['gcf','lcm'].includes(mode))throw Error('Choose GCF or LCM.');
 const values=[];for(let n=1;n<=count;n++){const raw=i['value_'+n];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter integer ${n}.`);const v=Number(raw);if(!Number.isInteger(v)||Math.abs(v)>1e9)throw Error(`Integer ${n} must be a whole number from -1000000000 to 1000000000.`);values.push(BigInt(v));}
 let g=abs(values[0]),l=g;const steps=[];
 for(let n=1;n<count;n++){const v=abs(values[n]),oldG=g,oldL=l,divisor=gcd(l,v);g=gcd(g,v);l=l===0n||v===0n?0n:(l/divisor)*v;steps.push({index:n+1,value:String(v),previousGcf:String(oldG),gcf:String(g),previousLcm:String(oldL),pairDivisor:String(divisor),lcm:String(l)});}
 const allZero=values.every(v=>v===0n),details={values:values.map(String),normalized:values.map(v=>String(abs(v))),count,gcf:String(g),lcm:String(l),steps,allZero,result:mode};
 return {value:mode==='gcf'?String(g):String(l),rows:[['Greatest common factor (GCF/GCD/HCF)',String(g)],['Least common multiple (LCM)',String(l)],['Integer count',String(count)],['Convention',allZero?'All-zero GCF uses computational value 0; there is no greatest positive common divisor.':'Input signs ignored; zero LCM when any value is zero.']],details};
}
export function toCsv(d){const rows=[['Metric','Value'],['Inputs',d.values.join(', ')],['GCF',d.gcf],['LCM',d.lcm],['All zero',d.allZero?'Yes: GCF 0 convention':'No'],[],['Include input','Absolute value','Previous GCF','New GCF','Previous LCM','GCD used for LCM','New LCM'],...d.steps.map(s=>[s.index,s.value,s.previousGcf,s.gcf,s.previousLcm,s.pairDivisor,s.lcm])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

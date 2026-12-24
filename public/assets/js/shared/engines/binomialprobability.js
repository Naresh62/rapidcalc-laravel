const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

const logSum=xs=>{let max=-Infinity;for(const x of xs)max=Math.max(max,x);if(max===-Infinity)return max;let s=0;for(const x of xs)s+=Math.exp(x-max);return max+Math.log(s);};
export function calculate(i){
 const n=num(i,'n',0,1000,true),p=num(i,'p',0,1),k=num(i,'k',0,n,true),mode=i.mode;
 if(!['exact','atmost','atleast','between'].includes(mode))throw Error('Choose a supported probability mode.');
 const lo=mode==='atmost'?0:k,hi=mode==='atleast'?n:mode==='between'?num(i,'upper',k,n,true):k;
 let logProbability;
 if(p===0||p===1||n===0){const x=p===1?n:0;logProbability=x>=lo&&x<=hi?0:-Infinity;}
 else {
  const weights=[];let lc=0,lp=Math.log(p),lq=Math.log1p(-p);
  for(let x=0;x<=n;x++){weights.push(lc+x*lp+(n-x)*lq);if(x<n)lc+=Math.log(n-x)-Math.log(x+1);}
  logProbability=Math.min(0,logSum(weights.slice(lo,hi+1))-logSum(weights));
 }
 const probability=Math.exp(logProbability),mean=n*p,variance=n*p*(1-p),underflow=probability===0&&Number.isFinite(logProbability);
 const result=underflow?'Below numerical precision':fmt(probability*100)+'%';
 const details={n,p,k,mode,lo,hi,probability,logProbability,mean,variance,underflow,result};
 return {value:result,rows:[['Probability (decimal)',underflow?'Below numerical precision':fmt(probability)],['Success count interval',lo+' – '+hi],['Expected successes',fmt(mean)],['Variance',fmt(variance)],['Standard deviation',fmt(Math.sqrt(variance))],['Natural log probability',Number.isFinite(logProbability)?fmt(logProbability):'−∞ (impossible event)']],details};
}
export const explain=d=>['Independent trials with constant success probability p = '+fmt(d.p)+', n = '+d.n+'.','Sum binomial probabilities C(n, x) pˣ (1 − p)ⁿ⁻ˣ across integer success counts '+d.lo+' to '+d.hi+' inclusive.','Probability = '+d.result+'. Mean = np = '+fmt(d.mean)+', variance = np(1 − p) = '+fmt(d.variance)+'.','Computed in log space to reduce numerical overflow and cancellation. '+(d.underflow?'The positive probability is too small for ordinary decimal representation. The log probability remains available.':'Displayed digits are rounded.')];
export const toCsv=d=>csv([['Trials','Success probability','Mode','Lower count','Upper count','Probability','Log probability','Mean','Variance'],[d.n,d.p,d.mode,d.lo,d.hi,d.underflow?'Below numerical precision':d.probability,d.logProbability,d.mean,d.variance]]);

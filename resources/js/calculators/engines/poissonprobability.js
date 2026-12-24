const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

const logAdd=(a,b)=>{if(a===-Infinity)return b;if(b===-Infinity)return a;const m=Math.max(a,b);return m+Math.log1p(Math.exp(Math.min(a,b)-m));};
const logP=(lambda,k)=>{let result=-lambda+k*Math.log(lambda);for(let j=2;j<=k;j++)result-=Math.log(j);return result;};
export function calculate(i){
 const lambda=num(i,'lambda',0,1000),k=num(i,'k',0,5000,true),mode=i.mode;
 if(!['exact','atmost','atleast','between'].includes(mode))throw Error('Choose a probability type.');
 const upper=mode==='between'?num(i,'upper',k,5000,true):null;
 const low=mode==='atmost'?0:k, high=mode==='atleast'?Infinity:mode==='between'?upper:k;
 let lp=-Infinity;
 if(lambda===0)lp=low===0?0:-Infinity;
 else if(low===0&&high===Infinity)lp=0;
 else {
  let term=logP(lambda,low);
  for(let x=low;x<=high;x++){
    lp=logAdd(lp,term);
    const ratio=lambda/(x+1);
    if(high===Infinity && ratio<1 && term+Math.log(ratio)-Math.log1p(-ratio)<lp-38)break;
    term+=Math.log(lambda)-Math.log(x+1);
  }
  lp=Math.min(0,lp);
 }
 const probability=Math.exp(lp),underflow=probability===0&&Number.isFinite(lp),sd=Math.sqrt(lambda);
 const event=mode==='exact'?'X = '+k:mode==='atmost'?'X ≤ '+k:mode==='atleast'?'X ≥ '+k:k+' ≤ X ≤ '+upper;
 return {value:underflow?'Below floating-point range':fmt(probability*100)+'%',rows:[['Event',event],['Probability (decimal)',underflow?'Positive, below numeric range':fmt(probability)],['Mean and variance',fmt(lambda)],['Standard deviation',fmt(sd)],['Natural log probability',lp===-Infinity?'−∞':fmt(lp)]],details:{lambda,k,upper,mode,event,probability,logProbability:lp,underflow,sd}};
}
export const explain=d=>['P(X = x) = exp(−λ) × λ^x ÷ x!.','Mean λ = '+fmt(d.lambda)+'; event '+d.event+'. Sum the mass over the requested counts, including boundaries.','Probability = '+(d.underflow?'positive but below floating-point range; log probability '+fmt(d.logProbability):fmt(d.probability*100)+'%')+'. Mean and variance are λ; standard deviation = '+fmt(d.sd)+'.'];
export const toCsv=d=>csv([['Lambda','Mode','k','Upper count','Probability','Log probability','Below numeric range','Standard deviation'],[d.lambda,d.mode,d.k,d.upper??'',d.underflow?'':d.probability,d.logProbability,d.underflow,d.sd]]);

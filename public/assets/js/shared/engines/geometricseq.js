const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};
export function calculate(i){
 const first=num(i,'first',-1e12,1e12),ratio=num(i,'ratio',-1e6,1e6),n=num(i,'n',1,10000,true);
 let term=first,sum=0,correction=0;const preview=[];
 for(let j=1;j<=n;j++){
  if(!Number.isFinite(term))throw Error('Term exceeds the supported floating-point range.');
  if(j<=10)preview.push(term);
  const next=sum+term;
  if(!Number.isFinite(next))throw Error('Finite sum exceeds the supported floating-point range.');
  // Neumaier compensated summation retains small addends.
  correction+=Math.abs(sum)>=Math.abs(term)?(sum-next)+term:(term-next)+sum;
  sum=next;
  if(j<n){const t=term*ratio;if(term!==0&&ratio!==0&&t===0)throw Error('Term is too small for the supported floating-point range.');term=t;}
 }
 const finiteSum=sum+correction;
 if(!Number.isFinite(finiteSum))throw Error('Sum exceeds the supported floating-point range.');
 const infinite=first===0?0:Math.abs(ratio)<1?first/(1-ratio):null;
 const details={first,ratio,n,term,finiteSum,infinite,preview};
 return {value:fmt(term),rows:[['Term number',fmt(n)],['Finite sum of first '+n+' terms',fmt(finiteSum)],['Infinite sum',infinite===null?'Does not converge':fmt(infinite)],['First '+preview.length+' term'+(preview.length===1?'':'s'),preview.map(fmt).join(', ')]],details};
}
export const explain=d=>['Nth term aₙ = a₁ × r^(n−1). Enter first term '+fmt(d.first)+', ratio '+fmt(d.ratio)+' and n = '+d.n+'.','Generate successive terms by multiplying by the same ratio. The selected term is '+fmt(d.term)+'.','Finite sum Sₙ = '+(d.ratio===1?'n × a₁': 'a₁ × (1−rⁿ)/(1−r)')+' = '+fmt(d.finiteSum)+'. The implementation uses compensated summation to reduce cancellation near r = 1.','An infinite sum exists for |r| < 1 (or the identically zero sequence): '+(d.infinite===null?'does not converge':fmt(d.infinite))+'. Terms and sums use finite-precision numerical arithmetic.'];
export const toCsv=d=>csv([['First term','Common ratio','Term number','Nth term','Finite sum','Infinite sum'],[d.first,d.ratio,d.n,d.term,d.finiteSum,d.infinite??'Does not converge'],[],['Preview index','Term'],...d.preview.map((v,j)=>[j+1,v])]);

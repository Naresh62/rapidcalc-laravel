const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};


export function calculate(i){
 const prior=num(i,'prior',0,100)/100,likelihood=num(i,'likelihood',0,100)/100,other=num(i,'other',0,100)/100;
 const joint=prior*likelihood,otherJoint=(1-prior)*other,evidence=joint+otherJoint;
 if(evidence===0)throw Error('The evidence must have a positive probability representable by the calculator.');
 const posterior=joint/evidence,complement=otherJoint/evidence;
 return {value:fmt(posterior*100)+'%',rows:[['Prior P(A)',fmt(prior*100)+'%'],['Joint probability P(A and B)',fmt(joint*100)+'%'],['Overall evidence probability P(B)',fmt(evidence*100)+'%'],['Posterior P(not A | B)',fmt(complement*100)+'%']],details:{prior,likelihood,other,joint,otherJoint,evidence,posterior,complement}};
}
export const explain=d=>['P(A and B) = P(A) × P(B | A) = '+fmt(d.joint*100)+'%.','P(B) = P(A and B) + P(not A and B) = '+fmt(d.evidence*100)+'%.','P(A | B) = P(A and B) ÷ P(B) = '+fmt(d.posterior*100)+'%. The result depends on all three entered assumptions.'];
export const toCsv=d=>csv([['Prior P(A) %','P(B|A) %','P(B|not A) %','Joint A and B %','Evidence P(B) %','Posterior P(A|B) %','Posterior not A %'],[d.prior*100,d.likelihood*100,d.other*100,d.joint*100,d.evidence*100,d.posterior*100,d.complement*100]]);

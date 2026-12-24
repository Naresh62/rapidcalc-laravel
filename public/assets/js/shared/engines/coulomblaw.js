const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

const Q={c:1,mc:1e-3,uc:1e-6,nc:1e-9,pc:1e-12};
const R={m:1,cm:.01,mm:.001};
const K=8.9875517923e9;
export function calculate(i){
 const q1=num(i,'q1',-1e9,1e9)*factor(Q,i.q1_unit),q2=num(i,'q2',-1e9,1e9)*factor(Q,i.q2_unit),r=num(i,'distance',1e-9,1e9)*factor(R,i.distance_unit);
 const magnitude=K*Math.abs(q1)*Math.abs(q2)/(r*r);
 if(!Number.isFinite(magnitude)||(magnitude===0&&q1!==0&&q2!==0))throw Error('Force exceeds supported numerical range.');
 if((q1===0&&Number(i.q1)!==0)||(q2===0&&Number(i.q2)!==0))throw Error('Charge is below supported numerical precision.');
 const interaction=q1===0||q2===0?'Zero force':Math.sign(q1)===Math.sign(q2)?'Repulsive':'Attractive';
 return {value:fmt(magnitude)+' N',rows:[['Interaction',interaction],['Charge 1',fmt(q1)+' C'],['Charge 2',fmt(q2)+' C'],['Separation',fmt(r)+' m'],['Coulomb constant (approx.)',fmt(K)+' N·m²/C²']],details:{q1,q2,r,magnitude,interaction}};
}
export const explain=d=>['Charges in coulombs: '+fmt(d.q1)+' C and '+fmt(d.q2)+' C. Separation = '+fmt(d.r)+' m.','F = k × |q₁q₂| / r² = '+fmt(d.magnitude)+' N, using the approximate vacuum constant k = '+fmt(K)+'.','Interaction: '+d.interaction+'. The force magnitude is nonnegative; the charges determine attraction or repulsion.','Ideal stationary point charges in vacuum, not a real-device or electrical-safety model.'];
export const toCsv=d=>csv([['Charge 1 C','Charge 2 C','Separation m','Coulomb constant','Force N','Interaction'],[d.q1,d.q2,d.r,K,d.magnitude,d.interaction]]);

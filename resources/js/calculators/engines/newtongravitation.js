const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

export const G=6.67430e-11;
const MASS={kg:1,g:.001,lb:.45359237,t:1000}, LENGTH={m:1,cm:.01,km:1000,ft:.3048,mi:1609.344};
export function calculate(i){
 const m1=num(i,'m1',0,1e32)*factor(MASS,i.m1_unit),m2=num(i,'m2',0,1e32)*factor(MASS,i.m2_unit),distance=num(i,'distance',1e-9,1e18)*factor(LENGTH,i.distance_unit);
 const force=G*m1*m2/(distance*distance),a1=G*m2/distance**2,a2=G*m1/distance**2;
 return {value:fmt(force)+' N',rows:[['Mass 1',fmt(m1)+' kg'],['Mass 2',fmt(m2)+' kg'],['Centre-to-centre distance',fmt(distance)+' m'],['Field due to mass 2 at mass 1',fmt(a1)+' m/s²'],['Field due to mass 1 at mass 2',fmt(a2)+' m/s²']],details:{m1,m2,distance,force,a1,a2}};
}
export const explain=d=>['Convert the masses to kilograms and the separation to metres.','F = G × m₁ × m₂ ÷ r² with G = 6.67430 × 10⁻¹¹ N·m²/kg².','The force magnitude is '+fmt(d.force)+' N. Nonzero positive point masses attract; the field values are based on the other mass alone.'];
export const toCsv=d=>csv([['Mass 1 kg','Mass 2 kg','Separation m','Force N','Field from mass 2 m/s^2','Field from mass 1 m/s^2'],[d.m1,d.m2,d.distance,d.force,d.a1,d.a2]]);

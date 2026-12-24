const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

export const FACTORS=Object.freeze({kgm2:1,kgcm2:1e-4,gcm2:1e-7,kgmm2:1e-6,lbft2:.45359237*.3048**2,lbin2:.45359237*.0254**2,ozin2:.45359237/16*.0254**2,tonnem2:1000});
const LABEL={kgm2:'kg·m²',kgcm2:'kg·cm²',gcm2:'g·cm²',kgmm2:'kg·mm²',lbft2:'lb·ft²',lbin2:'lb·in²',ozin2:'oz·in²',tonnem2:'t·m²'};
export function calculate(i){
 const amount=num(i,'amount',0,1e15),base=amount*factor(FACTORS,i.from),result=base/factor(FACTORS,i.to);
 return {value:fmt(result)+' '+LABEL[i.to],rows:[['Input',fmt(amount)+' '+LABEL[i.from]],['SI value',fmt(base)+' kg·m²'],['Conversion factor',fmt(FACTORS[i.from]/FACTORS[i.to])],['Output unit',LABEL[i.to]]],details:{amount,from:i.from,to:i.to,base,result}};
}
export const explain=d=>['Convert '+fmt(d.amount)+' '+LABEL[d.from]+' to SI using factor '+fmt(FACTORS[d.from])+'.','SI value = '+fmt(d.base)+' kg·m². Divide by '+fmt(FACTORS[d.to])+' to get '+fmt(d.result)+' '+LABEL[d.to]+'.','These units describe mass moment of inertia, not the area moment of inertia (length to the fourth power).'];
export const toCsv=d=>csv([['Input','From unit','SI value (kg m^2)','Result','To unit'],[d.amount,LABEL[d.from],d.base,d.result,LABEL[d.to]]]);

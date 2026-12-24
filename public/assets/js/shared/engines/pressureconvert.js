const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};
const PSI=4.4482216152605/(0.0254**2);
export const FACTORS={pa:1,kpa:1000,mpa:1e6,hpa:100,bar:1e5,mbar:100,psi:PSI,ksi:1000*PSI,atm:101325,torr:101325/760,mmhg:133.3224,cmh2o:98.0665};
export const LABELS={pa:'Pa',kpa:'kPa',mpa:'MPa',hpa:'hPa',bar:'bar',mbar:'mbar',psi:'psi',ksi:'ksi',atm:'atm',torr:'Torr',mmhg:'mmHg (conventional)',cmh2o:'cmH₂O (conventional)'};
export function calculate(i){
 const amount=num(i,'amount',-1e15,1e15),from=i.from,to=i.to,fromFactor=factor(FACTORS,from),toFactor=factor(FACTORS,to),pa=amount*fromFactor,result=from===to?amount:pa/toFactor;
 if(amount!==0&&result===0)throw Error('Converted value is too small for numerical precision.');
 const details={amount,from,to,pa,result,fromFactor,toFactor};
 return {value:fmt(result)+' '+LABELS[to],rows:[['Original value',fmt(amount)+' '+LABELS[from]],['Equivalent pascals',fmt(pa)+' Pa'],['Conversion multiplier',fmt(fromFactor/toFactor)],['Reverse multiplier',fmt(toFactor/fromFactor)]],details};
}
export const explain=d=>['Multiply '+fmt(d.amount)+' '+LABELS[d.from]+' by '+fmt(d.fromFactor)+' pascals per original unit = '+fmt(d.pa)+' Pa.','Divide pascals by the target factor '+fmt(d.toFactor)+' Pa per '+LABELS[d.to]+' = '+fmt(d.result)+' '+LABELS[d.to]+'.','Standard atmosphere (101325 Pa) and Torr (1/760 standard atmosphere) are distinguished from conventional mmHg (133.3224 Pa).','Conversion changes units only, not the pressure reference. Preserve the original absolute, gauge or differential basis; no pressure-rating or clinical interpretation is made.'];
export const toCsv=d=>csv([['Input','From','Output','To','Pascals','Multiplier'],[d.amount,LABELS[d.from],d.result,LABELS[d.to],d.pa,d.fromFactor/d.toFactor]]);

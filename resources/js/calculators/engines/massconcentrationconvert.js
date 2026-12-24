const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

export const FACTORS={kgm3:1,gl:1,mgl:.001,ugl:1e-6,ngl:1e-9,gm3:.001,gdl:10,mgdl:.01,mgml:1,gml:1000,lbusgal:.45359237/.003785411784};
const UNITS={kgm3:'kg/m³',gl:'g/L',mgl:'mg/L',ugl:'µg/L',ngl:'ng/L',gm3:'g/m³',gdl:'g/dL',mgdl:'mg/dL',mgml:'mg/mL',gml:'g/mL',lbusgal:'lb/US gal'};
export function calculate(i){
 const amount=num(i,'amount',0,1e15),from=i.from,to=i.to,a=factor(FACTORS,from),b=factor(FACTORS,to),si=amount*a,multiplier=a/b,result=amount*multiplier;
 if(amount>0&&(si===0||result===0))throw Error('Value is below supported numerical precision.');
 return {value:fmt(result)+' '+UNITS[to],rows:[['Original concentration',fmt(amount)+' '+UNITS[from]],['SI concentration',fmt(si)+' kg/m³'],['Conversion multiplier',fmt(multiplier)],['Reverse multiplier',fmt(b/a)]],details:{amount,from,to,si,multiplier,result}};
}
export const explain=d=>['Convert '+fmt(d.amount)+' '+UNITS[d.from]+' to kg/m³: multiply by '+fmt(FACTORS[d.from])+' = '+fmt(d.si)+'.','Divide by '+fmt(FACTORS[d.to])+' kg/m³ per '+UNITS[d.to]+': '+fmt(d.result)+' '+UNITS[d.to]+'.','Mass per volume only; no conversion to mass fractions (ppm), molarity or safety limits.'];
export const toCsv=d=>csv([['Input','From unit','To unit','kg/m³','Multiplier','Result'],[d.amount,UNITS[d.from],UNITS[d.to],d.si,d.multiplier,d.result]]);

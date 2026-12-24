const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};


export const FACTORS=Object.freeze({moll:1000,mmoll:1,umoll:.001,nmoll:1e-6,pmoll:1e-9,molm3:1,mmolm3:.001,kmolm3:1000,molml:1e6,moldl:1e4});
const LABEL={moll:'mol/L',mmoll:'mmol/L',umoll:'µmol/L',nmoll:'nmol/L',pmoll:'pmol/L',molm3:'mol/m³',mmolm3:'mmol/m³',kmolm3:'kmol/m³',molml:'mol/mL',moldl:'mol/dL'};
export function calculate(i){
 const amount=num(i,'amount',0,1e20),base=amount*factor(FACTORS,i.from),result=base/factor(FACTORS,i.to);
 return {value:fmt(result)+' '+LABEL[i.to],rows:[['Input',fmt(amount)+' '+LABEL[i.from]],['SI concentration',fmt(base)+' mol/m³'],['Conversion factor',fmt(FACTORS[i.from]/FACTORS[i.to])],['Output unit',LABEL[i.to]]],details:{amount,from:i.from,to:i.to,base,result}};
}
export const explain=d=>['Multiply input by '+fmt(FACTORS[d.from])+' to express it in mol/m³.','SI concentration = '+fmt(d.base)+' mol/m³. Divide by '+fmt(FACTORS[d.to])+' to obtain '+fmt(d.result)+' '+LABEL[d.to]+'.','This is amount-of-substance concentration; no mass, molar mass, mixture density or clinical interpretation is inferred.'];
export const toCsv=d=>csv([['Input','From unit','SI value mol/m^3','Result','To unit'],[d.amount,LABEL[d.from],d.base,d.result,LABEL[d.to]]]);

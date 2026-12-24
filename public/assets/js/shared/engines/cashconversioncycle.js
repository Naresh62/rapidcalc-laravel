const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

export function calculate(i){
 const dio=num(i,'dio',0,1e6),dso=num(i,'dso',0,1e6),dpo=num(i,'dpo',0,1e6),operating=dio+dso,cycle=operating-dpo;
 return {value:fmt(cycle)+' days',rows:[['Inventory days (DIO)',fmt(dio)],['Receivable days (DSO)',fmt(dso)],['Payable days (DPO)',fmt(dpo)],['Operating cycle',fmt(operating)+' days']],details:{dio,dso,dpo,operating,cycle}};
}
export const explain=d=>['Operating cycle = '+fmt(d.dio)+' + '+fmt(d.dso)+' = '+fmt(d.operating)+' days.','Cash conversion cycle = '+fmt(d.operating)+' − '+fmt(d.dpo)+' = '+fmt(d.cycle)+' days.','A signed estimate based on comparable accounting measures; negative results are allowed. It is not a cash balance or forecast.'];
export const toCsv=d=>csv([['DIO days','DSO days','DPO days','Operating cycle days','Cash conversion cycle days'],[d.dio,d.dso,d.dpo,d.operating,d.cycle]]);

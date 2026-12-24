const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

export function calculate(i){
 const ebit=num(i,'ebit',-1e15,1e15), interest=num(i,'interest',1e-9,1e15), ratio=ebit/interest, surplus=ebit-interest;
 return {value:fmt(ratio)+'×',rows:[['EBIT',fmt(ebit)],['Interest expense',fmt(interest)],['EBIT less interest',fmt(surplus)],['Coverage ratio',fmt(ratio)+'×']],details:{ebit,interest,ratio,surplus}};
}
export const explain=d=>['Interest coverage = EBIT ÷ interest expense.','Substitute '+fmt(d.ebit)+' ÷ '+fmt(d.interest)+' = '+fmt(d.ratio)+' times.','EBIT less interest = '+fmt(d.surplus)+'. A negative ratio is possible when EBIT is negative. This is not a cash flow or lending assessment.'];
export const toCsv=d=>csv([['EBIT (currency units)','Interest expense (currency units)','Coverage (times)','EBIT less interest'],[d.ebit,d.interest,d.ratio,d.surplus]]);

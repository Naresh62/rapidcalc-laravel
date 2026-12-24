const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};


export function calculate(i){
 const end=num(i,'ending',0,1e15),sales=num(i,'credit_sales',1e-9,1e15),days=num(i,'days',1,3660,true),basis=i.basis;
 if(!['ending','average'].includes(basis))throw Error('Choose a receivables method.');
 const beginning=basis==='average'?num(i,'beginning',0,1e15):null,receivables=basis==='average'?(beginning+end)/2:end;
 const dailySales=sales/days,dso=receivables/dailySales;
 return {value:fmt(dso)+' days',rows:[['Receivables basis',basis==='average'?'Average opening and closing':'Closing balance'],['Receivables used',fmt(receivables)],['Net credit sales per day',fmt(dailySales)],['Period length',days+' days']],details:{beginning,end,basis,receivables,sales,days,dailySales,dso}};
}
export const explain=d=>['Receivables used = '+(d.basis==='average'?'('+fmt(d.beginning)+' + '+fmt(d.end)+') ÷ 2':fmt(d.end))+' = '+fmt(d.receivables)+'.','Net credit sales per day = '+fmt(d.sales)+' ÷ '+d.days+' = '+fmt(d.dailySales)+'.','DSO = receivables ÷ daily credit sales = '+fmt(d.dso)+' days. This is an estimate, not invoice aging.'];
export const toCsv=d=>csv([['Basis','Opening receivables','Closing receivables','Receivables used','Net credit sales','Period days','Daily sales','DSO days'],[d.basis,d.beginning??'',d.end,d.receivables,d.sales,d.days,d.dailySales,d.dso]]);

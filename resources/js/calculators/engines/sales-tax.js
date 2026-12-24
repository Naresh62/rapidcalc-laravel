export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export function money(v,c='USD'){return new Intl.NumberFormat('en-US',{style:'currency',currency:c,currencyDisplay:'symbol'}).format(v);}
export const numeric=v=>new Intl.NumberFormat('en-US',{maximumFractionDigits:6}).format(v);
function rational(v){const m=/^(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?$/i.exec(String(v)),f=m[3]||'',scale=f.length-Number(m[4]||0);let n=BigInt(m[2]+f),d=1n;if(scale>=0)d=10n**BigInt(scale);else n*=10n**BigInt(-scale);return {n,d};}
const rounded=(n,d)=>(2n*n+d)/(2n*d);
function safe(v){if(v<0n||v>BigInt(Number.MAX_SAFE_INTEGER))throw Error('Calculated amount exceeds supported currency precision.');return Number(v);}
function weights(r1,r2,method){const a=rational(r1),b=rational(r2);return method==='compound'?{den:10000n*a.d*b.d,first:a.n*100n*b.d,second:b.n*(100n*a.d+a.n)}:{den:100n*a.d*b.d,first:a.n*b.d,second:b.n*a.d};}
export function calculate(i){
 if(!['add','remove','rate'].includes(i.mode))throw Error('Choose a calculation mode.');if(!CURRENCIES.includes(i.currency))throw Error('Choose a supported currency.');const factor=i.currency==='JPY'?1:100;
 const amount=(key,label,min=0)=>{const v=i[key];if(!Number.isFinite(v)||v<min||v>1e9)throw Error(`${label} must be between ${min} and one billion.`);if(Math.abs(v*factor-Math.round(v*factor))>1e-4)throw Error(`${label} must use the currency minor unit.`);return BigInt(Math.round(v*factor));};
 let net,gross,tax,first,second,rate1,rate2,effective,method;
 if(i.mode==='rate'){
  net=amount('net','Net amount',1/factor);gross=amount('gross','Gross amount');if(gross<net)throw Error('Gross amount must be at least the net amount to infer a nonnegative tax rate.');tax=gross-net;first=tax;second=0n;rate1=Number(tax)/Number(net)*100;rate2=0;effective=rate1;method='additive';
 }else{
  rate1=i.rate1;rate2=i.rate2;for(const rate of [rate1,rate2])if(!Number.isFinite(rate)||rate<0||rate>1000)throw Error('Tax rates must be between 0% and 1000%.');
  method=i.method;if(!['additive','compound'].includes(method))throw Error('Choose additive or tax-on-tax treatment.');const w=weights(rate1,rate2,method),sum=w.first+w.second;
  if(i.mode==='add'){net=amount('net','Net amount');tax=rounded(net*sum,w.den);gross=net+tax;}
  else{gross=amount('gross','Gross amount');net=rounded(gross*w.den,w.den+sum);tax=gross-net;}
  // Allocate the rounded combined tax by its unrounded rate contribution, keeping components nonnegative and reconciled.
  first=sum===0n?0n:rounded(tax*w.first,sum);second=tax-first;effective=method==='compound'?rate1+rate2+rate1*rate2/100:rate1+rate2;
 }
 const d={mode:i.mode,currency:i.currency,net:safe(net)/factor,gross:safe(gross)/factor,tax:safe(tax)/factor,first:safe(first)/factor,second:safe(second)/factor,rate1,rate2,effective,method,taxShare:gross===0n?null:Number(tax)/Number(gross)*100};
 const scenarios=[0,5,7.5,10,15,20,25].map(rate=>{const w=weights(rate,0,'additive'),t=rounded(net*w.first,w.den);return {rate,net:d.net,tax:safe(t)/factor,gross:safe(net+t)/factor};});d.scenarios=scenarios;
 const rows=[['Amount before tax',money(d.net,i.currency)],['Total tax',money(d.tax,i.currency)],['Amount including tax',money(d.gross,i.currency)],[i.mode==='rate'?'Inferred rate on net':'Combined rate before rounding',`${numeric(effective)}%`],['Tax share of gross',d.taxShare===null?'Undefined: zero gross amount':`${numeric(d.taxShare)}%`]];
 if(rate2>0)rows.push(['First tax allocated share',money(d.first,i.currency)],['Second tax allocated share',money(d.second,i.currency)],['Rate treatment',method==='compound'?'Second tax on net plus first unrounded tax':'Both taxes on net amount']);
 return {value:i.mode==='add'?money(d.gross,i.currency):i.mode==='remove'?money(d.net,i.currency):`${numeric(effective)}%`,rows,details:d};
}
export function toCsv(d){const digits=d.currency==='JPY'?0:2;return [['Section','Metric','Value','Unit'],...['net','tax','gross','first','second'].map(k=>['Current',k,d[k].toFixed(digits),d.currency]),['Current','Combined rate on net',d.effective.toPrecision(12),'Percent'],['Current','Rate treatment',d.method,'Text'],['Assumption','Rounding','Combined tax rounded then proportionally allocated','Text'],...d.scenarios.map(r=>['Single-rate example',`${r.rate}% gross amount`,r.gross.toFixed(digits),d.currency])].map(r=>r.join(',')).join('\r\n')+'\r\n';}

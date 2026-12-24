// Shared allowlisted arithmetic interpreter; all currency tags are explicitly authored.
const own=(obj,key)=>Object.hasOwn(obj,key);
export const SYMBOLS=Object.freeze({USD:'$',GBP:'£',CAD:'CA$',AUD:'A$',EUR:'€',INR:'₹',JPY:'¥'});
const codes=Object.keys(SYMBOLS);
function currencyCode(value){
 const code=value??'USD';
 if(!codes.includes(code))throw Error('Choose a supported currency.');
 return code;
}
function numfmt(n,p=2,locale='en-US',fixed=0){
 if(!Number.isFinite(n))throw Error('Result exceeds numerical range.');
 const v=n===0?0:n;
 if(Math.abs(v)>=1e15||(v!==0&&Math.abs(v)<10**(-p)))return v.toExponential(6);
 return new Intl.NumberFormat(locale,{minimumFractionDigits:fixed,maximumFractionDigits:p}).format(v);
}
const fmt=(n,p,unit='',currency='USD')=>{
 if(unit==='money'){
  const code=currencyCode(currency),digits=code==='JPY'?0:2;
  // Maintain visible precision for rates and tiny values without changing the arithmetic.
  const precision=Math.max(digits,p);
  return (n<0?'−':'')+SYMBOLS[code]+numfmt(Math.abs(n),precision,code==='INR'?'en-IN':'en-US',digits);
 }
 return numfmt(n,p)+(unit?(unit==='%'?'%':' '+unit):'');
};
const ops=Object.freeze({
 '+':a=>a.reduce((x,y)=>x+y,0),'-':a=>a[0]-a[1],
 '*':a=>a.reduce((x,y)=>x*y,1),'/':a=>{if(a[1]===0)throw Error('A denominator is zero.');return a[0]/a[1];},
 pow:a=>Math.pow(a[0],a[1]),max:a=>Math.max(...a),min:a=>Math.min(...a),positive:a=>{if(a[0]<=0)throw Error('Positive annual net savings are required for a finite payback.');return a[0];},floor:a=>{const n=a[0],near=Math.round(n);return Math.abs(n-near)<=Number.EPSILON*Math.max(1,Math.abs(n))*4?near:Math.floor(n);},
 ceil:a=>{const n=a[0],nearest=Math.round(n);return Math.abs(n-nearest)<=Number.EPSILON*Math.max(1,Math.abs(n))*4?nearest:Math.ceil(n);}
});
function evaluate(expr,scope){
 if(typeof expr==='number')return expr;
 if(typeof expr==='string'&&own(scope,expr))return scope[expr];
 if(!Array.isArray(expr)||!own(ops,expr[0]))throw Error('Invalid calculator formula.');
 const val=ops[expr[0]](expr.slice(1).map(arg=>evaluate(arg,scope)));
 if(!Number.isFinite(val))throw Error('Result exceeds numerical range.');
 return val===0?0:val;
}
function expression(expr,scope){
 if(typeof expr==='number')return numfmt(expr,8);
 if(typeof expr==='string')return numfmt(scope[expr],8);
 const [operator,...args]=expr,parts=args.map(a=>expression(a,scope));
 if(operator==='max'||operator==='min')return operator+'('+parts.join(', ')+')';
 if(operator==='positive')return parts[0];
 if(operator==='floor')return 'floor('+parts[0]+')';
 if(operator==='ceil')return 'ceil('+parts[0]+')';
 if(operator==='pow')return '('+parts[0]+')^('+parts[1]+')';
 return '('+parts.join({'*':' × ','/':' ÷ ','+':' + ','-':' − '}[operator])+')';
}
export function makeCalculator(spec){
 const hasMoney=spec.fields.some(f=>f.unit==='money')||spec.rows.some(r=>r.unit==='money');
 const monetaryFields=spec.fields.filter(f=>f.unit==='money').map(f=>[f.name,f.label]);
 function calculate(inputs){
  const values=Object.create(null),details=Object.create(null);
  if(hasMoney)details.currency=currencyCode(inputs.currency);
  for(const field of spec.fields){
   const raw=inputs[field.name];
   if(!['string','number'].includes(typeof raw)||String(raw).trim()==='')throw Error('Enter '+field.label+'.');
   const value=Number(raw);
   if(!Number.isFinite(value)||value<field.min||value>field.max||(field.integer&&!Number.isInteger(value)))throw Error('Check '+field.label+(field.integer?' (whole number required).':'.'));
   values[field.name]=value;details[field.name]=value;
  }
  for(const check of spec.constraints??[]){if(values[check.left]>values[check.right])throw Error(check.message);}
  for(const row of spec.rows){const value=evaluate(row.expr,values);values[row.name]=value;details[row.name]=value;}
  const result=spec.rows.find(x=>x.name===spec.result),display=row=>fmt(values[row.name],row.precision,row.unit,details.currency);
  const rows=spec.rows.filter(row=>row.name!==spec.result).map(row=>[row.label,display(row)]);
  if(result.unit==='hours'&&values[result.name]>=0&&values[result.name]<=1e9){const minutes=Math.round(values[result.name]*60);rows.push(['Approximate duration',numfmt(Math.floor(minutes/60),0)+' h '+(minutes%60)+' min']);}
  return {value:display(result),rows,details};
 }
 function explain(details){
  return spec.rows.map(row=>row.label+': '+expression(row.expr,details)+' = '+fmt(details[row.name],row.precision,row.unit,details.currency));
 }
 function toCsv(details){
  const unit=u=>u==='money'?details.currency:(u??'');
  const lines=[['Metric','Value','Unit'],...spec.fields.map(f=>[f.label,details[f.name],unit(f.unit)]),...spec.rows.map(r=>[r.label,details[r.name],unit(r.unit)])];
  return lines.map(row=>row.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
 }
 return {calculate,explain,toCsv,monetaryFields,hasMoney};
}

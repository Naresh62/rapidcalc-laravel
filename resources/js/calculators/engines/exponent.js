export const format=v=>v!==0&&(Math.abs(v)<1e-6||Math.abs(v)>=1e12)?v.toExponential(11):new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
export function calculate(i){
 const mode=i.mode;if(!['power','root'].includes(mode))throw Error('Choose power or root.');
 const read=(key,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isFinite(n)||Math.abs(n)>max)throw Error(`${key} is outside the supported range.`);return n;};
 const value=read('value',1e100),n=read('n',10000);if(value!==0&&Math.abs(value)<1e-100)throw Error('Nonzero input magnitude must be at least 1e-100.');let result,expression,steps;
 if(mode==='root'){
  if(!Number.isInteger(n)||n<1)throw Error('Root index must be a whole number from 1 to 10000.');if(value<0&&n%2===0)throw Error('An even root of a negative number has no real result.');
  result=value===0?0:Math.sign(value)*Math.pow(Math.abs(value),1/n);expression=`${n}th root of (${format(value)})`;steps=[`Find the real number y with y^${n} = ${format(value)}.`,value<0?'For an odd root of a negative value, take the root of its magnitude and restore the minus sign.':'For a nonnegative input, return the nonnegative principal root.',`y ≈ ${format(result)}.`];
 }else{
  expression=`(${format(value)})^(${format(n)})`;
  if(value===0&&n===0)throw Error('0^0 is indeterminate in this calculator; choose a nonzero base or exponent.');if(value===0&&n<0)throw Error('Zero cannot be raised to a negative power (division by zero).');if(value<0&&!Number.isInteger(n))throw Error('Negative bases require integer exponents here. For real odd roots, use root mode.');
  if(value===0)result=0;else {const logMagnitude=n*Math.log(Math.abs(value)),bound=100*Math.LN10;if(logMagnitude < -bound-1e-12||logMagnitude>bound+1e-12)throw Error('Nonzero result magnitude must be between 1e-100 and 1e100. Change the base or exponent.');result=Math.pow(Math.abs(value),n);if(result===0||!Number.isFinite(result))throw Error('Result is outside the supported finite range.');if(Math.abs(result)<1e-100)result=1e-100;if(Math.abs(result)>1e100)result=1e100;if(value<0&&Math.abs(n)%2===1)result=-result;}
  steps=[`Evaluate ${expression}.`,n===0?'A nonzero base to the zero power equals 1.':n<0?'A negative exponent means the reciprocal: a^(−p) = 1 / a^p.':Number.isInteger(n)?'A positive integer exponent counts repeated multiplication of the base.':'For a positive base and real exponent, a^n = exp(n × ln(a)).',`Result ≈ ${format(result)}.`];
 }
 if(!Number.isFinite(result))throw Error('A finite real result is not available.');const details={mode,value,n,result,expression,steps};return {value:format(result),rows:[['Operation',mode==='power'?'Exponentiation':'Real nth root'],['Input value',format(value)],['Exponent / index',format(n)],['Result type','Numerical real approximation']],details};
}
export function toCsv(d){const rows=[['Metric','Value'],['Mode',d.mode],['Input value',d.value],['Exponent or index',d.n],['Expression',d.expression],['Approximate result',d.result],[],['Calculation step'],...d.steps.map(s=>[s])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

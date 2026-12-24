export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
const display=v=>v!==0&&(Math.abs(v)<1e-6||Math.abs(v)>=1e12)?v.toExponential(11):numeric(v);
export function calculate(i){
 const mode=i.mode;if(!['log','inverse'].includes(mode))throw Error('Choose logarithm or inverse log.');const type=i.base_type;if(!['ten','e','custom'].includes(type))throw Error('Choose a base type.');
 const read=(key,min,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isFinite(n)||n<min||n>max)throw Error(`${key} is outside the supported range.`);return n;};
 const base=type==='ten'?10:type==='e'?Math.E:read('base',1e-100,1e100);if(base===1)throw Error('Logarithm base cannot equal 1.');const logBase=type==='e'?1:Math.log(base);let x,y;
 if(mode==='log'){x=read('x',1e-100,1e100);y=x===1?0:type==='ten'?Math.log10(x):type==='e'?Math.log(x):Math.log(x)/logBase;}
 else {y=read('y',-10000,10000);const power=y*logBase,bound=100*Math.LN10;if(power < -bound-1e-12||power>bound+1e-12)throw Error('Inverse result must be between 1e-100 and 1e100. Reduce the exponent magnitude or change the base.');x=Math.exp(Math.min(bound,Math.max(-bound,power)));if(!Number.isFinite(x)||x<=0)throw Error('Result is outside the finite positive range.');}
 const label=type==='e'?'e':display(base),value=mode==='log'?y:x,details={mode,base_type:type,base,label,x,y,value};
 details.steps=mode==='log'?[`Definition: ${label}^y = ${display(x)}.`,`Change of base: y = ln(x) / ln(b).`,`ln(x) = ${display(Math.log(x))}; ln(b) = ${display(logBase)}.`,`y ≈ ${display(y)}.`]:[`Inverse logarithm: x = ${label}^(${display(y)}).`,`Compute x = exp(y × ln(b)), where ln(b) = ${display(logBase)}.`,`x ≈ ${display(x)}.`];
 return {value:display(value),rows:[['Base',label],['Positive value x',display(x)],['Exponent y = logᵦ(x)',display(y)],['Natural log of x',display(Math.log(x))],['Common log of x',display(Math.log10(x))]],details};
}
export function toCsv(d){const rows=[['Metric','Value'],['Mode',d.mode],['Base type',d.base_type],['Numerical base',d.base],['x',d.x],['y',d.y],['Calculated result',d.value],[],['Calculation step'],...d.steps.map(s=>[s])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

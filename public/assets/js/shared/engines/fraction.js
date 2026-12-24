const abs=n=>n<0n?-n:n;
export const gcd=(a,b)=>{a=abs(a);b=abs(b);while(b){const r=a%b;a=b;b=r;}return a;};
const fraction=(n,d)=>d===1n?String(n):`${n}/${d}`;
export function calculate(i){
 const read=key=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isInteger(n)||Math.abs(n)>1e9)throw Error('Enter whole numbers from -1000000000 to 1000000000.');return BigInt(n);};
 const a=read('a'),b=read('b'),c=read('c'),d=read('d'),op=i.op;if(b===0n||d===0n)throw Error('Denominators cannot be zero.');if(!['add','subtract','multiply','divide'].includes(op))throw Error('Choose an operation.');if(op==='divide'&&c===0n)throw Error('Cannot divide by a zero fraction.');
 let rawN,rawD,formula;
 if(op==='add'||op==='subtract'){rawN=a*d+(op==='add'?1n:-1n)*c*b;rawD=b*d;formula=`(${a} × ${d} ${op==='add'?'+':'−'} ${c} × ${b}) / (${b} × ${d})`;}
 else if(op==='multiply'){rawN=a*c;rawD=b*d;formula=`(${a} × ${c}) / (${b} × ${d})`;}
 else {rawN=a*d;rawD=b*c;formula=`(${a} × ${d}) / (${b} × ${c})`;}
 const divisor=gcd(rawN,rawD);let n=rawN/divisor,den=rawD/divisor;if(den<0n){n=-n;den=-den;}
 const whole=abs(n)/den,remainder=abs(n)%den;const mixed=remainder===0n?String(n/den):whole===0n?fraction(n,den):`${n<0n?'-':''}${whole} ${remainder}/${den}`;
 const decimal=new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Number(n)/Number(den)),symbol={add:'+',subtract:'−',multiply:'×',divide:'÷'}[op],expression=`(${a}/${b}) ${symbol} (${c}/${d})`,answer=fraction(n,den);
 const details={a:String(a),b:String(b),c:String(c),d:String(d),op,expression,formula,rawNumerator:String(rawN),rawDenominator:String(rawD),gcd:String(divisor),numerator:String(n),denominator:String(den),answer,mixed,decimal};
 return {value:answer,rows:[['Mixed-number form',mixed],['Approximate decimal',decimal],['Numerator',String(n)],['Denominator',String(den)],['Greatest common divisor used',String(divisor)]],details};
}
export function toCsv(d){return 'Step,Value\r\n'+[['Expression',d.expression],['Formula',d.formula],['Unreduced numerator',d.rawNumerator],['Unreduced denominator',d.rawDenominator],['GCD',d.gcd],['Simplified exact result',d.answer],['Mixed-number form',d.mixed],['Approximate decimal (12 significant digits)',d.decimal]].map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

// Independent ratio arithmetic. Decimal ratios use exact BigInt reduction.
function rational(value){
 if(!Number.isFinite(value)||Math.abs(value)>1e12)throw Error('Ratio values must be finite and within ±1 trillion.');
 const [m,e='0']=String(value).toLowerCase().split('e');const places=(m.split('.')[1]||'').length-Number(e);
 if(places>12)throw Error('Use at most 12 decimal places.');
 let n=BigInt(m.replace('.','')),d=1n;if(places>=0)d=10n**BigInt(places);else n*=10n**BigInt(-places);return [n,d];
}
const gcd=(a,b)=>{a=a<0n?-a:a;b=b<0n?-b:b;while(b)[a,b]=[b,a%b];return a;};
const fmt=n=>{if(!Number.isFinite(n)||Math.abs(n)>Number.MAX_SAFE_INTEGER)throw Error('Result exceeds the supported numeric range.');return String(Number(n.toPrecision(12)));};
function reduce(values){const fractions=values.map(rational);let common=1n;for(const [,d] of fractions)common=common/gcd(common,d)*d;let ints=fractions.map(([n,d])=>n*(common/d));let divisor=ints.reduce((a,b)=>gcd(a,b),0n);if(!divisor)throw Error('An all-zero ratio is undefined.');ints=ints.map(n=>n/divisor);if(ints.find(n=>n!==0n)<0n)ints=ints.map(n=>-n);return ints.map(String).join(' : ');}
export function calculate(input){
 const mode=input.mode||'simplify',terms=Number(input.terms||2);if(![2,3].includes(terms))throw Error('Choose two or three terms.');
 const keys=terms===3?['a','b','c']:['a','b'];const left=keys.map(k=>input[k]);if(mode!=='missing')left.forEach(rational);
 const original=mode==='missing'?'':left.map(fmt).join(' : '),rows=[['Original ratio',original]];
 if(mode==='simplify'){
  const value=reduce(left);rows.push(['Method','Convert decimals to exact integer terms, divide all terms by their greatest common divisor, then normalize the first non-zero sign.']);
  if(input.multiplier!==undefined){if(!Number.isFinite(input.multiplier)||input.multiplier<=0)throw Error('Multiplier must be greater than zero.');rows.push(['Equivalent simplified ratio',value.split(' : ').map(x=>fmt(Number(x)*input.multiplier)).join(' : ')]);}
  return {value,rows};
 }
 if(mode==='scale'){
  if(!Number.isFinite(input.factor)||input.factor<=0)throw Error('Scale factor must be greater than zero.');
  if(!['multiply','divide'].includes(input.direction))throw Error('Choose multiply or divide.');
  reduce(left);const factor=input.direction==='divide'?1/input.factor:input.factor;
  return {value:left.map(x=>fmt(x*factor)).join(' : '),rows:[...rows,['Method',`${input.direction==='divide'?'Divide':'Multiply'} every original term by ${fmt(input.factor)}.`]]};
 }
 if(mode==='compare'){
  const other=(terms===3?['d','e','f']:['d','e']).map(k=>input[k]);other.forEach(rational);
  const equivalent=reduce(left)===reduce(other);
  rows.push(['Second ratio',other.map(fmt).join(' : ')],['First reduced ratio',reduce(left)],['Second reduced ratio',reduce(other)],['Method','Compare exact normalized integer ratios; no floating-point tolerance is used.']);
  if(terms===2&&left[1]!==0&&other[1]!==0){const [an,ad]=rational(left[0]),[bn,bd]=rational(left[1]),[cn,cd]=rational(other[0]),[dn,dd]=rational(other[1]);let n=an*bd*cd*dn-cn*dd*ad*bn;if(bn*dn<0n)n=-n;rows.push(['Fraction comparison',`${original} ${n===0n?'=':n<0n?'<':'>'} ${other.map(fmt).join(' : ')}`]);}
  return {value:equivalent?'Equivalent ratios':'Not equivalent',rows};
 }
 if(mode==='missing'){
  // Two-term A:B = C:D; selected unknown is excluded from required inputs.
  const unknown=input.unknown;if(!['a','b','d','e'].includes(unknown))throw Error('Choose the missing value.');
  const all={a:input.a,b:input.b,d:input.d,e:input.e};for(const [k,v] of Object.entries(all))if(k!==unknown)rational(v);
  const ops={a:[all.b,all.d,all.e],b:[all.a,all.e,all.d],d:[all.a,all.e,all.b],e:[all.b,all.d,all.a]};
  const [x,y,z]=ops[unknown];if(z===0)throw Error(x*y===0?'The known values do not determine a unique missing value.':'No solution exists with these known values.');
  all[unknown]=x*(y/z);fmt(all[unknown]);if(all.b===0||all.e===0)throw Error('Denominator terms B and D must be non-zero in a proportion.');
  const display={a:'A',b:'B',d:'C',e:'D'};
  return {value:`${display[unknown]} = ${fmt(all[unknown])}`,rows:[['Completed proportion',`${fmt(all.a)} : ${fmt(all.b)} = ${fmt(all.d)} : ${fmt(all.e)}`],['Method',`${display[unknown]} = ${fmt(x)} × (${fmt(y)} ÷ ${fmt(z)})`],['Precision','Missing values are displayed to up to 12 significant digits.']]};
 }
 throw Error('Choose a supported ratio calculation.');
}

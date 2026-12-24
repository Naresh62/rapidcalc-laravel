export function factorial(n){let x=1n;for(let k=2;k<=n;k++)x*=BigInt(k);return x;}
export function choose(n,r){r=Math.min(r,n-r);let value=1n;for(let k=1;k<=r;k++)value=value*BigInt(n-r+k)/BigInt(k);return value;}
export function permute(n,r){let value=1n;for(let k=0;k<r;k++)value*=BigInt(n-k);return value;}
export function calculate(i){
 const mode=i.mode;if(!['combination','permutation','factorial'].includes(mode))throw Error('Choose a calculation type.');
 const read=key=>{const raw=i[key];if(raw===null||raw===undefined||String(raw).trim()==='')throw Error(`Enter ${key}.`);const n=Number(raw);if(!Number.isInteger(n)||n<0||n>500)throw Error(`${key} must be a whole number from 0 to 500.`);return n;};
 const n=read('n'),r=mode==='factorial'?null:read('r');if(r!==null&&r>n)throw Error('Selected items r cannot exceed total items n.');
 let value,formula,steps,combination=null,permutation=null;
 if(mode==='factorial'){value=String(factorial(n));formula=`${n}!`;steps=[n<2?`${n}! = 1 by convention.`:`Multiply the integers from 1 through ${n}.`,`Exact result: ${value}`];}
 else {combination=String(choose(n,r));permutation=String(permute(n,r));const combinationMode=mode==='combination';value=combinationMode?combination:permutation;formula=combinationMode?'nCr = n! / [r! × (n − r)!]':'nPr = n! / (n − r)!';steps=[`n = ${n}; r = ${r}; n − r = ${n-r}.`,combinationMode?'Order does not matter; divide ordered selections by the r! arrangements of each selected group.':'Order matters; multiply r descending factors starting at n.',r===0?'There is one empty selection, so the result is 1.':`Using ${combinationMode?'the combination':'the permutation'} formula.`,`Exact result: ${value}`];}
 const details={mode,n,r,value,formula,steps,combination,permutation,digits:value.length};
 const rows=[['Formula',formula],['Exact-result digits',String(value.length)],['Model',mode==='factorial'?'Factorial of a nonnegative integer':'Distinct items, without replacement']];if(r!==null)rows.push(['Combination nCr',combination],['Permutation nPr',permutation]);return {value,rows,details};
}
export function toCsv(d){const rows=[['Metric','Value'],['Mode',d.mode],['n',d.n],['r',d.r??'Unused'],['Formula',d.formula],['Exact count',d.value],['Digit count',d.digits],...(d.r!==null?[['nCr',d.combination],['nPr',d.permutation]]:[]),[],['Calculation step'],...d.steps.map(s=>[s])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

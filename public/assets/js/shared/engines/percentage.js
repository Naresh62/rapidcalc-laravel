export function calculate({percentage,base}) {
 if(![percentage,base].every(Number.isFinite))throw Error('Enter finite numbers.');
 const value=(percentage/100)*base;
 if(!Number.isFinite(value)||Math.abs(value)>Number.MAX_SAFE_INTEGER)throw Error('Result is too large to display reliably.');
 const fmt=x=>Number(x.toPrecision(12)).toString();
 return {value:fmt(value),rows:[['Calculation',`${fmt(percentage)}% of ${fmt(base)}`],['Method',`(${fmt(percentage)} ÷ 100) × ${fmt(base)}`],['Precision','Displayed to up to 12 significant digits.']]};
}

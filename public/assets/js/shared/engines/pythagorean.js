export const LENGTH_UNITS={mm:.001,cm:.01,m:1,km:1000,in:.0254,ft:.3048,yd:.9144};
export const MODES={c:{name:'Hypotenuse c',known:['a','b'],formula:'c = √(a² + b²)'},a:{name:'Leg a',known:['b','c'],formula:'a = √(c² − b²)'},b:{name:'Leg b',known:['a','c'],formula:'b = √(c² − a²)'}};
export function formatNumber(n){if(!Number.isFinite(n))throw Error('Result exceeds the supported numeric range.');return String(Number(n.toPrecision(12)));}
export function calculate(input){
 const {mode,unit}=input;
 if(!Object.hasOwn(MODES,mode))throw Error('Choose the side to calculate: a, b or c.');
 if(!Object.hasOwn(LENGTH_UNITS,unit))throw Error('Choose a supported length unit.');
 const v={},def=MODES[mode],f=formatNumber;
 for(const key of def.known){const n=input[key];if(!Number.isFinite(n)||n<=0||n>1e9)throw Error(`Side ${key} must be greater than zero and no larger than 1 billion.`);v[key]=n;}
 let substitution;
 if(mode==='c'){v.c=Math.hypot(v.a,v.b);substitution=`√(${f(v.a)}² + ${f(v.b)}²)`;}
 else{const leg=mode==='a'?'b':'a';if(v.c<=v[leg])throw Error('Hypotenuse c must be longer than the known leg.');v[mode]=Math.sqrt(v.c-v[leg])*Math.sqrt(v.c+v[leg]);substitution=`√(${f(v.c)}² − ${f(v[leg])}²)`;}
 const area=(v.a/2)*v.b,perimeter=v.a+v.b+v.c;
 const angleA=Math.atan2(v.a,v.b)*180/Math.PI,angleB=Math.atan2(v.b,v.a)*180/Math.PI;
 const conversions=Object.fromEntries(Object.entries(LENGTH_UNITS).map(([k,factor])=>[k,v[mode]*LENGTH_UNITS[unit]/factor]));
 if([...Object.values(v),area,perimeter,...Object.values(conversions)].some(n=>!Number.isFinite(n)||n<=0)||angleA<=0||angleA>=90||angleB<=0||angleB>=90)throw Error('These dimensions are too small, large or disproportionate to calculate reliably.');
 const rows=[['Assumption','Right triangle: angle C = 90°.'],['Formula',def.formula],['Calculation',`${substitution} = ${f(v[mode])} ${unit}`],['Leg a',`${f(v.a)} ${unit}`],['Leg b',`${f(v.b)} ${unit}`],['Hypotenuse c',`${f(v.c)} ${unit}`],['Area',`${f(area)} ${unit}²`],['Perimeter',`${f(perimeter)} ${unit}`],['Angle A (opposite a)',`${f(angleA)}°`],['Angle B (opposite b)',`${f(angleB)}°`]];
 const names={mm:'Millimeters',cm:'Centimeters',m:'Meters',km:'Kilometers',in:'Inches',ft:'Feet',yd:'Yards'};
 for(const [key,n] of Object.entries(conversions))rows.push([`Missing side in ${names[key].toLowerCase()}`,`${f(n)} ${key}`]);
 rows.push(['Precision','Approximate floating-point results displayed to up to 12 significant digits. Diagrams are not to scale.']);
 return {value:`${mode} = ${f(v[mode])} ${unit}`,rows,details:{...v,mode,unit,area,perimeter,angleA,angleB,conversions}};
}

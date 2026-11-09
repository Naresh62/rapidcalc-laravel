export const LENGTH_UNITS={mm:.001,cm:.01,m:1,km:1000,in:.0254,ft:.3048,yd:.9144};
const SHAPES={
 rectangle:{name:'Rectangle',fields:[['length','Length','l'],['width','Width','w']],formula:'A = l × w',help:'Length and width meet at a right angle.'},
 square:{name:'Square',fields:[['side','Side length','s']],formula:'A = s²',help:'All four sides are equal.'},
 triangle:{name:'Triangle',fields:[['base','Base','b'],['height','Perpendicular height','h']],formula:'A = (b × h) ÷ 2',help:'Height is perpendicular to the base, not a sloping side.'},
 trapezoid:{name:'Trapezoid',fields:[['parallel_a','Parallel side a','a'],['parallel_b','Parallel side b','b'],['height','Perpendicular height','h']],formula:'A = ((a + b) × h) ÷ 2',help:'a and b must be parallel; h is their perpendicular separation.'},
 parallelogram:{name:'Parallelogram',fields:[['base','Base','b'],['height','Perpendicular height','h']],formula:'A = b × h',help:'Use the perpendicular height, not the slant side.'},
 ellipse:{name:'Ellipse',fields:[['semi_a','Semi-axis a (half width)','a'],['semi_b','Semi-axis b (half height)','b']],formula:'A = πab',help:'a and b are half the full axis lengths.'}
};
export function shapeDefinition(shape,measurement='radius'){
 if(shape==='circle'){
  if(!['radius','diameter'].includes(measurement))throw Error('Choose radius or diameter.');
  return {name:'Circle',fields:measurement==='diameter'?[['diameter','Diameter','d']]:[['radius','Radius','r']],formula:measurement==='diameter'?'A = π(d ÷ 2)²':'A = πr²',help:measurement==='diameter'?'Diameter spans the full circle through its center.':'Radius goes from center to edge and is half the diameter.'};
 }
 if(!Object.hasOwn(SHAPES,shape))throw Error('Choose a supported shape.');
 return SHAPES[shape];
}
export function formatNumber(value){if(!Number.isFinite(value))throw Error('Result exceeds the supported numeric range.');return String(Number(value.toPrecision(12)));}
function dimension(value,name){if(!Number.isFinite(value)||value<=0||value>1e9)throw Error(`${name} must be greater than zero and no larger than 1 billion.`);return value;}
export function calculate(input){
 const {shape,unit,measurement='radius'}=input;
 if(!Object.hasOwn(LENGTH_UNITS,unit))throw Error('Choose a supported length unit.');
 const definition=shapeDefinition(shape,measurement),values={};
 for(const [key,name] of definition.fields)values[key]=dimension(input[key],name);
 let area,perimeter=null,substitution;
 const f=formatNumber;
 if(shape==='rectangle'){area=values.length*values.width;perimeter=2*(values.length+values.width);substitution=`${f(values.length)} × ${f(values.width)}`;}
 else if(shape==='square'){area=values.side**2;perimeter=4*values.side;substitution=`${f(values.side)}²`;}
 else if(shape==='triangle'){area=values.base*values.height/2;substitution=`(${f(values.base)} × ${f(values.height)}) ÷ 2`;}
 else if(shape==='parallelogram'){area=values.base*values.height;substitution=`${f(values.base)} × ${f(values.height)}`;}
 else if(shape==='trapezoid'){area=(values.parallel_a+values.parallel_b)*values.height/2;substitution=`((${f(values.parallel_a)} + ${f(values.parallel_b)}) × ${f(values.height)}) ÷ 2`;}
 else if(shape==='ellipse'){area=Math.PI*values.semi_a*values.semi_b;substitution=`π × ${f(values.semi_a)} × ${f(values.semi_b)}`;}
 else{const r=measurement==='diameter'?values.diameter/2:values.radius;area=Math.PI*r*r;perimeter=2*Math.PI*r;substitution=measurement==='diameter'?`π × (${f(values.diameter)} ÷ 2)²`:`π × ${f(r)}²`;}
 const squareMeters=area*LENGTH_UNITS[unit]**2;
 if(!Number.isFinite(area)||!Number.isFinite(squareMeters)||area<=0||squareMeters<=0)throw Error('Dimensions are too small or large to calculate reliably.');
 const conversions={m2:squareMeters,cm2:squareMeters/1e-4,ft2:squareMeters/(.3048**2),hectares:squareMeters/10000,acres:squareMeters/4046.8564224};
 if(Object.values(conversions).some(n=>!Number.isFinite(n)||n===0))throw Error('Area conversions are outside the supported numeric range.');
 const rows=[['Shape',definition.name],['Formula',definition.formula],['Calculation',`${substitution} = ${f(area)} ${unit}²`]];
 if(perimeter!==null)rows.push([shape==='circle'?'Circumference':'Perimeter',`${f(perimeter)} ${unit}`]);
 rows.push(['Square meters',`${f(conversions.m2)} m²`],['Square centimeters',`${f(conversions.cm2)} cm²`],['Square feet',`${f(conversions.ft2)} ft²`],['Hectares',`${f(conversions.hectares)} ha`],['International acres',`${f(conversions.acres)} acres`],['Units','Use the same selected length unit for every dimension. Area conversion uses the square of the length factor.'],['Precision','Floating-point geometry with Math.PI where needed; displayed to up to 12 significant digits.']);
 return {value:`${f(area)} ${unit}²`,rows,details:{shape,area,unit,perimeter,conversions}};
}

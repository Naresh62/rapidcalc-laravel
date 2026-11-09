export const LENGTH_UNITS={mm:.001,cm:.01,m:1,km:1000,in:.0254,ft:.3048,yd:.9144};
const SHAPES={
 rectangle:{name:'Rectangle',fields:[['length','Length','l'],['width','Width','w']],formula:'P = 2(l + w)',help:'Opposite sides are equal; adjacent sides meet at right angles.'},
 square:{name:'Square',fields:[['side','Side length','s']],formula:'P = 4s',help:'All four sides are equal and all four angles are right angles.'},
 triangle:{name:'Triangle',fields:[['side_a','Side a','a'],['side_b','Side b','b'],['side_c','Side c','c']],formula:'P = a + b + c',help:'Enter all three edge lengths. Height is not a side. The two shorter sides must add to more than the longest side.'},
 parallelogram:{name:'Parallelogram',fields:[['side_a','Adjacent side a','a'],['side_b','Adjacent side b','b']],formula:'P = 2(a + b)',help:'Enter two adjacent edge lengths, including the slant side. Do not substitute perpendicular height.'},
 rhombus:{name:'Rhombus',fields:[['side','Side length','s']],formula:'P = 4s',help:'All four edges are equal. A diagonal or perpendicular height is not a side.'},
 regular_polygon:{name:'Regular polygon',fields:[['side','Side length','s']],formula:'P = n × s',help:'Every side and every interior angle are equal. n is a whole number of sides from 3 to 100.'}
};
export function shapeDefinition(shape,measurement='radius'){
 if(shape==='circle'){
  if(!['radius','diameter'].includes(measurement))throw Error('Choose radius or diameter.');
  return {name:'Circle',fields:measurement==='diameter'?[['diameter','Diameter','d']]:[['radius','Radius','r']],formula:measurement==='diameter'?'C = πd':'C = 2πr',help:measurement==='diameter'?'Diameter spans the full circle through its center.':'Radius goes from center to edge and is half the diameter.'};
 }
 if(!Object.hasOwn(SHAPES,shape))throw Error('Choose a supported shape.');return SHAPES[shape];
}
export function formatNumber(value){if(!Number.isFinite(value))throw Error('Result exceeds the supported numeric range.');return String(Number(value.toPrecision(12)));}
export function calculate(input){
 const {shape,unit,measurement='radius'}=input;
 if(!Object.hasOwn(LENGTH_UNITS,unit))throw Error('Choose a supported length unit.');
 const definition=shapeDefinition(shape,measurement),v={};
 for(const [key,name] of definition.fields){const n=input[key];if(!Number.isFinite(n)||n<=0||n>1e9)throw Error(`${name} must be greater than zero and no larger than 1 billion.`);v[key]=n;}
 const f=formatNumber;let perimeter,substitution,sides=null;
 if(shape==='rectangle'){perimeter=2*(v.length+v.width);substitution=`2 × (${f(v.length)} + ${f(v.width)})`;}
 else if(shape==='square'||shape==='rhombus'){perimeter=4*v.side;substitution=`4 × ${f(v.side)}`;}
 else if(shape==='triangle'){
  const [a,b,c]=[v.side_a,v.side_b,v.side_c].sort((x,y)=>x-y);
  if(a<=c-b)throw Error('These sides cannot form a triangle: the two shorter sides must add to more than the longest side.');
  perimeter=v.side_a+v.side_b+v.side_c;substitution=`${f(v.side_a)} + ${f(v.side_b)} + ${f(v.side_c)}`;
 }else if(shape==='parallelogram'){perimeter=2*(v.side_a+v.side_b);substitution=`2 × (${f(v.side_a)} + ${f(v.side_b)})`;}
 else if(shape==='regular_polygon'){
  sides=input.sides;if(!Number.isInteger(sides)||sides<3||sides>100)throw Error('Number of sides must be a whole number from 3 to 100.');
  perimeter=sides*v.side;substitution=`${sides} × ${f(v.side)}`;
 }else{perimeter=measurement==='diameter'?Math.PI*v.diameter:2*Math.PI*v.radius;substitution=measurement==='diameter'?`π × ${f(v.diameter)}`:`2 × π × ${f(v.radius)}`;}
 const meters=perimeter*LENGTH_UNITS[unit];
 const conversions=Object.fromEntries(Object.entries(LENGTH_UNITS).map(([key,factor])=>[key,meters/factor]));
 if(!Number.isFinite(perimeter)||perimeter<=0||Object.values(conversions).some(n=>!Number.isFinite(n)||n<=0))throw Error('Lengths are too small or large to convert reliably.');
 const rows=[['Shape',definition.name],['Formula',definition.formula],['Calculation',`${substitution} = ${f(perimeter)} ${unit}`]];
 if(sides!==null)rows.push(['Number of sides',String(sides)]);
 const names={mm:'Millimeters',cm:'Centimeters',m:'Meters',km:'Kilometers',in:'Inches',ft:'Feet',yd:'Yards'};
 for(const [key,value] of Object.entries(conversions))rows.push([names[key],`${f(value)} ${key}`]);
 rows.push(['Measurement',definition.help],['Precision','Floating-point calculation displayed to up to 12 significant digits. Conversions are linear, not squared.']);
 return {value:`${f(perimeter)} ${unit}`,rows,details:{shape,unit,perimeter,conversions,sides}};
}

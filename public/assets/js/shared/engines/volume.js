import {fmt,finite} from './batch-utils.js';
export function calculate({shape,length,width,height,radius,side,unit}){
 if(!['mm','cm','m','in','ft','yd'].includes(unit))throw Error('Choose a supported length unit.');
 const positive=(n,name)=>{finite(n,name,0,1e9);if(n===0)throw Error(`${name} must be greater than zero.`);return n;};
 let v,formula;
 if(shape==='box'){v=positive(length,'Length')*positive(width,'Width')*positive(height,'Height');formula='V = length × width × height';}
 else if(shape==='cube'){const a=positive(side,'Side');v=a**3;formula='V = side³';}
 else if(shape==='cylinder'){const r=positive(radius,'Radius'),h=positive(height,'Height');v=Math.PI*r*r*h;formula='V = π × radius² × height';}
 else if(shape==='cone'){const r=positive(radius,'Radius'),h=positive(height,'Height');v=Math.PI*r*r*h/3;formula='V = (π × radius² × height) ÷ 3';}
 else if(shape==='sphere'){const r=positive(radius,'Radius');v=4/3*Math.PI*r**3;formula='V = (4 ÷ 3) × π × radius³';}
 else throw Error('Choose a supported shape.');
 return {value:`${fmt(v)} ${unit}³`,rows:[['Formula',formula],['Length unit',unit],['Cubic meters',fmt(v*({mm:1e-3,cm:1e-2,m:1,in:.0254,ft:.3048,yd:.9144}[unit]**3))],['Liters',fmt(v*({mm:1e-3,cm:1e-2,m:1,in:.0254,ft:.3048,yd:.9144}[unit]**3)*1000)],['Units','Every input length must use the selected unit. Volume uses the cube of that unit.'],['Precision','Uses JavaScript Math.PI; displayed to up to 12 significant digits.'],['Scope','Ideal solid geometry; no wall thickness, packing gaps or material allowance.']]};
}

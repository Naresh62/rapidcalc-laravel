import {fmt,finite} from './batch-utils.js';
export function calculate({x1,y1,x2,y2}){
 for(const [key,n] of Object.entries({x1,y1,x2,y2}))finite(n,key);
 const dx=x2-x1,dy=y2-y1;
 if(dx===0&&dy===0)throw Error('Two identical points do not determine a unique line.');
 if(dx===0)return {value:'Undefined slope',rows:[['Line equation',`x = ${fmt(x1)}`],['Line type','Vertical line'],['Inclination','90° from the positive x-axis'],['Explanation','Δx = 0, so division by zero does not produce a finite slope.']]};
 const m=dy/dx,b=y1-m*x1;
 const line=m===0?`y = ${fmt(b)}`:`y = ${fmt(m)}x${b===0?'':b<0?' − '+fmt(-b):' + '+fmt(b)}`;
 let angle=Math.atan(m)*180/Math.PI;if(angle<0)angle+=180;
 return {value:fmt(m),rows:[['Line equation',line],['Slope calculation',`(${fmt(y2)} − ${fmt(y1)}) ÷ (${fmt(x2)} − ${fmt(x1)})`],['Change in x',fmt(dx)],['Change in y',fmt(dy)],['Inclination',`${fmt(angle)}° from the positive x-axis (0° ≤ θ < 180°)`],['Distance between points',fmt(Math.hypot(dx,dy))],['Midpoint',`(${fmt(x1/2+x2/2)}, ${fmt(y1/2+y2/2)})`],['Precision','Displayed to up to 12 significant digits.']]};
}

import assert from 'node:assert/strict';
import {calculate,LENGTH_UNITS} from './engines/area.js';
import {visualModel} from '../../../public/assets/js/visuals/area-visual.js';
let count=0;const check=fn=>{fn();count++;};
const close=(a,b)=>assert.ok(Math.abs(a-b)<=Math.max(1e-12,Math.abs(b)*1e-12),`${a} != ${b}`);
const examples=[
 [{shape:'rectangle',length:5,width:3},15,16],
 [{shape:'square',side:4},16,16],
 [{shape:'triangle',base:6,height:3},9,null],
 [{shape:'circle',radius:2},4*Math.PI,4*Math.PI],
 [{shape:'circle',measurement:'diameter',diameter:4},4*Math.PI,4*Math.PI],
 [{shape:'trapezoid',parallel_a:4,parallel_b:6,height:3},15,null],
 [{shape:'parallelogram',base:6,height:3},18,null],
 [{shape:'ellipse',semi_a:4,semi_b:2},8*Math.PI,null]
];
for(const [input,area,p] of examples)check(()=>{const r=calculate({...input,unit:'m'});close(r.details.area,area);if(p===null)assert.equal(r.details.perimeter,null);else close(r.details.perimeter,p);});
check(()=>close(calculate({shape:'square',side:1,unit:'ft'}).details.conversions.m2,.09290304));
check(()=>close(calculate({shape:'square',side:1,unit:'in'}).details.conversions.m2,.00064516));
check(()=>close(calculate({shape:'rectangle',length:100,width:100,unit:'m'}).details.conversions.hectares,1));
check(()=>close(calculate({shape:'rectangle',length:1,width:4046.8564224,unit:'m'}).details.conversions.acres,1));
check(()=>close(calculate({shape:'square',side:1,unit:'km'}).details.conversions.m2,1e6));
check(()=>assert.equal(calculate({shape:'rectangle',length:5,width:3,unit:'m'}).value,'15 m²'));
for(const [input] of examples)for(const unit of Object.keys(LENGTH_UNITS))for(const factor of [.5,2,10])check(()=>{
 const original={...input,unit},scaled={...original};for(const key of Object.keys(scaled))if(typeof scaled[key]==='number')scaled[key]*=factor;
 const a=calculate(original).details,b=calculate(scaled).details;close(b.area,a.area*factor*factor);close(a.conversions.m2,a.area*LENGTH_UNITS[unit]**2);
 if(a.perimeter!==null)close(b.perimeter,a.perimeter*factor);
});
for(const bad of [0,-1,NaN,Infinity,1e10,undefined,'3'])check(()=>assert.throws(()=>calculate({shape:'square',side:bad,unit:'m'})));
check(()=>assert.throws(()=>calculate({shape:'square',side:1e-200,unit:'m'})));
check(()=>assert.throws(()=>calculate({shape:'circle',measurement:'diameter',diameter:0,unit:'m'})));
check(()=>assert.throws(()=>calculate({shape:'circle',measurement:'bad',radius:2,unit:'m'})));
for(const shape of ['bad','__proto__','constructor'])check(()=>assert.throws(()=>calculate({shape,unit:'m'})));
check(()=>assert.throws(()=>calculate({shape:'square',side:2,unit:'bad'})));
check(()=>close(calculate({shape:'ellipse',semi_a:2,semi_b:4,unit:'m'}).details.area,8*Math.PI));
check(()=>close(calculate({shape:'trapezoid',parallel_a:6,parallel_b:4,height:3,unit:'m'}).details.area,15));
check(()=>{const m=visualModel({shape:'circle',measurement:'diameter',diameter:'4',unit:'m'},'diameter');assert.deepEqual(m.dimensions.map(d=>d.key),['diameter']);assert.equal(m.dimensions[0].display,'4 m');assert.equal(m.active,'Diameter');});
check(()=>{const m=visualModel({shape:'triangle',base:'6',height:'3',unit:'cm'},'height');assert.equal(m.active,'Perpendicular height');assert.match(m.help,/not a sloping/);});
check(()=>{const m=visualModel({shape:'ellipse',semi_a:'4',semi_b:'2',unit:'m'});assert.match(m.help,/half/);assert.deepEqual(m.dimensions.map(d=>d.symbol),['a','b']);});
for(const bad of ['', ' ', '-1','0','<script>','Infinity'])check(()=>assert.equal(visualModel({shape:'square',side:bad,unit:'m'}).valid,false));
check(()=>assert.equal(visualModel({shape:'__proto__',unit:'m'}),null));
console.log(`Area calculator: ${count} geometry, conversion and visual-model cases passed.`);

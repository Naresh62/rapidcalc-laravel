import assert from 'node:assert/strict';
import {visualModel} from '../../../public/assets/js/visuals/volume-visual.js';
let count=0;const check=fn=>{fn();count++;};
const values={length:2,width:3,height:4,radius:2,side:3};
for(const [shape,fields,formula] of [
 ['box',['length','width','height'],'V = l × w × h'],['cube',['side'],'V = s³'],['cylinder',['radius','height'],'V = πr²h'],['cone',['radius','height'],'V = (πr²h) ÷ 3'],['sphere',['radius'],'V = (4πr³) ÷ 3']
])check(()=>{const m=visualModel(shape,values,'cm','height');assert.deepEqual(m.dimensions.map(d=>d.key),fields);assert.equal(m.formula,formula);assert.equal(m.valid,true);assert.equal(m.active,fields.includes('height')?(shape==='cone'?'Perpendicular height':'Height'):null);});
check(()=>assert.match(visualModel('cone',values,'m').help,/not the sloping side/));
check(()=>assert.match(visualModel('sphere',values,'m').help,/half the diameter/));
check(()=>assert.equal(visualModel('cylinder',values,'cm').dimensions[0].display,'2 cm'));
check(()=>assert.equal(visualModel('sphere',{radius:'1e9'},'mm').dimensions[0].display,'1e9 mm'));
check(()=>assert.equal(visualModel('sphere',{radius:'0.000001'},'m').dimensions[0].display,'1e-6 m'));
check(()=>assert.equal(visualModel('cube',{side:' 3.5 '},'ft','side').dimensions[0].display,'3.5 ft'));
for(const bad of ['', ' ', null, undefined, -1,0,Infinity,NaN,'<script>alert(1)</script>',1e10])check(()=>{const m=visualModel('sphere',{radius:bad},'cm');assert.equal(m.valid,false);assert.equal(m.dimensions[0].display,'Enter value');});
for(const unit of ['mm','cm','m','in','ft','yd'])for(const shape of ['box','cube','cylinder','cone','sphere'])check(()=>assert.equal(visualModel(shape,values,unit).valid,true));
for(const shape of ['pyramid','__proto__','constructor','',null])check(()=>assert.equal(visualModel(shape,values,'cm'),null));
check(()=>assert.equal(visualModel('box',values,'<bad>').valid,false));
// User input must not change the visualization's field definitions or original values.
check(()=>{const v={...values};const before=JSON.stringify(v);visualModel('box',v,'cm','radius');assert.equal(JSON.stringify(v),before);assert.equal(visualModel('box',v,'cm','radius').active,null);});
console.log(`Volume visualization: ${count} model/validation cases passed.`);

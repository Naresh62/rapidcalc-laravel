import assert from 'node:assert/strict';
import fs from 'node:fs';
import {calculate,shapeDefinition,LENGTH_UNITS} from './engines/perimeter.js';
import {visualModel,buildSvg} from '../../../public/assets/js/visuals/perimeter-visual.js';
let checks=0;const near=(actual,expected)=>{checks++;assert.ok(Math.abs(actual-expected)<=Math.max(Math.abs(expected)*1e-12,1e-300),`${actual} != ${expected}`);};
const fail=(x,pattern)=>{checks++;assert.throws(()=>calculate(x),pattern);};
const samples=[
 [{shape:'rectangle',length:5,width:3},16],
 [{shape:'square',side:4},16],
 [{shape:'triangle',side_a:3,side_b:4,side_c:5},12],
 [{shape:'parallelogram',side_a:6,side_b:4},20],
 [{shape:'rhombus',side:3},12],
 [{shape:'circle',radius:2},4*Math.PI],
 [{shape:'circle',measurement:'diameter',diameter:4},4*Math.PI],
 [{shape:'regular_polygon',side:2.5,sides:6},15]
];
for(const [input,expected] of samples){
 for(const unit of Object.keys(LENGTH_UNITS)){
  const result=calculate({...input,unit});near(result.details.perimeter,expected);
  for(const target of Object.keys(LENGTH_UNITS))near(result.details.conversions[target],expected*LENGTH_UNITS[unit]/LENGTH_UNITS[target]);
  for(const factor of [.001,3,1000]){
   const scaled={...input};for(const [key] of shapeDefinition(input.shape,input.measurement).fields)scaled[key]*=factor;
   near(calculate({...scaled,unit}).details.perimeter,expected*factor);
  }
 }
 for(const [key] of shapeDefinition(input.shape,input.measurement).fields){for(const value of [0,-1,NaN,Infinity,1e9+1,null,undefined,'3'])fail({...input,unit:'m',[key]:value},/must be/);}
 const model=visualModel({...input,unit:'m'});checks++;assert.equal(model.valid,true);checks++;assert.equal(model.formula,shapeDefinition(input.shape,input.measurement).formula);
}
for(const sides of [2,101,3.5,NaN,Infinity,'6',null])fail({shape:'regular_polygon',unit:'m',side:2,sides},/whole number/);
for(const n of [3,4,5,6,8,12,100])near(calculate({shape:'regular_polygon',unit:'m',side:2,sides:n}).details.perimeter,2*n);
for(const edges of [[1,2,3],[1,2,4],[5,2,3],[2,5,3],[1e9,1,1]])fail({shape:'triangle',unit:'m',side_a:edges[0],side_b:edges[1],side_c:edges[2]},/cannot form/);
near(calculate({shape:'triangle',unit:'m',side_a:2,side_b:3,side_c:4.999999}).details.perimeter,9.999999);
for(const shape of ['__proto__','constructor','ellipse','<script>'])fail({shape,unit:'m'},/supported shape/);
for(const unit of ['__proto__','acres','m2',null])fail({shape:'square',side:2,unit},/supported length unit/);
fail({shape:'circle',unit:'m',radius:2,measurement:'x'},/radius or diameter/);
fail({shape:'square',unit:'mm',side:Number.MIN_VALUE},/too small/);
checks++;assert.equal(visualModel({shape:'triangle',unit:'m',side_a:1,side_b:2,side_c:4}).valid,false);
checks++;assert.equal(visualModel({shape:'regular_polygon',unit:'m',side:2,sides:3.5}).sides,null);
checks++;assert.equal(visualModel({shape:'circle',unit:'ft',measurement:'diameter',diameter:10},'diameter').active,'Diameter');
checks++;assert.equal(visualModel({shape:'<img>',unit:'m'}),null);
checks++;assert.equal(visualModel({shape:'square',unit:'m',side:'<img>'}).dimensions[0].display,'Enter value');
// Build every SVG against a minimal DOM implementation: validate SVG structure,
// accessible descriptions, dimension mapping and regular polygon vertex counts.
class Element{constructor(tag){this.tag=tag;this.children=[];this.attributes={};}setAttribute(k,v){this.attributes[k]=v;}append(...nodes){this.children.push(...nodes);}set textContent(v){this.text=v;}}
globalThis.document={createElementNS:(_ns,tag)=>new Element(tag)};
const flatten=e=>[e,...e.children.flatMap(flatten)];
for(const [input] of samples){
 const model=visualModel({...input,unit:'m'}),nodes=flatten(buildSvg(model));
 checks++;assert.ok(nodes.some(n=>n.tag==='title'));
 checks++;assert.ok(nodes.some(n=>n.tag==='desc'&&n.text.includes('Not to scale')));
 for(const d of model.dimensions){checks++;assert.ok(nodes.some(n=>n.attributes['data-dimension']===d.key));}
}
for(const sides of [3,5,6,100]){
 const nodes=flatten(buildSvg(visualModel({shape:'regular_polygon',unit:'m',side:2,sides})));
 checks++;assert.equal(nodes.find(n=>n.tag==='polygon').attributes.points.split(' ').length,sides);
}
delete globalThis.document;
checks++;assert.equal(fs.readFileSync(new URL('./engines/perimeter.js',import.meta.url),'utf8'),fs.readFileSync(new URL('../../../public/assets/js/shared/engines/perimeter.js',import.meta.url),'utf8'));
console.log(`Perimeter calculator: ${checks} assertions passed.`);

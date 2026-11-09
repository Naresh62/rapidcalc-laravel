import assert from 'node:assert/strict';
import fs from 'node:fs';
import {calculate,LENGTH_UNITS} from './engines/pythagorean.js';
import {visualModel,buildSvg} from '../../../public/assets/js/visuals/pythagorean-visual.js';
let checks=0;
const near=(a,b)=>{checks++;assert.ok(Math.abs(a-b)<=Math.max(1e-290,Math.abs(b)*2e-12),`${a} != ${b}`);};
const fail=(input,pattern)=>{checks++;assert.throws(()=>calculate(input),pattern);};
const triples=[[3,4,5],[5,12,13],[8,15,17],[7,24,25],[20,21,29],[9,40,41]];
for(const [a,b,c] of triples){for(const mode of ['a','b','c']){for(const unit of Object.keys(LENGTH_UNITS)){
 const r=calculate({mode,unit,a,b,c}),d=r.details;
 near(d.a,a);near(d.b,b);near(d.c,c);near(d.area,a*b/2);near(d.perimeter,a+b+c);near(d.angleA+d.angleB,90);near(d.angleA,Math.atan2(a,b)*180/Math.PI);
 for(const target of Object.keys(LENGTH_UNITS))near(d.conversions[target],d[mode]*LENGTH_UNITS[unit]/LENGTH_UNITS[target]);
 for(const scale of [.0001,2,1000]){const x=calculate({mode,unit,a:a*scale,b:b*scale,c:c*scale}).details;near(x[mode],d[mode]*scale);near(x.area,d.area*scale**2);near(x.angleA,d.angleA);}
}}}
for(const mode of ['a','b','c']){
 const model=visualModel({mode,unit:'m',a:'3',b:'4',c:'5'},mode==='a'?'b':'a');checks++;assert.equal(model.valid,true);checks++;assert.equal(model.dimensions.filter(d=>d.calculated).length,1);checks++;assert.equal(model.dimensions.find(d=>d.calculated).key,mode);
 for(const key of mode==='c'?['a','b']:mode==='a'?['b','c']:['a','c'])for(const value of [0,-1,NaN,Infinity,1e9+1,undefined,null,'3'])fail({mode,unit:'m',a:3,b:4,c:5,[key]:value},/must be/);
}
near(calculate({mode:'c',unit:'m',a:1,b:1}).details.c,Math.sqrt(2));
near(calculate({mode:'c',unit:'m',a:1,b:1}).details.angleA,45);
near(calculate({mode:'c',unit:'m',a:1,b:1}).details.angleB,45);
// Ignore any retained hidden value for the selected unknown side.
near(calculate({mode:'c',unit:'m',a:3,b:4,c:-100}).details.c,5);
near(calculate({mode:'a',unit:'m',a:NaN,b:4,c:5}).details.a,3);
near(calculate({mode:'b',unit:'m',a:3,b:Infinity,c:5}).details.b,4);
for(const c of [3,2]){fail({mode:'b',unit:'m',a:3,c},/Hypotenuse/);fail({mode:'a',unit:'m',b:3,c},/Hypotenuse/);}
for(const mode of ['__proto__','constructor','x',null])fail({mode,unit:'m',a:3,b:4,c:5},/Choose the side/);
for(const unit of ['__proto__','m2',null])fail({mode:'c',unit,a:3,b:4},/supported length unit/);
fail({mode:'c',unit:'m',a:Number.MIN_VALUE,b:Number.MIN_VALUE},/calculate reliably/);
fail({mode:'c',unit:'m',a:1e-100,b:1},/calculate reliably/);
near(calculate({mode:'c',unit:'m',a:1e9,b:1e9}).details.c,Math.hypot(1e9,1e9));
const close=calculate({mode:'b',unit:'m',a:1e9-1e-6,c:1e9}).details;
near(close.b,Math.sqrt(1e9-(1e9-1e-6))*Math.sqrt(1e9+(1e9-1e-6)));
checks++;assert.equal(visualModel({mode:'a',unit:'m',b:5,c:3}).valid,false);
checks++;assert.equal(visualModel({mode:'a',unit:'m',b:5,c:3}).dimensions[0].display,'Awaiting inputs');
checks++;assert.equal(visualModel({mode:'c',unit:'m',a:'<img>',b:4}).dimensions[0].display,'Enter value');
checks++;assert.equal(visualModel({mode:'<script>'}),null);
class Element{constructor(tag){this.tag=tag;this.children=[];this.attrs={};}setAttribute(k,v){this.attrs[k]=v;}append(...nodes){this.children.push(...nodes);}set textContent(v){this.text=v;}}
globalThis.document={createElementNS:(_ns,tag)=>new Element(tag)};
const flatten=e=>[e,...e.children.flatMap(flatten)];
for(const mode of ['a','b','c']){const nodes=flatten(buildSvg(visualModel({mode,unit:'m',a:3,b:4,c:5})));
 checks++;assert.ok(nodes.some(n=>n.tag==='desc'&&n.text.includes('Not to scale')));
 checks++;assert.ok(nodes.some(n=>n.tag==='text'&&n.text==='90°'));
 for(const k of ['a','b','c']){checks++;assert.ok(nodes.some(n=>n.attrs['data-dimension']===k));}
 checks++;assert.equal(nodes.filter(n=>n.attrs.class?.includes('is-calculated')).length,1);
}
delete globalThis.document;
checks++;assert.equal(fs.readFileSync(new URL('./engines/pythagorean.js',import.meta.url),'utf8'),fs.readFileSync(new URL('../../../public/assets/js/shared/engines/pythagorean.js',import.meta.url),'utf8'));
console.log(`Pythagorean calculator: ${checks} assertions passed.`);

import {simplifyRatio} from './ratio-core.js';
export function calculate({a,b,multiplier}) {
 const r=simplifyRatio(a,b,multiplier);
 return {value:`${r.left} : ${r.right}`,rows:[['Original ratio',r.original],['Equivalent ratio',r.equivalent],['Method',r.method]]};
}

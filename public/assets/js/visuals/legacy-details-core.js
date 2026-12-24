import {catalog} from './legacy-details-catalog.js?v=102';
const shapeFormulas={
 volume:{box:'V = length × width × height',rectangle:'V = length × width × height',cube:'V = side³',cylinder:'V = π × radius² × height',cone:'V = π × radius² × height ÷ 3',sphere:'V = 4 × π × radius³ ÷ 3'},
 area:{rectangle:'A = length × width',square:'A = side²',triangle:'A = base × perpendicular height ÷ 2',circle:'A = π × radius²',trapezoid:'A = (parallel side A + parallel side B) × height ÷ 2',parallelogram:'A = base × perpendicular height',ellipse:'A = π × semi-axis A × semi-axis B'},
 perimeter:{rectangle:'P = 2(length + width)',square:'P = 4 × side',triangle:'P = side A + side B + side C',circle:'C = 2πr = πd',parallelogram:'P = 2(side A + side B)',rhombus:'P = 4 × side',regular_polygon:'P = number of sides × side length'}
};
const pct={of:'Part = whole × percentage ÷ 100',percent:'Percentage = part ÷ whole × 100',whole:'Whole = part ÷ percentage × 100',add:'Final = original × (1 + percentage/100)',subtract:'Final = original × (1 − percentage/100)',change:'Change (%) = (new − original) ÷ original × 100'};
export const supportedEngines=Object.keys(catalog);
export function hasEngine(engine){return Object.hasOwn(catalog,engine);}
function substitution(engine,f,result){
 const make=(keys,fn)=>keys.every(k=>f[k]!==undefined&&f[k]!=='')?fn():null;
 if(engine==='percentage'){
  const modes={of:[['base','percentage'],()=>`${f.base} × (${f.percentage} ÷ 100)`],percent:[['part','base'],()=>`(${f.part} ÷ ${f.base}) × 100`],whole:[['part','percentage'],()=>`${f.part} ÷ (${f.percentage} ÷ 100)`],add:[['base','percentage'],()=>`${f.base} × (1 + ${f.percentage}/100)`],subtract:[['base','percentage'],()=>`${f.base} × (1 − ${f.percentage}/100)`],change:[['new_value','base'],()=>`(${f.new_value} − ${f.base}) ÷ ${f.base} × 100`]};
  const entry=modes[f.mode||'of'];return entry?make(entry[0],()=>`${entry[1]()} = ${result}`):null;
 }
 if(engine==='volume'){
  const m={box:[['length','width','height'],()=>`${f.length} × ${f.width} × ${f.height}`],cube:[['side'],()=>`${f.side}³`],cylinder:[['radius','height'],()=>`π × ${f.radius}² × ${f.height}`],cone:[['radius','height'],()=>`π × ${f.radius}² × ${f.height} ÷ 3`],sphere:[['radius'],()=>`4 × π × ${f.radius}³ ÷ 3`]};const e=m[f.shape];return e?make(e[0],()=>`${e[1]()} = ${result}`):null;
 }
 if(engine==='area'){
  const m={rectangle:[['length','width'],()=>`${f.length} × ${f.width}`],square:[['side'],()=>`${f.side}²`],triangle:[['base','height'],()=>`${f.base} × ${f.height} ÷ 2`],parallelogram:[['base','height'],()=>`${f.base} × ${f.height}`],trapezoid:[['parallel_a','parallel_b','height'],()=>`(${f.parallel_a} + ${f.parallel_b}) × ${f.height} ÷ 2`],ellipse:[['semi_a','semi_b'],()=>`π × ${f.semi_a} × ${f.semi_b}`]};const e=m[f.shape];if(e)return make(e[0],()=>`${e[1]()} = ${result}`);
  if(f.shape==='circle')return f.diameter!==undefined?`π × (${f.diameter} ÷ 2)² = ${result}`:f.radius!==undefined?`π × ${f.radius}² = ${result}`:null;
 }
 if(engine==='pythagorean'){const m={c:[['a','b'],()=>`√(${f.a}² + ${f.b}²)`],a:[['c','b'],()=>`√(${f.c}² − ${f.b}²)`],b:[['c','a'],()=>`√(${f.c}² − ${f.a}²)`]};const e=m[f.mode];return e?make(e[0],()=>`${e[1]()} → ${result}`):null;}
 return null;
}
export function buildExplanation(s){
 if(!hasEngine(s.engine))throw Error('Unsupported details engine.');
 const entry=catalog[s.engine],fields=Object.fromEntries(s.inputs.map(i=>[i.name,i.value]));
 let method=shapeFormulas[s.engine]?.[fields.shape]||entry.method;
 if(s.engine==='percentage')method=pct[fields.mode||'of']||entry.method;
 if(s.engine==='speed-distance-time')method={speed:'Speed = distance ÷ time',distance:'Distance = speed × time',time:'Time = distance ÷ speed'}[fields.solve]||entry.method;
 if(s.engine==='pythagorean')method={c:'c = √(a² + b²)',a:'a = √(c² − b²)',b:'b = √(c² − a²)'}[fields.mode]||entry.method;
 if(s.engine==='apy')method=fields.frequency==='continuous'?'Continuous compounding: APY = [exp(nominal/100) − 1] × 100; nominal = ln(1 + APY/100) × 100.':entry.method;
 if(s.engine==='compound'&&fields.compound_frequency==='continuous')method='Without deposits, continuous compounding uses FV = P × exp(r × years), with decimal annual r. The engine then applies the selected contribution schedule and timing.';
 const steps=[entry.intro];
 if(s.inputs.length){const values=s.inputs.slice(0,7).map(i=>`${i.label}: ${i.display??i.value}`).join('; ');steps.push('Selected inputs — '+values+(s.inputs.length>7?`; plus ${s.inputs.length-7} further active field(s).`:'.'));}
 steps.push(method);
 const applied=substitution(s.engine,fields,s.value);if(applied)steps.push(applied);
 // Reuse the installed engine's displayed substitution/derived values instead of recomputing a second answer.
 const rows=s.rows.filter(([k,v])=>k&&v&&!/^(precision|scope|units|length unit)$/i.test(k));
 const worked=rows.filter(([k])=>/calculation|formula|method|conversion|change in|time in|monthly rate|loan amount|total deposited|total invested|principal|annual paid|annual.*hours|calendar method|compounding/i.test(k));
 const remaining=rows.filter(row=>!worked.includes(row));
 for(const [k,v]of [...worked,...remaining].slice(0,6))steps.push(`${k}: ${v}`);
 steps.push('Calculated result: '+s.value+'.');
 return {title:entry.title,value:s.value,intro:entry.intro,method,applied,steps,note:'Values above follow the current result panel. Intermediate display rounding, calendar/rate conventions and assumptions remain those of this calculator. This summary does not replace its detailed schedule or full result table.'};
}
export function summaryCsv(snapshot,explanation){
 const cell=v=>'"'+String(v).replaceAll('"','""')+'"';
 const rows=[['Metric','Value'],['Calculator',explanation.title],...snapshot.inputs.map(i=>[i.label,i.display??i.value]),['Result',snapshot.value],...snapshot.rows,...explanation.steps.map((s,i)=>['Step '+(i+1),s]),['Note',explanation.note]];
 return rows.map(r=>r.map(cell).join(',')).join('\r\n')+'\r\n';
}

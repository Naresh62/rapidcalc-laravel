// Uses the installed engine as the single source of the numeric answer.
const needed={of:['base','percentage'],percent:['part','base'],whole:['part','percentage'],add:['base','percentage'],subtract:['base','percentage'],change:['base','new_value']};
const labels={of:'Percentage of a number',percent:'One number as a percentage of another',whole:'Find the whole',add:'Add a percentage',subtract:'Subtract a percentage',change:'Percentage change'};
const fieldLabels={base:'Whole / original value',percentage:'Percentage',part:'Part',new_value:'New value'};
const fmt=n=>String(Number(n.toPrecision(12)));
export function inputNames(mode){if(!Object.hasOwn(needed,mode))throw Error('Choose a supported percentage calculation.');return [...needed[mode]];}
export function calculationDetails(raw,calculate){
 const mode=raw.mode??'of',input={mode};
 for(const key of inputNames(mode)){
  if(raw[key]===undefined||raw[key]===null||String(raw[key]).trim()==='')throw Error('Enter '+fieldLabels[key]+'.');
  input[key]=Number(raw[key]);if(!Number.isFinite(input[key]))throw Error('Enter a finite number for '+fieldLabels[key]+'.');
 }
 const result=calculate(input); // Existing installed engine validates denominators and numeric limits.
 const {base,percentage,part,new_value}=input;let steps;
 if(mode==='of')steps=[`Convert the percentage to a fraction: ${fmt(percentage)} ÷ 100 = ${fmt(percentage/100)}.`,`Multiply by the whole: ${fmt(base)} × ${fmt(percentage/100)} = ${result.value}.`];
 if(mode==='percent')steps=[`Compare the part with the whole: ${fmt(part)} ÷ ${fmt(base)} = ${fmt(part/base)}.`,`Express that fraction per hundred: (${fmt(part)} ÷ ${fmt(base)}) × 100 = ${result.value}.`];
 if(mode==='whole')steps=[`Convert the known percentage to a fraction: ${fmt(percentage)} ÷ 100 = ${fmt(percentage/100)}.`,`Divide the known part by that fraction: ${fmt(part)} ÷ (${fmt(percentage)} ÷ 100) = ${result.value}.`];
 if(mode==='add'||mode==='subtract')steps=[`Percentage amount: ${fmt(base)} × (${fmt(percentage)} ÷ 100) = ${fmt(base*(percentage/100))}.`,`${mode==='add'?'Add':'Subtract'} that amount ${mode==='add'?'to':'from'} the original: ${fmt(base)} ${mode==='add'?'+':'−'} (${fmt(base)} × ${fmt(percentage)} ÷ 100) = ${result.value}.`];
 if(mode==='change')steps=[`Find the absolute change: ${fmt(new_value)} − ${fmt(base)} = ${fmt(new_value-base)}.`,`Use the original value as the denominator: (${fmt(new_value)} − ${fmt(base)}) ÷ ${fmt(base)}.`,`Convert to a percentage: [(${fmt(new_value)} − ${fmt(base)}) ÷ ${fmt(base)}] × 100 = ${result.value}.`,`${new_value>base?'Increase':new_value<base?'Decrease':'No change'} relative to the positive original value.`];
 const formula=result.rows.find(([label])=>label==='Calculation')?.[1]??'';
 return {mode,label:labels[mode],input,value:result.value,formula,steps,note:'Intermediate values are shown to up to 12 significant digits. The answer comes from the installed calculator engine; currency rounding is not applied.'};
}
export function toCsv(d){const rows=[['Calculation',d.label],...Object.entries(d.input).filter(([k])=>k!=='mode').map(([k,v])=>[fieldLabels[k],v]),['Result',d.value],['Formula',d.formula],...d.steps.map((s,i)=>['Step '+(i+1),s]),['Precision',d.note]];return 'Metric,Value\r\n'+rows.map(row=>row.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

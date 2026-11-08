const fmt=n=>{if(!Number.isFinite(n)||Math.abs(n)>Number.MAX_SAFE_INTEGER)throw Error('Result exceeds the supported numeric range.');return String(Number(n.toPrecision(12)));};
export function calculate({mode='of',percentage,base,part,new_value}){
 const required=['of','add','subtract'].includes(mode)?[percentage,base]:mode==='percent'?[part,base]:mode==='whole'?[part,percentage]:mode==='change'?[base,new_value]:[];
 if(!required.length)throw Error('Choose a supported percentage calculation.');if(!required.every(Number.isFinite))throw Error('Complete the required inputs with finite numbers.');
 let value,formula,suffix='',rows=[];
 if(mode==='of'){value=base*(percentage/100);formula=`${fmt(base)} × (${fmt(percentage)} ÷ 100)`;}
 if(mode==='percent'){if(base===0)throw Error('The whole cannot be zero when finding a percentage.');value=(part/base)*100;suffix='%';formula=`(${fmt(part)} ÷ ${fmt(base)}) × 100`;}
 if(mode==='whole'){if(percentage===0)throw Error('A zero percentage cannot determine a unique whole.');value=(part/percentage)*100;formula=`(${fmt(part)} ÷ ${fmt(percentage)}) × 100`;}
 if(mode==='add'||mode==='subtract'){const amount=base*(percentage/100);value=mode==='add'?base+amount:base-amount;formula=`${fmt(base)} ${mode==='add'?'+':'−'} (${fmt(base)} × ${fmt(percentage)} ÷ 100)`;rows.push(['Percentage amount',fmt(amount)]);}
 if(mode==='change'){if(base===0)throw Error('Percentage change from zero is undefined.');if(base<0)throw Error('Percentage change requires a positive original value; negative baselines are ambiguous.');value=((new_value-base)/base)*100;suffix='%';formula=`((${fmt(new_value)} − ${fmt(base)}) ÷ ${fmt(base)}) × 100`;rows.push(['Absolute change',fmt(new_value-base)],['Direction',value>0?'Increase':value<0?'Decrease':'No change']);}
 return {value:fmt(value)+suffix,rows:[['Calculation',formula],...rows,['Precision','Displayed to up to 12 significant digits.']]};
}

export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
const sum=values=>{let s=0,c=0;for(const v of values){const t=s+v;c+=Math.abs(s)>=Math.abs(v)?(s-t)+v:(v-t)+s;s=t;}return s+c;};
export function calculate(i){
 const raw=i.count;if(raw===null||raw===undefined||String(raw).trim()==='')throw Error('Choose a pair count.');const count=Number(raw);if(!Number.isInteger(count)||count<1||count>20)throw Error('Choose 1 to 20 pairs.');
 const get=(key,min,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key.replace('_',' ')}.`);const v=Number(raw);if(!Number.isFinite(v)||v<min||v>max)throw Error(`Invalid ${key.replace('_',' ')}.`);return v;};
 const pairs=[];for(let n=1;n<=count;n++)pairs.push({index:n,value:get('value_'+n,-1e12,1e12),weight:get('weight_'+n,0,1e12)});
 const totalWeight=sum(pairs.map(p=>p.weight));if(totalWeight<=0)throw Error('At least one weight must be greater than zero.');
 for(const p of pairs){p.share=p.weight/totalWeight;p.product=p.value*p.weight;p.contribution=p.value*p.share;}
 const weightedSum=sum(pairs.map(p=>p.product)),mean=weightedSum/totalWeight,ordinaryMean=sum(pairs.map(p=>p.value))/count,active=pairs.filter(p=>p.weight>0),min=Math.min(...active.map(p=>p.value)),max=Math.max(...active.map(p=>p.value));
 const details={pairs,count,totalWeight,weightedSum,mean,ordinaryMean,activeCount:active.length,min,max};
 return {value:numeric(mean),rows:[['Total weight',numeric(totalWeight)],['Sum of value × weight',numeric(weightedSum)],['Pairs with positive weight',String(active.length)],['Unweighted mean of all entered values',numeric(ordinaryMean)],['Lowest positive-weight value',numeric(min)],['Highest positive-weight value',numeric(max)]],details};
}
export function toCsv(d){const rows=[['Statistic','Value'],['Weighted mean',d.mean],['Total weight',d.totalWeight],['Weighted sum',d.weightedSum],['Unweighted mean of all entered values',d.ordinaryMean],['Positive-weight pairs',d.activeCount],[],['Pair','Value','Weight','Normalized share','Value times weight','Contribution to mean'],...d.pairs.map(p=>[p.index,p.value,p.weight,p.share,p.product,p.contribution])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

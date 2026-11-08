import {fmt,finite} from './batch-utils.js';
export function calculate({courses,mode='average',target=90,final_weight=30}){
 if(!Array.isArray(courses)||courses.length<1||courses.length>20)throw Error('Use 1 to 20 coursework rows.');
 let total=0,weighted=0;
 for(const row of courses){const score=finite(row.score,'Score',0,100),weight=finite(row.weight,'Weight',0,1e6);total+=weight;weighted+=score*weight;}
 if(total<=0)throw Error('At least one coursework weight must be greater than zero.');
 const average=weighted/total;
 if(mode==='average')return {value:`${fmt(average)}%`,rows:[['Method','Σ(score × weight) ÷ Σ(weight)'],['Total coursework weight',fmt(total)],['Weight handling','Weights are normalized to their total; they do not have to sum to 100.'],['Scope','Percentage scores only. Letter grades and GPA depend on your institution.']]};
 if(mode!=='final')throw Error('Choose average or final-exam target.');
 finite(target,'Target grade',0,100);finite(final_weight,'Final exam weight',0.000001,99.999999);
 const f=final_weight/100,required=(target-average*(1-f))/f;
 const feasibility=required>100?'Not achievable with a final exam capped at 100%.':required<=0?'A final-exam score of 0% already meets the mathematical target.':'Achievable within the 0–100% score range.';
 return {value:required>100?'Target not achievable':`${fmt(Math.max(0,required))}% needed`,rows:[['Current coursework average',`${fmt(average)}%`],['Raw required exam score',`${fmt(required)}%`],['Target overall grade',`${fmt(target)}%`],['Final exam share',`${fmt(final_weight)}%`],['Feasibility',feasibility],['Method','(target − coursework average × (1 − final share)) ÷ final share'],['Precision','Displayed values are rounded; follow your course grading and rounding policies.']]};
}

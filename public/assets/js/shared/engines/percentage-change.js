export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(Object.is(v,-0)?0:v);
export function calculate(i){
 const mode=i.mode;if(!['change','new','old'].includes(mode))throw Error('Choose a calculation mode.');
 const get=(key,min,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key} value.`);const n=Number(raw);if(!Number.isFinite(n)||n<min||n>max)throw Error(`Invalid ${key} value.`);return n;};
 let old,newValue,rate;
 if(mode==='change'){old=get('old',0,1e12);newValue=get('new',0,1e12);rate=old===0?null:(newValue-old)/old*100;}
 else {rate=get('rate',-100,1e6);const factor=1+rate/100;
  if(mode==='new'){old=get('old',0,1e12);newValue=old*factor;}
  else {newValue=get('new',0,1e12);if(rate===-100)throw Error('A -100% change cannot determine one original value. Use a rate above -100%.');old=newValue/factor;}
 }
 if(!Number.isFinite(old)||!Number.isFinite(newValue)||old>1e15||newValue>1e15)throw Error('Calculated value exceeds the supported range.');
 const difference=newValue-old,direction=difference>0?'Increase':difference<0?'Decrease':'No change',actualRate=old===0?null:difference/old*100;
 const result=mode==='change'?(rate===null?'Undefined: original value is zero':numeric(rate)+'%'):numeric(mode==='new'?newValue:old);
 const details={mode,old,newValue,rate,actualRate,difference,direction,factor:old===0?null:newValue/old};
 return {value:result,rows:[['Original value',numeric(old)],['New value',numeric(newValue)],['Signed difference',numeric(difference)],['Direction',direction],['Measured percentage change',actualRate===null?'Undefined (zero original value)':numeric(actualRate)+'%'],['New / original ratio',details.factor===null?'Undefined':numeric(details.factor)]],details};
}
export function toCsv(d){return 'Metric,Value\r\n'+[['Mode',d.mode],['Original value',d.old],['New value',d.newValue],['Signed difference',d.difference],['Direction',d.direction],['Entered or calculated change (%)',d.rate===null?'Undefined':d.rate],['Measured percentage change (%)',d.actualRate===null?'Undefined':d.actualRate],['New / original ratio',d.factor===null?'Undefined':d.factor]].map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

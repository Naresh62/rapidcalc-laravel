export function category(bmi){return bmi<18.5?'Underweight':bmi<25?'Healthy weight':bmi<30?'Overweight':bmi<35?'Obesity — class 1':bmi<40?'Obesity — class 2':'Obesity — class 3';}
export function displayBmi(bmi){for(let places=2;places<=12;places++){const text=bmi.toFixed(places);if(category(Number(text))===category(bmi))return text;}return String(bmi);}
export const numeric=v=>new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(v);
export function calculate(i){
 const get=(key,min,max)=>{const raw=i[key];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter ${key.replaceAll('_',' ')}.`);const v=Number(raw);if(!Number.isFinite(v)||v<min||v>max)throw Error(`Invalid ${key.replaceAll('_',' ')}.`);return v;};
 const age=get('age',20,120);if(!Number.isInteger(age))throw Error('Enter age in completed whole years (20–120).');const units=i.units;if(!['metric','us'].includes(units))throw Error('Choose metric or US customary units.');let heightM,weightKg,feet=null,inches=null,pounds=null;
 if(units==='metric'){heightM=get('height_cm',75,275)/100;weightKg=get('weight_kg',20,500);}
 else {feet=get('height_ft',0,10);inches=get('height_in',0,12);pounds=get('weight_lb',0,1500);if(!Number.isInteger(feet))throw Error('Enter whole feet; put the remainder in inches.');if(inches>=12)throw Error('Remaining inches must be at least 0 and below 12.');heightM=(feet*12+inches)*.0254;weightKg=pounds*.45359237;}
 // Conversion boundaries allow only floating-point noise at the stated limits.
 if(heightM<.75-1e-12||heightM>2.75+1e-12||weightKg<20-1e-10||weightKg>500+1e-10)throw Error('Supported measurements: height 75–275 cm and weight 20–500 kg, or equivalent US values.');
 const bmi=weightKg/(heightM*heightM),classification=category(bmi),details={age,units,heightM,weightKg,feet,inches,pounds,bmi,classification,display:displayBmi(bmi)};
 return {value:details.display,rows:[['CDC adult BMI category',classification],['Height used',numeric(heightM)+' m'],['Weight used',numeric(weightKg)+' kg'],['Scope','Adults age 20+; screening estimate'],['Interpretation','Not a diagnosis or body-fat percentage']],details};
}
export function toCsv(d){const rows=[['Metric','Value','Unit'],['Age',d.age,'years'],['Input system',d.units,''],['Height used',d.heightM,'m'],['Weight used',d.weightKg,'kg'],['BMI',d.bmi,'kg/m²'],['Adult category',d.classification,''],['Scope','Adults age 20+; screening only','']];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

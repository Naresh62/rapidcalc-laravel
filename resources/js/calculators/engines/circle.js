export const format=v=>v!==0&&(Math.abs(v)<1e-6||Math.abs(v)>=1e12)?v.toExponential(11):new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(v);
export function calculate(i){
 const mode=i.mode;if(!['radius','diameter','circumference','area'].includes(mode))throw Error('Choose a known measurement.');const unit=i.unit;if(!['unit','mm','cm','m','km','in','ft'].includes(unit))throw Error('Choose a supported unit.');
 const raw=i.amount;if(raw===undefined||raw===null||String(raw).trim()==='')throw Error('Enter the known measurement.');const amount=Number(raw);if(!Number.isFinite(amount)||amount<0||amount>1e12)throw Error('Enter a nonnegative measurement up to 1 trillion.');if(amount!==0&&amount<1e-100)throw Error('Nonzero measurements must be at least 1e-100.');
 const radius=mode==='radius'?amount:mode==='diameter'?amount/2:mode==='circumference'?amount/(2*Math.PI):Math.sqrt(amount/Math.PI),diameter=2*radius,circumference=2*Math.PI*radius,area=Math.PI*radius*radius;
 const lengthUnit=unit==='unit'?'units':unit,areaUnit=unit==='unit'?'square units':unit+'²';
 const formula={radius:'r = entered radius',diameter:'r = d / 2',circumference:'r = C / (2π)',area:'r = √(A / π)'}[mode];
 const details={mode,amount,unit,lengthUnit,areaUnit,radius,diameter,circumference,area,steps:[formula+`; r ≈ ${format(radius)} ${lengthUnit}.`,`d = 2r ≈ ${format(diameter)} ${lengthUnit}.`,`C = 2πr ≈ ${format(circumference)} ${lengthUnit}.`,`A = πr² ≈ ${format(area)} ${areaUnit}.`]};
 return {value:format(area)+' '+areaUnit,rows:[['Radius r',format(radius)+' '+lengthUnit],['Diameter d',format(diameter)+' '+lengthUnit],['Circumference C',format(circumference)+' '+lengthUnit],['Area A',format(area)+' '+areaUnit]],details};
}
export function toCsv(d){const rows=[['Measurement','Value','Unit'],['Known measurement',d.mode,''],['Input',d.amount,d.mode==='area'?d.areaUnit:d.lengthUnit],['Radius',d.radius,d.lengthUnit],['Diameter',d.diameter,d.lengthUnit],['Circumference',d.circumference,d.lengthUnit],['Area',d.area,d.areaUnit],[],['Calculation step'],...d.steps.map(s=>[s])];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

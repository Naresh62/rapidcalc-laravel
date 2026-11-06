const distanceUnits={m:1,km:1000,mi:1609.344,ft:0.3048};
const timeUnits={s:1,min:60,h:3600};
const speedUnits={'m/s':1,'km/h':1000/3600,mph:1609.344/3600,'ft/s':0.3048};
function unit(map,key){if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];}
function quantity(value,label){if(!Number.isFinite(value)||value<0)throw Error(`${label} must be a non-negative finite number.`);return value;}
function output(value){if(!Number.isFinite(value)||value>Number.MAX_SAFE_INTEGER)throw Error('Result is too large to display reliably.');if(value===0)return '0';return String(Number(value.toPrecision(12)));}
export function calculate(input){
 const solve=input.solve;let value,unitLabel,method,conversion;
 if(solve==='speed'){
  const d=quantity(input.distance,'Distance')*unit(distanceUnits,input.distance_unit);
  const t=quantity(input.time,'Time')*unit(timeUnits,input.time_unit);
  if(t===0)throw Error('Time must be greater than zero when finding speed.');
  value=(d/t)/unit(speedUnits,input.speed_unit);unitLabel=input.speed_unit;
  method='Speed = distance ÷ time';conversion=`${output(d)} m ÷ ${output(t)} s`;
 }else if(solve==='distance'){
  const v=quantity(input.speed,'Speed')*unit(speedUnits,input.speed_unit);
  const t=quantity(input.time,'Time')*unit(timeUnits,input.time_unit);
  value=(v*t)/unit(distanceUnits,input.distance_unit);unitLabel=input.distance_unit;
  method='Distance = speed × time';conversion=`${output(v)} m/s × ${output(t)} s`;
 }else if(solve==='time'){
  const d=quantity(input.distance,'Distance')*unit(distanceUnits,input.distance_unit);
  const v=quantity(input.speed,'Speed')*unit(speedUnits,input.speed_unit);
  if(v===0)throw Error('Speed must be greater than zero when finding time.');
  value=(d/v)/unit(timeUnits,input.time_unit);unitLabel=input.time_unit;
  method='Time = distance ÷ speed';conversion=`${output(d)} m ÷ ${output(v)} m/s`;
 }else throw Error('Choose speed, distance or time.');
 return {value:`${output(value)} ${unitLabel}`,rows:[['Formula',method],['Unit conversion',conversion],['Assumption','Constant speed, or average speed for the complete interval. Stops are included only if included in your time input.'],['Precision','Displayed to up to 12 significant digits.']]};
}

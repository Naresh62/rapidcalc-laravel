import {makeCalculator} from './cgfactoryv149-runtime.js?v=1491';
const spec={"fields":[{"name":"capacity","label":"Usable battery capacity (kWh)","default":60,"min":0.01,"max":10000,"unit":"kWh"},{"name":"start","label":"Starting charge (%)","default":20,"min":0,"max":100,"unit":"%"},{"name":"target","label":"Target charge (%)","default":80,"min":0,"max":100,"unit":"%"},{"name":"power","label":"Average charger input power (kW)","default":7.2,"min":0.001,"max":10000,"unit":"kW"},{"name":"efficiency","label":"Charging efficiency (%)","default":90,"min":0.01,"max":100,"unit":"%"}],"rows":[{"name":"battery","label":"Energy added to battery","expr":["*","capacity",["/",["max",0,["-","target","start"]],100]],"unit":"kWh","precision":2},{"name":"grid","label":"Energy supplied by charger","expr":["/","battery",["/","efficiency",100]],"unit":"kWh","precision":2},{"name":"hours","label":"Estimated charging duration","expr":["/","grid","power"],"unit":"hours","precision":3}],"result":"hours","formula":"Battery energy = usable capacity × max(0, target − start) / 100. Charging hours = battery energy / (efficiency / 100) / average input power."};
const engine=makeCalculator(spec);
export const {explain,toCsv,monetaryFields,hasMoney}=engine;
export function calculate(inputs){
 const result=engine.calculate(inputs),hours=result.details.hours;
 if(Number.isFinite(hours)&&hours>=0&&hours<=1e9){
  const minutes=Math.round(hours*60);
  result.rows.push(['Approximate duration',Math.floor(minutes/60).toLocaleString('en-US')+' h '+(minutes%60)+' min']);
 }
 return result;
}

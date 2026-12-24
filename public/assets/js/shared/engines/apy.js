export const numeric=v=>v!==0&&Math.abs(v)<1e-6?v.toExponential(4):new Intl.NumberFormat('en-US',{maximumFractionDigits:8}).format(v);
export const PRESETS=[{key:'annual',label:'Annual',n:1},{key:'semi',label:'Semiannual',n:2},{key:'quarter',label:'Quarterly',n:4},{key:'month',label:'Monthly',n:12},{key:'week',label:'Weekly (52)',n:52},{key:'day365',label:'365 periods per year',n:365},{key:'day360',label:'360 periods per year',n:360},{key:'continuous',label:'Continuous',n:null}];
function finite(v,label){if(!Number.isFinite(v)||Math.abs(v)>1e15)throw Error(`${label} exceeds the supported range. Reduce the rate.`);return v;}
export function convert(mode,known,n){
 let nominal,apy,logAnnual;
 if(mode==='apy'){nominal=known;if(n===null)logAnnual=nominal/100;else{if(1+nominal/100/n<=0)throw Error('The nominal rate gives a nonpositive period growth factor.');logAnnual=n*Math.log1p(nominal/100/n);}apy=finite(Math.expm1(logAnnual)*100,'Effective yield');if(apy<=-100||100+apy<1e-8)throw Error('Yield is too close to -100% for supported precision.');}
 else{apy=known;if(apy<=-100)throw Error('APY must be greater than -100%.');logAnnual=Math.log1p(apy/100);nominal=finite((n===null?logAnnual:n*Math.expm1(logAnnual/n))*100,'Nominal rate');}
 if(100+apy<1e-8)throw Error('Yield is too close to -100% for supported precision.');
 return {nominal,apy,logAnnual,periodic:n===null?null:nominal/n,growth:Math.exp(logAnnual)};
}
export function calculate(i){
 if(!['apy','nominal'].includes(i.mode))throw Error('Choose a calculation mode.');const known=i.rate;if(!Number.isFinite(known)||Math.abs(known)>1e6)throw Error('Known annual rate must be finite and within -1000000% to 1000000%.');if(i.mode==='nominal'&&known<=-100)throw Error('Known APY must be greater than -100%.');
 let selected=PRESETS.find(p=>p.key===i.frequency);if(i.frequency==='custom'){if(!Number.isInteger(i.custom)||i.custom<1||i.custom>1e6)throw Error('Custom compounding must be 1–1000000 whole periods per year.');selected={key:'custom',label:`Custom (${i.custom})`,n:i.custom};}if(!selected)throw Error('Choose a compounding frequency.');
 const result=convert(i.mode,known,selected.n),examples=PRESETS.map(p=>{try{return {...p,...convert(i.mode,known,p.n),available:true};}catch(e){return {...p,available:false,reason:e.message};}});
 const d={mode:i.mode,known,frequency:selected.key,label:selected.label,n:selected.n,...result,examples};
 return {value:`${numeric(i.mode==='apy'?d.apy:d.nominal)}%`,rows:[['Effective annual yield',`${numeric(d.apy)}%`],['Nominal annual rate',`${numeric(d.nominal)}%`],['Compounding',selected.label],['Rate per compounding period',d.periodic===null?'Continuous model':`${numeric(d.periodic)}%`],['Annual growth multiplier',`${numeric(d.growth)}×`],['Equivalent effective monthly yield',`${numeric(Math.expm1(d.logAnnual/12)*100)}%`],['Continuous-equivalent nominal rate',`${numeric(d.logAnnual*100)}%`]],details:d};
}
export function toCsv(d){const cell=v=>{const s=String(v);return /[,"\r\n]/.test(s)?'"'+s.replaceAll('"','""')+'"':s;};return [['Frequency','Periods per year','Nominal annual rate (%)','Effective annual yield (%)','Status'],...d.examples.map(e=>[e.label,e.n===null?'Continuous':e.n,e.available?e.nominal.toPrecision(12):'',e.available?e.apy.toPrecision(12):'',e.available?'Calculated':e.reason])].map(row=>row.map(cell).join(',')).join('\r\n')+'\r\n';}

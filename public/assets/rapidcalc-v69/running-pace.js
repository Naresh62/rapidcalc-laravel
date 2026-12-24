/* RapidCalc Running Pace V69 — dependency-free calculation engine */
(function(root,factory){const api=factory();if(typeof module==='object'&&module.exports)module.exports=api;else root.RapidCalcRunningPace=api;})(typeof globalThis!=='undefined'?globalThis:this,function(){
'use strict';
const MI=1609.344;
const RACES={ '5k':5000,'10k':10000,'half':21097.5,'marathon':42195};
const UNITS={km:1000,mi:MI,m:1};
function positive(raw,label){if(raw===null||raw===undefined||String(raw).trim()==='')throw Error(label+' is required.');const value=Number(raw);if(!Number.isFinite(value)||value<=0)throw Error(label+' must be greater than zero.');return value;}
function duration(raw,label){const text=String(raw??'').trim();if(!text)throw Error(label+' is required.');if(/^\d+(?:\.\d+)?$/.test(text))return positive(text,label);const segments=text.split(':');if(segments.length<2||segments.length>3||!segments.every(s=>/^\d+(?:\.\d+)?$/.test(s)))throw Error('Use seconds, mm:ss or hh:mm:ss.');if(segments.slice(1).some(s=>Number(s)>=60))throw Error('Minutes and seconds must be less than 60.');return positive(segments.reduce((total,v)=>total*60+Number(v),0),label);}
function format(seconds){if(!Number.isFinite(seconds)||seconds<0)return '—';const rounded=Math.round(seconds*100)/100;let hours=Math.floor(rounded/3600),minutes=Math.floor((rounded-hours*3600)/60),s=rounded-hours*3600-minutes*60;if(s>=59.999999999){s=0;minutes++}if(minutes===60){minutes=0;hours++}const ss=s.toFixed(2).padStart(5,'0');return hours?`${hours}:${String(minutes).padStart(2,'0')}:${ss}`:minutes?`${minutes}:${ss}`:`${ss} s`;}
function calculate(o){if(!o||typeof o!=='object')throw Error('Enter your run details.');const mode=o.mode||'pace',unit=o.unit||'km',paceUnit=o.paceUnit||'km';if(!Object.hasOwn(UNITS,unit)||!['km','mi'].includes(paceUnit))throw Error('Choose a valid unit.');if(!['pace','time','distance'].includes(mode))throw Error('Choose a valid calculation mode.');const metersPerPace=UNITS[paceUnit];let meters,seconds,paceSeconds;
if(mode==='distance'){seconds=duration(o.time,'Time');paceSeconds=duration(o.pace,'Pace');meters=seconds/paceSeconds*metersPerPace;}
else {meters=positive(o.distance,'Distance')*UNITS[unit];if(mode==='pace'){seconds=duration(o.time,'Time');paceSeconds=seconds/meters*metersPerPace;}else{paceSeconds=duration(o.pace,'Pace');seconds=meters/metersPerPace*paceSeconds;}}
if(![meters,seconds,paceSeconds].every(n=>Number.isFinite(n)&&n>0))throw Error('Calculated result is outside the supported range.');const paceKm=seconds/meters*1000,paceMile=seconds/meters*MI;
const distance=meters/UNITS[unit],speedKmh=meters/seconds*3.6,speedMph=meters/seconds*3600/MI;
const splits=[];const span=metersPerPace;const count=Math.min(250,Math.ceil(meters/span));for(let i=1;i<=count;i++){const at=Math.min(meters,i*span);splits.push({distance:at/UNITS[unit],atPaceUnits:at/span,elapsed:seconds*at/meters,formatted:format(seconds*at/meters)});}
const raceTimes=Object.fromEntries(Object.entries(RACES).map(([k,v])=>[k,seconds/meters*v]));
return {mode,unit,paceUnit,meters,distance,timeSeconds:seconds,paceSeconds,paceKmSeconds:paceKm,paceMileSeconds:paceMile,speedKmh,speedMph,splits,raceTimes,splitTruncated:Math.ceil(meters/span)>250,formatted:{time:format(seconds),pace:format(paceSeconds),paceKm:format(paceKm),paceMile:format(paceMile),distance:Number(distance.toFixed(4)).toLocaleString('en-US'),speedKmh:speedKmh.toFixed(2),speedMph:speedMph.toFixed(2),races:Object.fromEntries(Object.entries(raceTimes).map(([k,v])=>[k,format(v)]))}};
}
return {MI,RACES,UNITS,positive,duration,format,calculate};
});

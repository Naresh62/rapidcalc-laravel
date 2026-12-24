const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};
const LENGTH={mm:.001,cm:.01,m:1,inch:.0254,ft:.3048,yd:.9144},VOLUME={l:0.001,m3:1,usgal:0.003785411784,impgal:0.00454609,ft3:0.028316846592},LABEL={l:'L',m3:'m³',usgal:'US gal',impgal:'Imp gal',ft3:'ft³'};
export function calculate(i){
 if(!['inside','outside'].includes(i.mode))throw Error('Choose inside or outside diameter.');
 const df=factor(LENGTH,i.diameter_unit),lf=factor(LENGTH,i.length_unit),vf=factor(VOLUME,i.output_unit);
 const diameter=num(i,'diameter',1e-6,1e6)*df,wall=i.mode==='outside'?num(i,'wall',0,1e6)*df:0,inside=i.mode==='outside'?diameter-2*wall:diameter;
 if(inside<=0)throw Error('Wall thickness must be less than half the outside diameter.');
 const length=num(i,'length',1e-6,1e6)*lf,quantity=num(i,'quantity',1,1000000,true),area=Math.PI*(inside/2)**2,one=area*length,total=one*quantity,result=total/vf;
 if(!Number.isFinite(result)||result<=0)throw Error('Volume is outside the supported range.');
 const details={mode:i.mode,diameter,wall,inside,length,quantity,area,one,total,result,outUnit:LABEL[i.output_unit],perPipe:one/vf,perMeter:area/vf};
 return {value:fmt(result)+' '+details.outUnit,rows:[['Inside diameter',fmt(inside*1000)+' mm'],['Internal cross-sectional area',fmt(area)+' m²'],['Capacity of one pipe',fmt(details.perPipe)+' '+details.outUnit],['Capacity per metre',fmt(details.perMeter)+' '+details.outUnit+'/m'],['Total pipe length',fmt(length*quantity)+' m']],details};
}
export const explain=d=>['Use circular inside diameter D. '+(d.mode==='outside'?'D = outside diameter − twice wall thickness. ':'Inside diameter is entered directly. ')+'D = '+fmt(d.inside)+' m.','Internal area = π(D/2)² = '+fmt(d.area)+' m².','Capacity of one straight full pipe = area × length = '+fmt(d.one)+' m³. Multiply by '+d.quantity+' identical pipe(s).','Total volume = '+fmt(d.total)+' m³ = '+fmt(d.result)+' '+d.outUnit+'. Assumes completely filled constant circular bore; excludes fittings, flow, pressure, pipe ratings and installation approval.'];
export const toCsv=d=>csv([['Diameter mode','Entered diameter m','Wall thickness m','Inside diameter m','Length per pipe m','Pipe count','Internal area m2','One pipe m3','Total m3','Output','Output unit'],[d.mode,d.diameter,d.wall,d.inside,d.length,d.quantity,d.area,d.one,d.total,d.result,d.outUnit]]);

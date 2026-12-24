const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

const A={m2:1,ft2:.09290304},D={mm:.001,cm:.01,m:1,inch:.0254};
const V={l:1,m3:1000,usgal:3.785411784,impgal:4.54609},U={l:'L',m3:'m³',usgal:'US gal',impgal:'Imp gal'};
export function calculate(i){
 const area=num(i,'area',0,1e9)*factor(A,i.area_unit),depth=num(i,'rainfall',0,1e6)*factor(D,i.rainfall_unit),efficiency=num(i,'efficiency',0,100),unit=i.output_unit,b=factor(V,unit);
 const gross=area*depth*1000,collected=gross*efficiency/100,loss=gross-collected,result=collected/b;
 if((Number(i.area)>0&&Number(i.rainfall)>0&&gross===0)||(gross>0&&efficiency>0&&result===0))throw Error('Volume is below supported numerical precision.');
 return {value:fmt(result)+' '+U[unit],rows:[['Horizontal catchment area',fmt(area)+' m²'],['Rainfall depth',fmt(depth*1000)+' mm'],['Gross rainfall volume',fmt(gross/b)+' '+U[unit]],['Estimated uncollected volume',fmt(loss/b)+' '+U[unit]],['Collection efficiency',fmt(efficiency)+'%']],details:{area,depth,efficiency,unit,gross,collected,loss,result}};
}
export const explain=d=>['Gross volume = horizontal area '+fmt(d.area)+' m² × rainfall '+fmt(d.depth)+' m × 1,000 = '+fmt(d.gross)+' L.','Estimated collection = gross volume × '+fmt(d.efficiency)+'% = '+fmt(d.collected)+' L.','Uncollected portion = '+fmt(d.loss)+' L; result in your selected unit = '+fmt(d.result)+' '+U[d.unit]+'.','This is a volume estimate for supplied rainfall, not a storage sizing, water-quality or drainage design assessment.'];
export const toCsv=d=>csv([['Horizontal area m²','Rain depth m','Efficiency %','Gross L','Collected L','Uncollected L','Output unit','Result'],[d.area,d.depth,d.efficiency,d.gross,d.collected,d.loss,U[d.unit],d.result]]);

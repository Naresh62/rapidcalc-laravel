const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};

const AREA={m2:1,ft2:.3048**2,yd2:.9144**2},THICKNESS={mm:.001,cm:.01,inch:.0254,m:1},OUT={m3:1,l:.001,ft3:.3048**3,yd3:.9144**3},LABEL={m3:'m³',l:'L',ft3:'ft³',yd3:'yd³'};
export function calculate(i){
 const gross=num(i,'area',0,1e9)*factor(AREA,i.area_unit),openings=num(i,'openings',0,1e9)*factor(AREA,i.area_unit);
 if(openings>gross)throw Error('Opening area cannot exceed gross area.');
 const thickness=num(i,'thickness',0,1e5)*factor(THICKNESS,i.thickness_unit),waste=num(i,'waste',0,100),net=gross-openings,base=net*thickness,allowance=base*waste/100,total=base+allowance,result=total/factor(OUT,i.output_unit);
 return {value:fmt(result)+' '+LABEL[i.output_unit],rows:[['Net surface area',fmt(net)+' m²'],['Layer thickness',fmt(thickness*1000)+' mm'],['Wet plaster volume',fmt(base/factor(OUT,i.output_unit))+' '+LABEL[i.output_unit]],['Extra allowance',fmt(allowance/factor(OUT,i.output_unit))+' '+LABEL[i.output_unit]],['Total volume (SI)',fmt(total)+' m³']],details:{gross,openings,net,thickness,waste,base,allowance,total,result,output_unit:i.output_unit}};
}
export const explain=d=>['Net area = gross area − non-plastered openings = '+fmt(d.net)+' m².','Wet volume = net area × layer thickness = '+fmt(d.base)+' m³.','Add '+fmt(d.waste)+'% of the wet volume for the specified allowance. Total = '+fmt(d.result)+' '+LABEL[d.output_unit]+'. This is a geometric wet volume, not a dry-material or structural specification.'];
export const toCsv=d=>csv([['Gross area m^2','Opening area m^2','Net area m^2','Thickness m','Allowance %','Wet volume m^3','Extra m^3','Total m^3','Result','Output unit'],[d.gross,d.openings,d.net,d.thickness,d.waste,d.base,d.allowance,d.total,d.result,LABEL[d.output_unit]]]);

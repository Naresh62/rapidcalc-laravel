const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};


const LENGTH={m:1,cm:.01,ft:.3048,yd:.9144,in:.0254,mm:.001},DEN={kgm3:1,lbft3:.45359237/.3048**3,tm3:1000},OUT={m3:1,l:.001,ft3:.3048**3,yd3:.9144**3},LABEL={m3:'m³',l:'L',ft3:'ft³',yd3:'yd³'};
export function calculate(i){
 const length=num(i,'length',0,1e7)*factor(LENGTH,i.length_unit),width=num(i,'width',0,1e7)*factor(LENGTH,i.length_unit),depth=num(i,'depth',0,1e7)*factor(LENGTH,i.depth_unit),density=num(i,'density',1e-6,1e6)*factor(DEN,i.density_unit),allowance=num(i,'allowance',0,100);
 const area=length*width,base=area*depth,extra=base*allowance/100,total=base+extra,result=total/factor(OUT,i.output_unit),mass=total*density;
 return {value:fmt(result)+' '+LABEL[i.output_unit],rows:[['Surface area',fmt(area)+' m²'],['Base volume',fmt(base/factor(OUT,i.output_unit))+' '+LABEL[i.output_unit]],['Extra allowance',fmt(extra/factor(OUT,i.output_unit))+' '+LABEL[i.output_unit]],['Estimated mass',fmt(mass)+' kg'],['Estimated metric tonnes',fmt(mass/1000)+' t']],details:{length,width,depth,density,allowance,area,base,extra,total,result,mass,output_unit:i.output_unit}};
}
export const explain=d=>['Base volume = length × width × layer depth = '+fmt(d.base)+' m³.','Add '+fmt(d.allowance)+'% of base volume; total = '+fmt(d.result)+' '+LABEL[d.output_unit]+'.','Estimated mass = total volume × supplied bulk density = '+fmt(d.mass)+' kg. Density and allowance are assumptions, not supplier specifications.'];
export const toCsv=d=>csv([['Length m','Width m','Depth m','Bulk density kg/m^3','Allowance %','Base volume m^3','Extra m^3','Total m^3','Mass kg','Result','Output unit'],[d.length,d.width,d.depth,d.density,d.allowance,d.base,d.extra,d.total,d.mass,d.result,LABEL[d.output_unit]]]);

const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};


const INERTIA={kgm2:1,kgcm2:1e-4,gcm2:1e-7,lbft2:.45359237*.3048**2,lbin2:.45359237*.0254**2}, SPEED={rads:1,rpm:2*Math.PI/60,rps:2*Math.PI,degs:Math.PI/180};
export function calculate(i){
 const inertia=num(i,'inertia',0,1e20)*factor(INERTIA,i.inertia_unit),omega=num(i,'speed',0,1e12)*factor(SPEED,i.speed_unit),energy=.5*inertia*omega**2,momentum=inertia*omega;
 return {value:fmt(energy)+' J',rows:[['Mass moment of inertia',fmt(inertia)+' kg·m²'],['Angular speed',fmt(omega)+' rad/s'],['Equivalent energy',fmt(energy/1000)+' kJ'],['Equivalent energy',fmt(energy/3600)+' Wh'],['Axial angular momentum magnitude',fmt(momentum)+' kg·m²/s']],details:{inertia,omega,energy,momentum}};
}
export const explain=d=>['Normalize inertia to kg·m² and angular speed to rad/s.','E = I × ω² ÷ 2 = '+fmt(d.energy)+' J.','Angular momentum magnitude about the fixed axis = I × ω = '+fmt(d.momentum)+' kg·m²/s. No speed rating or machine safety assessment is implied.'];
export const toCsv=d=>csv([['Mass inertia kg m^2','Angular speed rad/s','Energy J','Energy kJ','Energy Wh','Axial angular momentum kg m^2/s'],[d.inertia,d.omega,d.energy,d.energy/1000,d.energy/3600,d.momentum]]);

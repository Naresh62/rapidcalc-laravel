const num=(i,k,lo,hi,integer=false)=>{let v=i[k];if(v==null||String(v).trim()===''||!['string','number'].includes(typeof v))throw Error('Enter '+k.replaceAll('_',' ')+'.');const n=Number(v);if(!Number.isFinite(n)||n<lo||n>hi||(integer&&!Number.isInteger(n)))throw Error('Check '+k.replaceAll('_',' ')+(integer?' (whole number required).':'.'));return n===0?0:n;};
const fmt=x=>{if(!Number.isFinite(x))throw Error('Result exceeds the supported numerical range.');if(x===0)return '0';return Math.abs(x)>=1e10||Math.abs(x)<1e-6?x.toExponential(9):new Intl.NumberFormat('en-US',{maximumSignificantDigits:11}).format(x);};
const csv=rows=>rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');
const factor=(map,key)=>{if(!Object.hasOwn(map,key))throw Error('Choose a supported unit.');return map[key];};
const C={f:1,mf:1e-3,uf:1e-6,nf:1e-9,pf:1e-12},V={v:1,mv:1e-3,kv:1e3},Q={c:1,mc:1e-3,uc:1e-6,nc:1e-9,pc:1e-12};
const CL={f:'F',mf:'mF',uf:'µF',nf:'nF',pf:'pF'},VL={v:'V',mv:'mV',kv:'kV'},QL={c:'C',mc:'mC',uc:'µC',nc:'nC',pc:'pC'};
export function calculate(i){
 const mode=i.mode;if(!['charge','voltage','capacitance'].includes(mode))throw Error('Choose what to calculate.');
 const cf=factor(C,i.c_unit),vf=factor(V,i.v_unit),qf=factor(Q,i.q_unit);
 let c=mode==='capacitance'?null:num(i,'capacitance',1e-12,1e12)*cf,v=mode==='voltage'?null:num(i,'voltage',0,1e12)*vf,q=mode==='charge'?null:num(i,'charge',0,1e12)*qf;
 if((mode!=='voltage'&&Number(i.voltage)>0&&v===0)||(mode!=='charge'&&Number(i.charge)>0&&q===0))throw Error('Nonzero input is too small for the supported numerical range.');
 if(mode==='charge'){q=c*v;if(c>0&&v>0&&q===0)throw Error('Charge is too small for the supported numerical range.');}
 if(mode==='voltage'){v=q/c;if(q>0&&v===0)throw Error('Voltage is too small for the supported numerical range.');}
 if(mode==='capacitance'){if(v<=0||q<=0)throw Error('Positive voltage and charge are required to solve for positive capacitance.');c=q/v;}
 if(![c,v,q].every(Number.isFinite)||c<=0)throw Error('Result exceeds the supported range.');
 const energy=q*v/2;
 const result=mode==='charge'?q/qf:mode==='voltage'?v/vf:c/cf,unit=mode==='charge'?QL[i.q_unit]:mode==='voltage'?VL[i.v_unit]:CL[i.c_unit];
 const details={mode,c,v,q,energy,result,unit,cOut:c/cf,vOut:v/vf,qOut:q/qf,cLabel:CL[i.c_unit],vLabel:VL[i.v_unit],qLabel:QL[i.q_unit]};
 return {value:fmt(result)+' '+unit,rows:[['Capacitance',fmt(details.cOut)+' '+details.cLabel],['Voltage magnitude',fmt(details.vOut)+' '+details.vLabel],['Charge magnitude',fmt(details.qOut)+' '+details.qLabel],['Ideal stored energy',fmt(energy)+' J']],details};
}
export const explain=d=>['The ideal constant-capacitance relation is Q = C × V for charge magnitude Q. Convert all quantities to farads, volts and coulombs first.','Solve for '+d.mode+' using '+(d.mode==='charge'?'Q = C × V':d.mode==='voltage'?'V = Q ÷ C':'C = Q ÷ V')+'.','SI quantities: C = '+fmt(d.c)+' F; V = '+fmt(d.v)+' V; Q = '+fmt(d.q)+' C. Selected result = '+fmt(d.result)+' '+d.unit+'.','Ideal energy = ½QV = '+fmt(d.energy)+' J. No capacitor ratings, stored-energy safety assessment, discharge procedure or real-circuit behavior is determined.'];
export const toCsv=d=>csv([['Solved quantity','Capacitance F','Voltage V','Charge C','Ideal energy J','Result','Unit'],[d.mode,d.c,d.v,d.q,d.energy,d.result,d.unit]]);

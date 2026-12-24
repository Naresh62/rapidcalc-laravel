export const format=v=>v!==0&&(Math.abs(v)<1e-6||Math.abs(v)>=1e12)?v.toExponential(11):new Intl.NumberFormat('en-US',{maximumSignificantDigits:12}).format(v);
export function calculate(i){
 const get=k=>{const raw=i[k];if(raw===undefined||raw===null||String(raw).trim()==='')throw Error(`Enter side ${k}.`);const v=Number(raw);if(!Number.isFinite(v)||v<1e-6||v>1e9)throw Error('Side lengths must be between 0.000001 and 1000000000.');return v;};
 const a=get('a'),b=get('b'),c=get('c'),unit=i.unit;if(!['unit','mm','cm','m','in','ft'].includes(unit))throw Error('Choose a supported unit.');
 const [largest,middle,smallest]=[a,b,c].sort((x,y)=>y-x);if(smallest<=largest-middle)throw Error('These sides do not form a nondegenerate triangle: two sides must sum to more than the third.');
 // Scaled Kahan form of Heron avoids unnecessary cancellation for thin triangles.
 const x=1,y=middle/largest,z=smallest/largest,f=(x+(y+z))*(z-(x-y))*(z+(x-y))*(x+(y-z)),normalizedArea=Math.sqrt(f)/4;
 if(!Number.isFinite(normalizedArea)||normalizedArea<=0)throw Error('Triangle is too close to degenerate for reliable numerical evaluation.');
 const area=normalizedArea*largest*largest,perimeter=a+b+c,semiperimeter=perimeter/2,na=a/largest,nb=b/largest,nc=c/largest;
 const angle=(op,u,v)=>Math.atan2(4*normalizedArea,u*u+v*v-op*op)*180/Math.PI,A=angle(na,nb,nc),B=angle(nb,na,nc),C=angle(nc,na,nb);
 const tol=1e-12,sideType=(largest-smallest)/largest<=tol?'Equilateral (within tolerance)':(Math.abs(a-b)<=tol*largest||Math.abs(a-c)<=tol*largest||Math.abs(b-c)<=tol*largest)?'Isosceles (within tolerance)':'Scalene';
 const sq=y*y+z*z-1,angleType=Math.abs(sq)<=tol?'Right (within tolerance)':sq>0?'Acute':'Obtuse',lengthUnit=unit==='unit'?'units':unit,areaUnit=unit==='unit'?'square units':unit+'²';
 const details={a,b,c,unit,lengthUnit,areaUnit,area,perimeter,semiperimeter,A,B,C,sideType,angleType,normalized:{a:na,b:nb,c:nc,area:normalizedArea}};
 return {value:format(area)+' '+areaUnit,rows:[['Perimeter',format(perimeter)+' '+lengthUnit],['Semiperimeter',format(semiperimeter)+' '+lengthUnit],['Angle A (opposite a)',format(A)+'°'],['Angle B (opposite b)',format(B)+'°'],['Angle C (opposite c)',format(C)+'°'],['By sides',sideType],['By angles',angleType]],details};
}
export function toCsv(d){const rows=[['Measurement','Value','Unit'],['Side a',d.a,d.lengthUnit],['Side b',d.b,d.lengthUnit],['Side c',d.c,d.lengthUnit],['Area',d.area,d.areaUnit],['Perimeter',d.perimeter,d.lengthUnit],['Semiperimeter',d.semiperimeter,d.lengthUnit],['Angle A',d.A,'degrees'],['Angle B',d.B,'degrees'],['Angle C',d.C,'degrees'],['Side classification',d.sideType,''],['Angle classification',d.angleType,'']];return rows.map(r=>r.map(v=>'"'+String(v).replaceAll('"','""')+'"').join(',')).join('\r\n');}

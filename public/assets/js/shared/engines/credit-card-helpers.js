export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const digitsFor=currency=>currency==='JPY'?0:2;
export function money(value,currency='USD'){if(!CURRENCIES.includes(currency)||!Number.isFinite(value))throw Error('Choose a supported currency and finite amount.');return new Intl.NumberFormat('en-US',{style:'currency',currency,currencyDisplay:'symbol'}).format(value);}
function number(value,name,min,max){if(!Number.isFinite(value)||value<min||value>max)throw Error(`${name} must be between ${min} and ${max}.`);return value;}
const leap=y=>y%4===0&&(y%100!==0||y%400===0);
const days=(y,m)=>[31,leap(y)?29:28,31,30,31,30,31,31,30,31,30,31][m-1];
export function parseDate(text){const m=typeof text==='string'&&/^(\d{4})-(\d{2})-(\d{2})$/.exec(text);if(!m)throw Error('Enter a valid first payment date.');const y=Number(m[1]),month=Number(m[2]),d=Number(m[3]);if(y<1||y>9999||month<1||month>12||d<1||d>days(y,month))throw Error('Enter a valid first payment date.');return {y,m:month,d};}
export function paymentDate(first,offset){const p=parseDate(first);if(!Number.isInteger(offset)||offset<0)throw Error('Invalid payment offset.');const total=(p.y-1)*12+p.m-1+offset,y=Math.floor(total/12)+1,m=total%12+1;if(y>9999)throw Error('Payment schedule extends beyond year 9999. Choose an earlier first payment date.');return `${String(y).padStart(4,'0')}-${String(m).padStart(2,'0')}-${String(Math.min(p.d,days(y,m))).padStart(2,'0')}`;}

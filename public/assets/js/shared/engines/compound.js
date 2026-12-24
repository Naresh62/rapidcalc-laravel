export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const COMPOUNDING={annually:1,semiannually:2,quarterly:4,monthly:12,daily:365,continuous:Infinity};
export const CONTRIBUTIONS={none:0,monthly:1,quarterly:3,annually:12};
const LABELS={annually:'Annually',semiannually:'Semiannually',quarterly:'Quarterly',monthly:'Monthly',daily:'Daily (365)',continuous:'Continuously'};
export function money(n,currency='USD'){if(!Number.isFinite(n))throw Error('Result is outside the supported range.');if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');return new Intl.NumberFormat('en-US',{style:'currency',currency,currencyDisplay:'symbol'}).format(Object.is(n,-0)?0:n);}
function number(n,name,min,max){if(!Number.isFinite(n)||n<min||n>max)throw Error(`${name} must be between ${min} and ${max}.`);return n;}
export function calculate(input){
 const {currency='USD',compound_frequency='monthly',contribution_frequency='monthly',contribution_timing='end'}=input;
 if(!CURRENCIES.includes(currency))throw Error('Choose a supported currency.');
 if(!Object.hasOwn(COMPOUNDING,compound_frequency))throw Error('Choose a supported compounding frequency.');
 if(!Object.hasOwn(CONTRIBUTIONS,contribution_frequency))throw Error('Choose a contribution frequency.');
 const principal=number(input.principal,'Initial investment',0,1e12),rate=number(input.rate,'Annual rate',-50,100),years=number(input.years,'Years',0,100);
 const months=Math.round(years*12);
 if(months<1||Math.abs(years*12-months)>1e-8)throw Error('Duration must be 1–1200 whole months. For 6 months enter 0.5 years; for 1 month enter 0.0833333333333.');
 const every=CONTRIBUTIONS[contribution_frequency];
 const contribution=every?number(input.contribution,'Contribution',0,1e12):0;
 if(every&&!['beginning','end'].includes(contribution_timing))throw Error('Choose beginning or end of period for deposits.');
 const nominal=rate/100,n=COMPOUNDING[compound_frequency],annualLog=n===Infinity?nominal:n*Math.log1p(nominal/n),monthlyRate=Math.expm1(annualLog/12),effectiveAnnualRate=Math.expm1(annualLog);
 let balance=principal,totalContributions=0,totalGrowth=0,yearStart=principal,yearContributions=0,yearGrowth=0,deposits=0;
 const yearly=[],timeline=[{month:0,balance:principal,invested:principal,growth:0}];
 for(let month=1;month<=months;month++){
  const deposit=every&&((contribution_timing==='beginning'&&(month-1)%every===0)||(contribution_timing==='end'&&month%every===0))?contribution:0;
  if(every&&((contribution_timing==='beginning'&&(month-1)%every===0)||(contribution_timing==='end'&&month%every===0)))deposits++;
  if(contribution_timing==='beginning')balance+=deposit;
  const growth=balance*monthlyRate;balance+=growth;
  if(contribution_timing!=='beginning')balance+=deposit;
  totalContributions+=deposit;yearContributions+=deposit;totalGrowth+=growth;yearGrowth+=growth;
  if(!Number.isFinite(balance)||balance>1e18)throw Error('Projected balance exceeds the supported limit (1 quintillion). Reduce the amount, rate or duration.');
  if(month%12===0||month===months){
   yearly.push({year:Math.ceil(month/12),months:month%12||12,startBalance:yearStart,contributions:yearContributions,growth:yearGrowth,endBalance:balance,totalInvested:principal+totalContributions});
   timeline.push({month,balance,invested:principal+totalContributions,growth:totalGrowth});yearStart=balance;yearContributions=0;yearGrowth=0;
  }
 }
 const totalInvested=principal+totalContributions,details={principal,contribution,rate,years:months/12,months,currency,compoundFrequency:compound_frequency,contributionFrequency:contribution_frequency,contributionTiming:contribution_timing,effectiveAnnualRate,monthlyRate,balance,totalContributions,totalInvested,totalGrowth,deposits,yearly,timeline};
 const term=months%12?`${Math.floor(months/12)} years, ${months%12} months`:`${months/12} years`;
 const rows=[['Initial investment',money(principal,currency)],['Additional contributions',money(totalContributions,currency)],['Total deposited',money(totalInvested,currency)],['Interest / growth',money(totalGrowth,currency)],['Effective annual rate',`${Number((effectiveAnnualRate*100).toPrecision(8))}%`],['Duration',term],['Compounding',LABELS[compound_frequency]],['Deposit schedule',every?`${contribution_frequency}, ${contribution_timing} of each period (${deposits} deposits)`:'No additional deposits'],['Estimate','Constant assumed rate; excludes fees, tax and inflation. Currency display is not a conversion.']];
 return {value:money(balance,currency),rows,details};
}
export function toCsv(details){
 if(!details||!CURRENCIES.includes(details.currency)||!Array.isArray(details.yearly))throw Error('Calculate a valid projection before exporting.');
 const digits=details.currency==='JPY'?0:2;
 return [['Year','Months in period',`Starting balance (${details.currency})`,`Contributions (${details.currency})`,`Interest/growth (${details.currency})`,`Ending balance (${details.currency})`,`Total deposited (${details.currency})`].join(','),...details.yearly.map(y=>[y.year,y.months,y.startBalance.toFixed(digits),y.contributions.toFixed(digits),y.growth.toFixed(digits),y.endBalance.toFixed(digits),y.totalInvested.toFixed(digits)].join(','))].join('\r\n')+'\r\n';
}

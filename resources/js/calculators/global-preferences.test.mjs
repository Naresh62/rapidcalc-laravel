import fs from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
import {normalizePreferences,decodePreferences,effectiveTheme,readPreferences,savePreferences,currencyPolicy,CURRENCIES,STORAGE_KEY} from '../../../public/assets/js/preferences/preferences.js';
let checks=0;const equal=(a,b)=>{checks++;assert.deepEqual(a,b);};
for(const input of [null,undefined,{},'x',[],{currency:'__proto__',theme:'neon'}])equal(normalizePreferences(input),{currency:'USD',theme:'system'});
for(const currency of CURRENCIES)for(const theme of ['light','dark','system'])equal(decodePreferences(JSON.stringify({currency,theme,unrelated:'discard'})),{currency,theme});
for(const text of ['{bad','null','[]','42','"dark"'])equal(decodePreferences(text),{currency:'USD',theme:'system'});
for(const flag of [true,false]){equal(effectiveTheme('light',flag),'light');equal(effectiveTheme('dark',flag),'dark');equal(effectiveTheme('system',flag),flag?'dark':'light');}
const memory=new Map(),storage={getItem:k=>memory.get(k)??null,setItem:(k,v)=>memory.set(k,v)};
equal(readPreferences(storage),{currency:'USD',theme:'system'});equal(savePreferences(storage,{currency:'GBP',theme:'dark'}),true);equal(readPreferences(storage),{currency:'GBP',theme:'dark'});equal(memory.has(STORAGE_KEY),true);
const blocked={getItem(){throw Error('blocked');},setItem(){throw Error('blocked');}};equal(readPreferences(blocked),{currency:'USD',theme:'system'});equal(savePreferences(blocked,{currency:'USD',theme:'light'}),false);equal(readPreferences(null),{currency:'USD',theme:'system'});
equal(currencyPolicy('compound'),{mode:'global'});equal(currencyPolicy('ratio'),{mode:'none'});equal(currencyPolicy('epf'),{mode:'fixed',currency:'INR'});equal(currencyPolicy('mortgage'),{mode:'fixed',currency:'USD'});equal(currencyPolicy('new-engine','global'),{mode:'global'});equal(currencyPolicy('new-engine','fixed','CAD'),{mode:'fixed',currency:'CAD'});equal(currencyPolicy('new-engine','fixed','bad'),{mode:'none'});equal(currencyPolicy('constructor'),{mode:'none'});equal(currencyPolicy('sip','global'),{mode:'fixed',currency:'INR'});
const bootstrap=fs.readFileSync(new URL('../../../public/assets/js/preferences/bootstrap.js',import.meta.url),'utf8');
for(const choice of ['system','light','dark','bad'])for(const dark of [true,false]){
 const doc={documentElement:{dataset:{},style:{}}};
 vm.runInNewContext(bootstrap,{document:doc,window:{matchMedia:()=>({matches:dark})},localStorage:{getItem:()=>JSON.stringify({theme:choice})}});
 equal(doc.documentElement.dataset.rcTheme,effectiveTheme(choice==='bad'?'system':choice,dark));
}
const noStorage={documentElement:{dataset:{},style:{}}};
vm.runInNewContext(bootstrap,{document:noStorage,window:{matchMedia:()=>({matches:true})},localStorage:{getItem(){throw Error('blocked');}}});equal(noStorage.documentElement.dataset.rcTheme,'dark');
console.log(`Global preferences: ${checks} assertions passed.`);

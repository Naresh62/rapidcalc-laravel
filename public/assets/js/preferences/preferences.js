export const STORAGE_KEY='rapidcalc.preferences.v1';
export const CURRENCIES=['USD','GBP','CAD','AUD','EUR','INR','JPY'];
export const THEMES=['system','light','dark'];
const FIXED={epf:'INR',ppf:'INR',sip:'INR',gratuity:'INR',nps:'INR',ssy:'INR',gst:'INR',mortgage:'USD','us-mortgage':'USD'};
export function normalizePreferences(raw){return {currency:CURRENCIES.includes(raw?.currency)?raw.currency:'USD',theme:THEMES.includes(raw?.theme)?raw.theme:'system'};}
export function decodePreferences(text){try{return normalizePreferences(JSON.parse(text));}catch{return normalizePreferences(null);}}
export function effectiveTheme(theme,deviceDark){return theme==='dark'||(theme==='system'&&deviceDark)?'dark':'light';}
export function readPreferences(storage){try{return decodePreferences(storage.getItem(STORAGE_KEY));}catch{return normalizePreferences(null);}}
export function savePreferences(storage,prefs){try{storage.setItem(STORAGE_KEY,JSON.stringify(normalizePreferences(prefs)));return true;}catch{return false;}}
export function currencyPolicy(engine,mode='',fixed='',hasCurrencyField=false){
 if(mode==='fixed'&&CURRENCIES.includes(fixed))return {mode:'fixed',currency:fixed};
 if(Object.hasOwn(FIXED,engine))return {mode:'fixed',currency:FIXED[engine]};
 return {mode:engine==='compound'||mode==='global'||(!mode&&hasCurrencyField)?'global':'none'};
}
function init(){
 const currency=document.querySelector('#rc-global-currency'),theme=document.querySelector('#rc-global-theme');if(!currency||!theme)return;
 let storage;try{storage=window.localStorage;}catch{storage=null;}
 let state=readPreferences(storage),applying=false;const device=window.matchMedia('(prefers-color-scheme: dark)'),html=document.documentElement;
 const root=document.querySelector('#calculator-tool[data-engine]'),local=root?.querySelector('select[name="currency"]'),policy=currencyPolicy(root?.dataset.engine,root?.dataset.currencyMode,root?.dataset.fixedCurrency,Boolean(local));
 const status=document.querySelector('#rc-preferences-status'),temporary=document.querySelector('.rc-pref-save-note');
 if(local&&policy.mode!=='none'){
  const note=document.createElement('p');note.id='rc-global-currency-note';note.className='rc-currency-note';note.textContent=policy.mode==='fixed'?`This calculator uses ${policy.currency}. Global currency applies to other supported calculators.`:'Currency is shared across supported calculators. Amounts are not converted.';
  local.after(note);local.setAttribute('aria-describedby',[local.getAttribute('aria-describedby'),note.id].filter(Boolean).join(' '));
  if(policy.mode==='fixed')for(const option of local.options)option.disabled=option.value!==policy.currency;
 }
 function applyTheme(){const resolved=effectiveTheme(state.theme,device.matches);html.dataset.rcTheme=resolved;html.dataset.rcThemeChoice=state.theme;html.style.colorScheme=resolved;const meta=document.querySelector('meta[name="theme-color"]');if(meta)meta.content=resolved==='dark'?'#111827':'#ffffff';}
 function apply(){
  applyTheme();currency.value=state.currency;theme.value=state.theme;
  if(local&&policy.mode!=='none'){
   const desired=policy.mode==='fixed'?policy.currency:state.currency;
   if([...local.options].some(o=>o.value===desired)&&local.value!==desired){applying=true;local.value=desired;local.dispatchEvent(new Event('change',{bubbles:true}));applying=false;}
  }
  window.dispatchEvent(new CustomEvent('rapidcalc:preferences',{detail:{...state,effectiveTheme:html.dataset.rcTheme}}));
 }
 function persist(message){const saved=savePreferences(storage,state);if(temporary)temporary.hidden=saved;if(status)status.textContent=message+(saved?'':' Changes are temporary because browser storage is unavailable.');apply();}
 currency.addEventListener('change',()=>{if(!CURRENCIES.includes(currency.value))return;state={...state,currency:currency.value};persist(`Currency set to ${state.currency}. Amounts are not converted.`);});
 theme.addEventListener('change',()=>{if(!THEMES.includes(theme.value))return;state={...state,theme:theme.value};persist(`Theme set to ${state.theme}.`);});
 if(local&&policy.mode!=='none')local.addEventListener('change',()=>{
  if(applying)return;
  if(policy.mode==='fixed'){apply();return;}
  if(CURRENCIES.includes(local.value)&&local.value!==state.currency){state={...state,currency:local.value};persist(`Currency set to ${state.currency}. Amounts are not converted.`);}
 });
 const systemChanged=()=>{if(state.theme==='system'){applyTheme();window.dispatchEvent(new CustomEvent('rapidcalc:preferences',{detail:{...state,effectiveTheme:html.dataset.rcTheme}}));}};
 if(device.addEventListener)device.addEventListener('change',systemChanged);else device.addListener(systemChanged);
 window.addEventListener('storage',event=>{if(event.key===STORAGE_KEY||event.key===null){state=decodePreferences(event.key===null?null:event.newValue);apply();}});
 // Native reset restores form defaults. Reapply the shared currency afterwards.
 if(local?.form&&policy.mode!=='none')local.form.addEventListener('reset',()=>setTimeout(apply,0));
 apply();
}
if(typeof document!=='undefined')init();

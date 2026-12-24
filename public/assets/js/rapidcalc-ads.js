// No requests until an active placement is eligible. AdSense tags load once.
let consentGranted=window.rapidcalcAdsConsent===true,googleLoading=null;
const slots=[...document.querySelectorAll('[data-rc-ad]')],media=window.matchMedia('(max-width:720px)');
function google(client){if(!googleLoading)googleLoading=new Promise((resolve,reject)=>{const existing=document.querySelector('script[src*="pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"]');if(existing){resolve();return;}const s=document.createElement('script');s.async=true;s.crossOrigin='anonymous';s.src='https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client='+encodeURIComponent(client);s.onload=resolve;s.onerror=reject;document.head.append(s);});return googleLoading;}
async function mount(slot){if(slot.dataset.loaded)return;const d=slot.dataset;if(d.devices==='mobile'&&!media.matches||d.devices==='desktop'&&media.matches)return;
 if(d.provider!=='banner'&&d.consent!=='provider'&&!consentGranted)return;
 slot.dataset.loaded='true';const content=slot.querySelector('.rc-ad-content');
 if(d.provider==='banner'){const a=document.createElement('a');a.href=d.target;a.target='_blank';a.rel='sponsored noopener noreferrer';const img=document.createElement('img');img.src=d.image;img.alt='Sponsored advertisement';img.loading='lazy';img.referrerPolicy='no-referrer';a.append(img);content.append(a);}
 if(d.provider==='custom'){const frame=document.createElement('iframe');frame.title='Advertisement';frame.setAttribute('sandbox','allow-scripts allow-popups');frame.referrerPolicy='no-referrer';frame.loading='lazy';frame.srcdoc=d.code;content.append(frame);}
 if(d.provider==='adsense'){const ins=document.createElement('ins');ins.className='adsbygoogle';ins.style.display='block';ins.style.width='100%';ins.style.height='100%';ins.dataset.adClient=d.client;ins.dataset.adSlot=d.slot;ins.dataset.adFormat='rectangle';ins.dataset.fullWidthResponsive='true';content.append(ins);try{await google(d.client);if(d.consent!=='provider'&&!consentGranted)return;(window.adsbygoogle=window.adsbygoogle||[]).push({});}catch{slot.dataset.loadError='true';}}
}
function refresh(){for(const slot of slots)mount(slot);}
window.addEventListener('rapidcalc:ads-consent',event=>{consentGranted=event.detail?.granted===true;if(consentGranted)refresh();else for(const slot of slots)if(slot.dataset.consent==='event'&&slot.dataset.provider!=='banner'){slot.querySelector('.rc-ad-content').replaceChildren();delete slot.dataset.loaded;}});
media.addEventListener?.('change',refresh);refresh();

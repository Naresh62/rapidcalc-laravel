/* Native modal drawer. Move existing controls: preserve their state and listeners. */
function init(){
 const header=document.querySelector('.site-header'),inner=header?.querySelector('.header-inner'),nav=inner?.querySelector('.navigation'),prefs=inner?.querySelector('.rc-preferences');
 if(!header||!inner||!nav||header.dataset.rcMobileMenu)return;
 const media=window.matchMedia('(max-width: 850px)'),navAnchor=document.createComment('RapidCalc navigation position'),prefAnchor=document.createComment('RapidCalc preferences position');
 nav.before(navAnchor);if(prefs)prefs.before(prefAnchor);
 const toggle=document.createElement('button');toggle.type='button';toggle.className='rc-mobile-toggle';toggle.setAttribute('aria-label','Open menu');toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-controls','rc-mobile-drawer');
 toggle.innerHTML='<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
 inner.append(toggle);
 const drawer=document.createElement('dialog');drawer.id='rc-mobile-drawer';drawer.className='rc-mobile-drawer';drawer.setAttribute('aria-labelledby','rc-mobile-menu-title');
 drawer.innerHTML='<div class="rc-drawer-heading"><h2 id="rc-mobile-menu-title">Menu</h2><button type="button" class="rc-drawer-close" aria-label="Close menu" autofocus><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button></div><div class="rc-drawer-navigation"></div><div class="rc-drawer-settings"><h3>Preferences</h3><div class="rc-drawer-settings-slot"></div><p class="rc-drawer-note">Currency changes labels only. Amounts are not converted.</p></div>';
 header.append(drawer);const navSlot=drawer.querySelector('.rc-drawer-navigation'),prefSlot=drawer.querySelector('.rc-drawer-settings-slot'),closeButton=drawer.querySelector('.rc-drawer-close');
 let savedOverflow=null;
 function unlock(){if(savedOverflow){document.documentElement.style.overflow=savedOverflow.html;document.body.style.overflow=savedOverflow.body;savedOverflow=null;}}
 function close(){if(drawer.open)drawer.close();unlock();toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open menu');}
 toggle.addEventListener('click',()=>{if(!media.matches)return;if(drawer.open){close();return;}
  drawer.showModal();savedOverflow={html:document.documentElement.style.overflow,body:document.body.style.overflow};document.documentElement.style.overflow='hidden';document.body.style.overflow='hidden';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-label','Close menu');closeButton.focus();
 });
 closeButton.addEventListener('click',close);
 drawer.addEventListener('keydown',event=>{
  if(event.key!=='Tab')return;
  const items=[...drawer.querySelectorAll('a[href],button:not([disabled]),select:not([disabled]),input:not([disabled]),[tabindex="0"]')].filter(el=>el.getClientRects().length>0);
  const first=items[0],last=items.at(-1);if(!first)return;
  if(event.shiftKey&&(document.activeElement===first||!drawer.contains(document.activeElement))){event.preventDefault();last.focus();}
  else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
 });
 drawer.addEventListener('close',()=>{unlock();toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open menu');if(media.matches)toggle.focus();});
 drawer.addEventListener('click',e=>{if(e.target!==drawer)return;const r=drawer.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)close();});
 nav.addEventListener('click',e=>{if(e.target.closest('a')&&media.matches)close();});
 function arrange(){
  close();
  if(media.matches){navSlot.append(nav);nav.classList.remove('rc-nav-open');if(prefs)prefSlot.append(prefs);drawer.querySelector('.rc-drawer-settings').hidden=!prefs;}
  else{navAnchor.after(nav);if(prefs)prefAnchor.after(prefs);}
 }
 // V5 may already have created its old text Menu toggle; hide/remove it only.
 // Its skip link and copy-result features stay untouched. If V5 runs later on
 // mobile, it no longer finds navigation inside .header-inner and skips its menu.
 for(const old of inner.querySelectorAll('.rc-menu'))old.remove();
 header.dataset.rcMobileMenu='v141';if(media.addEventListener)media.addEventListener('change',arrange);else media.addListener(arrange);arrange();
}
if(typeof document!=='undefined')init();

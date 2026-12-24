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
 drawer.innerHTML='<div class="rc-drawer-heading"><h2 id="rc-mobile-menu-title">Explore RapidCalc</h2><button type="button" class="rc-drawer-close" aria-label="Close menu" autofocus><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button></div><div class="rc-category-slot"></div><div class="rc-drawer-navigation"></div><div class="rc-drawer-settings"><h3>Preferences</h3><div class="rc-drawer-settings-slot"></div><p class="rc-drawer-note">Currency changes labels only. Amounts are not converted.</p></div>';
 header.append(drawer);const navSlot=drawer.querySelector('.rc-drawer-navigation'),prefSlot=drawer.querySelector('.rc-drawer-settings-slot'),closeButton=drawer.querySelector('.rc-drawer-close');
 const icons={finance:'M12 3v18M16 7c-1-3-8-3-8 1 0 4 8 1 8 6 0 4-8 4-9 1',math:'M4 5h6M7 2v6M15 5h6M4 15l6 6M10 15l-6 6M15 16h6M15 20h6',health:'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z',everyday:'M4 3h16v18H4zM8 7h8M8 11h2M14 11h2M8 15h2M14 15h2',home:'m3 10 9-7 9 7M5 9v12h14V9M9 21v-7h6v7',guides:'M12 5v16M12 5C8 2 4 3 2 4v15c4-2 7-1 10 2 3-3 6-4 10-2V4c-2-1-6-2-10 1',all:'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z'};
 function icon(name){return '<svg viewBox="0 0 24 24" width="23" height="23" aria-hidden="true" focusable="false"><path d="'+icons[name]+'" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';}
 const categories=document.querySelector('#rc-category-source');
 if(categories){drawer.querySelector('.rc-category-slot').append(categories);categories.hidden=false;for(const slot of categories.querySelectorAll('[data-menu-icon]'))slot.innerHTML=icon(slot.dataset.menuIcon);
  const search=categories.querySelector('#rc-menu-search'),groups=[...categories.querySelectorAll('.rc-category-group')],empty=categories.querySelector('.rc-menu-empty');
  empty.hidden=groups.length>0;
  // V165: initial HTML contains only category links plus compact inert JSON.
  // Read rows only when the visitor expands a category or searches.
  let payload;
  const populated=new WeakSet(),activePath=location.pathname.replace(/\/$/,'');
  function rows(){
   if(payload!==undefined)return payload;
   try{payload=JSON.parse(categories.querySelector('#rc-menu-data')?.textContent||'{}');}
   catch{payload={};}
   return payload;
  }
  function populateGroup(group){
   if(populated.has(group))return;
   populated.add(group);
   const entries=rows()?.[group.dataset.menuGroup];
   if(!Array.isArray(entries))return;
   const list=group.querySelector('ul'),fragment=document.createDocumentFragment();
   for(const row of entries){
    if(!Array.isArray(row)||typeof row[0]!=='string'||typeof row[1]!=='string')continue;
    let url;try{url=new URL(row[1],location.href);}catch{continue;}
    if(!['http:','https:'].includes(url.protocol)||url.username||url.password)continue;
    const li=document.createElement('li'),link=document.createElement('a');
    link.href=url.href;link.textContent=row[0];link.dataset.menuCalculator='';
    if(url.origin===location.origin&&url.pathname.replace(/\/$/,'')===activePath)link.setAttribute('aria-current','page');
    li.append(link);fragment.append(li);
   }
   list.append(fragment);
  }
  for(const group of groups)group.addEventListener('toggle',()=>{if(group.open)populateGroup(group);});
  search.addEventListener('input',()=>{
   const q=search.value.trim().toLowerCase();let total=0;
   for(const group of groups){
    if(q)populateGroup(group);
    let matches=0;
    for(const item of group.querySelectorAll('li')){
     const show=item.textContent.toLowerCase().includes(q);
     item.hidden=!show;if(show)matches++;
    }
    group.hidden=matches===0;group.open=q.length>0&&matches>0;total+=matches;
   }
   empty.hidden=total>0;
  });
 }
 for(const link of nav.querySelectorAll('a')){const path=new URL(link.href).pathname;const name=path.includes('guides')||link.textContent.toLowerCase().includes('guides')?'guides':link.hash||link.textContent.toLowerCase().includes('all calculators')?'all':'home';const slot=document.createElement('span');slot.className='rc-menu-nav-icon';slot.innerHTML=icon(name);link.prepend(slot);}
 let savedOverflow=null;
 function unlock(){if(savedOverflow){document.documentElement.style.overflow=savedOverflow.html;document.body.style.overflow=savedOverflow.body;savedOverflow=null;}}
 function close(){if(drawer.open)drawer.close();unlock();toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open menu');}
 toggle.addEventListener('click',()=>{if(!media.matches)return;if(drawer.open){close();return;}
  drawer.showModal();savedOverflow={html:document.documentElement.style.overflow,body:document.body.style.overflow};document.documentElement.style.overflow='hidden';document.body.style.overflow='hidden';toggle.setAttribute('aria-expanded','true');toggle.setAttribute('aria-label','Close menu');closeButton.focus();
 });
 closeButton.addEventListener('click',close);
 drawer.addEventListener('keydown',event=>{
  if(event.key!=='Tab')return;
  const items=[...drawer.querySelectorAll('summary,a[href],button:not([disabled]),select:not([disabled]),input:not([disabled]),[tabindex="0"]')].filter(el=>el.getClientRects().length>0);
  const first=items[0],last=items.at(-1);if(!first)return;
  if(event.shiftKey&&(document.activeElement===first||!drawer.contains(document.activeElement))){event.preventDefault();last.focus();}
  else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
 });
 drawer.addEventListener('close',()=>{unlock();toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open menu');if(media.matches)toggle.focus();});
 drawer.addEventListener('click',e=>{if(e.target!==drawer)return;const r=drawer.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)close();});
 drawer.addEventListener('click',e=>{if(e.target.closest('a')&&media.matches)close();});
 function arrange(){
  close();
  if(media.matches){navSlot.append(nav);nav.classList.remove('rc-nav-open');if(prefs)prefSlot.append(prefs);drawer.querySelector('.rc-drawer-settings').hidden=!prefs;}
  else{navAnchor.after(nav);if(prefs)prefAnchor.after(prefs);}
 }
 // V5 may already have created its old text Menu toggle; hide/remove it only.
 // Its skip link and copy-result features stay untouched. If V5 runs later on
 // mobile, it no longer finds navigation inside .header-inner and skips its menu.
 for(const old of inner.querySelectorAll('.rc-menu'))old.remove();
 header.dataset.rcMobileMenu='v165';if(media.addEventListener)media.addEventListener('change',arrange);else media.addListener(arrange);arrange();
}
if(typeof document!=='undefined')init();

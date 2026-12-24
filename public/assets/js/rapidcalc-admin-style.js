// Original outline SVGs; keep existing labels, links, form actions and handlers.
const paths={calculator:'M5 2h14v20H5zM8 5h8v4H8zM8 13h1M15 13h1M8 17h1M15 17h1',library:'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',add:'M12 5v14M5 12h14',guides:'M12 5v16M12 5C8 2 4 3 2 4v15c4-2 7-1 10 2 3-3 6-4 10-2V4c-2-1-6-2-10 1',ads:'M3 5h18v14H3zM3 9h18M7 22h10M12 19v3M7 7h.1M10 7h.1',external:'M14 3h7v7M21 3 11 13M10 3H3v18h18v-7',edit:'m16 3 5 5-12 12-6 1 1-6ZM13 6l5 5',save:'M4 3h13l4 4v14H3V3zM7 3v6h10V3M7 21v-8h10v8',back:'m10 5-7 7 7 7M3 12h18',copy:'M9 3h12v14H9zM5 7H3v14h12v-2',logout:'M9 3H3v18h6M14 7l5 5-5 5M7 12h12',clear:'M5 7h14M9 7V3h6v4M7 7l1 14h8l1-14',filter:'M3 4h18l-7 8v8l-4-2v-6z'};
function svg(name){const ns='http://www.w3.org/2000/svg',icon=document.createElementNS(ns,'svg'),path=document.createElementNS(ns,'path');icon.setAttribute('viewBox','0 0 24 24');icon.setAttribute('width','22');icon.setAttribute('height','22');icon.setAttribute('aria-hidden','true');icon.setAttribute('focusable','false');icon.classList.add('rc-admin-outline-icon');for(const [k,v]of Object.entries({d:paths[name]||paths.calculator,fill:'none',stroke:'currentColor','stroke-width':'1.7','stroke-linecap':'round','stroke-linejoin':'round'}))path.setAttribute(k,v);icon.append(path);return icon;}
for(const link of document.querySelectorAll('.side-nav a')){
 const url=new URL(link.href,location.href),p=url.pathname;let name='library';
 if(p.includes('/admin/ads'))name='ads';else if(p.includes('/admin/guides'))name='guides';else if(p.includes('/pages/create'))name='add';else if(!p.startsWith('/admin'))name='external';
 const old=link.querySelector(':scope>span[aria-hidden]');if(old)old.replaceWith(svg(name));else if(!link.querySelector('.rc-admin-outline-icon'))link.prepend(svg(name));
 if(p===location.pathname||(p==='/admin/ads'&&location.pathname.startsWith('/admin/ads/')&&!location.pathname.startsWith('/admin/ads/partnerships'))||(p==='/admin/ads/partnerships'&&location.pathname.startsWith('/admin/ads/partnerships/'))||(p==='/admin/guides'&&location.pathname.startsWith('/admin/guides/'))){link.classList.add('active');link.setAttribute('aria-current','page');}
}
for(const mark of document.querySelectorAll('.brand-mark,.tool-symbol'))mark.replaceChildren(svg('calculator'));
for(const control of document.querySelectorAll('.button')){
 if(control.querySelector('svg'))continue;const text=control.textContent.trim().toLowerCase();let name=null;
 if(text.includes('sign out'))name='logout';else if(text.startsWith('save'))name='save';else if(text.startsWith('preview')||text.startsWith('live'))name='external';else if(text.startsWith('edit'))name='edit';else if(text.includes('add ')||text.startsWith('＋')||text.startsWith('+'))name='add';else if(text.startsWith('back')||text.startsWith('previous')||text==='cancel')name='back';else if(text.startsWith('copy'))name='copy';else if(text.startsWith('remove'))name='clear';else if(text==='apply filters')name='filter';
 if(!name)continue;
 const walk=document.createTreeWalker(control,NodeFilter.SHOW_TEXT);let node;while(node=walk.nextNode())node.nodeValue=node.nodeValue.replace(/[＋↗←→]/g,'').replace(/^\s*\+\s*/,'');
 control.prepend(svg(name));
}

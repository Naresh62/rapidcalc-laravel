const sidebar=document.querySelector('.sidebar'),nav=sidebar?.querySelector('.side-nav');
if(sidebar&&nav&&!document.querySelector('.rc-admin-menu')){
 const button=document.createElement('button');button.type='button';button.className='rc-admin-menu';button.textContent='Menu';
 if(!nav.id)nav.id='rc-admin-mobile-navigation';button.setAttribute('aria-controls',nav.id);button.setAttribute('aria-expanded','false');
 sidebar.querySelector('.brand')?.after(button);
 function close(){nav.classList.remove('rc-admin-nav-open');button.setAttribute('aria-expanded','false');button.textContent='Menu';}
 button.addEventListener('click',()=>{const open=nav.classList.toggle('rc-admin-nav-open');button.setAttribute('aria-expanded',String(open));button.textContent=open?'Close':'Menu';});
 sidebar.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav.classList.contains('rc-admin-nav-open')){close();button.focus();}});
 const media=window.matchMedia('(max-width:900px)');media.addEventListener?.('change',close);
 document.body.classList.add('rc-admin-mobile-enhanced');
}

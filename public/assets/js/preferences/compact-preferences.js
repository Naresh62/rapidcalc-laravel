// Enhance the existing native select. Preserve IDs, option values and listeners.
const select=document.querySelector('#rc-global-theme');
if(select&&!select.closest('.rc-theme-icon-control')){
 const wrap=document.createElement('div');wrap.className='rc-theme-icon-control';select.before(wrap);wrap.append(select);
 const icon=document.createElement('span');icon.className='rc-theme-icon';icon.setAttribute('aria-hidden','true');wrap.append(icon);
 const shapes={light:'M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0',dark:'M20.8 13.2A9 9 0 0 1 10.8 3.2a9 9 0 1 0 10 10Z',system:'M3 4h18v13H3zM8 21h8M12 17v4'};
 function update(){const value=['light','dark','system'].includes(select.value)?select.value:'system',label=value[0].toUpperCase()+value.slice(1);icon.innerHTML='<svg width="22" height="22" viewBox="0 0 24 24" focusable="false"><path d="'+shapes[value]+'" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';select.setAttribute('aria-label','Theme: '+label);select.title='Theme: '+label+' — choose Light, Dark or System';}
 select.addEventListener('change',update);window.addEventListener('rapidcalc:preferences',update);update();
}

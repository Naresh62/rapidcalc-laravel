(() => {
 'use strict';
 const main = document.querySelector('body > main');
 if (main) {
  main.id ||= 'rc-main';
  const skip = document.createElement('a');
  skip.className = 'rc-skip'; skip.href = '#' + main.id; skip.textContent = 'Skip to content';
  document.body.prepend(skip);
 }
 const header = document.querySelector('.header-inner');
 const nav = header?.querySelector('.navigation');
 if (nav) {
  nav.id ||= 'rc-navigation';
  const toggle = document.createElement('button');
  toggle.type = 'button'; toggle.className = 'rc-menu'; toggle.textContent = 'Menu';
  toggle.setAttribute('aria-controls', nav.id); toggle.setAttribute('aria-expanded', 'false');
  header.insertBefore(toggle, nav); header.classList.add('rc-nav-enhanced');
  const close = () => { nav.classList.remove('rc-nav-open'); toggle.setAttribute('aria-expanded','false'); };
  toggle.addEventListener('click', () => {const open = toggle.getAttribute('aria-expanded') !== 'true'; toggle.setAttribute('aria-expanded', String(open)); nav.classList.toggle('rc-nav-open', open);});
  nav.addEventListener('click', e => {if(e.target.closest('a')) close();});
  header.addEventListener('keydown', e => {if(e.key==='Escape' && toggle.getAttribute('aria-expanded')==='true'){close();toggle.focus();}});
  nav.querySelectorAll('a').forEach(a => {if(a.href === location.href && !a.hash) a.setAttribute('aria-current','page');});
 }
 const result = document.getElementById('calc-result');
 if (result) {
  const panel = result.closest('.result-panel');
  if (!panel) return;
  const actions = document.createElement('div'); actions.className='rc-result-actions';
  const copy = document.createElement('button'); copy.type='button'; copy.className='rc-copy-result'; copy.textContent='Copy result';
  const status = document.createElement('span'); status.className='rc-copy-status';status.setAttribute('role','status');
  actions.append(copy,status); panel.append(actions);
  const available = () => {const error=document.getElementById('calc-error');return result.textContent.trim() && !['—','–','-'].includes(result.textContent.trim()) && (!error || error.hidden || !error.textContent.trim());};
  const update = () => {copy.disabled=!available();status.textContent='';};
  const observer=new MutationObserver(update);observer.observe(result,{subtree:true,childList:true,characterData:true});const error=document.getElementById('calc-error');if(error)observer.observe(error,{subtree:true,childList:true,characterData:true,attributes:true,attributeFilter:['hidden']});update();
  copy.addEventListener('click',async () => {if(!available())return;try{await navigator.clipboard.writeText((document.querySelector('.page-head h1')?.textContent.trim() || 'Result')+': '+result.textContent.trim());status.textContent='Result copied.';}catch{status.textContent='Select the result text to copy it.';const range=document.createRange();range.selectNodeContents(result);const selection=window.getSelection();selection.removeAllRanges();selection.addRange(range);}});
 }
})();

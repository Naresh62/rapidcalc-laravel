import {evaluateExpression,displayNumber} from './engine.js?v=157';
import {entryDisplay} from './entry-display.js?v=1572';
const root=document.getElementById('home-calculator');
if(root){
const screen=document.getElementById('hc-display'),expression=document.getElementById('hc-expression'),status=document.getElementById('hc-status'),history=document.getElementById('hc-history');let text='',completed=false,lastResult=null;const recent=[];const copy=document.getElementById('hc-copy');
const pretty=s=>s.replaceAll('*','×').replaceAll('/','÷').replaceAll('pi','π');
function render(){expression.textContent=text?pretty(text):'Ready to calculate';screen.textContent=entryDisplay(text);lastResult=null;copy.disabled=true;status.textContent='';}
function renderHistory(){history.replaceChildren();if(!recent.length){const li=document.createElement('li');li.className='hc-history-empty';li.textContent='No calculations yet.';history.append(li);}recent.forEach((item,index)=>{const li=document.createElement('li'),button=document.createElement('button'),eq=document.createElement('span'),result=document.createElement('strong');button.type='button';button.className='hc-reuse';button.dataset.hcHistoryIndex=String(index);button.setAttribute('aria-label',`Reuse ${pretty(item.text)} equals ${item.value}`);eq.textContent=pretty(item.text)+' =';result.textContent=item.value;button.append(eq,result);li.append(button);history.append(li);});const count=document.getElementById('hc-history-count');if(count)count.textContent=String(recent.length);}
history.addEventListener('click',event=>{const button=event.target.closest('[data-hc-history-index]');if(!button)return;const item=recent[Number(button.dataset.hcHistoryIndex)];if(!item)return;text=item.text;completed=false;render();status.textContent='Calculation restored. Edit it or press equals.';});
function key(key){
if(text.length>=250&&!['AC','back','='].includes(key)){status.textContent='Expression limit reached. Delete a character or clear.';return;}
if(key==='AC'){text='';completed=false;render();return;}
if(key==='back'){text=text.slice(0,-1);completed=false;render();return;}
if(key==='='){if(/[+*/^\-]+$/.test(text)){lastResult=null;copy.disabled=true;status.textContent='Enter the next number.';return;}try{lastResult=evaluateExpression(text||'0');const value=displayNumber(lastResult);screen.textContent=value;expression.textContent=pretty(text||'0')+' =';recent.unshift({text:text||'0',value});recent.splice(8);renderHistory();completed=true;copy.disabled=false;status.textContent='Calculation complete.';}catch(e){lastResult=null;completed=false;screen.textContent='—';copy.disabled=true;status.textContent=e.message;}return;}
if(['sqrt','square','sin','cos','log','ln','inv','neg'].includes(key)){const wrapped=`${key}(${text||'0'})`;if(wrapped.length>256){status.textContent='Expression limit reached.';return;}text=wrapped;completed=false;render();return;}
if(/^[+\-*/^]$/.test(key)){
 if(completed&&lastResult!==null)text=String(lastResult);completed=false;
 if(!text){text=key==='-'?'-':'0'+key;}else if(/[+*/^]$/.test(text)&&key!=='-')text=text.slice(0,-1)+key;else text+=key;
}else{
 if(completed&&key==='%'&&lastResult!==null){text=String(lastResult);completed=false;}
 if(completed){text='';completed=false;}
 if(key==='pi'){if(/[\d)%]$/.test(text)||text.endsWith('pi'))text+='*';text+='pi';}
 else if(key==='('){if(/[\d)%]$/.test(text)||text.endsWith('pi'))text+='*';text+='(';}
 else if(key===')'||key==='%')text+=key;
 else if(/^[\d.]$/.test(key)){
  const tail=text.match(/(?:\d*\.?\d*)(?:e[+-]?\d*)?$/i)?.[0]??'';
  if(key==='.'&&tail.includes('.'))return;
  if(text==='0'&&key!=='.')text=key;else text+=key;
 }else return;
}
if(text.length>256){text=text.slice(0,256);status.textContent='Expression limit reached.';return;}
render();
}
root.addEventListener('click',event=>{const button=event.target.closest('[data-hc-key]');if(button)key(button.dataset.hcKey);});
root.addEventListener('keydown',event=>{if(event.altKey||event.ctrlKey||event.metaKey||event.target.closest('summary'))return;let action=null;if(/^[\d.+\-*/^()%]$/.test(event.key))action=event.key;if(event.key==='Enter'||event.key==='='){if(event.target.closest('button')&&!event.target.hasAttribute('data-hc-key'))return;action='=';}if(event.key==='Escape')action='AC';if(event.key==='Backspace')action='back';if(action!==null){event.preventDefault();key(action);}});
document.getElementById('hc-scientific-toggle').addEventListener('click',event=>{const panel=document.getElementById('hc-scientific');panel.hidden=!panel.hidden;event.currentTarget.setAttribute('aria-expanded',String(!panel.hidden));event.currentTarget.textContent=panel.hidden?'Scientific mode':'Basic mode';});
document.getElementById('hc-clear-history').addEventListener('click',()=>{recent.length=0;renderHistory();status.textContent='History cleared.';});
document.getElementById('hc-copy').addEventListener('click',async()=>{try{if(!completed||lastResult===null)throw Error('Press equals to finish the calculation first.');const value=displayNumber(lastResult);if(!navigator.clipboard?.writeText)throw Error('Clipboard unavailable. Select and copy the displayed result.');await navigator.clipboard.writeText(value);status.textContent='Result copied.';}catch(e){status.textContent=e.message;}});
render();
}

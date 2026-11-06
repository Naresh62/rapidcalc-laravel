(()=>{
const search=document.getElementById('home-search');if(!search)return;
const tools=[...document.querySelectorAll('[data-home-tool]')],buttons=[...document.querySelectorAll('[data-home-category]')],empty=document.getElementById('home-empty'),status=document.getElementById('home-search-status');let category='all';
function update(){const query=search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);let count=0;for(const tool of tools){const show=(category==='all'||tool.dataset.category===category)&&query.every(term=>tool.dataset.search.includes(term));tool.hidden=!show;if(show)count++;}empty.hidden=count!==0;status.textContent=`Showing ${count} of ${tools.length} calculators`;for(const button of buttons){const active=button.dataset.homeCategory===category;button.classList.toggle('active',active);button.setAttribute('aria-pressed',String(active));}}
search.addEventListener('input',update);for(const button of buttons)button.addEventListener('click',()=>{category=button.dataset.homeCategory;update();});document.getElementById('home-clear')?.addEventListener('click',()=>{search.value='';category='all';update();search.focus();});update();
})();

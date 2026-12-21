/* GasPrint | Bagian Naila */
const menu=document.querySelector('#menu'),nav=document.querySelector('nav');
menu.onclick=()=>menu.setAttribute('aria-expanded',nav.classList.toggle('open'));
nav.onclick=()=>{nav.classList.remove('open');menu.setAttribute('aria-expanded','false')};
document.querySelectorAll('[data-dialog]').forEach(el=>el.onclick=()=>document.getElementById(el.dataset.dialog).showModal());
document.querySelectorAll('dialog').forEach(d=>{
 d.querySelector('.close').onclick=()=>d.close();
 d.onclick=e=>{if(e.target===d&& !d.matches(':hover'))d.close()};
});
const watch=new IntersectionObserver(entries=>entries.forEach(e=>e.target.classList.toggle('lit',e.isIntersecting)),{threshold:.7});
document.querySelectorAll('.service,.giant').forEach(el=>watch.observe(el));
document.querySelectorAll('.service').forEach(row=>row.onpointermove=e=>row.style.setProperty('--x',100*(1-(e.clientX-row.getBoundingClientRect().left)/row.clientWidth)+'%'));
const map=document.querySelector('.map');
if(map){
 let timer;
 map.onwheel=e=>{
 if(e.ctrlKey){map.click();return}
 map.classList.add('hint');clearTimeout(timer);timer=setTimeout(()=>map.classList.remove('hint'),1200)
 };
 map.onclick=()=>{
 const frame=map.querySelector('iframe');
 if(!frame.src){frame.src=frame.dataset.src;map.classList.add('live');map.classList.remove('hint')}
 };
}

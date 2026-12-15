(() => {
const $=s=>document.querySelector(s)
const icon=n=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+['<path d="M4 3h4l2 5-3 2q2 5 7 7l2-3 5 2v4Q5 23 3 5Z"/>','<path d="M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.6"/>','<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>','<rect x="2" y="5" width="20" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>','<path d="M5 19 19 5M6 5h13v13"/>'][n]+'</svg>';
$('.call').insertAdjacentHTML('afterbegin',icon(0))
const mode=$('#mode')
function theme(light){
document.body.classList.toggle('light',light)
mode.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">'+(light?'<path d="M21 13A9 9 0 1 1 11 3a8 8 0 0 0 10 10Z"/>':'<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>')+'</svg>'
mode.title=light?'Dunklen Modus aktivieren':'Hellen Modus aktivieren';mode.setAttribute('aria-label',mode.title)
try{localStorage.setItem('city-mode',light?'light':'dark')}catch{}
}
let pref;try{pref=localStorage.getItem('city-mode')}catch{}
theme((new URLSearchParams(location.search).get('mode')||pref)==='light')
mode.onclick=()=>{theme(!document.body.classList.contains('light'));history.replaceState(null,'',location.pathname+location.search.replace(/([?&])mode=(dark|light)(&|$)/,(_,a,b,c)=>c?a:"")+location.hash)}
function menu(open){$('#nav').classList.toggle('open',open);$('#menu').setAttribute('aria-expanded',open)}
document.querySelector("#menu").onclick=()=>menu(!document.querySelector("#nav").classList.contains("open"));document.querySelector("#nav").onclick=()=>menu(false)
document.addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)})
const rows=document.querySelectorAll('.row'), images=document.querySelectorAll('.gallery img')
rows.forEach((row,i)=>{
  const select=()=>images.forEach((img,j)=>img.classList.toggle('selected',j===i))
  row.addEventListener('mouseenter',select)
  row.addEventListener('focus',select)
})
})()

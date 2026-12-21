
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
$('.menu-btn')?.addEventListener('click',()=>$('.links').classList.toggle('open'));
const io=new IntersectionObserver(es=>es.forEach(e=>e.isIntersecting&&e.target.classList.add('in')),{threshold:.12});
$$('.reveal').forEach(el=>io.observe(el));
let cat='All';
function filterMenu(){
  const q=($('#menuSearch')?.value||'').toLowerCase();let shown=0;
  $$('.item').forEach(it=>{
    const ok=(cat==='All'||it.dataset.cat===cat)&&it.textContent.toLowerCase().includes(q);
    it.style.display=ok?'':'none';if(ok)shown++;
  });
  const e=$('#menuEmpty');if(e)e.style.display=shown?'none':'block';
}
$$('.chip').forEach(c=>c.addEventListener('click',()=>{$$('.chip').forEach(x=>x.classList.remove('active'));c.classList.add('active');cat=c.dataset.cat;filterMenu();}));
$('#menuSearch')?.addEventListener('input',filterMenu);

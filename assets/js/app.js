(function(){
'use strict';
var $=function(s){return document.querySelector(s);};
var db=CafeDB.load(localStorage);
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function toast(msg){var t=$('#toast');t.textContent=msg;t.classList.add('show');setTimeout(function(){t.classList.remove('show');},3600);}
$('#menuBtn').addEventListener('click',function(){$('#navLinks').classList.toggle('open');});
document.querySelectorAll('#navLinks a').forEach(function(a){a.addEventListener('click',function(){$('#navLinks').classList.remove('open');});});
/* settings */
var s=db.settings;
$('#heroTagline').textContent=s.tagline;$('#hoursText').textContent=s.hours;$('#addressText').textContent=s.address;
var phone=/X{3,}/.test(s.phone||'')?'':s.phone;
$('#phoneText').textContent=phone||'—';$('#emailText').textContent=s.email;
$('#footContact').innerHTML=esc(s.address)+(phone?'<br>'+esc(phone):'')+'<br>'+esc(s.email)+'<br>'+esc(s.hours);
$('#year').textContent=new Date().getFullYear();
var h=new Date().getHours();
$('#openBadge').textContent=(h>=7&&h<22)?'☀ Open now · till 10 PM':'🌙 Opens 7 AM';
/* menu */
var activeCat='All';
function renderChips(){
 var cats=['All'].concat(db.categories);
 $('#menuChips').innerHTML=cats.map(function(c){return '<button type="button" class="chip'+(c===activeCat?' active':'')+'" data-cat="'+esc(c)+'">'+esc(c)+'</button>';}).join('');
 document.querySelectorAll('#menuChips .chip').forEach(function(b){b.addEventListener('click',function(){activeCat=b.dataset.cat;renderChips();renderMenu();});});
}
function renderMenu(){
 var items=CafeDB.filterMenu(db,$('#menuSearch').value,activeCat);
 $('#menuList').innerHTML=items.map(function(m){
  return '<article class="dish'+(m.available?'':' soldout')+'"><div><h3>'+esc(m.name)+(m.tag?'<span class="tag">'+esc(m.tag)+'</span>':'')+(m.available?'':'<span class="tag">Sold out</span>')+'</h3><p>'+esc(m.desc)+'</p><p style="font-size:12px;letter-spacing:.14em;text-transform:uppercase">'+esc(m.category)+'</p></div><div class="price">Rs '+Number(m.price).toLocaleString('en-IN')+'</div></article>';
 }).join('');
 $('#menuEmpty').hidden=items.length>0;
}
$('#menuSearch').addEventListener('input',renderMenu);
renderChips();renderMenu();
/* gallery */
$('#galleryGrid').innerHTML=db.gallery.map(function(g){return '<div class="tile tone-'+esc(g.tone||'a')+' reveal"><span>'+esc(g.title)+'</span></div>';}).join('');
/* reservation */
var today=new Date();$('#rDate').min=today.toISOString().slice(0,10);
$('#reserveForm').addEventListener('submit',function(ev){
 ev.preventDefault();
 var r=CafeDB.addReservation(db,{name:$('#rName').value.trim(),phone:$('#rPhone').value.trim(),date:$('#rDate').value,time:$('#rTime').value,guests:$('#rGuests').value,area:$('#rArea').value,note:$('#rNote').value.trim()});
 CafeDB.save(localStorage,db);
 var box=$('#reserveResult');box.hidden=false;
 box.innerHTML='✅ <b>Table reserved, '+esc(r.name)+'!</b><br>Reference: <b>'+esc(r.reference)+'</b> · '+esc(r.date)+' at '+esc(r.time)+' · '+esc(r.guests)+' guest(s), '+esc(r.area)+'.<br>Show this reference when you arrive.';
 toast('Reservation confirmed · '+r.reference);
 ev.target.reset();$('#rDate').min=today.toISOString().slice(0,10);
});
/* feedback */
$('#feedbackForm').addEventListener('submit',function(ev){
 ev.preventDefault();
 CafeDB.addFeedback(db,{name:$('#fName').value.trim(),contact:$('#fContact').value.trim(),message:$('#fMsg').value.trim()});
 CafeDB.save(localStorage,db);ev.target.reset();toast('Message sent — thank you! ☕');
});
/* reveal */
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)e.target.classList.add('in');});},{threshold:.1});
document.querySelectorAll('.reveal').forEach(function(el){io.observe(el);});
})();

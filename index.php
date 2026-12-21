<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf_ok(){return isset($_POST['csrf'])&&hash_equals($_SESSION['csrf']??'',$_POST['csrf']);}
$config=file_exists(__DIR__.'/config/config.php')?require __DIR__.'/config/config.php':[];
$pdo=null;
if(!empty($config['db_name'])){
  try{$pdo=new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}
  catch(Throwable $ex){$pdo=null;}
}
$seed=json_decode(file_get_contents(__DIR__.'/data/seed.json'),true)?:[];
$items=$seed;$demo=!$pdo;
if($pdo){
  try{$rows=$pdo->query("SELECT c.name category,m.name,m.description,m.price FROM menu_items m JOIN categories c ON c.id=m.category_id WHERE m.is_available=1 ORDER BY c.sort_order,m.id")->fetchAll(PDO::FETCH_ASSOC);
  if($rows)$items=$rows;}catch(Throwable $ex){}
}
$notice='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){
  if(($_POST['form']??'')==='reservation'){
    $name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$guests=(int)($_POST['guests']??0);
    $date=$_POST['date']??'';$time=$_POST['time']??'';
    if($name===''||!preg_match('/^[0-9+\s-]{7,20}$/',$phone)||$guests<1||$guests>30||strtotime($date)<strtotime(date('Y-m-d'))||!$time){
      $error='Please check your reservation details.';
    }else{
      $ref='PC-'.strtoupper(bin2hex(random_bytes(3)));
      if($pdo){$st=$pdo->prepare("INSERT INTO reservations(reference,name,phone,email,guests,reserve_date,reserve_time,note) VALUES(?,?,?,?,?,?,?,?)");
        $st->execute([$ref,$name,$phone,trim($_POST['email']??''),$guests,$date,$time,trim($_POST['note']??'')]);}
      $notice="Reservation received. Your reference is $ref. We will confirm by phone.".($demo?' (Demo mode: database not connected, nothing was saved.)':'');
    }
  }
  if(($_POST['form']??'')==='feedback'){
    $name=trim($_POST['name']??'');$msg=trim($_POST['message']??'');
    if($name===''||strlen($msg)<5){$error='Please write your name and a short message.';}
    else{if($pdo){$st=$pdo->prepare("INSERT INTO feedback(name,email,message) VALUES(?,?,?)");$st->execute([$name,trim($_POST['email']??''),$msg]);}
      $notice='Thank you for your message.'.($demo?' (Demo mode: nothing was saved.)':'');}
  }
}
$cats=[];foreach($items as $i){if(!in_array($i['category'],$cats))$cats[]=$i['category'];}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pokhara Cafe — Specialty Coffee in Lakeside, Pokhara</title>
<meta name="description" content="Pokhara Cafe, a white-themed specialty cafe on Lakeside Road, Pokhara. Coffee, bakery, meals and calm lake-side moments, daily 7 AM to 10 PM.">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=20261221b"></head><body>
<header class="topbar"><div class="wrap nav">
<a class="logo" href="#top"><span class="logo-mark">P</span><span>POKHARA CAFE<small>LAKESIDE · POKHARA</small></span></a>
<button class="menu-btn" aria-label="Menu">☰</button>
<nav class="links"><a href="#about">About</a><a href="#menu">Menu</a><a href="#gallery">Gallery</a><a href="#contact">Contact</a><a class="btn small" href="#reserve">Reserve a table</a></nav>
</div></header>
<main id="top">
<section class="hero"><div class="wrap hero-grid">
<div><p class="eyebrow">Specialty coffee · Lakeside, Pokhara</p>
<h1>Slow mornings, <em>beautiful coffee.</em></h1>
<p class="lead">A calm, white-themed specialty cafe on Lakeside Road — fresh espresso, warm bakery, honest meals and space to breathe by the lake.</p>
<div class="hero-cta"><a class="btn" href="#menu">Explore the menu</a><a class="btn ghost" href="#reserve">Reserve a table</a></div>
<div class="facts"><div><b>7 AM – 10 PM</b><span>Open daily</span></div><div><b>Lakeside</b><span>Ward 6, Pokhara</span></div><div><b>Fresh daily</b><span>Bakery &amp; brews</span></div></div></div>
<div class="hero-art reveal"><span class="badge">☀ Open today till 10 PM</span><div class="hero-card"><h3>Your table by the lake is waiting.</h3><p>Espresso, cold brew, croissants and quiet corners — made fresh through the day.</p></div></div>
</div></section>
<section id="about"><div class="wrap about-grid">
<div class="about-art reveal">🌿</div>
<div class="reveal"><p class="eyebrow">Our story</p><h2 style="font-size:42px;margin:10px 0">A minimalist sanctuary in the heart of Lakeside</h2>
<p style="color:var(--muted)">Pokhara Cafe began with a simple idea: great coffee, natural light and unhurried time. Whether you are starting a trek, finishing work, or watching the lake change colour, there is a seat here for you.</p>
<div class="cards" style="grid-template-columns:1fr 1fr;margin-top:26px">
<div class="card"><div class="icon">☕</div><h3>Specialty coffee</h3><p>Carefully brewed espresso, pour-overs and cold brew.</p></div>
<div class="card"><div class="icon">🥐</div><h3>Fresh bakery</h3><p>Croissants and cakes baked every morning.</p></div></div></div>
</div></section>
<section class="menu-sec" id="menu"><div class="wrap">
<div class="sec-head"><p class="eyebrow">Menu</p><h2>Made fresh, priced honestly</h2><p>Search or filter by category. Sample prices — the cafe updates them from the admin panel.</p></div>
<div class="menu-tools"><input class="search" id="menuSearch" type="search" placeholder="Search cappuccino, croissant, pasta…"></div>
<div class="chips"><button class="chip active" data-cat="All">All</button><button class="chip" data-cat="Hot Coffee">Hot Coffee</button><button class="chip" data-cat="Cold Coffee">Cold Coffee</button><button class="chip" data-cat="Espresso Collection">Espresso Collection</button><button class="chip" data-cat="Tea and Special Drinks">Tea and Special Drinks</button><button class="chip" data-cat="Milkshakes and Refreshments">Milkshakes and Refreshments</button><button class="chip" data-cat="Bakery and Desserts">Bakery and Desserts</button><button class="chip" data-cat="Snacks">Snacks</button><button class="chip" data-cat="Main Course and Meals">Main Course and Meals</button></div>
<div class="menu-list"><?php foreach($items as $i):?><article class="dish" data-cat="<?=e($i['category'])?>"><div><h3><?=e($i['name'])?></h3><p><?=e($i['description'])?></p></div><div class="price">Rs <?=e(number_format((float)$i['price']))?></div></article><?php endforeach;?></div>
<p id="menuEmpty" style="display:none;color:#cbb99f">Nothing matches that search yet — try another word.</p>
</div></section>
<section id="gallery"><div class="wrap">
<div class="sec-head"><p class="eyebrow">Gallery</p><h2>Moments at Pokhara Cafe</h2><p>Real photos can be added from the admin panel; these tiles are placeholders for the design.</p></div>
<div class="gallery"><div class="tile tone-a"><span>Morning espresso</span></div><div class="tile tone-d"><span>Lake-side seats</span></div><div class="tile tone-c"><span>Fresh bakery</span></div><div class="tile tone-f"><span>Golden hour</span></div><div class="tile tone-b"><span>Latte art</span></div><div class="tile tone-e"><span>Cold brew bar</span></div></div>
</div></section>
<section id="reserve" style="background:var(--paper)"><div class="wrap reserve-grid">
<div class="reveal"><p class="eyebrow">Reservations</p><h2 style="font-size:42px;margin:10px 0">Reserve your table</h2>
<p style="color:var(--muted)">Tell us when, and we will keep a table ready. You get a booking reference instantly; we confirm by phone.</p>
<p style="margin-top:20px"><b>Open daily</b> · 7:00 AM – 10:00 PM<br><b>Find us</b> · Lakeside Road, Ward 6, Pokhara 33700, Nepal</p></div>
<form class="panel" method="post" action="#reserve"><?php if($notice):?><div class="notice"><?=e($notice)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="form" value="reservation">
<label>Your name</label><input name="name" required maxlength="120">
<div class="grid2"><div><label>Phone</label><input name="phone" required placeholder="98XXXXXXXX"></div>
<div><label>Email (optional)</label><input name="email" type="email"></div></div>
<div class="grid2"><div><label>Date</label><input name="date" type="date" required></div>
<div><label>Time</label><input name="time" type="time" min="07:00" max="21:30" required></div></div>
<label>Guests</label><input name="guests" type="number" min="1" max="30" value="2" required>
<label>Note (optional)</label><textarea name="note" placeholder="Window seat, birthday, quiet corner…"></textarea>
<button class="btn small" style="margin-top:20px;width:100%">Request reservation</button></form>
</div></section>
<section id="contact"><div class="wrap reserve-grid">
<div class="reveal"><p class="eyebrow">Contact</p><h2 style="font-size:42px;margin:10px 0">Say hello</h2>
<p style="color:var(--muted)">Questions, events, or feedback — write to us.</p>
<p style="margin-top:18px"><b>Email</b> · hello@pokharacafe.com<br><b>Address</b> · Lakeside Road, Ward 6, Pokhara<br><b>Hours</b> · Daily 7:00 AM – 10:00 PM</p></div>
<form class="panel" method="post" action="#contact"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="form" value="feedback">
<label>Your name</label><input name="name" required maxlength="120">
<label>Email</label><input name="email" type="email">
<label>Message</label><textarea name="message" required></textarea>
<button class="btn" style="margin-top:20px;width:100%">Send message</button></form>
</div></section>
</main>
<footer><div class="wrap"><div class="foot">
<div><h3>Pokhara Cafe</h3><p>Specialty coffee and calm moments on Lakeside Road, Pokhara. Open daily 7 AM – 10 PM.</p></div>
<div><h3>Explore</h3><a href="#about">About</a><a href="#menu">Menu</a><a href="#gallery">Gallery</a><a href="#reserve">Reservations</a></div>
<div><h3>Visit</h3><a href="#contact">Contact</a><a href="admin.php">Admin</a><p>Lakeside Road, Ward 6<br>Pokhara 33700, Nepal</p></div>
</div><p style="margin-top:34px;font-size:13px">© Pokhara Cafe. Sample menu prices shown for design; please confirm in cafe.</p></div></footer>
<script>
document.querySelector('.menu-btn').addEventListener('click',function(){document.querySelector('.links').classList.toggle('open')});
var cat='All';
function filt(){var q=document.getElementById('menuSearch').value.toLowerCase();document.querySelectorAll('.dish').forEach(function(d){d.style.display=((cat==='All'||d.dataset.cat===cat)&&d.textContent.toLowerCase().includes(q))?'':'none';});}
document.querySelectorAll('.chip').forEach(function(b){b.addEventListener('click',function(){cat=b.dataset.cat;document.querySelectorAll('.chip').forEach(function(x){x.classList.toggle('active',x===b);});filt();});});
document.getElementById('menuSearch').addEventListener('input',filt);
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)e.target.classList.add('in');});},{threshold:.1});
document.querySelectorAll('.reveal').forEach(function(el){io.observe(el);});
</script></body></html>
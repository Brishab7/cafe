<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
$config=file_exists(__DIR__.'/config/config.php')?require __DIR__.'/config/config.php':[];
$pdo=null;
if(!empty($config['db_name'])){
  try{$pdo=new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}
  catch(Throwable $ex){$pdo=null;}
}
$msg='';
if(isset($_GET['logout'])){session_destroy();header('Location: admin.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'&&hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){
  if(($_POST['action']??'')==='login'){
    $user=trim($_POST['username']??'');$pass=$_POST['password']??'';$ok=false;
    if($pdo){$st=$pdo->prepare("SELECT password_hash FROM admin_users WHERE username=?");$st->execute([$user]);
      $hash=$st->fetchColumn();$ok=$hash&&password_verify($pass,$hash);}
    elseif(!empty($config['admin_password_hash'])){$ok=password_verify($pass,$config['admin_password_hash']);}
    if($ok){session_regenerate_id(true);$_SESSION['admin']=true;}else{$msg='Wrong username or password.';}
  }
  if(!empty($_SESSION['admin'])&&$pdo){
    $a=$_POST['action']??'';
    if($a==='add_item'){$st=$pdo->prepare("INSERT INTO menu_items(category_id,name,description,price) VALUES(?,?,?,?)");
      $st->execute([(int)$_POST['category_id'],trim($_POST['name']),trim($_POST['description']),(float)$_POST['price']]);$msg='Menu item added.';}
    if($a==='delete_item'){$st=$pdo->prepare("DELETE FROM menu_items WHERE id=?");$st->execute([(int)$_POST['id']]);$msg='Menu item deleted.';}
    if($a==='reservation_status'){$st=$pdo->prepare("UPDATE reservations SET status=? WHERE id=?");
      $st->execute([in_array($_POST['status'],['pending','confirmed','cancelled'])?$_POST['status']:'pending',(int)$_POST['id']]);$msg='Reservation updated.';}
    if($a==='add_gallery'){$st=$pdo->prepare("INSERT INTO gallery(title,image_path) VALUES(?,?)");
      $st->execute([trim($_POST['title']),trim($_POST['image_path'])]);$msg='Gallery photo added.';}
    if($a==='save_setting'){$st=$pdo->prepare("INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
      $st->execute([trim($_POST['key']),trim($_POST['value'])]);$msg='Setting saved.';}
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pokhara Cafe Admin</title><link rel="stylesheet" href="assets/css/style.css?v=20261221b"></head><body>
<main class="wrap" style="padding:48px 0">
<h1 style="font-size:40px">Pokhara Cafe Admin</h1>
<?php if($msg):?><div class="notice" style="margin:18px 0"><?=e($msg)?></div><?php endif;?>
<?php if(empty($_SESSION['admin'])):?>
<form class="card" method="post" style="max-width:440px;margin-top:24px">
<input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="login">
<label>Username</label><input name="username" required autocomplete="username">
<label>Password</label><input name="password" type="password" required autocomplete="current-password">
<button class="btn gold" style="margin-top:20px;width:100%">Log in</button>
<?php if(!$pdo&&empty($config['admin_password_hash'])):?><p style="color:var(--muted);margin-top:14px">Setup needed: copy <code>config/config.example.php</code> to <code>config/config.php</code>, import <code>database.sql</code>, and create an admin user. See README.</p><?php endif;?>
</form>
<?php else:?>
<p style="margin:14px 0"><a class="btn ghost" href="index.php">View website</a> <a class="btn" href="admin.php?logout=1">Log out</a></p>
<?php if(!$pdo):?><div class="notice error">Database not connected — connect MySQL in config/config.php to manage menu and reservations.</div>
<?php else:
$cats=$pdo->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll(PDO::FETCH_ASSOC);
$items=$pdo->query("SELECT m.*,c.name cat FROM menu_items m JOIN categories c ON c.id=m.category_id ORDER BY c.sort_order,m.id")->fetchAll(PDO::FETCH_ASSOC);
$res=$pdo->query("SELECT * FROM reservations ORDER BY reserve_date DESC,id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
$fb=$pdo->query("SELECT * FROM feedback ORDER BY id DESC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
?>
<section style="padding:30px 0"><h2>Menu items</h2>
<form class="card" method="post" style="margin:18px 0"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="add_item">
<div class="row"><div><label>Category</label><select name="category_id"><?php foreach($cats as $c):?><option value="<?=e($c['id'])?>"><?=e($c['name'])?></option><?php endforeach;?></select></div>
<div><label>Name</label><input name="name" required></div></div>
<div class="row"><div><label>Description</label><input name="description"></div>
<div><label>Price (Rs)</label><input name="price" type="number" step="1" min="0" required></div></div>
<button class="btn gold" style="margin-top:16px">Add item</button></form>
<?php foreach($items as $i):?><div class="card" style="margin:10px 0;display:flex;justify-content:space-between;gap:14px;align-items:center">
<span><b><?=e($i['name'])?></b> · <?=e($i['cat'])?> · Rs <?=e(number_format((float)$i['price']))?></span>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="delete_item">
<input type="hidden" name="id" value="<?=e($i['id'])?>"><button class="btn ghost">Delete</button></form></div><?php endforeach;?>
</section>
<section style="padding:30px 0"><h2>Reservations</h2>
<?php if(!$res):?><p style="color:var(--muted)">No reservations yet.</p><?php endif;?>
<?php foreach($res as $r):?><div class="card" style="margin:10px 0"><b><?=e($r['reference'])?></b> · <?=e($r['name'])?> · <?=e($r['phone'])?> ·
<?=e($r['guests'])?> guests · <?=e($r['reserve_date'])?> <?=e(substr($r['reserve_time'],0,5))?> · <b><?=e($r['status'])?></b>
<form method="post" style="display:inline-flex;gap:8px;margin-left:12px"><input type="hidden" name="csrf" value="<?=e(csrf())?>">
<input type="hidden" name="action" value="reservation_status"><input type="hidden" name="id" value="<?=e($r['id'])?>">
<select name="status"><option>pending</option><option>confirmed</option><option>cancelled</option></select><button class="btn ghost">Save</button></form></div><?php endforeach;?>
</section>
<section style="padding:30px 0"><h2>Gallery &amp; settings</h2>
<form class="card" method="post" style="margin:18px 0"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="add_gallery">
<label>Photo title</label><input name="title"><label>Image path (e.g. uploads/gallery/photo.jpg)</label><input name="image_path" required>
<button class="btn gold" style="margin-top:16px">Add photo</button></form>
<form class="card" method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_setting">
<div class="row"><div><label>Setting key</label><input name="key" placeholder="hours" required></div>
<div><label>Value</label><input name="value" placeholder="Daily: 7:00 AM - 10:00 PM" required></div></div>
<button class="btn gold" style="margin-top:16px">Save setting</button></form></section>
<section style="padding:30px 0"><h2>Messages</h2>
<?php if(!$fb):?><p style="color:var(--muted)">No messages yet.</p><?php endif;?>
<?php foreach($fb as $f):?><div class="card" style="margin:10px 0"><b><?=e($f['name'])?></b> <?=e($f['email'])?><p><?=e($f['message'])?></p></div><?php endforeach;?>
</section>
<?php endif;endif;?>
</main></body></html>

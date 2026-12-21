<?php
/* Pokhara Cafe — one-time installer.
   Open setup.php on your PHP/MySQL hosting (XAMPP or cPanel), fill the form,
   it creates the database tables, seeds menu/settings, creates the admin
   account and writes config/config.php. DELETE setup.php afterwards. */
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
$msg='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $host=trim($_POST['host']??'localhost');$dbname=trim($_POST['dbname']??'pokhara_cafe');
  $user=trim($_POST['dbuser']??'root');$pass=$_POST['dbpass']??'';
  $admin=trim($_POST['admin']??'admin');$adminPass=$_POST['adminpass']??'';
  if(strlen($adminPass)<8){$msg='Admin password must be at least 8 characters.';}
  else{
    try{
      $pdo=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
      $pdo->exec("CREATE DATABASE IF NOT EXISTS `".str_replace('`','',$dbname)."` CHARACTER SET utf8mb4");
      $pdo->exec("USE `".str_replace('`','',$dbname)."`");
      $sql=file_get_contents(__DIR__.'/database.sql');
      $sql=preg_replace('/CREATE DATABASE.*?;/s','',$sql);$sql=preg_replace('/^\s*USE\s+\w+;/m','',$sql);
      foreach(array_filter(array_map('trim',explode(';',$sql))) as $stmt){$pdo->exec($stmt);}
      $hash=password_hash($adminPass,PASSWORD_DEFAULT);
      $st=$pdo->prepare("INSERT INTO admin_users(username,password_hash) VALUES(?,?) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash)");
      $st->execute([$admin,$hash]);
      if(!is_dir(__DIR__.'/config'))mkdir(__DIR__.'/config',0755,true);
      $cfg="<?php\nreturn ['host'=>".var_export($host,true).",'dbname'=>".var_export($dbname,true).",'user'=>".var_export($user,true).",'pass'=>".var_export($pass,true)."];\n";
      file_put_contents(__DIR__.'/config/config.php',$cfg);
      $done=true;$msg='Setup complete. Database, menu seed and admin account created. Now DELETE setup.php, then open index.php and admin.php.';
    }catch(Exception $ex){$msg='Setup failed: '.$ex->getMessage();}
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pokhara Cafe — Setup</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="admin-wrap"><form class="panel" method="post" style="max-width:560px;margin:50px auto">
<h1 style="margin-top:0">☕ Pokhara Cafe setup</h1>
<p style="color:var(--muted)">Creates the MySQL database, tables, menu seed and admin account automatically.</p>
<?php if($msg):?><div class="notice"><?=e($msg)?></div><?php endif;?>
<?php if(!$done):?>
<label>Database host</label><input name="host" value="localhost" required>
<label>Database name</label><input name="dbname" value="pokhara_cafe" required>
<div class="grid2"><div><label>Database user</label><input name="dbuser" value="root" required></div>
<div><label>Database password</label><input name="dbpass" type="password"></div></div>
<div class="grid2"><div><label>Admin username</label><input name="admin" value="admin" required></div>
<div><label>Admin password (min 8)</label><input name="adminpass" type="password" required></div></div>
<button class="btn" style="margin-top:20px;width:100%">Create database &amp; install</button>
<?php else:?><p><a class="btn" href="index.php">Open website</a> <a class="btn ghost" href="admin.php">Open admin</a></p><?php endif;?>
</form></div></body></html>

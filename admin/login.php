<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security token mismatch. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $pdo = getDB();

        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && $user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $error = 'Too many failed attempts. Account locked for 15 minutes.';
        } elseif ($user && password_verify($password, $user['password_hash'])) {
            $pdo->prepare('UPDATE admin_users SET login_attempts = 0, locked_until = NULL WHERE id = ?')
                ->execute([$user['id']]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            if ($user) {
                $attempts = (int)$user['login_attempts'] + 1;
                $lockUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
                $pdo->prepare('UPDATE admin_users SET login_attempts = ?, locked_until = ? WHERE id = ?')
                    ->execute([$attempts, $lockUntil, $user['id']]);
            }
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — <?= e(setting('cafe_name')) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <h1 style="font-family:'Cormorant Garamond',serif; letter-spacing:0.14em; text-align:center; margin-bottom:8px;">POKHARA CAFE</h1>
        <p style="text-align:center; font-size:0.85rem; color:var(--muted); margin-bottom:28px;">Administration Portal</p>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="field" style="margin-bottom:16px;">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="field" style="margin-bottom:22px;">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-sm" style="width:100%; padding:12px;">Sign In</button>
        </form>
    </div>
</div>
</body>
</html>
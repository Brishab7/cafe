<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_admin();

$activeAdminPage = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
$cafeName = setting('cafe_name', 'REVIVAL CAFE');

$adminNav = [
    ['file' => 'dashboard.php',   'label' => 'Overview',       'icon' => '◫'],
    ['file' => 'products.php',    'label' => 'Menu products',  'icon' => '▤'],
    ['file' => 'categories.php',  'label' => 'Categories',     'icon' => '◈'],
    ['file' => 'reservations.php','label' => 'Reservations',   'icon' => '▦'],
    ['file' => 'gallery.php',     'label' => 'Gallery',        'icon' => '▧'],
    ['file' => 'messages.php',    'label' => 'Messages',       'icon' => '✉'],
    ['file' => 'feedback.php',    'label' => 'Guest feedback', 'icon' => '☆'],
    ['file' => 'qr.php',          'label' => 'Table QR studio','icon' => '⌗'],
    ['file' => 'settings.php',    'label' => 'Settings',       'icon' => '⚙'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f7f2">
    <title><?= e($adminTitle ?? 'Admin') ?> — <?= e($cafeName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
    <style>
        :root{
            --adm-ink:#252820;--adm-muted:#898d81;--adm-olive:#68765b;--adm-olive-dark:#4e5c43;
            --adm-paper:#f7f7f2;--adm-white:#fff;--adm-line:#e8e9e1;--adm-sidebar:258px;
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--adm-paper);color:var(--adm-ink);font-family:'DM Sans',sans-serif}
        .admin-shell{min-height:100vh}
        .admin-sidebar{
            position:fixed;inset:0 auto 0 0;width:var(--adm-sidebar);z-index:100;
            display:flex;flex-direction:column;padding:27px 18px 20px;
            background:#20241e;color:#fff;border-right:1px solid #ffffff0d;
            overflow-y:auto;transition:transform .28s ease;
        }
        .admin-brand-wrap{padding:4px 12px 26px;border-bottom:1px solid #ffffff18}
        .admin-brand{display:flex;align-items:center;gap:12px;color:#fff;text-decoration:none;font-family:'Playfair Display',serif;font-size:22px;letter-spacing:-.04em;line-height:1.15}
        .admin-brand-mark{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:#75836a;color:#fff;font-family:'Playfair Display',serif;font-size:20px}
        .admin-brand-caption{display:block;margin:8px 0 0 50px;color:#aeb5a6;font-size:9px;font-weight:700;letter-spacing:.2em;text-transform:uppercase}
        .admin-nav-label{margin:25px 12px 11px;color:#858d7e;font-size:9px;font-weight:800;letter-spacing:.19em;text-transform:uppercase}
        .admin-nav{display:flex;flex-direction:column;gap:5px}
        .admin-nav a{position:relative;display:flex;align-items:center;gap:12px;min-height:43px;padding:0 12px;border-radius:9px;color:#bfc5b8;text-decoration:none;font-size:12px;font-weight:600;transition:background .18s,color .18s}
        .admin-nav a:hover{background:#ffffff0c;color:#fff}
        .admin-nav a.active{background:#3b4435;color:#fff}
        .admin-nav a.active:before{content:"";position:absolute;left:-18px;top:10px;bottom:10px;width:3px;border-radius:0 4px 4px 0;background:#a9b894}
        .admin-nav-icon{width:20px;text-align:center;color:#aab69c;font-size:16px;line-height:1}
        .admin-nav a.active .admin-nav-icon{color:#d5e0c6}
        .admin-sidebar-bottom{margin-top:auto;padding:19px 5px 0}
        .admin-live-link{display:flex;align-items:center;gap:10px;padding:13px 12px;border:1px solid #ffffff20;border-radius:10px;color:#e1e6da;text-decoration:none;font-size:11px;font-weight:700}
        .admin-live-dot{width:7px;height:7px;border-radius:50%;background:#9db58b;box-shadow:0 0 0 4px #9db58b20}
        .admin-logout{display:block;margin:10px 12px 0;color:#d6a5a0;text-decoration:none;font-size:11px;font-weight:700}
        .admin-main{min-height:100vh;margin-left:var(--adm-sidebar);padding:0 34px 42px;max-width:calc(100% - var(--adm-sidebar))}
        .admin-topbar{height:76px;display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:28px;border-bottom:1px solid var(--adm-line)}
        .admin-topbar-left{display:flex;align-items:center;gap:13px;min-width:0}
        .admin-page-context{font-size:10px;text-transform:uppercase;letter-spacing:.17em;color:var(--adm-muted);font-weight:800}
        .admin-topbar-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:600;letter-spacing:-.025em;margin:3px 0 0}
        .admin-topbar-right{display:flex;align-items:center;gap:12px}
        .admin-status{display:flex;align-items:center;gap:8px;padding:8px 11px;border:1px solid var(--adm-line);border-radius:30px;background:#fff;color:#6e7566;font-size:10px;font-weight:700}
        .admin-status-dot{width:6px;height:6px;border-radius:50%;background:#78966a}
        .admin-avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:#e8ebdf;color:#526047;font-family:'Playfair Display',serif;font-size:15px;font-weight:700}
        .admin-menu-toggle{display:none;width:38px;height:38px;border:1px solid var(--adm-line);border-radius:9px;background:#fff;color:var(--adm-ink);font-size:19px;cursor:pointer}
        .admin-overlay{display:none}
        .alert{margin:0 0 20px;padding:13px 16px;border:1px solid var(--adm-line);border-radius:10px;background:#fff;font-size:12px}
        .alert-success{border-color:#d7e4d0;background:#f3f7ef;color:#506746}
        .alert-error,.alert-danger{border-color:#f0d6d2;background:#fff5f3;color:#9b5148}
        @media(max-width:1050px){.admin-main{padding-left:24px;padding-right:24px}}
        @media(max-width:760px){
            .admin-sidebar{transform:translateX(-100%);width:275px;box-shadow:20px 0 60px #0002}
            body.admin-nav-open .admin-sidebar{transform:translateX(0)}
            .admin-overlay{position:fixed;inset:0;z-index:90;background:#151a14a6}
            body.admin-nav-open .admin-overlay{display:block}
            .admin-main{margin-left:0;max-width:100%;padding:0 17px 30px}
            .admin-topbar{height:67px;margin-bottom:22px}
            .admin-menu-toggle{display:grid;place-items:center}
            .admin-status{display:none}
        }

        /* Hard reset for legacy admin.css layout rules */
        html,body{width:100%;min-height:100%;overflow-x:hidden}
        .admin-shell{
            display:block!important;position:relative!important;width:100%!important;
            min-width:0!important;max-width:none!important;margin:0!important;padding:0!important;
        }
        .admin-sidebar{
            position:fixed!important;left:0!important;top:0!important;bottom:0!important;
            width:258px!important;min-width:258px!important;max-width:258px!important;
            height:100vh!important;flex:none!important;z-index:100!important;
        }
        .admin-main{
            display:block!important;position:relative!important;
            width:calc(100% - 258px)!important;min-width:0!important;
            max-width:none!important;min-height:100vh!important;
            margin:0 0 0 258px!important;padding:0 34px 42px!important;
            float:none!important;flex:none!important;grid-column:auto!important;
            overflow:visible!important;
        }
        .admin-topbar{width:100%;min-width:0}
        .admin-main>*{min-width:0}
        @media(max-width:1050px){
            .admin-main{padding-left:24px!important;padding-right:24px!important}
        }
        @media(max-width:760px){
            .admin-sidebar{width:275px!important;min-width:275px!important;max-width:275px!important}
            .admin-main{
                width:100%!important;max-width:none!important;min-width:0!important;
                margin:0!important;padding:0 17px 30px!important;
            }
        }

    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Admin navigation">
        <div class="admin-brand-wrap">
            <a href="<?= e(url('admin/dashboard.php')) ?>" class="admin-brand">
                <span class="admin-brand-mark">R.</span>
                <span><?= e($cafeName) ?></span>
            </a>
            <span class="admin-brand-caption">Management studio</span>
        </div>

        <div class="admin-nav-label">Workspace</div>
        <nav class="admin-nav">
            <?php foreach ($adminNav as $item): ?>
                <a href="<?= e($item['file']) ?>" class="<?= $activeAdminPage === $item['file'] ? 'active' : '' ?>" <?= $activeAdminPage === $item['file'] ? 'aria-current="page"' : '' ?>>
                    <span class="admin-nav-icon" aria-hidden="true"><?= e($item['icon']) ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="admin-sidebar-bottom">
            <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener" class="admin-live-link">
                <span class="admin-live-dot"></span>
                <span>View live website</span>
                <span style="margin-left:auto">↗</span>
            </a>
            <a href="logout.php" class="admin-logout">↗ &nbsp; Sign out</a>
        </div>
    </aside>

    <div class="admin-overlay" onclick="document.body.classList.remove('admin-nav-open')" aria-hidden="true"></div>

    <main class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="admin-menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" onclick="document.body.classList.toggle('admin-nav-open');this.setAttribute('aria-expanded',document.body.classList.contains('admin-nav-open'))">☰</button>
                <div>
                    <div class="admin-page-context">Revival / Admin workspace</div>
                    <h1 class="admin-topbar-title"><?= e($adminTitle ?? 'Dashboard') ?></h1>
                </div>
            </div>
            <div class="admin-topbar-right">
                <span class="admin-status"><span class="admin-status-dot"></span> System online</span>
                <span class="admin-avatar" title="Administrator">A</span>
            </div>
        </header>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

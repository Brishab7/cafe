<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$logoPath = setting('logo_path');
?>
<header class="site-header" id="siteHeader">
    <div class="container nav-container">
        <a href="<?= e(url('index.php')) ?>" class="brand-logo" aria-label="<?= e(setting('cafe_name')) ?>">
    <?php if ($logoPath && file_exists(ROOT_PATH . '/' . $logoPath)): ?>
        <img src="<?= e(url($logoPath)) ?>" alt="<?= e(setting('cafe_name')) ?>">
    <?php endif; ?>
    <span><?= e(setting('cafe_name', 'POKHARA CAFE')) ?></span>
</a>

        <nav class="nav-menu" id="navMenu" aria-label="Main Navigation">
            <a href="<?= e(url('index.php')) ?>" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="<?= e(url('about.php')) ?>" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a>
            <a href="<?= e(url('menu.php')) ?>" class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>">Menu</a>
            <a href="<?= e(url('gallery.php')) ?>" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>">Gallery</a>
            <a href="<?= e(url('reservation.php')) ?>" class="<?= $currentPage === 'reservation.php' ? 'active' : '' ?>">Reservations</a>
            <a href="<?= e(url('contact.php')) ?>" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-dark btn-nav">Explore Menu</a>
        </nav>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
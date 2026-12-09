<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('about.php');

$pageTitle = 'About Us — Our Story & Philosophy';
$metaDesc = 'Learn about Pokhara Cafe, a minimalist white-themed specialty coffee house in Pokhara dedicated to craft beverages and peaceful hospitality.';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Our Story</span>
        <h1>A Quiet Sanctuary in Pokhara</h1>
        <p>Built around light, craft coffee, and genuine Nepalese warmth.</p>
    </div>
</section>

<section class="section">
    <div class="container grid-2">
        <div class="editorial-image">
            <img src="<?= e(url('uploads/gallery/aboutme picture.jpeg')) ?>" alt="Pokhara Cafe minimalist white interior" loading="lazy">
        </div>
        <div>
            <span class="eyebrow">The Vision</span>
            <h2>Crafted for Unhurried Moments</h2>
            <p style="margin-top:20px; color:var(--muted);"><?= e(setting('homepage_intro')) ?></p>
            <p style="margin-top:16px; color:var(--muted);">Every element of Pokhara Cafe—from our white-and-ivory interior palette to our calibrated espresso extraction and in-house pastry counter—was designed to slow down the pace of your day.</p>
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-dark" style="margin-top:28px;">Explore Our Menu</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
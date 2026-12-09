<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('gallery.php');

$cat = $_GET['cat'] ?? 'all';
$allowedCats = ['interior', 'coffee', 'food', 'moments'];
$pdo = getDB();

if (in_array($cat, $allowedCats, true)) {
    $stmt = $pdo->prepare('SELECT * FROM gallery_images WHERE category = ? ORDER BY display_order ASC, created_at DESC');
    $stmt->execute([$cat]);
    $images = $stmt->fetchAll();
} else {
    $cat = 'all';
    $images = $pdo->query('SELECT * FROM gallery_images ORDER BY display_order ASC, created_at DESC')->fetchAll();
}

$pageTitle = 'Gallery — Interiors, Coffee & Moments';
$metaDesc = 'Browse photographs of Pokhara Cafe’s white-themed interior, specialty coffee, desserts, and guest moments in Pokhara.';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Visual Archive</span>
        <h1>Gallery</h1>
        <p>Light, coffee, and quiet moments inside Pokhara Cafe.</p>
    </div>
</section>

<section class="section" style="padding-top:48px;">
    <div class="container">
        <div class="category-pills" style="justify-content:center;">
            <a href="<?= e(url('gallery.php')) ?>" class="cat-pill <?= $cat === 'all' ? 'active' : '' ?>">All</a>
            <?php foreach ($allowedCats as $c): ?>
                <a href="<?= e(url('gallery.php?cat=' . $c)) ?>" class="cat-pill <?= $cat === $c ? 'active' : '' ?>">
                    <?= e(ucfirst($c)) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($images): ?>
            <div class="gallery-grid">
                <?php foreach ($images as $img): ?>
                    <div class="gallery-item" data-src="<?= e(url($img['image_path'])) ?>" data-title="<?= e($img['title']) ?>">
                        <img src="<?= e(url($img['image_path'])) ?>" alt="<?= e($img['title']) ?>" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align:center; color:var(--muted);">Photographs will appear here as soon as they are uploaded from the admin dashboard.</p>
        <?php endif; ?>
    </div>
</section>

<div class="modal" id="galleryLightbox" role="dialog" aria-modal="true">
    <div class="modal-content" style="max-width:860px; background:var(--black);">
        <button type="button" class="modal-close" aria-label="Close">×</button>
        <img src="" alt="" style="width:100%; max-height:80vh; object-fit:contain;">
        <p class="lb-caption" style="color:var(--white); padding:14px 20px; text-align:center; font-size:0.9rem;"></p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
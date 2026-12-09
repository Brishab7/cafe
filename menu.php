<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('menu.php');

$pdo = getDB();
$categories = $pdo->query('SELECT * FROM menu_categories ORDER BY display_order ASC')->fetchAll();
$products = $pdo->query(
    'SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM menu_products p
     JOIN menu_categories c ON p.category_id = c.id
     ORDER BY p.is_featured DESC, c.display_order ASC, p.name ASC'
)->fetchAll();

$pageTitle = 'Digital Menu — Coffee, Bakery & Meals in Pokhara';
$metaDesc = 'Explore the live digital menu of Pokhara Cafe featuring hot coffee, cold coffee, espresso, teas, bakery desserts, snacks, and meals in NPR.';
$extraScripts = ['assets/js/menu.js'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Live Digital Menu</span>
        <h1>Crafted to Order</h1>
        <p>All prices are in Nepali Rupees (NPR). Tap any item to view full details.</p>
    </div>
</section>

<section class="section" style="padding-top:48px;">
    <div class="container">
        <!-- Search & Sort Controls -->
        <div class="menu-controls">
            <div style="flex:1; min-width:240px;">
                <input type="search" id="menuSearch" class="search-input" placeholder="Search coffee, desserts, meals..." aria-label="Search menu items">
            </div>
            <div style="width:220px;">
                <select id="menuSort" class="select-input" aria-label="Sort menu">
                    <option value="featured">Sort: Featured First</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                </select>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="category-pills" role="tablist" aria-label="Menu Categories">
            <button type="button" class="cat-pill active" data-category="all">All Items</button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="cat-pill" data-category="<?= e($cat['slug']) ?>">
                    <?= e($cat['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Product Grid -->
        <div class="grid-3" id="menuGrid">
            <?php foreach ($products as $p):
                $imgUrl = url($p['image_path'] ?: 'assets/images/menu/placeholder.webp');
            ?>
                <article class="product-card <?= $p['is_available'] ? '' : 'is-unavailable' ?>"
                         style="cursor:pointer;"
                         data-id="<?= (int)$p['id'] ?>"
                         data-category="<?= e($p['category_slug']) ?>"
                         data-catname="<?= e($p['category_name']) ?>"
                         data-name="<?= e(strtolower($p['name'])) ?>"
                         data-title="<?= e($p['name']) ?>"
                         data-desc="<?= e(strtolower($p['description'])) ?>"
                         data-full-desc="<?= e($p['description']) ?>"
                         data-price="<?= (float)$p['price_npr'] ?>"
                         data-formatted-price="<?= e(format_npr($p['price_npr'])) ?>"
                         data-featured="<?= (int)$p['is_featured'] ?>"
                         data-available="<?= (int)$p['is_available'] ?>"
                         data-img="<?= e($imgUrl) ?>">
                    <div class="product-thumb">
                        <?php if ($p['is_featured']): ?>
                            <span class="badge">Featured</span>
                        <?php endif; ?>
                        <?php if (!$p['is_available']): ?>
                            <span class="badge badge-unavailable">Unavailable</span>
                        <?php endif; ?>
                        <img src="<?= e($imgUrl) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                    </div>
                    <div class="product-body">
                        <span style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.12em; color:var(--muted); margin-bottom:6px;">
                            <?= e($p['category_name']) ?>
                        </span>
                        <div class="product-meta">
                            <h3 class="product-title"><?= e($p['name']) ?></h3>
                            <span class="product-price"><?= e(format_npr($p['price_npr'])) ?></span>
                        </div>
                        <p class="product-desc"><?= e($p['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p id="menuEmpty" style="display:<?= $products ? 'none' : 'block' ?>; text-align:center; padding:48px 0; color:var(--muted);">
            No menu items match your current filter.
        </p>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal" id="productModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Close modal">×</button>
        <img id="modalImg" src="" alt="" style="width:100%; max-height:320px; object-fit:cover;">
        <div style="padding:28px;">
            <span id="modalCategory" class="eyebrow" style="margin-bottom:6px;"></span>
            <div style="display:flex; justify-content:space-between; align-items:baseline; gap:16px;">
                <h2 id="modalTitle" style="font-size:2rem;"></h2>
                <strong id="modalPrice" style="font-size:1.15rem;"></strong>
            </div>
            <p id="modalDesc" style="margin:16px 0; color:var(--muted);"></p>
            <span id="modalStatus" style="font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em; font-weight:600;"></span>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
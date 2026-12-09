<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('index.php');
$pdo = getDB();
$featuredProducts = $pdo->query(
    'SELECT p.*, c.name AS category_name FROM menu_products p
     JOIN menu_categories c ON p.category_id = c.id
     WHERE p.is_featured = 1 AND p.is_available = 1
     ORDER BY p.updated_at DESC LIMIT 6'
)->fetchAll();

$reviews = $pdo->query(
    'SELECT customer_name, rating, comment, created_at FROM customer_feedback
     WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 3'
)->fetchAll();

$gallery = $pdo->query(
    'SELECT title, image_path FROM gallery_images ORDER BY display_order ASC, created_at DESC LIMIT 8'
)->fetchAll();

$pageTitle = 'Specialty Coffee & White-Themed Cafe in Pokhara';
$metaDesc = 'Visit Pokhara Cafe in Pokhara, Nepal. Enjoy specialty coffee, artisanal bakery, desserts, and a peaceful white-themed atmosphere.';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="background-image: url('<?= e(url('uploads/gallery/aboutme picture.jpeg')) ?>');">
    <div class="container hero-content">
        <span class="eyebrow">Pokhara, Nepal</span>
        <h1>A Little Escape in Every Cup.</h1>
        <p>Discover exceptional coffee, delightful flavours, and beautiful moments at Pokhara Cafe.</p>
        <div class="hero-actions">
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-dark">Explore Our Menu</a>
            <a href="<?= e(url('reservation.php')) ?>" class="btn btn-outline">Visit Our Cafe</a>
        </div>
    </div>
    <a href="#intro" class="scroll-indicator" aria-label="Scroll down">Scroll</a>
</section>

<!-- Introduction -->
<section class="section" id="intro">
    <div class="container grid-2">
        <div>
            <span class="eyebrow">Our Philosophy</span>
            <h2>More Than Coffee. It's an Experience.</h2>
            <p style="margin-top:20px; color:var(--muted);"><?= e(setting('homepage_intro')) ?></p>
            <ul class="feature-list">
                <li>Small-batch roasted Himalayan Arabica & precision espresso</li>
                <li>Calm, sunlit white-themed interior crafted for unhurried moments</li>
                <li>Freshly baked pastries, plated desserts, and all-day kitchen fare</li>
            </ul>
            <a href="<?= e(url('about.php')) ?>" class="btn btn-outline" style="margin-top:32px;">Discover Our Story</a>
        </div>
        <div class="editorial-image">
            <img src="<?= e(url('uploads/gallery/aboutme picture.jpeg')) ?>" alt="White-themed interior at Pokhara Cafe" loading="lazy">
        </div>
    </div>
</section>

<!-- Signature Menu Preview -->
<section class="section section-ivory">
    <div class="container">
        <div class="section-header centered">
            <span class="eyebrow">Curated Selections</span>
            <h2>Signature Menu Preview</h2>
            <p>Crafted to order by our baristas and kitchen team. Scan the QR code at your table or browse our live digital menu anytime.</p>
        </div>

        <?php if ($featuredProducts): ?>
            <div class="grid-3">
                <?php foreach ($featuredProducts as $item): ?>
                    <article class="product-card">
                        <div class="product-thumb">
                            <span class="badge"><?= e($item['category_name']) ?></span>
                            <img src="<?= e(url($item['image_path'] ?: 'assets/images/menu/placeholder.webp')) ?>"
                                 alt="<?= e($item['name']) ?>" loading="lazy">
                        </div>
                        <div class="product-body">
                            <div class="product-meta">
                                <h3 class="product-title"><?= e($item['name']) ?></h3>
                                <span class="product-price"><?= e(format_npr($item['price_npr'])) ?></span>
                            </div>
                            <p class="product-desc"><?= e($item['description']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align:center; color:var(--muted);">Our signature menu items are being curated in the kitchen. Visit our full digital menu to see what is brewing today.</p>
        <?php endif; ?>

        <div style="text-align:center; margin-top:48px;">
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-dark">View Full Digital Menu</a>
        </div>
    </div>
</section>

<!-- Our Atmosphere & Signature Experience -->
<section class="section">
    <div class="container grid-2">
        <div class="editorial-image">
            <img src="<?= e(url('uploads/gallery/aboutme picture.jpeg')) ?>" alt="Minimalist seating and espresso bar in Pokhara" loading="lazy">
        </div>
        <div>
            <span class="eyebrow">The Space</span>
            <h2>Designed in White. Warmed by Hospitality.</h2>
            <p style="margin-top:20px; color:var(--muted);">Clean architectural lines, natural daylight, and warm beige textures come together to create Pokhara's most peaceful retreat—whether you are starting your morning over a pour-over, working remotely, or catching up with friends over dessert.</p>
            <div style="margin-top:32px; display:flex; gap:16px; flex-wrap:wrap;">
                <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline">View Gallery</a>
                <a href="<?= e(url('reservation.php')) ?>" class="btn btn-dark">Reserve a Table</a>
            </div>
        </div>
    </div>
</section>


<!-- Premium Guest Testimonials -->
<section class="guest-love">
    <div class="guest-love-inner">

        <div class="guest-love-heading">
            <div class="guest-love-intro">
                <span class="guest-love-eyebrow">
                    <span class="guest-love-line"></span>
                    THE GUEST BOOK
                </span>
                <h2>Little moments.<br><em>Lasting impressions.</em></h2>
            </div>

            
        </div>

        <?php if ($reviews): ?>
            <div class="guest-review-grid">
                <?php foreach ($reviews as $index => $rev): ?>
                    <article class="guest-review-card">

                        <div class="guest-review-top">
                            <span class="guest-quote-mark">“</span>
                            <span class="guest-review-number">
                                <?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>

                        <div class="guest-stars"
                             aria-label="<?= (int)$rev['rating'] ?> out of 5 stars">
                            <?= str_repeat('★', max(0, min(5, (int)$rev['rating']))) ?>
                            <span><?= str_repeat('☆', 5 - max(0, min(5, (int)$rev['rating']))) ?></span>
                        </div>

                        <p class="guest-review-text">
                            “<?= e($rev['comment']) ?>”
                        </p>

                        <div class="guest-review-divider"></div>

                        <div class="guest-review-author">
                            <div class="guest-author-avatar">✦</div>
                            <div>
                                <strong><?= e($rev['customer_name']) ?></strong>
                                <span>Verified guest review</span>
                            </div>
                            <span class="guest-author-check">✓</span>
                        </div>

                    </article>
                <?php endforeach; ?>
            </div>

            <div class="guest-review-footer">
                <span>REAL EXPERIENCES · GENUINE WORDS</span>
                <a href="<?= e(url('contact.php#feedback')) ?>">
                    Share your experience <span>↗</span>
                </a>
            </div>

        <?php else: ?>

            <div class="guest-empty-state">
                <div class="guest-empty-symbol">“</div>
                <span class="guest-love-eyebrow">YOUR STORY STARTS HERE</span>
                <h3>Be the first to<br><em>leave an impression.</em></h3>
                <p>
                    We'd love to hear about your experience.
                    Your honest feedback helps us make every visit special.
                </p>
                <a href="<?= e(url('contact.php#feedback')) ?>"
                   class="guest-feedback-btn">
                    Leave your feedback <span>↗</span>
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>


<!-- Instagram Gallery -->
<section class="section">
    <div class="container">
        <div class="section-header centered">
            <span class="eyebrow">Visual Journal</span>
            <h2>Inside Pokhara Cafe</h2>
            <p>Coffee pours, sunlit corners, and plated moments shared from our tables.</p>
        </div>

        <?php if ($gallery): ?>
            <div class="gallery-grid">
                <?php foreach ($gallery as $img): ?>
                    <a href="<?= e(url('gallery.php')) ?>" class="gallery-item">
                        <img src="<?= e(url($img['image_path'])) ?>" alt="<?= e($img['title']) ?>" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div style="text-align:center; margin-top:40px;">
            <a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener" class="btn btn-outline">Follow on Instagram</a>
        </div>
    </div>
</section>

<!-- Location Section -->
<section class="section section-ivory">
    <div class="container grid-2">
        <div>
            <span class="eyebrow">Visit Pokhara Cafe</span>
            <h2>Find Us in Pokhara</h2>
            <p style="margin:20px 0; color:var(--muted);"><?= e(setting('address')) ?></p>
            <p><strong>Opening Hours:</strong> <?= e(setting('opening_hours')) ?></p>
            <p style="margin-top:8px;"><strong>Phone:</strong> <a href="tel:<?= e(preg_replace('/\s+/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
            <div style="margin-top:28px; display:flex; gap:14px; flex-wrap:wrap;">
                <a href="<?= e(setting('maps_directions_url')) ?>" target="_blank" rel="noopener" class="btn btn-dark">Get Directions</a>
                <a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', setting('whatsapp'))) ?>" target="_blank" rel="noopener" class="btn btn-outline">WhatsApp Us</a>
            </div>
        </div>
        <div>
            <iframe class="map-frame" src="<?= e(setting('maps_embed_url')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Pokhara Cafe Location Map"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
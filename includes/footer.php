<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <h3><?= e(setting('cafe_name', 'POKHARA CAFE')) ?></h3>
            <p><?= e(setting('homepage_intro')) ?></p>
            <div class="social-links">
                <?php if (setting('instagram_url')): ?>
                    <a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener">Instagram</a>
                <?php endif; ?>
                <?php if (setting('facebook_url')): ?>
                    <a href="<?= e(setting('facebook_url')) ?>" target="_blank" rel="noopener">Facebook</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-links">
            <h4>Explore</h4>
            <ul>
                <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li><a href="<?= e(url('about.php')) ?>">Our Story</a></li>
                <li><a href="<?= e(url('menu.php')) ?>">Digital Menu</a></li>
                <li><a href="<?= e(url('gallery.php')) ?>">Gallery</a></li>
                <li><a href="<?= e(url('reservation.php')) ?>">Table Reservations</a></li>
                <li><a href="<?= e(url('contact.php')) ?>">Contact & FAQ</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h4>Visit Us</h4>
            <p><?= e(setting('address')) ?></p>
            <p><strong>Hours:</strong> <?= e(setting('opening_hours')) ?></p>
            <p><a href="tel:<?= e(preg_replace('/\s+/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
            <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> <?= e(setting('cafe_name', 'POKHARA CAFE')) ?>. All rights reserved.</p>
        <p><a href="<?= e(url('admin/login.php')) ?>" class="staff-link">Staff Portal</a></p>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<?php $wa = preg_replace('/[^0-9]/', '', setting('whatsapp')); ?>
<?php if ($wa): ?>
<a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Hello Pokhara Cafe, I would like to inquire about...') ?>"
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.03 2C6.51 2 2.02 6.48 2.02 12c0 1.76.46 3.48 1.33 5L2 22l5.14-1.34A9.94 9.94 0 0 0 12.03 22C17.55 22 22 17.52 22 12S17.55 2 12.03 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.14.11-1.84-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.25.6.84 2.05.91 2.2.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.39-.44.52-.15.15-.3.31-.13.61.17.3.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.38 1.47.3.15.47.12.64-.08.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.34.07.12.07.7-.17 1.38z"/>
    </svg>
    <span>WhatsApp</span>
</a>
<?php endif; ?>

<script src="<?= e(url('assets/js/main.js')) ?>" defer></script>
<?php if (!empty($extraScripts)): foreach ($extraScripts as $script): ?>
    <script src="<?= e(url($script)) ?>" defer></script>
<?php endforeach; endif; ?>
</body>
</html>
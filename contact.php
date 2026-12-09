<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('contact.php');

$msgAlert = null;
$fbAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $msgAlert = ['error', 'Invalid security token. Please try again.'];
    } elseif (($_POST['form_type'] ?? '') === 'contact') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($message) < 5) {
            $msgAlert = ['error', 'Please complete all required fields with a valid email address.'];
        } else {
            $stmt = getDB()->prepare(
                'INSERT INTO customer_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$name, $email, $phone ?: null, $subject ?: 'General Inquiry', $message]);
            $msgAlert = ['success', 'Thank you for reaching out. Our team will respond shortly.'];
        }
    } elseif (($_POST['form_type'] ?? '') === 'feedback') {
        $cname = trim($_POST['customer_name'] ?? '');
        $rating = (int)($_POST['rating'] ?? 5);
        $comment = trim($_POST['comment'] ?? '');

        if (mb_strlen($cname) < 2 || $rating < 1 || $rating > 5 || mb_strlen($comment) < 10) {
            $fbAlert = ['error', 'Please provide your name, a rating (1–5), and a brief review.'];
        } else {
            $stmt = getDB()->prepare(
                'INSERT INTO customer_feedback (customer_name, rating, comment, is_approved) VALUES (?, ?, ?, 0)'
            );
            $stmt->execute([$cname, $rating, $comment]);
            $fbAlert = ['success', 'Thank you for your genuine feedback! It will appear on our site once reviewed by our team.'];
        }
    }
}

$pageTitle = 'Contact, Feedback & FAQ';
$metaDesc = 'Contact Pokhara Cafe in Pokhara via phone, WhatsApp, or email. Find directions, opening hours, and answers to common questions.';
$extraScripts = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Get in Touch</span>
        <h1>Contact Us</h1>
        <p>Questions about private gatherings, coffee beans, or reservations? We are here to help.</p>
    </div>
</section>

<section class="section">
    <div class="container grid-2" style="align-items:start;">
        <!-- Contact Form -->
        <div>
            <h2 style="margin-bottom:24px;">Send a Message</h2>
            <?php if ($msgAlert): ?>
                <div class="alert alert-<?= e($msgAlert[0]) ?>"><?= e($msgAlert[1]) ?></div>
            <?php endif; ?>
            <form method="POST" action="" data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="contact">
                <div class="form-group">
                    <label for="c_name">Full Name *</label>
                    <input type="text" id="c_name" name="name" class="form-control" required>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="c_email">Email *</label>
                        <input type="email" id="c_email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="c_phone">Phone</label>
                        <input type="tel" id="c_phone" name="phone" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="c_subject">Subject</label>
                    <input type="text" id="c_subject" name="subject" class="form-control">
                </div>
                <div class="form-group">
                    <label for="c_message">Message *</label>
                    <textarea id="c_message" name="message" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-dark">Send Message</button>
            </form>
        </div>

        <!-- Direct Contact & Map -->
        <div>
            <h2 style="margin-bottom:24px;">Direct Communication</h2>
            <p><strong>Address:</strong> <?= e(setting('address')) ?></p>
            <p style="margin-top:10px;"><strong>Hours:</strong> <?= e(setting('opening_hours')) ?></p>
            <p style="margin-top:10px;"><strong>Call:</strong> <a href="tel:<?= e(preg_replace('/\s+/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
            <p style="margin-top:10px;"><strong>Email:</strong> <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
            <div style="margin:24px 0; display:flex; gap:12px; flex-wrap:wrap;">
                <a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', setting('whatsapp'))) ?>" target="_blank" rel="noopener" class="btn btn-dark">WhatsApp Direct</a>
                <a href="<?= e(setting('maps_directions_url')) ?>" target="_blank" rel="noopener" class="btn btn-outline">Google Maps Directions</a>
            </div>
            <iframe class="map-frame" src="<?= e(setting('maps_embed_url')) ?>" loading="lazy" title="Map"></iframe>
        </div>
    </div>
</section>

<!-- Customer Feedback Form -->
<section class="section section-ivory" id="feedback">
    <div class="container" style="max-width:680px;">
        <div class="section-header centered" style="margin-bottom:36px;">
            <span class="eyebrow">Share Your Visit</span>
            <h2>Leave Customer Feedback</h2>
        </div>
        <?php if ($fbAlert): ?>
            <div class="alert alert-<?= e($fbAlert[0]) ?>"><?= e($fbAlert[1]) ?></div>
        <?php endif; ?>
        <form method="POST" action="#feedback">
            <?= csrf_field() ?>
            <input type="hidden" name="form_type" value="feedback">
            <div class="form-grid">
                <div class="form-group">
                    <label for="fb_name">Your Name *</label>
                    <input type="text" id="fb_name" name="customer_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="fb_rating">Rating *</label>
                    <select id="fb_rating" name="rating" class="form-control" required>
                        <option value="5">★★★★★ (5/5)</option>
                        <option value="4">★★★★☆ (4/5)</option>
                        <option value="3">★★★☆☆ (3/5)</option>
                        <option value="2">★★☆☆☆ (2/5)</option>
                        <option value="1">★☆☆☆☆ (1/5)</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="fb_comment">Your Experience *</label>
                <textarea id="fb_comment" name="comment" rows="4" class="form-control" required placeholder="Tell us about the coffee, food, or atmosphere..."></textarea>
            </div>
            <button type="submit" class="btn btn-dark">Submit Feedback</button>
        </form>
    </div>
</section>

<!-- FAQ Section -->
<section class="section">
    <div class="container" style="max-width:780px;">
        <div class="section-header centered" style="margin-bottom:36px;">
            <span class="eyebrow">Helpful Answers</span>
            <h2>Frequently Asked Questions</h2>
        </div>
        <div class="faq-item">
            <button type="button" class="faq-question">Do I need to book a table in advance? <span>+</span></button>
            <div class="faq-answer">Walk-in guests are always welcome. For weekends, evenings, or groups of 4+, we recommend reserving a table online.</div>
        </div>
        <div class="faq-item">
            <button type="button" class="faq-question">How do I view the menu at my table? <span>+</span></button>
            <div class="faq-answer">Simply scan the QR code on your table with your smartphone camera to open our live digital menu—no app or login required.</div>
        </div>
        <div class="faq-item">
            <button type="button" class="faq-question">Do you offer Wi-Fi and workspace-friendly seating? <span>+</span></button>
            <div class="faq-answer">Yes, we provide complimentary high-speed Wi-Fi and quiet daylight seating suitable for remote work and reading.</div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
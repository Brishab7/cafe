<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
track_page_view('reservation.php');

$errors = [];
$successRef = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh and try again.';
    } else {
        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $date = trim($_POST['reservation_date'] ?? '');
        $time = trim($_POST['reservation_time'] ?? '');
        $guests = (int)($_POST['guests'] ?? 0);
        $notes = trim($_POST['special_requests'] ?? '');

        if (mb_strlen($name) < 2) $errors[] = 'Please enter your full name.';
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
        if (!$date || $date < date('Y-m-d')) $errors[] = 'Please choose today or a future date.';
        if (!$time || !preg_match('/^\d{2}:\d{2}$/', $time)) $errors[] = 'Please select a valid reservation time.';
        if ($date === date('Y-m-d') && $time <= date('H:i')) $errors[] = 'Please select a future time for today.';
        if ($guests < 1 || $guests > 20) $errors[] = 'Guest count must be between 1 and 20.';

        if (!$errors) {
            $pdo = getDB();
            $maxCapacity = (int)setting('max_guests_per_slot', '24');
            $stmt = $pdo->prepare(
                "SELECT COALESCE(SUM(guests), 0) FROM reservations
                 WHERE reservation_date = ? AND reservation_time = ? AND status = 'confirmed'"
            );
            $stmt->execute([$date, $time . ':00']);
            $booked = (int)$stmt->fetchColumn();

            if ($booked + $guests > $maxCapacity) {
                $errors[] = 'That time slot is currently at capacity. Please choose a nearby time or contact us via WhatsApp.';
            } else {
                $ref = 'PKC-' . strtoupper(bin2hex(random_bytes(3)));
                $ins = $pdo->prepare(
                    'INSERT INTO reservations (reference_code, customer_name, phone, reservation_date, reservation_time, guests, special_requests, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, "pending")'
                );
                $ins->execute([$ref, $name, $phone, $date, $time . ':00', $guests, $notes ?: null]);
                $successRef = $ref;
            }
        }
    }
}

$pageTitle = 'Table Reservations';
$metaDesc = 'Reserve your table at Pokhara Cafe in Pokhara, Nepal. Ideal for coffee dates, brunches, and relaxed gatherings.';
$extraScripts = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Reserve Your Table</span>
        <h1>Table Reservations</h1>
        <p>Submit your request below. Reservations remain pending until confirmed by our hospitality team.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:760px;">
        <?php if ($successRef): ?>
            <div class="alert alert-success">
                <strong>Reservation Request Received!</strong><br>
                Reference Code: <strong><?= e($successRef) ?></strong> — Status: <strong>Pending Staff Confirmation</strong>. We will contact you shortly via phone or WhatsApp.
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul style="padding-left:18px;">
                    <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" data-validate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="customer_name">Full Name *</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" required value="<?= e($_POST['customer_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone / WhatsApp Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" required placeholder="+977 98XXXXXXXX" value="<?= e($_POST['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="reservation_date">Date *</label>
                    <input type="date" id="reservation_date" name="reservation_date" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= e($_POST['reservation_date'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="reservation_time">Preferred Time *</label>
                    <select id="reservation_time" name="reservation_time" class="form-control" required>
                        <option value="">Select time</option>
                        <?php
                        for ($h = 8; $h <= 21; $h++) {
                            foreach (['00', '30'] as $m) {
                                $val = sprintf('%02d:%s', $h, $m);
                                $label = date('g:i A', strtotime($val));
                                $sel = (($_POST['reservation_time'] ?? '') === $val) ? 'selected' : '';
                                echo "<option value=\"{$val}\" {$sel}>{$label}</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="guests">Number of Guests *</label>
                <select id="guests" name="guests" class="form-control" required>
                    <?php for ($g = 1; $g <= 12; $g++): ?>
                        <option value="<?= $g ?>" <?= ((int)($_POST['guests'] ?? 2) === $g) ? 'selected' : '' ?>>
                            <?= $g ?> <?= $g === 1 ? 'Guest' : 'Guests' ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="special_requests">Special Requests (Optional)</label>
                <textarea id="special_requests" name="special_requests" rows="4" class="form-control" placeholder="Window seating, celebration notes, dietary preferences..."><?= e($_POST['special_requests'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-dark" style="width:100%;">Request Reservation</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
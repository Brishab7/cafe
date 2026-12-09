<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

$editableKeys = [
    'cafe_name' => 'Cafe Name',
    'address' => 'Full Address',
    'phone' => 'Phone Number',
    'whatsapp' => 'WhatsApp Number (digits with country code)',
    'email' => 'Contact Email',
    'opening_hours' => 'Opening Hours',
    'instagram_url' => 'Instagram Profile URL',
    'facebook_url' => 'Facebook Page URL',
    'maps_embed_url' => 'Google Maps Embed URL (iframe src)',
    'maps_directions_url' => 'Google Maps Directions URL',
    'max_guests_per_slot' => 'Max Confirmed Guests Per Time Slot',
    'homepage_intro' => 'Homepage Introduction Paragraph'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    foreach (array_keys($editableKeys) as $k) {
        if (isset($_POST[$k])) {
            $stmt->execute([$k, trim($_POST[$k])]);
        }
    }
    if (!empty($_FILES['logo']['name'])) {
        $up = upload_image($_FILES['logo'], 'products');
        if (!isset($up['error'])) {
            $stmt->execute(['logo_path', $up['path']]);
        }
    }
    set_flash('success', 'Website settings saved.');
    header('Location: settings.php');
    exit;
}

$adminTitle = 'Website Settings';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <h2>Global Cafe Settings</h2>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php foreach ($editableKeys as $key => $label): ?>
            <div class="field" style="margin-bottom:16px;">
                <label><?= e($label) ?></label>
                <?php if ($key === 'homepage_intro'): ?>
                    <textarea name="<?= e($key) ?>" rows="3"><?= e(setting($key)) ?></textarea>
                <?php else: ?>
                    <input type="text" name="<?= e($key) ?>" value="<?= e(setting($key)) ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="field" style="margin-bottom:20px;">
            <label>Upload Brand Logo (Optional)</label>
            <input type="file" name="logo" accept="image/png,image/webp,image/jpeg">
        </div>
        <button type="submit" class="btn-sm">Save All Settings</button>
    </form>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
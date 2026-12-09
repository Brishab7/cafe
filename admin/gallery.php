<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    if (($_POST['action'] ?? '') === 'upload' && !empty($_FILES['image']['name'])) {
        $up = upload_image($_FILES['image'], 'gallery');
        if (isset($up['error'])) {
            set_flash('error', $up['error']);
        } else {
            $pdo->prepare('INSERT INTO gallery_images (title, category, image_path) VALUES (?, ?, ?)')
                ->execute([trim($_POST['title'] ?: 'Pokhara Cafe'), $_POST['category'] ?? 'interior', $up['path']]);
            set_flash('success', 'Photo added to gallery.');
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $stmt = $pdo->prepare('SELECT image_path FROM gallery_images WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        if ($path = $stmt->fetchColumn()) delete_uploaded_file($path);
        $pdo->prepare('DELETE FROM gallery_images WHERE id = ?')->execute([(int)$_POST['id']]);
        set_flash('success', 'Photo removed.');
    }
    header('Location: gallery.php');
    exit;
}

$images = $pdo->query('SELECT * FROM gallery_images ORDER BY created_at DESC')->fetchAll();
$adminTitle = 'Gallery Management';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <h2>Upload Cafe Photograph</h2>
    <form method="POST" enctype="multipart/form-data" class="form-row" style="align-items:end;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="upload">
        <div class="field"><label>Title / Alt Text</label><input type="text" name="title" required></div>
        <div class="field"><label>Category</label>
            <select name="category"><option value="interior">Interior</option><option value="coffee">Coffee</option><option value="food">Food</option><option value="moments">Moments</option></select>
        </div>
        <div class="field"><label>Image File</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></div>
        <div><button type="submit" class="btn-sm">Upload</button></div>
    </form>
</div>

<div class="panel">
    <h2>Gallery Photos (<?= count($images) ?>)</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:16px;">
        <?php foreach ($images as $img): ?>
            <div style="border:1px solid var(--grey); padding:10px; border-radius:4px;">
                <img src="<?= e(url($img['image_path'])) ?>" alt="<?= e($img['title']) ?>" style="width:100%; height:140px; object-fit:cover; border-radius:3px;">
                <p style="font-size:0.82rem; margin:8px 0;"><strong><?= e($img['title']) ?></strong> (<?= e($img['category']) ?>)</p>
                <form method="POST" onsubmit="return confirm('Remove this photo?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$img['id'] ?>">
                    <button type="submit" class="btn-sm danger" style="width:100%;">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
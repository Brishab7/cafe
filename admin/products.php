<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $categoryId = (int)$_POST['category_id'];
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price_npr'] ?? 0);
        $isAvail = isset($_POST['is_available']) ? 1 : 0;
        $isFeat = isset($_POST['is_featured']) ? 1 : 0;
        $slug = slugify($name) . ($id ? '' : '-' . substr(bin2hex(random_bytes(2)), 0, 4));

        $imagePath = $_POST['existing_image'] ?? null;
        if (!empty($_FILES['image']['name'])) {
            $up = upload_image($_FILES['image'], 'products');
            if (isset($up['error'])) {
                set_flash('error', $up['error']);
                header('Location: products.php');
                exit;
            }
            if ($imagePath) delete_uploaded_file($imagePath);
            $imagePath = $up['path'];
        }

        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE menu_products SET category_id=?, name=?, description=?, price_npr=?, image_path=?, is_available=?, is_featured=? WHERE id=?'
            );
            $stmt->execute([$categoryId, $name, $desc, $price, $imagePath, $isAvail, $isFeat, $id]);
            set_flash('success', 'Product updated.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO menu_products (category_id, name, slug, description, price_npr, image_path, is_available, is_featured) VALUES (?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([$categoryId, $name, $slug, $desc, $price, $imagePath, $isAvail, $isFeat]);
            set_flash('success', 'Product added to live digital menu.');
        }
        header('Location: products.php');
        exit;
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $row = $pdo->prepare('SELECT image_path FROM menu_products WHERE id = ?');
        $row->execute([$id]);
        if ($img = $row->fetchColumn()) delete_uploaded_file($img);
        $pdo->prepare('DELETE FROM menu_products WHERE id = ?')->execute([$id]);
        set_flash('success', 'Product deleted.');
        header('Location: products.php');
        exit;
    }
}

$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM menu_products WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$categories = $pdo->query('SELECT * FROM menu_categories ORDER BY display_order ASC')->fetchAll();
$products = $pdo->query(
    'SELECT p.*, c.name AS category_name FROM menu_products p
     JOIN menu_categories c ON p.category_id = c.id ORDER BY c.display_order ASC, p.name ASC'
)->fetchAll();

$adminTitle = 'Menu Products';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="panel">
    <h2><?= $editProduct ? 'Edit Product' : 'Add New Menu Product' ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($editProduct['id'] ?? 0) ?>">
        <input type="hidden" name="existing_image" value="<?= e($editProduct['image_path'] ?? '') ?>">

        <div class="form-row">
            <div class="field">
                <label>Product Name *</label>
                <input type="text" name="name" required value="<?= e($editProduct['name'] ?? '') ?>">
            </div>
            <div class="field">
                <label>Category *</label>
                <select name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= ((int)($editProduct['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Price (NPR) *</label>
                <input type="number" step="1" min="0" name="price_npr" required value="<?= e((string)($editProduct['price_npr'] ?? '')) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <label>Description *</label>
                <textarea name="description" rows="2" required><?= e($editProduct['description'] ?? '') ?></textarea>
            </div>
            <div class="field">
                <label>Product Image (JPG/PNG/WebP, max 3MB)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>

        <div style="display:flex; gap:24px; align-items:center; margin:12px 0 18px;">
            <label><input type="checkbox" name="is_available" <?= (!isset($editProduct) || $editProduct['is_available']) ? 'checked' : '' ?>> Available</label>
            <label><input type="checkbox" name="is_featured" <?= (!empty($editProduct['is_featured'])) ? 'checked' : '' ?>> Featured on Homepage</label>
        </div>

        <button type="submit" class="btn-sm"><?= $editProduct ? 'Update Product' : 'Add Product' ?></button>
        <?php if ($editProduct): ?><a href="products.php" class="btn-sm outline">Cancel</a><?php endif; ?>
    </form>
</div>

<div class="panel">
    <h2>All Menu Items (<?= count($products) ?>)</h2>
    <table>
        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Featured</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?php if ($p['image_path']): ?><img src="<?= e(url($p['image_path'])) ?>" alt="" width="48" height="36" style="object-fit:cover; border-radius:3px;"><?php endif; ?></td>
                    <td><strong><?= e($p['name']) ?></strong></td>
                    <td><?= e($p['category_name']) ?></td>
                    <td><?= e(format_npr($p['price_npr'])) ?></td>
                    <td><span class="pill <?= $p['is_available'] ? 'pill-yes' : 'pill-no' ?>"><?= $p['is_available'] ? 'Available' : 'Unavailable' ?></span></td>
                    <td><?= $p['is_featured'] ? '★ Yes' : '—' ?></td>
                    <td style="white-space:nowrap;">
                        <a href="products.php?edit=<?= (int)$p['id'] ?>" class="btn-sm outline">Edit</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn-sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
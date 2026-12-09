<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $order = (int)($_POST['display_order'] ?? 0);
        if ($name) {
            $pdo->prepare('INSERT INTO menu_categories (name, slug, display_order) VALUES (?, ?, ?)')
                ->execute([$name, slugify($name), $order]);
            set_flash('success', 'Category created.');
        }
    } elseif ($action === 'delete') {
        try {
            $pdo->prepare('DELETE FROM menu_categories WHERE id = ?')->execute([(int)$_POST['id']]);
            set_flash('success', 'Category deleted.');
        } catch (PDOException $e) {
            set_flash('error', 'Cannot delete a category that still contains products.');
        }
    }
    header('Location: categories.php');
    exit;
}

$categories = $pdo->query(
    'SELECT c.*, COUNT(p.id) AS product_count FROM menu_categories c
     LEFT JOIN menu_products p ON p.category_id = c.id GROUP BY c.id ORDER BY c.display_order ASC'
)->fetchAll();

$adminTitle = 'Menu Categories';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <h2>Add Category</h2>
    <form method="POST" class="form-row" style="align-items:end;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="field"><label>Category Name</label><input type="text" name="name" required></div>
        <div class="field"><label>Display Order</label><input type="number" name="display_order" value="10"></div>
        <div><button type="submit" class="btn-sm">Add Category</button></div>
    </form>
</div>

<div class="panel">
    <h2>Categories</h2>
    <table>
        <thead><tr><th>Order</th><th>Name</th><th>Slug</th><th>Products</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= (int)$c['display_order'] ?></td>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td><?= e($c['slug']) ?></td>
                    <td><?= (int)$c['product_count'] ?></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Delete category?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button type="submit" class="btn-sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
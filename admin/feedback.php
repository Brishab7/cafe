<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = (int)$_POST['id'];
    $act = $_POST['action'] ?? '';
    if ($act === 'approve') $pdo->prepare('UPDATE customer_feedback SET is_approved = 1 WHERE id = ?')->execute([$id]);
    if ($act === 'hide') $pdo->prepare('UPDATE customer_feedback SET is_approved = 0 WHERE id = ?')->execute([$id]);
    if ($act === 'delete') $pdo->prepare('DELETE FROM customer_feedback WHERE id = ?')->execute([$id]);
    header('Location: feedback.php');
    exit;
}

$feedback = $pdo->query('SELECT * FROM customer_feedback ORDER BY created_at DESC')->fetchAll();
$adminTitle = 'Customer Feedback Moderation';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <h2>Submitted Customer Reviews (<?= count($feedback) ?>)</h2>
    <table>
        <thead><tr><th>Guest</th><th>Rating</th><th>Review</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($feedback as $f): ?>
                <tr>
                    <td><strong><?= e($f['customer_name']) ?></strong></td>
                    <td><?= (int)$f['rating'] ?>/5</td>
                    <td><?= e($f['comment']) ?></td>
                    <td><span class="pill <?= $f['is_approved'] ? 'pill-yes' : 'pill-pending' ?>"><?= $f['is_approved'] ? 'Published' : 'Pending' ?></span></td>
                    <td style="white-space:nowrap;">
                        <form method="POST" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                            <?php if (!$f['is_approved']): ?>
                                <button name="action" value="approve" class="btn-sm">Publish</button>
                            <?php else: ?>
                                <button name="action" value="hide" class="btn-sm outline">Unpublish</button>
                            <?php endif; ?>
                            <button name="action" value="delete" class="btn-sm danger" onclick="return confirm('Delete review?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
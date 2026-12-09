<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = (int)$_POST['id'];
    if (($_POST['action'] ?? '') === 'read') {
        $pdo->prepare('UPDATE customer_messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM customer_messages WHERE id = ?')->execute([$id]);
    }
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM customer_messages ORDER BY created_at DESC')->fetchAll();
$adminTitle = 'Customer Messages';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <h2>Inbox (<?= count($messages) ?>)</h2>
    <table>
        <thead><tr><th>Date</th><th>From</th><th>Subject & Message</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($messages as $m): ?>
                <tr>
                    <td><?= e(date('M j, Y', strtotime($m['created_at']))) ?></td>
                    <td><strong><?= e($m['name']) ?></strong><br><small><?= e($m['email']) ?><br><?= e($m['phone']) ?></small></td>
                    <td><strong><?= e($m['subject']) ?></strong><br><?= nl2br(e($m['message'])) ?></td>
                    <td><span class="pill <?= $m['is_read'] ? 'pill-yes' : 'pill-pending' ?>"><?= $m['is_read'] ? 'Read' : 'New' ?></span></td>
                    <td style="white-space:nowrap;">
                        <form method="POST" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                            <?php if (!$m['is_read']): ?><button name="action" value="read" class="btn-sm outline">Mark Read</button><?php endif; ?>
                            <button name="action" value="delete" class="btn-sm danger" onclick="return confirm('Delete message?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
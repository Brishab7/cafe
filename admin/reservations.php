<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = (int)$_POST['id'];
    $newStatus = $_POST['status'] ?? '';
    if (in_array($newStatus, ['pending', 'confirmed', 'rejected', 'cancelled'], true)) {
        if ($newStatus === 'confirmed') {
            $res = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
            $res->execute([$id]);
            $r = $res->fetch();
            if ($r) {
                $maxCap = (int)setting('max_guests_per_slot', '24');
                $chk = $pdo->prepare("SELECT COALESCE(SUM(guests),0) FROM reservations WHERE reservation_date=? AND reservation_time=? AND status='confirmed' AND id != ?");
                $chk->execute([$r['reservation_date'], $r['reservation_time'], $id]);
                if ((int)$chk->fetchColumn() + (int)$r['guests'] > $maxCap) {
                    set_flash('error', 'Cannot confirm: exceeds maximum slot capacity (' . $maxCap . ' guests).');
                    header('Location: reservations.php');
                    exit;
                }
            }
        }
        $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
        set_flash('success', 'Reservation status updated to ' . ucfirst($newStatus) . '.');
    }
    header('Location: reservations.php');
    exit;
}

$filterDate = $_GET['date'] ?? '';
$search = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM reservations WHERE 1=1';
$params = [];
if ($filterDate) { $sql .= ' AND reservation_date = ?'; $params[] = $filterDate; }
if ($search) { $sql .= ' AND (customer_name LIKE ? OR phone LIKE ? OR reference_code LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= ' ORDER BY reservation_date DESC, reservation_time DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll();

$adminTitle = 'Table Reservations';
require __DIR__ . '/includes/admin_header.php';
?>
<div class="panel">
    <form method="GET" class="form-row" style="align-items:end; margin-bottom:0;">
        <div class="field"><label>Search Guest / Phone / Ref</label><input type="text" name="q" value="<?= e($search) ?>"></div>
        <div class="field"><label>Filter by Date</label><input type="date" name="date" value="<?= e($filterDate) ?>"></div>
        <div><button type="submit" class="btn-sm">Filter</button> <a href="reservations.php" class="btn-sm outline">Reset</a></div>
    </form>
</div>

<div class="panel">
    <h2>Reservations (<?= count($reservations) ?>)</h2>
    <table>
        <thead><tr><th>Ref</th><th>Guest</th><th>Date & Time</th><th>Guests</th><th>Requests</th><th>Status</th><th>Update</th></tr></thead>
        <tbody>
            <?php foreach ($reservations as $r): ?>
                <tr>
                    <td><strong><?= e($r['reference_code']) ?></strong></td>
                    <td><?= e($r['customer_name']) ?><br><small><?= e($r['phone']) ?></small></td>
                    <td><?= e($r['reservation_date']) ?><br><small><?= e(date('g:i A', strtotime($r['reservation_time']))) ?></small></td>
                    <td><?= (int)$r['guests'] ?></td>
                    <td><?= e($r['special_requests'] ?: '—') ?></td>
                    <td><span class="pill pill-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                    <td style="white-space:nowrap;">
                        <form method="POST" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <button name="status" value="confirmed" class="btn-sm">Approve</button>
                            <button name="status" value="rejected" class="btn-sm danger">Reject</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
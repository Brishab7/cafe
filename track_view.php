<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);
    if ($productId && $productId > 0) {
        $pdo = getDB();
        $stmt = $pdo->prepare('UPDATE menu_products SET view_count = view_count + 1 WHERE id = ?');
        $stmt->execute([$productId]);
        track_page_view('menu.php', $productId);
    }
}
http_response_code(204);
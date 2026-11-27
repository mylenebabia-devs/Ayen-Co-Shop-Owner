<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$p  = get_product($pdo, $id);
if ($p && !$p['is_deleted']) {
    $st = $pdo->prepare('UPDATE products SET is_deleted = 1 WHERE id = ?');
    $st->execute([$id]);
    // stay on the same category page; the item shows up under "Deleted Items"
    header('Location: products.php?cat=' . (int)$p['category_id']);
    exit;
}
header('Location: index.php');
exit;

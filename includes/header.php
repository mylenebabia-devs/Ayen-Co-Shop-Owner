<?php
// expects: $pdo, $pageTitle (string), $activeCat (int|null), $activePage (string|null)
$cats = all_categories($pdo);
$counts = $pdo->query('SELECT category_id, COUNT(*) AS n FROM products WHERE is_deleted = 0 GROUP BY category_id')->fetchAll(PDO::FETCH_KEY_PAIR);
$deletedCount = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_deleted = 1')->fetchColumn();
$activeCat  = $activeCat  ?? null;
$activePage = $activePage ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Home') ?> | <?= e(SHOP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="icon" href="assets/img/home.png">
<link rel="stylesheet" href="assets/css/style.css?v=20261031-fix2">
</head>
<body>
<header class="topbar">
  <button class="menu-btn" id="menuBtn" aria-label="Menu">☰</button>
  <a class="brand" href="index.php"><span class="brand-text"><strong>Ayen <span class="amp">&amp;</span> Co.</strong><em><?= e(SHOP_SLOGAN) ?></em></span></a>
</header>

<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="side-title first">Navigation</div>
    <a class="side-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php"><span class="nav-label"><img class="nav-icon home-nav-icon" src="assets/img/home.png" alt=""><span>Dashboard</span></span></a>
    <div class="side-title">Products</div>
    <?php foreach ($cats as $c): ?>
      <a class="side-link <?= $activeCat === (int)$c['id'] ? 'active' : '' ?>" href="products.php?cat=<?= (int)$c['id'] ?>"><span><?= e(preg_replace('/^ST([1-5])\s*[—–-]\s*/u', 'ST$1  ', $c['name'])) ?></span><span class="count"><?= (int)($counts[$c['id']] ?? 0) ?></span></a>
    <?php endforeach; ?>
    <div class="side-title">Management</div>
    <a class="side-link <?= $activePage === 'deleted' ? 'active' : '' ?>" href="deleted.php"><span class="nav-label"><img class="nav-icon" src="assets/img/delete-icon.png" alt=""><span>Deleted Items</span></span><?php if ($deletedCount): ?><span class="count"><?= $deletedCount ?></span><?php endif; ?></a>
    <div class="sidebar-foot">Women's Bags &middot; Est. 2026</div>
  </aside>

  <main class="content">

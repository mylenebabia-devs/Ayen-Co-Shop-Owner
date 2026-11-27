<?php
require 'config.php';
$items = $pdo->query('SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.is_deleted = 1 ORDER BY p.id DESC')->fetchAll();

$pageTitle  = 'Deleted Items';
$activePage = 'deleted';
require 'includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">Manage</p><h1>Deleted Items</h1></div></div>

<div class="table-wrap deleted-table">
    <table class="table">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Picture</th><th>Restore</th></tr>
      </thead>
      <tbody>
        <?php $n=0; foreach ($items as $p): $n++; ?>
          <tr>
            <td><?= $n ?></td>
            <td><strong><?= e($p['name']) ?></strong></td>
            <td class="td-price"><?= peso($p['price']) ?></td>
            <td class="td-desc"><?= e($p['description']) ?></td>
            <td class="td-img"><?= product_img($p['picture'], $p['name']) ?></td>
            <td><a class="btn primary small" href="restore.php?id=<?= (int)$p['id'] ?>">Restore</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$items): ?><tr><td colspan="6" class="empty-table">No deleted products.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php require 'includes/footer.php'; ?>

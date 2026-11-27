<?php
require 'config.php';
$cat = get_category($pdo, $_GET['cat'] ?? 0);
if (!$cat) { header('Location: index.php'); exit; }

$st = $pdo->prepare('SELECT * FROM products WHERE category_id = ? AND is_deleted = 0 ORDER BY id ASC');
$st->execute([$cat['id']]);
$items = $st->fetchAll();

$pageTitle = $cat['name'];
$activeCat = (int)$cat['id'];
require 'includes/header.php';
?>
<div class="page-head">
  <div>
    <p class="eyebrow">Ayen &amp; Co. / Collections</p>
    <h1><?= e($cat['name']) ?></h1>
    <span class="count-pill"><?= count($items) ?> <?= count($items) === 1 ? 'product' : 'products' ?></span>
  </div>
</div>

<?php if (!$items): ?>
  <div class="empty">No products in <?= e($cat['name']) ?> yet. Click <b>ADD NEW</b> below to add one.</div>
<?php else: ?>
  <div class="table-wrap open-menu product-table">
    <table class="table">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Description</th><th class="th-price">Price</th><th>Picture</th><th class="th-act">Customize</th></tr>
      </thead>
      <tbody>
        <?php $n = 0; foreach ($items as $p): $n++; ?>
          <tr>
            <td class="td-id"><?= $n ?></td>
            <td><strong><?= e($p['name']) ?></strong></td>
            <td class="td-desc"><?= e($p['description']) ?></td>
            <td class="td-price"><?= peso($p['price']) ?></td>
            <td class="td-img"><?= product_img($p['picture'], $p['name']) ?></td>
            <td class="td-act">
              <div class="dd">
                <button class="btn ghost dd-btn" type="button">Customize &#9662;</button>
                <div class="dd-menu">
                  <a href="edit.php?id=<?= (int)$p['id'] ?>" class="menu-action edit-action"><img class="action-icon" src="assets/img/edit-icon.png" alt=""> <span>Edit</span></a>
                  <a href="delete.php?id=<?= (int)$p['id'] ?>" class="menu-action danger delete-action" data-confirm="Delete &quot;<?= e($p['name']) ?>&quot;? You can restore it later."><img class="action-icon" src="assets/img/delete-icon.png" alt=""> <span>Delete</span></a>
                </div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<div class="add-row">
  <a class="btn primary big" href="add.php?cat=<?= (int)$cat['id'] ?>">+ Add New Collection</a>
</div>
<?php require 'includes/footer.php'; ?>

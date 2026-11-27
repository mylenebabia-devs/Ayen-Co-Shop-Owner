<?php
require 'config.php';
$p = get_product($pdo, $_GET['id'] ?? $_POST['id'] ?? 0);
if (!$p || !$p['is_deleted']) { header('Location: deleted.php'); exit; }

$cats = all_categories($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newCat = get_category($pdo, $_POST['category_id'] ?? 0);
    if ($newCat) {
        $st = $pdo->prepare('UPDATE products SET is_deleted = 0, category_id = ? WHERE id = ?');
        $st->execute([$newCat['id'], $p['id']]);
        flash('Successfully restored to ' . $newCat['name']);
        header('Location: products.php?cat=' . (int)$newCat['id']);
        exit;
    }
}

$pageTitle  = 'Restore Deleted Item';
$activePage = 'deleted';
require 'includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">Manage</p><h1>Restored Deleted Items</h1></div></div>

<form class="form-card" method="post">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">

  <div class="ro-row"><span>Name</span><b><?= e($p['name']) ?></b></div>
  <div class="ro-row"><span>Description</span><b><?= e($p['description']) ?></b></div>
  <div class="ro-row"><span>Price</span><b><?= peso($p['price']) ?></b></div>
  <div class="ro-row"><span>Picture</span><div class="preview"><?= product_img($p['picture'], $p['name']) ?></div></div>

  <label>Subtopic
    <select name="category_id">
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === (int)$p['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <div class="form-actions">
    <button class="btn primary" type="submit">RESTORE</button>
    <a class="btn ghost" href="deleted.php">CANCEL</a>
  </div>
</form>
<?php require 'includes/footer.php'; ?>

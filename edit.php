<?php
require 'config.php';
$p = get_product($pdo, $_GET['id'] ?? $_POST['id'] ?? 0);
if (!$p || $p['is_deleted']) { header('Location: index.php'); exit; }

$error = null;
$name = $p['name']; $description = $p['description']; $price = $p['price'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = trim($_POST['price'] ?? '');

    if ($name === '' || $description === '' || $price === '' || !is_numeric($price) || $price < 0) {
        $error = 'Please fill in the name, description and a valid price.';
    } else {
        [$pic, $upErr] = save_upload('picture', $p['picture']);
        if ($upErr) {
            $error = $upErr;
        } else {
            $st = $pdo->prepare('UPDATE products SET name=?, description=?, price=?, picture=? WHERE id=?');
            $st->execute([$name, $description, $price, $pic, $p['id']]);
            flash('Successfully edited item');
            header('Location: products.php?cat=' . (int)$p['category_id']);
            exit;
        }
    }
}

$pageTitle = 'Edit New Item';
$activeCat = (int)$p['category_id'];
require 'includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">Collection management</p><h1>Edit Product</h1><p class="page-helper">Update your product information, price, or photo.</p></div></div>

<form class="form-card" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

  <label>Name
    <input type="text" name="name" value="<?= e($name) ?>" maxlength="150" required>
  </label>
  <label>Description
    <textarea name="description" rows="4" required><?= e($description) ?></textarea>
  </label>
  <label>Price (₱)
    <input type="number" name="price" value="<?= e($price) ?>" min="0" step="0.01" required>
  </label>
  <label>Picture <small>(leave empty to keep the current picture)</small>
    <input type="file" name="picture" accept="image/*" data-preview="#preview">
  </label>
  <div class="preview preview-upload edit-preview" id="preview"><?= product_img($p['picture'], $p['name']) ?></div>

  <div class="form-actions">
    <button class="btn primary" type="submit">Save Changes</button>
    <a class="btn ghost" href="products.php?cat=<?= (int)$p['category_id'] ?>">Cancel</a>
  </div>
</form>
<?php require 'includes/footer.php'; ?>

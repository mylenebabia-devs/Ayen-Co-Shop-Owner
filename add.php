<?php
require 'config.php';
$cat = get_category($pdo, $_GET['cat'] ?? $_POST['cat'] ?? 0);
if (!$cat) { header('Location: index.php'); exit; }

$error = null;
$name = $description = $price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = trim($_POST['price'] ?? '');

    if ($name === '' || $description === '' || $price === '' || !is_numeric($price) || $price < 0) {
        $error = 'Please fill in the name, description and a valid price.';
    } else {
        [$pic, $upErr] = save_upload('picture');
        if ($upErr) {
            $error = $upErr;
        } else {
            $st = $pdo->prepare('INSERT INTO products (category_id, name, description, price, picture) VALUES (?,?,?,?,?)');
            $st->execute([$cat['id'], $name, $description, $price, $pic]);
            flash('Successfully added new product');
            header('Location: products.php?cat=' . (int)$cat['id']);
            exit;
        }
    }
}

$pageTitle = 'Add New Product';
$activeCat = (int)$cat['id'];
require 'includes/header.php';
?>
<div class="page-head add-page-head"><div><p class="eyebrow">Collection management</p><h1>Add New Collection</h1><p class="page-helper">Create a new boutique item for <strong><?= e($cat['name']) ?></strong>. Complete the product details below so the item is saved directly to your database and appears in your collection list.</p></div></div>
<div class="form-context"><span class="eyebrow"><?= e($cat['name']) ?></span></div>

<form class="form-card" method="post" enctype="multipart/form-data">
  <input type="hidden" name="cat" value="<?= (int)$cat['id'] ?>">
  <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

  <label>Name
    <input type="text" name="name" value="<?= e($name) ?>" maxlength="150" placeholder="e.g. Classic Tote Bag" required>
  </label>
  <label>Description
    <textarea name="description" rows="4" placeholder="Describe the bag..." required><?= e($description) ?></textarea>
  </label>
  <label>Price (PHP)
    <input type="number" name="price" value="<?= e($price) ?>" min="0" step="0.01" placeholder="0.00" required>
  </label>
  <label>Picture (JPG, PNG or WEBP, max 5 MB)
    <input type="file" name="picture" accept=".jpg,.jpeg,.png,.webp" data-preview="#preview">
  </label>
  <div class="preview preview-upload" id="preview"><span class="preview-placeholder">Picture preview will appear here</span></div>

  <div class="form-actions">
    <button class="btn primary" type="submit">Add</button>
    <a class="btn ghost" href="products.php?cat=<?= (int)$cat['id'] ?>">Cancel</a>
  </div>
</form>
<?php require 'includes/footer.php'; ?>

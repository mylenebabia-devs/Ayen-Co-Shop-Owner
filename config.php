<?php
// ---------- Ayen & Co. : settings ----------
// Change these if your XAMPP MySQL has a password.
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'ayen_co_shop';

// Shop text (edit freely)
const SHOP_NAME   = 'Ayen & Co.';
const SHOP_SLOGAN = 'Beautiful bags. Confident women. Everyday elegance.';
const OWNER_NAME  = 'Shop Owner';   // <-- ibutang imong ngalan diri

session_start();

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    die('<h3 style="font-family:sans-serif">Database connection failed.</h3>'
      . '<p style="font-family:sans-serif">Make sure MySQL is running in XAMPP and you imported <b>database.sql</b> in phpMyAdmin.</p>');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function all_categories(PDO $pdo) {
    return $pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();
}

function get_category(PDO $pdo, $id) {
    $st = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $st->execute([(int)$id]);
    return $st->fetch();
}

function get_product(PDO $pdo, $id) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([(int)$id]);
    return $st->fetch();
}

function flash($msg) { $_SESSION['flash'] = $msg; }

// Saves an uploaded picture. Returns [filename|null, error|null].
function save_upload($field, $old = null) {
    if (empty($_FILES[$field]['name'])) return [$old, null];
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) return [$old, 'Picture upload failed.'];
    if ($f['size'] > 5 * 1024 * 1024) return [$old, 'Picture must be 5MB or smaller.'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) return [$old, 'Only JPG, PNG, WEBP or GIF pictures are allowed.'];
    if (@getimagesize($f['tmp_name']) === false) return [$old, 'That file is not a valid image.'];
    $name = 'p_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $name)) return [$old, 'Could not save the picture.'];
    return [$name, null];
}

function product_img($picture, $alt = '') {
    if ($picture && file_exists(__DIR__ . '/uploads/' . $picture)) {
        return '<img src="uploads/' . e($picture) . '" alt="' . e($alt) . '">';
    }
    return '<div class="noimg"><svg viewBox="0 0 64 64" width="56" height="56" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="18" cy="38" r="11"/><circle cx="46" cy="38" r="11"/><path d="M29 36c2-3 4-3 6 0M7 36L11 22M57 36L53 22"/></svg><span>No picture</span></div>';
}

function peso($n) { return '₱' . number_format((float)$n, 2); }

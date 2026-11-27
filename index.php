
<?php
require 'config.php';

$pageTitle  = 'Home';
$activePage = 'dashboard';

$ownerPhoto = file_exists(__DIR__ . '/assets/img/ADMIN-PHOTO.png')
    ? 'assets/img/ADMIN-PHOTO.png'
    : (file_exists(__DIR__ . '/assets/img/owner.png')
        ? 'assets/img/owner.png'
        : null);

require 'includes/header.php';
?>

<section class="hero boutique-home">
    <div class="hero-text">
        <p class="eyebrow">Welcome to your boutique</p>
        <h1><?= e(SHOP_NAME) ?></h1>
        <p class="slogan"><?= e(SHOP_SLOGAN) ?></p>
        <p class="owner-line"><strong>By: Mylene Salise Babia</strong></p>
        <p class="owner-location">
            <strong>Address:</strong> Waterfall, Balingasag, Misamis Oriental
        </p>
    </div>

    <div class="owner-photo">
        <?php if ($ownerPhoto): ?>
            <img src="<?= e($ownerPhoto) ?>" alt="Owner">
        <?php else: ?>
            <div class="noimg owner-ph">
                <svg viewBox="0 0 64 64" width="64" height="64"
                     fill="none" stroke="currentColor"
                     stroke-width="2.5" stroke-linecap="round">
                    <circle cx="32" cy="22" r="11"/>
                    <path d="M10 58c2-14 12-20 22-20s20 6 22 20"/>
                </svg>
                <span>Put your photo in<br>assets/img/owner.png</span>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
$activeTotal = (int) $pdo->query(
    "SELECT COUNT(*) FROM products WHERE is_deleted = 0"
)->fetchColumn();

$deletedTotal = (int) $pdo->query(
    "SELECT COUNT(*) FROM products WHERE is_deleted = 1"
)->fetchColumn();

$categoryTotal = count(all_categories($pdo));
?>

<div class="dashboard-shell">

    <div class="stats">
        <div>
            <span>Active Products</span>
            <strong><?= $activeTotal ?></strong>
        </div>

        <div>
            <span>Collection Types</span>
            <strong><?= $categoryTotal ?></strong>
        </div>

        <div>
            <span>Deleted Items</span>
            <strong><?= $deletedTotal ?></strong>
        </div>
    </div>

    <section class="reasons" id="shop-story">
        <p class="eyebrow">The story behind the shop</p>
        <h2 class="section-title">My Story &amp; Inspiration</h2>

        <article class="reason">
            <span class="num">01</span>
            <div>
                <h3>I choose this topic because...</h3>
                <p>
                    I love how bags combine fashion and function.
                    I enjoy exploring different styles and designs,
                    and I wanted to create my own shop where women
                    can find bags that match their personal style.
                </p>
            </div>
        </article>

        <article class="reason">
            <span class="num">02</span>
            <div>
                <h3>My second option topic is about because...</h3>
                <p>
                    My second option was an eyewear online shop because
                    I love eyeglasses and wear them every day. I enjoy
                    looking at different frame styles and designs,
                    and I wanted to create a shop where people can
                    find glasses that match their personal style.
                </p>
            </div>
        </article>

        <article class="reason featured">
            <span class="num">03</span>
            <div>
                <h3>I am proud of my topic because...</h3>
                <p>
                    I am proud of this topic because bags are part of
                    our everyday lives. We use them when going to school,
                    work, shopping, or traveling. I believe that choosing
                    the right bag is not only about style but also about
                    comfort and convenience. Since I personally love bags,
                    I am happy to create a shop that showcases different
                    designs and gives people more choices.
                </p>
            </div>
        </article>
    </section>

    <section class="featured-collection" aria-label="Featured bag collection">

        <div class="feature-heading">
            <div>
                <p class="eyebrow">Across our five collections</p>
                <h2 class="section-title">Featured Bags</h2>
                <p>Two featured bags from each of our five collections.</p>
            </div>

            <div class="slide-actions">
                <button type="button" class="slide-arrow"
                        data-slide="prev" aria-label="Previous bags">
                    &#8592;
                </button>

                <button type="button" class="slide-arrow"
                        data-slide="next" aria-label="Next bags">
                    &#8594;
                </button>
            </div>
        </div>

        <div class="bag-carousel" id="bagCarousel"
             tabindex="0" aria-label="Featured bags, scroll horizontally">

            <?php
            $featured = $pdo->query("
                SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.is_deleted = 0
                ORDER BY p.category_id, p.id
            ")->fetchAll();

            $perCategory = [];

            foreach ($featured as $bag):
                $categoryId = (int) $bag['category_id'];

                if (($perCategory[$categoryId] ?? 0) >= 2) {
                    continue;
                }

                $perCategory[$categoryId] =
                    ($perCategory[$categoryId] ?? 0) + 1;

                $categoryName = preg_replace(
                    '/^ST[1-5]\s*[—–-]\s*/u',
                    '',
                    $bag['category_name']
                );
            ?>

                <a class="bag-slide"
                   href="products.php?cat=<?= (int) $bag['category_id'] ?>">

                    <div class="bag-slide-image">
                        <?= product_img($bag['picture'], $bag['name']) ?>
                    </div>

                    <div class="bag-slide-copy">
                        <span><?= e($categoryName) ?></span>
                        <strong><?= e($bag['name']) ?></strong>
                        <b><?= peso($bag['price']) ?></b>
                    </div>

                </a>

            <?php endforeach; ?>

        </div>
    </section>

</div>

<?php require 'includes/footer.php'; ?>

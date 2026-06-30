<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Получаем популярные товары (по рейтингу)
$stmt = $pdo->query("SELECT * FROM products ORDER BY rating DESC LIMIT 4");
$popular_products = $stmt->fetchAll();

// Получаем новинки
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
$new_products = $stmt->fetchAll();

$page_title = 'Главная';
include 'templates/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>🐱 CatStyle</h1>
        <p>Мерч для настоящих кошатников</p>
        <p class="hero-subtitle">Одежда, обувь, аксессуары и парфюмерия с котиками</p>
        <a href="catalog.php" class="btn-primary btn-large">В каталог</a>
    </div>
</section>

<!-- Популярные товары -->
<section class="popular-products">
    <h2>⭐ Популярные товары</h2>
    <?php if (empty($popular_products)): ?>
        <p style="text-align:center; padding:2rem;">😿 Товары пока не добавлены</p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($popular_products as $product): ?>
                <div class="product-card">
                    <img src="images/<?= htmlspecialchars($product['image'] ?: 'default.jpg') ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="category"><?= htmlspecialchars($product['category']) ?></p>
                        <div class="rating">⭐ <?= number_format($product['rating'], 1) ?></div>
                        <p class="price"><?= number_format($product['price'], 0) ?> ₽</p>
                        <?php if (isLoggedIn()): ?>
                            <button class="btn-primary add-to-cart" data-id="<?= $product['id'] ?>">В корзину</button>
                        <?php else: ?>
                            <a href="login.php" class="btn-secondary">Войдите для покупки</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Новинки -->
<section class="new-products">
    <h2>🆕 Новинки</h2>
    <?php if (empty($new_products)): ?>
        <p style="text-align:center; padding:2rem;">😿 Новинок пока нет</p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($new_products as $product): ?>
                <div class="product-card">
                    <img src="images/<?= htmlspecialchars($product['image'] ?: 'default.jpg') ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="category"><?= htmlspecialchars($product['category']) ?></p>
                        <div class="rating">⭐ <?= number_format($product['rating'], 1) ?></div>
                        <p class="price"><?= number_format($product['price'], 0) ?> ₽</p>
                        <?php if (isLoggedIn()): ?>
                            <button class="btn-primary add-to-cart" data-id="<?= $product['id'] ?>">В корзину</button>
                        <?php else: ?>
                            <a href="login.php" class="btn-secondary">Войдите для покупки</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'templates/footer.php'; ?>
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Формируем запрос с фильтрами
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Получаем все категории для фильтра
$categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll();

$page_title = 'Каталог';
include 'templates/header.php';
?>

<section class="catalog">
    <h1>🐱 Каталог товаров</h1>
    
    <div class="filters">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="🔍 Поиск товаров..." value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">Все категории</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['category']) ?>" 
                            <?= $category == $cat['category'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-primary">Фильтровать</button>
            <a href="catalog.php" class="btn-secondary">Сбросить</a>
        </form>
    </div>
    
    <?php if (count($products) > 0): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="images/<?= htmlspecialchars($product['image'] ?: 'default.jpg') ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="category"><?= htmlspecialchars($product['category']) ?></p>
                        <p class="description"><?= htmlspecialchars(mb_substr($product['description'], 0, 60)) ?>...</p>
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
    <?php else: ?>
        <p class="no-products">😿 Товары не найдены</p>
    <?php endif; ?>
</section>

<?php include 'templates/footer.php'; ?>
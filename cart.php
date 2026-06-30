<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Инициализация корзины
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Обработка AJAX запросов
if (isset($_POST['action'])) {
    header('Content-Type: application/json');
    $product_id = (int)($_POST['product_id'] ?? 0);
    
    if ($_POST['action'] === 'add') {
        if (!in_array($product_id, $_SESSION['cart'])) {
            $_SESSION['cart'][] = $product_id;
        }
        echo json_encode([
            'success' => true, 
            'count' => count($_SESSION['cart']),
            'message' => 'Товар добавлен в корзину 🐱'
        ]);
        exit;
    }
    
    if ($_POST['action'] === 'remove') {
        $_SESSION['cart'] = array_values(array_diff($_SESSION['cart'], [$product_id]));
        echo json_encode([
            'success' => true, 
            'count' => count($_SESSION['cart']),
            'message' => 'Товар удален из корзины'
        ]);
        exit;
    }
    
    if ($_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
        echo json_encode([
            'success' => true, 
            'count' => 0,
            'message' => 'Корзина очищена'
        ]);
        exit;
    }
}

$cart_items = getCartItems($pdo);
$cart_total = getCartTotal($pdo);

$page_title = 'Корзина';
include 'templates/header.php';
?>

<section class="cart">
    <h1>🛒 Корзина</h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <p>😿 Корзина пуста</p>
            <a href="catalog.php" class="btn-primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="cart-items-container">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-id="<?= $item['id'] ?>">
                        <img src="images/<?= htmlspecialchars($item['image'] ?: 'default.jpg') ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="cart-item-info">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="category"><?= htmlspecialchars($item['category']) ?></p>
                            <p class="price"><?= number_format($item['price'], 0) ?> ₽</p>
                        </div>
                        <button class="btn-danger remove-from-cart" data-id="<?= $item['id'] ?>">✕ Удалить</button>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-total">
                <div class="total-info">
                    <h3>Итого: <span id="cart-total-price"><?= number_format($cart_total, 0) ?></span> ₽</h3>
                    <p>Товаров: <span id="cart-total-count"><?= count($cart_items) ?></span></p>
                </div>
                <div class="cart-actions">
                    <button class="btn-secondary" id="clear-cart">🗑️ Очистить корзину</button>
                    <button class="btn-primary btn-large">Оформить заказ</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include 'templates/footer.php'; ?>
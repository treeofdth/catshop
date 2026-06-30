<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверка авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Редирект
function redirect($url) {
    header("Location: $url");
    exit();
}

// Хэширование пароля (MD5 для учебных целей)
function hashPassword($password) {
    return md5($password);
}

// Установка COOKIES
function setUserCookies($user_id, $username) {
    setcookie('user_id', $user_id, time() + 86400 * 30, '/');
    setcookie('username', $username, time() + 86400 * 30, '/');
}

// Очистка COOKIES
function clearUserCookies() {
    setcookie('user_id', '', time() - 3600, '/');
    setcookie('username', '', time() - 3600, '/');
}

// Количество товаров в корзине
function getCartCount() {
    return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
}

// Получение товаров в корзине
function getCartItems($pdo) {
    if (empty($_SESSION['cart'])) return [];
    
    $ids = array_unique($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    return $stmt->fetchAll();
}

// Общая сумма корзины
function getCartTotal($pdo) {
    $items = getCartItems($pdo);
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'];
    }
    return $total;
}

// Получение товаров по категории
function getProductsByCategory($pdo, $category) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$category]);
    return $stmt->fetchAll();
}

// Поиск товаров
function searchProducts($pdo, $query) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");
    $search = "%$query%";
    $stmt->execute([$search, $search]);
    return $stmt->fetchAll();
}
?>
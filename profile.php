<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$page_title = 'Личный кабинет';
include 'templates/header.php';
?>

<section class="profile">
    <h1>😺 Личный кабинет</h1>
    
    <div class="profile-card">
        <div class="profile-avatar">
            <div class="avatar">🐱</div>
        </div>
        <div class="profile-info">
            <p><strong>Имя:</strong> <?= htmlspecialchars($user['username']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Зарегистрирован:</strong> <?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></p>
            <hr>
            <p><strong>Сессия ID:</strong> <?= session_id() ?></p>
            <p><strong>Cookies:</strong> <?= isset($_COOKIE['username']) ? '✅ Установлены' : '❌ Не установлены' ?></p>
            <p><strong>Товаров в корзине:</strong> <?= getCartCount() ?></p>
        </div>
    </div>
    
    <div class="profile-actions">
        <a href="cart.php" class="btn-primary">🛒 Перейти в корзину</a>
        <a href="catalog.php" class="btn-secondary">Продолжить покупки</a>
        <a href="logout.php" class="btn-danger">🚪 Выйти</a>
    </div>
</section>

<?php include 'templates/footer.php'; ?>
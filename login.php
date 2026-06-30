<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = '❌ Заполните все поля';
    } else {
        $hashed = hashPassword($password);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $hashed]);
        
        if ($user = $stmt->fetch()) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            setUserCookies($user['id'], $user['username']);
            redirect('index.php');
        } else {
            $error = '❌ Неверный логин или пароль';
        }
    }
}

$page_title = 'Вход';
include 'templates/header.php';
?>

<div class="auth-container">
    <h1>🐱 Вход в аккаунт</h1>
    
    <?php if ($error): ?>
        <div class="error-messages"><p><?= htmlspecialchars($error) ?></p></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Имя пользователя</label>
            <input type="text" id="username" name="username" placeholder="Введите логин" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" placeholder="Введите пароль" required>
        </div>
        <button type="submit" class="btn-primary">Войти</button>
        <p class="auth-link">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
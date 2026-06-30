<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Валидация
    if (empty($username)) $errors[] = 'Введите имя пользователя';
    if (empty($email)) $errors[] = 'Введите email';
    if (empty($password)) $errors[] = 'Введите пароль';
    if ($password !== $confirm_password) $errors[] = 'Пароли не совпадают';
    if (strlen($password) < 6) $errors[] = 'Пароль должен быть не менее 6 символов';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';

    if (empty($errors)) {
        // Проверка на существование пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $errors[] = 'Пользователь с таким именем или email уже существует';
        } else {
            // Регистрация
            $hashed = hashPassword($password);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed]);
            
            $user_id = $pdo->lastInsertId();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            setUserCookies($user_id, $username);
            
            $success = true;
            header('refresh:2;url=index.php');
        }
    }
}

$page_title = 'Регистрация';
include 'templates/header.php';
?>

<div class="auth-container">
    <h1>🐱 Регистрация</h1>
    
    <?php if ($success): ?>
        <div class="success-message">✅ Регистрация успешна! Перенаправление...</div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): ?>
                <p>❌ <?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Имя пользователя</label>
            <input type="text" id="username" name="username" placeholder="Введите логин" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="example@mail.ru" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль (мин. 6 символов)</label>
            <input type="password" id="password" name="password" placeholder="Придумайте пароль" required minlength="6">
        </div>
        <div class="form-group">
            <label for="confirm_password">Повторите пароль</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Повторите пароль" required>
        </div>
        <button type="submit" class="btn-primary">Зарегистрироваться</button>
        <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войдите</a></p>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
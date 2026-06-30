<?php
require_once 'includes/functions.php';

// Очищаем сессию
$_SESSION = [];
session_destroy();

// Очищаем cookies
clearUserCookies();

// Перенаправляем на главную
redirect('index.php');
?>
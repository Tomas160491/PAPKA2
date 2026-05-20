<?php
session_start();
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Validator.php';
require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Application.php';
require_once __DIR__ . '/../src/Review.php';
require_once __DIR__ . '/../src/Auth.php';

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}
function view_header(string $title): void {
    $user = Auth::user();
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' — Корочки.есть</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header class="top"><a class="brand" href="index.php"><img src="assets/images/image01.webp" alt="Логотип"><span>Корочки.есть</span></a><nav>';
    if ($user) {
        echo '<a href="dashboard.php">Мои заявки</a><a href="application_create.php">Новая заявка</a>';
        if ($user['role'] === 'admin') echo '<a href="admin.php">Администратор</a>';
        echo '<a href="logout.php">Выход</a>';
    } else {
        echo '<a href="login.php">Вход</a><a href="register.php">Регистрация</a>';
    }
    echo '</nav></header><main class="container">';
    if ($msg = flash('success')) echo '<div class="alert success">'.e($msg).'</div>';
    if ($msg = flash('error')) echo '<div class="alert error">'.e($msg).'</div>';
}
function view_footer(): void { echo '</main><footer>© '.date('Y').' Корочки.есть — запись на онлайн-курсы ДПО</footer></body></html>'; }

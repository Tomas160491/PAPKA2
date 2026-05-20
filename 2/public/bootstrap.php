<?php
session_start();
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Validator.php';
require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Application.php';
require_once __DIR__ . '/../src/Review.php';
require_once __DIR__ . '/../src/Auth.php';
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function flash(string $key, ?string $value = null): ?string { if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; } $m = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $m; }
function status_class(string $s): string { return $s === 'Обучение завершено' ? 'done' : ($s === 'Идет обучение' ? 'study' : 'new'); }
function view_header(string $title): void { $user = Auth::user(); $toast = flash('success') ?: flash('error'); echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' — Корочки.есть</title><link rel="stylesheet" href="assets/style.css"><script src="assets/app.js" defer></script></head><body><header class="top"><a class="brand" href="index.php"><img src="assets/images/optimized/image01.webp" alt="Корочки.есть"><span>Корочки.есть</span></a><nav>'; if($user){ echo '<a href="dashboard.php">Мои заявки</a><a href="application_create.php">Новая заявка</a>'; if(($user['role']??'')==='admin') echo '<a href="admin.php">Админ</a>'; echo '<a href="logout.php">Выход</a>'; } else { echo '<a href="login.php">Вход</a><a href="register.php">Регистрация</a>'; } echo '</nav></header><main class="container"><div class="toast">'.e($toast).'</div>'; }
function view_footer(): void { echo '</main><footer>© '.date('Y').' Корочки.есть — онлайн-курсы дополнительного профессионального образования</footer></body></html>'; }

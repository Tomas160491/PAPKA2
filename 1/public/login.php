<?php
require_once __DIR__ . '/bootstrap.php';
$db = Database::connect(); $userModel = new User($db); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? ''); $password = $_POST['password'] ?? '';
    if ($login === 'Admin' && $password === 'KorokNET') { Auth::loginAdmin(); header('Location: admin.php'); exit; }
    $user = $userModel->findByLogin($login);
    if ($user && password_verify($password, $user['password_hash'])) { Auth::login($user); header('Location: dashboard.php'); exit; }
    $error = 'Некорректный логин или пароль.';
}
view_header('Авторизация'); ?>
<div class="card form"><h1>Авторизация</h1><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post">
<div class="field"><label for="login">Логин</label><input id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>" required></div>
<div class="field"><label for="password">Пароль</label><input id="password" name="password" type="password" required></div>
<button class="btn" type="submit">Войти</button><p><a class="link" href="register.php">Еще не зарегистрированы? Регистрация</a></p>
<p class="muted small">Администратор: логин Admin, пароль KorokNET.</p></form></div>
<?php view_footer(); ?>

<?php
require_once __DIR__ . '/bootstrap.php';
$db = Database::connect(); $userModel = new User($db); $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_map('trim', $_POST);
    $errors = Validator::registration($data);
    if (!$errors && $userModel->findByLogin($data['login'])) $errors['login'] = 'Такой логин уже занят.';
    if (!$errors) { $userModel->create($data); flash('success','Пользователь создан. Выполните вход.'); header('Location: login.php'); exit; }
}
view_header('Регистрация'); ?>
<div class="card form"><h1>Регистрация</h1><form method="post" novalidate>
<?php $fields=['login'=>'Логин','password'=>'Пароль','full_name'=>'ФИО','phone'=>'Телефон','email'=>'E-mail']; foreach($fields as $name=>$label): ?>
<div class="field"><label for="<?= $name ?>"><?= $label ?></label><input id="<?= $name ?>" name="<?= $name ?>" type="<?= $name==='password'?'password':'text' ?>" value="<?= $name==='password'?'':e($_POST[$name] ?? '') ?>" required><?php if(isset($errors[$name])): ?><div class="error-text"><?= e($errors[$name]) ?></div><?php endif; ?></div>
<?php endforeach; ?>
<button class="btn" type="submit">Создать пользователя</button><p><a class="link" href="login.php">Уже зарегистрированы? Авторизация</a></p></form></div>
<?php view_footer(); ?>

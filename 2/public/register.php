<?php require_once __DIR__.'/bootstrap.php';
$errors=[]; $data=['login'=>'','full_name'=>'','phone'=>'','email'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){ $data=array_map('trim', $_POST); $errors=Validator::registration($data); if(!$errors){ $db=Database::connect(); $user=new User($db); if($user->findByLogin($data['login'])){ $errors['login']='Такой логин уже используется'; } else { $user->create($data); flash('success','Пользователь создан. Выполните вход.'); header('Location: login.php'); exit; } } }
view_header('Регистрация'); ?>
<div class="page-title"><h1>Регистрация</h1><a href="login.php">Уже зарегистрированы? Авторизация</a></div>
<div class="hero"><form class="card form" method="post" data-validate novalidate>
<div class="field"><label>Логин</label><input name="login" value="<?=e($data['login']??'')?>" data-rule="required|login"><span class="error-text" data-error-for="login"><?=e($errors['login']??'')?></span></div>
<div class="field"><label>Пароль</label><input type="password" name="password" data-rule="required|password"><span class="error-text" data-error-for="password"><?=e($errors['password']??'')?></span></div>
<div class="field"><label>ФИО</label><input name="full_name" value="<?=e($data['full_name']??'')?>" data-rule="required|fio"><span class="error-text" data-error-for="full_name"><?=e($errors['full_name']??'')?></span></div>
<div class="field"><label>Телефон</label><input name="phone" data-mask="phone" value="<?=e($data['phone']??'')?>" placeholder="8(999)123-45-67" data-rule="required|phone"><span class="error-text" data-error-for="phone"><?=e($errors['phone']??'')?></span></div>
<div class="field"><label>Email</label><input name="email" value="<?=e($data['email']??'')?>" data-rule="required|email"><span class="error-text" data-error-for="email"><?=e($errors['email']??'')?></span></div>
<button class="btn" type="submit">Зарегистрироваться</button></form><div class="panel"><img style="width:100%;border-radius:22px" src="assets/images/optimized/image02.webp" alt="Команда"><p class="lead">Все поля обязательны. Ошибки проверки отображаются сразу на форме.</p></div></div>
<?php view_footer(); ?>

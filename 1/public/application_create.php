<?php
require_once __DIR__ . '/bootstrap.php'; Auth::requireUser();
if (Auth::user()['role'] === 'admin') { header('Location: admin.php'); exit; }
$db = Database::connect(); $appModel = new Application($db); $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_map('trim', $_POST); $errors = Validator::application($data);
    if (!$errors) { $appModel->create(Auth::user()['id'], $data); flash('success','Заявка отправлена на рассмотрение администратору.'); header('Location: dashboard.php'); exit; }
}
view_header('Формирование заявки'); ?>
<div class="card form"><h1>Формирование заявки</h1><form method="post" novalidate>
<div class="field"><label for="course_name">Наименование курса</label><input id="course_name" name="course_name" value="<?= e($_POST['course_name'] ?? '') ?>" required><?php if(isset($errors['course_name'])): ?><div class="error-text"><?= e($errors['course_name']) ?></div><?php endif; ?></div>
<div class="field"><label for="desired_start_date">Желаемая дата начала обучения</label><input id="desired_start_date" name="desired_start_date" type="date" value="<?= e($_POST['desired_start_date'] ?? '') ?>" required><?php if(isset($errors['desired_start_date'])): ?><div class="error-text"><?= e($errors['desired_start_date']) ?></div><?php endif; ?></div>
<div class="field"><label for="payment_method">Способ оплаты</label><select id="payment_method" name="payment_method"><option value="Наличными">Наличными</option><option value="Переводом по номеру телефона">Переводом по номеру телефона</option></select><?php if(isset($errors['payment_method'])): ?><div class="error-text"><?= e($errors['payment_method']) ?></div><?php endif; ?></div>
<button class="btn" type="submit">Отправить</button></form></div>
<?php view_footer(); ?>

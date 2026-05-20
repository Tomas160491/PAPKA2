<?php
require_once __DIR__ . '/bootstrap.php'; Auth::requireUser();
if (Auth::user()['role'] === 'admin') { header('Location: admin.php'); exit; }
$db = Database::connect(); $appModel = new Application($db); $reviewModel = new Review($db); $user = Auth::user();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'])) {
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $text = trim($_POST['review_text'] ?? '');
    if ($text !== '') { $reviewModel->create($user['id'], (int)($_POST['application_id'] ?? 0), $rating, $text); flash('success','Отзыв сохранен.'); header('Location: dashboard.php'); exit; }
    flash('error','Введите текст отзыва.');
}
$apps = $appModel->forUser($user['id']); view_header('Мои заявки'); ?>
<div class="actions"><a class="btn" href="application_create.php">Сформировать заявку</a></div><br>
<div class="table-wrap"><table><thead><tr><th>Курс</th><th>Дата начала</th><th>Оплата</th><th>Статус</th><th>Создана</th></tr></thead><tbody>
<?php if(!$apps): ?><tr><td colspan="5">Заявок пока нет.</td></tr><?php endif; ?>
<?php foreach($apps as $app): $class=$app['status']==='Новая'?'new':($app['status']==='Идет обучение'?'study':'done'); ?>
<tr><td><?= e($app['course_name']) ?></td><td><?= e($app['desired_start_date']) ?></td><td><?= e($app['payment_method']) ?></td><td><span class="badge <?= $class ?>"><?= e($app['status']) ?></span></td><td><?= e($app['created_at']) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<div class="card review"><h2>Оставить отзыв о качестве образовательных услуг</h2><form method="post">
<div class="field"><label>Заявка</label><select name="application_id"><option value="0">Общий отзыв</option><?php foreach($apps as $app): ?><option value="<?= (int)$app['id'] ?>"><?= e($app['course_name'].' — '.$app['status']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Оценка</label><select name="rating"><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?></select></div>
<div class="field"><label>Текст отзыва</label><textarea name="review_text" required></textarea></div><button class="btn" type="submit">Отправить отзыв</button></form></div>
<?php view_footer(); ?>

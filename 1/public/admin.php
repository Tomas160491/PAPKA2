<?php
require_once __DIR__ . '/bootstrap.php'; Auth::requireAdmin();
$db = Database::connect(); $appModel = new Application($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $appModel->updateStatus((int)$_POST['id'], $_POST['status']); flash('success','Статус заявки обновлен.'); header('Location: admin.php'); exit; }
$status = $_GET['status'] ?? ''; $allowed = ['Новая','Идет обучение','Обучение завершено']; $apps = $appModel->all(in_array($status,$allowed,true)?$status:null);
view_header('Панель администратора'); ?>
<div class="card"><h1>Панель администратора</h1><form method="get" class="actions"><select name="status"><option value="">Все статусы</option><?php foreach($allowed as $s): ?><option <?= $status===$s?'selected':'' ?> value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Фильтровать</button><a class="btn secondary" href="admin.php">Сброс</a></form></div><br>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Пользователь</th><th>Контакты</th><th>Курс</th><th>Дата начала</th><th>Оплата</th><th>Статус</th><th>Действие</th></tr></thead><tbody>
<?php if(!$apps): ?><tr><td colspan="8">Заявки не найдены.</td></tr><?php endif; ?>
<?php foreach($apps as $app): $class=$app['status']==='Новая'?'new':($app['status']==='Идет обучение'?'study':'done'); ?>
<tr><td><?= (int)$app['id'] ?></td><td><?= e($app['full_name']) ?></td><td><?= e($app['phone']) ?><br><?= e($app['email']) ?></td><td><?= e($app['course_name']) ?></td><td><?= e($app['desired_start_date']) ?></td><td><?= e($app['payment_method']) ?></td><td><span class="badge <?= $class ?>"><?= e($app['status']) ?></span></td><td><form method="post" class="status-form"><input type="hidden" name="id" value="<?= (int)$app['id'] ?>"><select name="status"><?php foreach($allowed as $s): ?><option <?= $app['status']===$s?'selected':'' ?> value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Сменить</button></form></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php view_footer(); ?>

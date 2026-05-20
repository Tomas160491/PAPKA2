<?php require_once __DIR__ . '/bootstrap.php'; view_header('Главная'); ?>
<section class="hero">
  <div class="card">
    <h1>Запись на онлайн-курсы дополнительного профессионального образования</h1>
    <p>Портал помогает зарегистрироваться, подать заявку на обучение и отслеживать ее статус после проверки администратором.</p>
    <div class="actions"><a class="btn" href="register.php">Создать пользователя</a><a class="btn secondary" href="login.php">Войти в систему</a></div>
  </div>
  <img src="assets/images/image07.jpg" alt="Учебная аудитория">
</section>
<section class="grid features">
  <div class="card feature"><img src="assets/images/image02.jpg" alt="Курсы"><div><b>Онлайн-курсы</b><p class="muted small">Оформление заявки на любое направление ДПО.</p></div></div>
  <div class="card feature"><img src="assets/images/image16.jpg" alt="Надежно"><div><b>Контроль статуса</b><p class="muted small">Новая, Идет обучение, Обучение завершено.</p></div></div>
  <div class="card feature"><img src="assets/images/image18.webp" alt="Качество"><div><b>Отзывы</b><p class="muted small">Пользователь может оставить отзыв о качестве услуг.</p></div></div>
</section>
<?php view_footer(); ?>

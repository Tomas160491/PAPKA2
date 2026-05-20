# Корочки.есть — Модуль 1

Готовая реализация модуля 1: регистрация, авторизация, личный кабинет пользователя, формирование заявки, отзывы, панель администратора и база данных.

## Стек

- PHP 8+ с ООП
- MySQL / MariaDB
- PDO
- HTML5, CSS3
- Сессии PHP

## Структура

```text
korochki_module1/
├── database/
│   ├── schema.sql       # создание БД, таблиц, связей
│   └── seed.sql         # демонстрационный пользователь
├── docs/
│   ├── er_diagram.dot   # исходник ER-диаграммы Graphviz
│   └── er_diagram.png   # ER-диаграмма
├── public/
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── application_create.php
│   ├── admin.php
│   ├── logout.php
│   └── assets/
└── src/
    ├── Auth.php
    ├── Database.php
    ├── Validator.php
    ├── User.php
    ├── Application.php
    └── Review.php
```

## Установка

1. Создайте БД и таблицы:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

2. При необходимости укажите параметры подключения через переменные окружения:

```bash
export DB_HOST=127.0.0.1
export DB_NAME=korochki_est
export DB_USER=root
export DB_PASS=
```

3. Запустите проект:

```bash
php -S 127.0.0.1:8000 -t public
```

4. Откройте в браузере:

```text
http://127.0.0.1:8000
```

## Доступы

Администратор:

- логин: `Admin`
- пароль: `KorokNET`

Демонстрационный пользователь из `seed.sql`:

- логин: `student1`
- пароль: `password1`

## Проверка требований модуля 1

- Регистрация пользователя с проверкой логина, пароля, ФИО, телефона и email.
- Авторизация пользователя с сообщением при неправильном логине или пароле.
- Переходы между регистрацией и авторизацией.
- Просмотр пользователем своих заявок.
- Возможность оставить отзыв о качестве образовательных услуг.
- Формирование заявки: курс, желаемая дата начала обучения, способ оплаты.
- Заявка создается со статусом `Новая`.
- Панель администратора доступна только по `Admin / KorokNET`.
- Администратор видит все заявки и меняет статус на `Идет обучение` или `Обучение завершено`.
- База данных содержит таблицы, типы данных и связи.
- ER-диаграмма находится в `docs/er_diagram.png`.

## Git-команды для сдачи

```bash
git init
git add .
git commit -m "start module 1 project"
git status
git add .
git commit -m "finish module 1 implementation"
```

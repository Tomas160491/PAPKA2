# Корочки.есть — Модуль 2

Готовый комплект файлов для модуля «Разработка дизайна веб-приложений».

## Что реализовано

- адаптивный дизайн всех основных страниц под смартфон 390×844 px;
- отдельные статические HTML-макеты в папке `design/`;
- рабочие PHP-страницы в папке `public/`;
- оптимизированные изображения WebP в `public/assets/images/optimized/`;
- слайдер из 4 изображений одинакового размера с автосменой каждые 3 секунды и кнопками вперед/назад;
- отображение ошибок валидации на формах регистрации, авторизации и создания заявки;
- выпадающий список курсов;
- отзывы доступны только по заявкам со статусом «Обучение завершено»;
- панель администратора с фильтрацией, визуальными статусами, всплывающими сообщениями и имитацией пагинации;
- база данных, seed-данные и ER-диаграмма сохранены из модуля 1 с доработкой под модуль 2.

## Структура

```text
korochki_module2/
  public/                 # рабочее веб-приложение
    index.php
    login.php
    register.php
    dashboard.php
    application_create.php
    admin.php
    assets/style.css
    assets/app.js
    assets/images/...
  design/                 # отдельные HTML-макеты страниц
  src/                    # классы PHP: Auth, User, Application, Review и др.
  database/               # schema.sql и seed.sql
  docs/                   # задание, ER-диаграмма
```

## Запуск

1. Импортировать `database/schema.sql`, затем `database/seed.sql`.
2. Настроить переменные окружения при необходимости:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
3. Запустить из корня проекта:

```bash
php -S localhost:8000 -t public
```

4. Открыть `http://localhost:8000`.

## Доступы

- Администратор: `Admin` / `KorokNET`
- Демонстрационный пользователь: `student1` / `password1`

## Коммиты для репозитория

```bash
git init
git add .
git commit -m "start module 2"
git add .
git commit -m "finish module 2 design and adaptive pages"
```

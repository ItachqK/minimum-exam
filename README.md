# Проект «Минимум к экзамену»: Laravel 10 + AdminLTE + дамп

Учебный проект для демонстрационного экзамена 09.02.07, собранный строго по конспекту
«Минимум к экзамену» (`docs\МИНИМУМ.md`): только обязательные файлы и самый короткий код.

## Стек

Laravel 10 · PHP 8.1 · MySQL 8 · AdminLTE 3. Сборка фронтенда не нужна, `vendor` уже внутри.

## Запуск

1. Скопировать папку на рабочий стол или в `C:\OSPanel\home\`.
2. Создать базу `minimum_ready` (utf8mb4_unicode_ci) и импортировать в неё `database\minimum.sql`.
3. Проверить `.env`: `DB_HOST=127.0.0.1`, `DB_DATABASE=minimum_ready`, `DB_USERNAME=root`, `DB_PASSWORD=`.
   Если на вашем ПК MySQL слушает другой адрес (например, `127.0.1.30`) — поменять `DB_HOST`.
4. Запустить (из папки проекта):

```powershell
php artisan config:clear
php artisan serve --port=8100
```

Открыть `http://127.0.0.1:8100`. Подробнее — `КАК-ЗАПУСТИТЬ.md`.

## Доступы

| Роль | Логин | Пароль |
|---|---|---|
| Администратор | `Admin26` | `Demo20` |

Пользователь регистрируется сам на `/register`.

## Что проверить

1. Вход `Admin26` / `Demo20` → `/admin`: счётчики по статусам и последние заявки.
2. «Все заявки»: фильтр по статусу, поиск по ФИО/логину, сортировка по № / дате / статусу.
3. Регистрация нового пользователя → «Новая заявка» (курс, дата не в прошлом, оплата).
4. Админ меняет статус только вперёд → у пользователя появляется форма отзыва.
5. Отзыв сохраняется один раз; повторный отклоняется; чужая заявка — 403.

## Состав (минимальный набор)

- `routes/web.php` — 13 маршрутов; `app/Http/Kernel.php` — алиас `admin`.
- `app/Http/Controllers/` — `AuthController`, `ApplicationController`, `AdminController`, `ReviewController`.
- `resources/views/` — `layouts/app.blade.php`, `auth/login|register`, `applications/index|create`, `admin/dashboard|applications`.
- `public/css/site.css` — короткий CSS (`.user-area` без сайдбара, акцент `#8a3b2f`).
- `public/img/slides/slide-1..4.png` — слайды для кабинета.
- `public/mockup/*.html` — макеты 390×844; `docs/ER.md` + `docs/er.svg` — ER-диаграмма.
- `database/minimum.sql` — дамп базы (пользователь `Admin26`, 3 статуса, 3 курса).

## Шпаргалка на телефон

- Онлайн (GitHub Pages): https://itachqk.github.io/minimum-exam/ — открой в Safari и добавь на экран «Домой».
- `docs/КОД-МИНИМУМ.md` — весь код на одной странице, удобно открыть в GitHub Mobile.
- `docs/minimum-phone.html` — офлайн-версия с поиском, сворачиваемыми файлами и размерами шрифта; открывается в Safari.
- Раздать по Wi-Fi с ПК: `php -S 0.0.0.0:8099 -t docs` → на телефоне открыть `http://<IP-ПК>:8099/minimum-phone.html`.

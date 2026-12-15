# Students MVC (Лабораторная работа №7)

Веб-приложение на PHP 8.x с использованием объектно-ориентированного подхода, паттерна Repository (учебная ORM) и архитектуры MVC.

## Требования
- Open Server Panel 6.x (PHP 8.x, MySQL 8.0 / MariaDB)
- База данных: `students_db` (таблица `users`)

## Архитектура проекта
- `core.php` — инициализация приложения, автозагрузка классов (`App\`), подключение к БД через PDO.
- `app/Models/User.php` — сущность пользователя.
- `app/Repositories/UserRepository.php` — слой работы с БД (все SQL-запросы).
- `app/Controllers/UserController.php` — обработка HTTP-запросов.
- `app/Views/users/` — HTML-шаблоны.
- `public/index.php` — единая публичная точка входа (DocumentRoot).

## Запуск
1. Настройте корень домена в OSPanel на папку `public/`.
2. Убедитесь, что в MySQL создана БД `students_db` с таблицей `users` (`id`, `name`, `email`).
3. Откройте сайт в браузере.
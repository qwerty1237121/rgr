# Вариант 6. Художественная библиотека

Лабораторная работа по варианту 6. Веб-приложение на PHP + MySQL (PDO) без фреймворков:
каталог книг, CRUD, поиск, фильтрация, сортировка, пагинация, сессии, регистрация,
вход, API и разграничение прав.

## Стек

- PHP 8.2
- MySQL 8.0 (PDO, prepared statements)
- HTML5, CSS3, JavaScript (без библиотек)
- OpenServer Panel (Apache + PHP + MySQL)

## Запуск проекта

### 1. Размещение

Проект лежит в `C:\OpenServer\domains\rgr.local\` (или `C:\OSPanel\home\rgr.local\`).

### 2. Настройка OpenServer

- Домен: `http://rgr.local/`
- `hosts`: `127.0.1.11 rgr.local` (или адрес Apache в вашей версии OpenServer)
- `config.php`: `DB_HOST = '127.0.1.13'` (loopback-адрес MySQL в OpenServer 6) или `'127.0.0.1'` / `'localhost'` в OpenServer 5
- `DB_NAME = 'variant_06'`, `DB_USER = 'root'`, `DB_PASS = ''`

### 3. База данных

База `variant_06` создаётся в phpMyAdmin:

- таблица `books` (id, title, content, created_at, genre ENUM('Роман','Рассказ','Поэзия'))
- таблица `contacts` (id, name, email, message, created_at)
- таблица `users` (id, name, email UNIQUE, password_hash, role ENUM('user','admin'), created_at)

12 книг и 2 контакта заливаются через SQL в phpMyAdmin.
Пользователи регистрируются через `register.php`, роль `admin` выставляется SQL:

```sql
UPDATE users SET role='admin' WHERE email='admin@example.com';

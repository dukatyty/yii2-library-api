<p align="center">
    <a href="https://github.com/yourusername" target="_blank">
        <img src="https://avatars.githubusercontent.com/u/993323" height="100px">
    </a>
    <h1 align="center">Yii2 REST API: Users & Books</h1>
    <br>
</p>

Простой REST API на Yii2 Basic Template с регистрацией пользователей, JWT авторизацией и CRUD для книг.

[![Latest Release](https://img.shields.io/badge/release-v1.0-green)](https://github.com/yourusername/yii2-library-api)
[![PHP Version](https://img.shields.io/badge/php-7.4%2B-blue)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-lightgrey)](LICENSE.md)

---

## 📂 Структура проекта

* `controllers/` — API контроллеры (`UserController`, `BookController`)
* `models/` — Модели (`User`, `Book`)
* `migrations/` — Миграции для таблиц `users` и `books`
* `config/` — Настройки приложения (`db.php`, `web.php`)
* `tests/` — Unit и functional тесты
* `web/` — Точка входа приложения

---

## ⚙️ Требования

* PHP 7.4+
* MySQL или SQLite
* Composer
* (опционально) Docker

---

## 🚀 Установка

### 1. Склонируйте проект

```bash
git clone https://github.com/yourusername/yii2-library-api.git
cd yii2-library-api
```

### 2. Установите зависимости

```bash
composer install
```

### 3. Настройка базы данных

Отредактируйте `config/db.php`:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=yii2_library_api',
    'username' => 'root',
    'password' => '1234',
    'charset' => 'utf8',
];
```

Создайте базу данных вручную:

```sql
CREATE DATABASE yii2_library_api;
```

### 4. Примените миграции

```bash
php yii migrate
```

---

## 🔑 JWT авторизация

* Регистрация: `POST /users`
* Логин: `POST /auth/login` → возвращает JWT
* Все эндпоинты `/books`, кроме `GET /books`, требуют JWT в заголовке:

```
Authorization: Bearer <token>
```

---

## 📖 Эндпоинты

### Пользователи

| Метод | URL         | Описание                                               |
| ----- | ----------- | ------------------------------------------------------ |
| POST  | /users      | Регистрация пользователя (username, email, password)   |
| POST  | /auth/login | Получение JWT токена                                   |
| GET   | /users/{id} | Просмотр профиля (только авторизованному пользователю) |

### Книги

| Метод  | URL         | Описание                   |
| ------ | ----------- | -------------------------- |
| GET    | /books      | Список книг (с пагинацией) |
| POST   | /books      | Добавить книгу (JWT)       |
| GET    | /books/{id} | Просмотр книги             |
| PUT    | /books/{id} | Обновить книгу (JWT)       |
| DELETE | /books/{id} | Удалить книгу (JWT)        |

---

## 💾 Примеры запросов (cURL)

**Регистрация пользователя**

```bash
curl -X POST http://localhost/api/users \
-H "Content-Type: application/json" \
-d '{"username":"testuser","email":"test@test.com","password":"123456"}'
```

**Логин и получение токена**

```bash
curl -X POST http://localhost/api/auth/login \
-H "Content-Type: application/json" \
-d '{"username":"testuser","password":"123456"}'
```

**Добавление книги (JWT)**

```bash
curl -X POST http://localhost/api/books \
-H "Authorization: Bearer <your_token>" \
-H "Content-Type: application/json" \
-d '{"title":"Book Title","author":"Author Name","published_year":2023}'
```

**Получение списка книг**

```bash
curl -X GET http://localhost/api/books
```

---

## 🛠 Тестирование

Unit и functional тесты расположены в `tests/`

```bash
vendor/bin/codecept run
```

---

## 🐳 Docker (опционально)

Создайте `docker-compose.yml` с PHP + Nginx + MySQL

Сборка и запуск:

```bash
docker-compose up -d --build
```

---

## 📜 SQL дамп

SQL дамп базы приложен: `database_dump.sql`

Восстановление базы:

```bash
mysql -u root -p yii2_library_api < database_dump.sql
```

---

## 📄 Лицензия

MIT License — свободно использовать и изменять.

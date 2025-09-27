# 🚀 Effective Mobile - тестовое задание

## 📋 Описание

Требуется реализовать **REST API** для управления списком задач (**To-Do List**) на **PHP** с использованием **Laravel**.

## ✨ Реализованный функционал

### 🔹 Основной:

* Веб-сервер, написанный на **Laravel 12**
* **API** с CRUD-операциями для задач
* Валидация данных
* Использование **MySQL** в качестве базы данных

### 🔹 Дополнительный (по моему желанию):

* Архитектура — **чистая архитектура**
* Регистрация пользователей
* Разворачивание приложения в **Docker** контейнерах
* Документация описана в **Swagger UI**

## 🖼️ Скриншоты

| API                        | Авторизация                         | Пример запроса                 |
|----------------------------|-------------------------------------|--------------------------------|
| ![API](readme_img/img.png) | ![Авторизация](readme_img/img2.png) | ![Запрос](readme_img/img3.png) |

## 🛠️ Сборка проекта

1. 📂 Клонируйте репозиторий:

   ```bash
   git clone https://github.com/waffflezz/em-test.git
   cd em-test
   ```

2. ⚙️ Скопируйте файл окружения и настройте переменные:

   ```bash
   cp .env.example .env
   ```

   Укажите в `.env`:

    * `DB_USERNAME`
    * `DB_PASSWORD`
    * `DB_ROOT_PASSWORD`

3. 🐳 Поднимите контейнеры:

   ```bash
   cd .docker
   docker compose --env-file=./../.env up -d
   ```

4. 📜 Зайдите в контейнер и выполните миграции:

   ```bash
   docker exec -it em-php bash
   php artisan migrate
   ```

5. 🔙 Выйдите из контейнера:

   ```bash
   exit
   ```

## 🌐 Доступ к проекту

* **API проекта** → [http://localhost:80/api](http://localhost:80/api)
* **phpMyAdmin** → [http://localhost:8080](http://localhost:8080)
* **Swagger UI** → [http://localhost:8081](http://localhost:8081)

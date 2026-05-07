# Laravel Catalog API

REST API для каталога товаров с фильтрацией, пагинацией и кэшированием (Redis).

## Требования
- Docker & Docker Compose

## Установка и запуск
1. Склонируйте репозиторий.
2. Скопируйте файл окружения:
   ```bash
   cp .env.example .env
   ```
3. Запустите проект через Laravel Sail:
   ```bash
   ./vendor/bin/sail up -d
   ```
4. Сгенерировать ключ приложения:   
    ```bash
    ./vendor/bin/sail artisan key:generate
    ```   
5. Выполните миграции:
   ```bash
   ./vendor/bin/sail artisan migrate
   ```
6. Запустить генерацию тестовых данных (опционально):
   ```bash
   ./vendor/bin/sail artisan db:seed
   ```

## Тестирование
Для запуска тестов (включая проверку кэширования в Redis) выполните:
    ```bash
    ./vendor/bin/sail test
    ```

## Эндпоинты
- `GET /api/products` — Список товаров (фильтры, пагинация, кэш).
- `POST /api/products` — Создание товара.
- `PUT /api/products/{id}` — Обновление товара.
- `DELETE /api/products/{id}` — Удаление товара.

## Стек
- PHP 8.4 / Laravel 13
- MySQL 8.0
- Redis (для кэширования)
- Architecture: Service Layer (ProductService)

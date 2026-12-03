# Ларек — интернет-магазин на Laravel

[![Tests](https://github.com/kubatovshamil/laravel-shop/actions/workflows/tests.yml/badge.svg)](https://github.com/kubatovshamil/laravel-shop/actions/workflows/tests.yml)

Учебный, но доведённый до конца проект интернет-магазина: каталог с фильтрами, корзина для гостей и авторизованных пользователей, оформление заказа, админка и публичный JSON API. Сделан как портфолио для показа кода на GitHub.

**Стек:** PHP 8.4+, Laravel 13, Blade, SQLite (легко переключается на PostgreSQL/MySQL), Eloquent, Redis-кэш, очереди, PHPUnit, Docker, GitHub Actions.

<p align="center">
  <img src="docs/screenshots/home.png" alt="Главная страница магазина" width="900">
</p>

| Каталог | Админка |
| --- | --- |
| ![Каталог](docs/screenshots/catalog.png) | ![Админка](docs/screenshots/admin-dashboard.png) |

## Что демонстрирует проект

- **Слои и ответственность:** контроллеры тонкие, бизнес-логика вынесена в сервисы, валидация — в Form Request'ах.
- **Работа с деньгами:** цены хранятся в копейках (`price_cents`), форматирование — в `App\Support\Money`.
- **Транзакции и блокировки:** оформление заказа идёт в `DB::transaction()` с `lockForUpdate()`, чтобы не продать один товар дважды.
- **События и очереди:** после заказа диспатчится `OrderPlaced`, слушатель ставит письмо в очередь.
- **Конечный автомат статусов:** переходы заказа описаны в enum и проверяются на сервере.
- **Гостевая корзина:** живёт в БД и привязывается к сессии, а после входа переносится в аккаунт.
- **Права доступа:** middleware для админки, отдельная проверка владельца заказа.
- **Тесты:** 41 тест — сценарии корзины, оформления, авторизации, админки, API и кэша.
- **API:** публичные эндпоинты каталога с пагинацией, фильтрами и rate limiting.
- **Redis-кэш:** главная страница и выдача API кэшируются, а изменения товаров/категорий инвалидируют кэш.

## Функциональность

### Магазин
- Главная с категориями и подборкой новинок.
- Каталог: поиск, фильтр по категории, сортировка по цене/названию/дате, пагинация.
- Карточка товара, похожие товары, остатки.
- Корзина: добавление, изменение количества, удаление, проверка остатка.
- Оформление заказа гостем или авторизованным пользователем.
- Личный кабинет с историей заказов.
- Регистрация, вход, выход, защита от подбора пароля (rate limit).

### Админка
- Дашборд: товары, заказы, выручка, товары с низким остатком.
- CRUD товаров и категорий, мягкое удаление товаров.
- Заказы: фильтры, просмотр состава, смена статуса по допустимым переходам.

### API
- `GET /api/products` — пагинация, `q`, `category`, `sort`, `per_page` (до 50).
- `GET /api/products/{slug}` — карточка товара.
- Лимит 60 запросов в минуту на IP.

## Бизнес-правила

1. Нельзя добавить в корзину больше, чем есть на складе.
2. Остаток проверяется ещё раз при оформлении под блокировкой строки товара.
3. Заказ создаётся целиком или не создаётся вообще (транзакция).
4. После успешного заказа корзина очищается, остатки уменьшаются, событие уходит после коммита.
5. Статусы меняются только по цепочке: `pending → paid → shipped → completed`; из `pending` и `paid` можно отменить. Завершённый и отменённый заказы — финальные.
6. Гостевая корзина сливается с корзиной пользователя при входе/регистрации.

## Архитектура: что смотреть в коде

| Файл | Зачем |
| --- | --- |
| `app/Services/CartService.php` | Гостевая/пользовательская корзина, проверка остатков, слияние корзин |
| `app/Services/CheckoutService.php` | Транзакция, `lockForUpdate`, создание заказа, событие после коммита |
| `app/Enums/OrderStatus.php` | Статусы и допустимые переходы |
| `app/Events/OrderPlaced.php` + `app/Listeners/SendOrderConfirmation.php` | Событие → очередь → письмо |
| `app/Http/Requests/Admin/StoreProductRequest.php` | Валидация и нормализация данных формы |
| `app/Http/Controllers/Admin/OrderController.php` | Проверка перехода статуса на сервере |
| `app/Services/CatalogCache.php` | Redis-кэш главной и API, версионная инвалидация |
| `app/Http/Resources/ProductResource.php` | Контракт JSON API |
| `tests/Feature/CheckoutTest.php` | Ключевой сценарий: заказ, остатки, письмо |
| `tests/Feature/AuthTest.php` | Слияние гостевой корзины после логина |

## Быстрый старт

Требуется PHP 8.4+ и Composer. По умолчанию используется SQLite — отдельная БД не нужна.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Приложение откроется на `http://127.0.0.1:8000`.

Для отправки писем через очередь:

```bash
php artisan queue:work
```

В dev-режиме письма пишутся в `storage/logs/laravel.log` (`MAIL_MAILER=log`).

### Демо-доступ

| Роль | Email | Пароль |
| --- | --- | --- |
| Администратор | `admin@shop.test` | `password` |
| Покупатель | `customer@shop.test` | `password` |

## Docker

```bash
docker compose up --build
```

Магазин будет доступен на `http://localhost:8082`, база — в named volume, кэш — в Redis. Миграции и сиды выполняются автоматически при старте.

Очередь и Redis в контейнере:

```bash
docker compose exec app php artisan queue:work
docker compose exec redis redis-cli
```

## Тесты и качество кода

```bash
php artisan test          # 41 тест
vendor/bin/pint --test    # стиль кода (Laravel Pint)
vendor/bin/pint           # автоисправление
```

CI на GitHub Actions прогоняет тесты и проверку стиля на каждый push и pull request.

## Кэширование

- В Docker `CACHE_STORE=redis`; локально по умолчанию используется database-кэш, чтобы запуск был без зависимостей.
- Главная страница кэшируется на 30 минут (`catalog.home.v1`).
- Выдача API кэшируется на минуту с ключом, включающим версию каталога и все фильтры.
- Создание, изменение или удаление товара/категории сбрасывает главную и увеличивает версию API-кэша.
- Тест `tests/Feature/CacheTest.php` проверяет прогрев и инвалидацию.

## API

```bash
# Список товаров
curl 'http://127.0.0.1:8000/api/products?sort=price_asc&per_page=5'

# Поиск и фильтр по категории
curl 'http://127.0.0.1:8000/api/products?q=книга&category=books'

# Карточка товара
curl 'http://127.0.0.1:8000/api/products/cistyi-kod'
```

Пример ответа:

```json
{
  "data": [
    {
      "id": 6,
      "name": "Чистый код",
      "slug": "chistyy-kod",
      "price": 1890,
      "price_formatted": "1 890 ₽",
      "stock": 20,
      "in_stock": true,
      "category": {"id": 2, "name": "Книги", "slug": "books"}
    }
  ],
  "links": {"first": "...", "last": "...", "prev": null, "next": null},
  "meta": {"current_page": 1, "last_page": 1, "per_page": 12, "total": 1}
}
```

## Структура данных

- `users` — покупатели и администраторы (`is_admin`).
- `categories`, `products` (soft deletes, цены в копейках).
- `carts`, `cart_items` — корзина гостя или пользователя.
- `orders`, `order_items` — снимок названия и цены товара на момент покупки.
- `jobs` — очередь писем.

## Что можно улучшить дальше

- Онлайн-оплата (ЮKassa/Stripe) и вебхуки.
- Redis для кеша, сессий и очередей.
- Larastan/PHPStan на уровне 6+.
- Полнотекстовый поиск (Scout + Meilisearch).
- Админ-API на Sanctum и OpenAPI-схема.

---

Проект учебный: платёжные данные не принимаются, письма в dev-режиме не уходят реальным адресатам.

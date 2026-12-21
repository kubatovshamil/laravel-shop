# Ларёк · интернет-магазин на Laravel 13

[![Tests](https://github.com/kubatovshamil/laravel-shop/actions/workflows/tests.yml/badge.svg)](https://github.com/kubatovshamil/laravel-shop/actions/workflows/tests.yml)

Что произойдёт, если покупатель добавил в корзину два товара, а к моменту оформления один закончился? Заказ не создастся, остаток первого товара не изменится, обе позиции останутся в корзине. Этот сценарий можно проверить в [CheckoutTest](tests/Feature/CheckoutTest.php).

[Витрина](docs/screenshots/home.png) · [Панель администратора](docs/screenshots/admin-dashboard.png)

![Каталог с фильтрами](docs/screenshots/catalog.png)

## От корзины до письма

[CartService](app/Services/CartService.php) хранит гостевую корзину по идентификатору сессии. При входе одинаковые позиции объединяются, а количество ограничивается текущим остатком.

В [CheckoutService](app/Services/CheckoutService.php) я собрал оформление заказа в одну транзакцию. Сначала читаю позиции корзины, затем одним запросом загружаю товары в порядке их ID. Так для трёх позиций нужен один SELECT по таблице товаров вместо четырёх. В [тесте](tests/Feature/CheckoutTest.php) отдельно проверяю число чтений и то, что после изменения цены в заказ попадёт актуальная сумма.

Названия, цены в копейках и количество сохраняются в строках заказа. Последующие правки каталога не меняют историю покупки. При успешном завершении транзакции приложение отправляет событие `OrderPlaced`, а [обработчик](app/Listeners/SendOrderConfirmation.php) в очереди формирует письмо.

Для локальной разработки используется SQLite. Тесты проверяют откат транзакции и состав заказа. Поведение `lockForUpdate()` при конкурентной покупке последней единицы нужно проверять отдельно на PostgreSQL или MySQL.

## Запуск

```sh
docker compose up --build
```

[Магазин](http://localhost:8082) стартует с демо-каталогом и Redis. Войдите как `customer@shop.test` или `admin@shop.test` с паролем `password`. Очередь можно запустить во втором терминале командой `docker compose exec app php artisan queue:work`.

<details>
<summary>Запуск без Docker на PHP 8.4+ с Composer и SQLite</summary>

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Магазин откроется на http://127.0.0.1:8000. При запуске `php artisan queue:work` письма записываются в `storage/logs/laravel.log`.
</details>

## API каталога

```sh
base=http://localhost:8082
curl -sS "$base/api/products?category=books&sort=price_asc&per_page=5"
curl -sS "$base/api/products?q=Symfony"
```

Для карточки товара подставьте `slug` из выдачи в `GET /api/products/{slug}`. Размер страницы ограничен 50 товарами. Для API действует лимит 60 запросов в минуту с одного IP.

[CatalogCache](app/Services/CatalogCache.php) хранит выдачу в течение минуты. Ключ зависит от фильтров, сортировки, страницы и версии каталога. При редактировании карточки меняется версия, поэтому старую выдачу не приходится удалять по одному ключу.

## Как проверить

```sh
php artisan test --filter=CheckoutTest
php artisan test
vendor/bin/pint --test
```

- [AuthTest](tests/Feature/AuthTest.php) проверяет, как гостевая корзина переходит в аккаунт.
- [CacheTest](tests/Feature/CacheTest.php) проверяет обновление каталога после правок.
- [OrderStatus](app/Enums/OrderStatus.php) задаёт допустимые переходы между статусами. Настоящие платежи магазин не принимает.

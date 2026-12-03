<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@shop.test'],
            ['name' => 'Администратор', 'password' => 'password', 'is_admin' => true],
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@shop.test'],
            ['name' => 'Иван Покупатель', 'password' => 'password', 'is_admin' => false],
        );

        $categories = [
            'electronics' => ['Электроника', 'Гаджеты и аксессуары для работы и отдыха.'],
            'books' => ['Книги', 'Подборка для тех, кто любит читать и учиться.'],
            'home' => ['Дом и уют', 'Вещи, которые делают дом теплее.'],
            'sport' => ['Спорт', 'Всё для тренировок и активного отдыха.'],
            'accessories' => ['Аксессуары', 'Небольшие детали с большим характером.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description],
            );
        }

        $catalog = [
            ['electronics', 'Беспроводные наушники Air Tone', 899000, 14, 'Наушники с активным шумоподавлением и зарядом до 30 часов.'],
            ['electronics', 'Механическая клавиатура Type 75', 1249000, 8, 'Компактная клавиатура 75% с hot-swap переключателями.'],
            ['electronics', 'Монитор View 27"', 3299000, 5, 'IPS-матрица 2K, 165 Гц и тонкие рамки.'],
            ['electronics', 'Умная лампа Glow Mini', 349000, 22, 'Лампа с регулировкой температуры света и сценариями.'],
            ['electronics', 'Пауэрбанк Nomad 20K', 459000, 30, 'Быстрая зарядка 65 Вт, два USB-C и дисплей.'],
            ['books', 'Чистый код', 189000, 20, 'Классика Роберта Мартина о том, как писать поддерживаемый код.'],
            ['books', 'Паттерны проектирования', 219000, 12, 'Настольная книга о повторяемых решениях в разработке.'],
            ['books', 'Atomic Habits', 149000, 25, 'Про привычки, системы и маленькие шаги к большим целям.'],
            ['books', 'Symfony в действии', 259000, 9, 'Практическое руководство по современному Symfony.'],
            ['books', 'Laravel. Полное руководство', 279000, 11, 'От маршрутов до очередей на практических примерах.'],
            ['home', 'Кашемировый плед Cloud', 549000, 7, 'Мягкий плед из смесового кашемира, 130×180 см.'],
            ['home', 'Керамическая кружка Daily', 129000, 40, 'Кружка ручной работы, 350 мл, приятная матовая глазурь.'],
            ['home', 'Ароматическая свеча Cedar', 189000, 18, 'Кедр, ветивер и немного дыма — на 40 часов горения.'],
            ['home', 'Настольная лампа Arc', 479000, 6, 'Минималистичная лампа с тёплым рассеянным светом.'],
            ['sport', 'Коврик для йоги Flow', 249000, 16, 'Нескользящее покрытие и толщина 5 мм.'],
            ['sport', 'Гантели Smart 2×5 кг', 399000, 10, 'Сборные гантели с удобным покрытием.'],
            ['sport', 'Бутылка Hydro 750', 99000, 35, 'Держит холод 24 часа, крышка с трубочкой.'],
            ['sport', 'Спортивная сумка Duffel', 429000, 8, 'Отделение для обуви и регулируемый ремень.'],
            ['accessories', 'Кожаный кошелёк Slim', 319000, 13, 'Тонкий кошелёк на четыре карты.'],
            ['accessories', 'Рюкзак City 18L', 699000, 9, 'Рюкзак для ноутбука 16", влагозащитная ткань.'],
            ['accessories', 'Очки Sunset', 259000, 21, 'УФ-защита и ацетатная оправа.'],
            ['accessories', 'Термокружка Travel', 219000, 27, 'Двойные стенки, герметичная крышка, 450 мл.'],
        ];

        foreach ($catalog as [$categorySlug, $name, $priceCents, $stock, $description]) {
            $category = Category::query()->where('slug', $categorySlug)->first();

            Product::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $category?->id,
                    'name' => $name,
                    'description' => $description,
                    'price_cents' => $priceCents,
                    'stock' => $stock,
                    'image_url' => '/images/covers/'.$categorySlug.'.svg',
                    'is_active' => true,
                ],
            );
        }

        if (Order::query()->doesntExist()) {
            $order = Order::query()->create([
                'user_id' => $customer->id,
                'number' => 'ORD-'.now()->format('Ymd').'-DEMO01',
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'shipping_address' => 'Москва, ул. Примерная, д. 1, кв. 2',
                'total_cents' => 1088000,
                'status' => OrderStatus::Paid,
            ]);

            $order->items()->createMany([
                [
                    'product_id' => null,
                    'product_name' => 'Беспроводные наушники Air Tone',
                    'unit_price_cents' => 899000,
                    'quantity' => 1,
                    'subtotal_cents' => 899000,
                ],
                [
                    'product_id' => null,
                    'product_name' => 'Керамическая кружка Daily',
                    'unit_price_cents' => 129000,
                    'quantity' => 1,
                    'subtotal_cents' => 129000,
                ],
            ]);
        }

        $admin->forceFill(['is_admin' => true])->save();
    }
}

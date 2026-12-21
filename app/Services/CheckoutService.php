<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * @param  array{customer_name: string, customer_email: string, shipping_address: string}  $data
     */
    public function placeOrder(Cart $cart, array $data): Order
    {
        $order = DB::transaction(function () use ($cart, $data) {
            $items = $cart->items()->orderBy('product_id')->lockForUpdate()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Корзина пуста — добавьте товары перед оформлением.',
                ]);
            }

            // Корзины с общими товарами должны запрашивать блокировки в одном порядке.
            $products = Product::query()
                ->whereKey($items->pluck('product_id')->all())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalCents = 0;
            $preparedItems = [];

            foreach ($items as $item) {
                $product = $products->get($item->product_id);

                if ($product === null || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Один из товаров больше не продаётся. Удалите его из корзины.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Недостаточно товара «{$product->name}»: в наличии {$product->stock} шт.",
                    ]);
                }

                $subtotal = $product->price_cents * $item->quantity;
                $totalCents += $subtotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price_cents' => $product->price_cents,
                    'quantity' => $item->quantity,
                    'subtotal_cents' => $subtotal,
                ];

                $product->decrement('stock', $item->quantity);
            }

            $order = Order::query()->create([
                'user_id' => $cart->user_id,
                'number' => $this->generateNumber(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'shipping_address' => $data['shipping_address'],
                'total_cents' => $totalCents,
                'status' => OrderStatus::Pending,
            ]);

            $order->items()->createMany($preparedItems);
            $cart->items()->whereKey($items->modelKeys())->delete();

            return $order;
        });

        // Событие отправляем после коммита, чтобы слушатель не увидел незакоммиченные данные.
        OrderPlaced::dispatch($order);

        return $order;
    }

    private function generateNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}

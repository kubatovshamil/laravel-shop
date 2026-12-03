<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function cart(): Cart
    {
        $user = Auth::user();

        if ($user instanceof User) {
            return Cart::query()->firstOrCreate(['user_id' => $user->id]);
        }

        return Cart::query()->firstOrCreate([
            'user_id' => null,
            'session_id' => session()->getId(),
        ]);
    }

    public function add(Product $product, int $quantity): CartItem
    {
        $this->ensureAvailable($product);

        $quantity = max(1, $quantity);
        $cart = $this->cart();
        $existing = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = ($existing?->quantity ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "В наличии только {$product->stock} шт. товара «{$product->name}».",
            ]);
        }

        return $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $newQuantity],
        );
    }

    public function update(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Количество должно быть не меньше 1.',
            ]);
        }

        $product = $item->product;

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "В наличии только {$product->stock} шт. товара «{$product->name}».",
            ]);
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    /**
     * Переносит гостевую корзину в аккаунт пользователя после входа.
     * Вызывается до regenerate() сессии, пока старый session_id ещё известен.
     */
    public function mergeGuestCart(User $user, string $guestSessionId): void
    {
        $guestCart = Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $guestSessionId)
            ->with('items.product')
            ->first();

        if ($guestCart === null) {
            return;
        }

        DB::transaction(function () use ($user, $guestCart) {
            $userCart = Cart::query()->firstOrCreate(['user_id' => $user->id]);

            foreach ($guestCart->items as $item) {
                if ($item->product === null || ! $item->product->is_active || $item->product->stock < 1) {
                    continue;
                }

                $existing = $userCart->items()->firstOrCreate(
                    ['product_id' => $item->product_id],
                    ['quantity' => 0],
                );

                $existing->update([
                    'quantity' => min(
                        $existing->quantity + $item->quantity,
                        $item->product->stock,
                    ),
                ]);
            }

            $guestCart->delete();
        });
    }

    private function ensureAvailable(Product $product): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'product' => 'Этот товар больше не продаётся.',
            ]);
        }

        if ($product->stock < 1) {
            throw ValidationException::withMessages([
                'product' => 'Товара нет в наличии.',
            ]);
        }
    }
}

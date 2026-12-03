<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $carts) {}

    public function index(): View
    {
        $cart = $this->carts->cart()->load('items.product');

        return view('cart.index', ['cart' => $cart]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $this->carts->add($product, $validated['quantity']);

        return back()->with('status', "«{$product->name}» добавлен в корзину.");
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->ensureOwned($item);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $this->carts->update($item, $validated['quantity']);

        return back()->with('status', 'Количество обновлено.');
    }

    public function destroy(CartItem $item): RedirectResponse
    {
        $this->ensureOwned($item);

        $this->carts->remove($item);

        return back()->with('status', 'Товар удалён из корзины.');
    }

    private function ensureOwned(CartItem $item): void
    {
        abort_unless($item->cart_id === $this->carts->cart()->id, 404);
    }
}

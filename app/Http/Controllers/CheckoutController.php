<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $carts,
        private readonly CheckoutService $checkout,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->carts->cart()->load('items.product');

        if ($cart->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('status', 'Корзина пуста — добавьте товары перед оформлением.');
        }

        return view('checkout.index', [
            'cart' => $cart,
            'user' => $request->user(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $order = $this->checkout->placeOrder(
            $this->carts->cart(),
            $request->validated(),
        );

        $request->session()->put('last_order_id', $order->id);

        return redirect()
            ->route('checkout.success')
            ->with('status', 'Заказ оформлен! Мы отправили детали на почту.');
    }

    public function success(Request $request): View|RedirectResponse
    {
        $orderId = $request->session()->get('last_order_id');

        if ($orderId === null) {
            return redirect()->route('home');
        }

        $order = Order::query()->with('items')->find($orderId);

        if ($order === null) {
            return redirect()->route('home');
        }

        return view('checkout.success', ['order' => $order]);
    }
}

<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('account.orders.index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->canBeViewedBy(auth()->user()), 403);

        $order->load('items');

        return view('account.orders.show', ['order' => $order]);
    }
}

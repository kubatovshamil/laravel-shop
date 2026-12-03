<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'products' => Product::query()->count(),
            'orders' => Order::query()->count(),
            'revenue' => Order::query()
                ->whereIn('status', [OrderStatus::Paid, OrderStatus::Completed])
                ->sum('total_cents'),
            'pending' => Order::query()->where('status', OrderStatus::Pending)->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentOrders' => Order::query()->latest()->take(8)->get(),
            'lowStock' => Product::query()
                ->active()
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->take(6)
                ->get(),
        ]);
    }
}

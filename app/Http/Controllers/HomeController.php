<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function __invoke(): View
    {
        $data = $this->cache->rememberHome(function (): array {
            $categories = Category::query()
                ->withCount(['products' => fn ($query) => $query->active()])
                ->orderBy('name')
                ->get();

            $products = Product::query()
                ->active()
                ->with('category')
                ->latest()
                ->take(8)
                ->get();

            return [
                'categories' => $categories,
                'products' => $products,
            ];
        });

        return view('home', $data);
    }
}

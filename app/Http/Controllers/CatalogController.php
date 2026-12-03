<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $sort = (string) $request->string('sort', 'newest');

        $products = Product::query()
            ->active()
            ->with('category')
            ->search($request->string('q')->toString())
            ->when(
                $request->filled('category'),
                fn (Builder $query) => $query->whereHas(
                    'category',
                    fn (Builder $category) => $category->where('slug', $request->string('category')),
                ),
            )
            ->when($sort === 'price_asc', fn (Builder $query) => $query->orderBy('price_cents'))
            ->when($sort === 'price_desc', fn (Builder $query) => $query->orderByDesc('price_cents'))
            ->when($sort === 'name', fn (Builder $query) => $query->orderBy('name'))
            ->when($sort === 'newest', fn (Builder $query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $request->string('q')->toString(),
                'category' => $request->string('category')->toString(),
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $related = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('catalog.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}

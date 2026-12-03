<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $sort = $request->string('sort', 'newest')->toString();
        $perPage = min(max($request->integer('per_page', 12), 1), 50);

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
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product->load('category'));
    }
}

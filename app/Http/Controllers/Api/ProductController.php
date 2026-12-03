<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function index(Request $request): JsonResponse
    {
        $sort = $request->string('sort', 'newest')->toString();
        $perPage = min(max($request->integer('per_page', 12), 1), 50);
        $query = $request->string('q')->toString();
        $category = $request->string('category')->toString();
        $page = $request->integer('page', 1);

        $fingerprint = md5((string) json_encode([
            'q' => $query,
            'category' => $category,
            'sort' => $sort,
            'per_page' => $perPage,
            'page' => $page,
        ]));

        $payload = $this->cache->rememberApi($fingerprint, function () use ($query, $category, $sort, $perPage) {
            $products = Product::query()
                ->active()
                ->with('category')
                ->search($query)
                ->when(
                    $category !== '',
                    fn (Builder $builder) => $builder->whereHas(
                        'category',
                        fn (Builder $categoryQuery) => $categoryQuery->where('slug', $category),
                    ),
                )
                ->when($sort === 'price_asc', fn (Builder $builder) => $builder->orderBy('price_cents'))
                ->when($sort === 'price_desc', fn (Builder $builder) => $builder->orderByDesc('price_cents'))
                ->when($sort === 'name', fn (Builder $builder) => $builder->orderBy('name'))
                ->when($sort === 'newest', fn (Builder $builder) => $builder->latest())
                ->paginate($perPage)
                ->withQueryString();

            return ProductResource::collection($products)->response()->getData(true);
        });

        return response()->json($payload);
    }

    public function show(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product->load('category'));
    }
}

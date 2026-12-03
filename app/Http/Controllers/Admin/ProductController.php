<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->search($request->string('q')->toString())
            ->when(
                $request->string('status')->toString() === 'inactive',
                fn ($query) => $query->where('is_active', false),
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'stock' => 0]),
            'categories' => Category::query()->orderBy('name')->get(),
            'action' => route('admin.products.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $data['slug'] = $this->resolveSlug(($data['slug'] ?? null) ?: $data['name']);

        Product::query()->create($data);
        $this->cache->forgetCatalog();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Товар создан.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'action' => route('admin.products.update', $product),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $data['slug'] = $this->resolveSlug(
            ($data['slug'] ?? null) ?: $product->slug,
            $product,
        );

        $product->update($data);
        $this->cache->forgetCatalog();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Товар обновлён.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        $this->cache->forgetCatalog();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Товар удалён из каталога.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareData(array $data): array
    {
        $data['price_cents'] = (int) round(((float) $data['price']) * 100);
        unset($data['price']);

        return $data;
    }

    private function resolveSlug(string $source, ?Product $ignore = null): string
    {
        $base = Str::slug($source) ?: 'product';
        $slug = $base;
        $counter = 2;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

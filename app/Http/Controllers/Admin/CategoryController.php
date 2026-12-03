<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\CatalogCache;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct(private readonly CatalogCache $cache) {}

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()
                ->withCount('products')
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(($data['slug'] ?? null) ?: $data['name']);

        Category::query()->create($data);
        $this->cache->forgetCatalog();

        return back()->with('status', 'Категория создана.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(($data['slug'] ?? null) ?: $category->slug, $category);

        $category->update($data);
        $this->cache->forgetCatalog();

        return back()->with('status', 'Категория обновлена.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        $this->cache->forgetCatalog();

        return back()->with('status', 'Категория удалена, товары остались без категории.');
    }

    private function resolveSlug(string $source, ?Category $ignore = null): string
    {
        $base = Str::slug($source) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

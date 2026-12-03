<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_paginated_active_products(): void
    {
        $category = Category::factory()->create(['name' => 'Книги', 'slug' => 'books']);
        Product::factory()->for($category)->create(['name' => 'Чистый код']);
        Product::factory()->inactive()->create(['name' => 'Скрытый товар']);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'slug', 'price', 'price_formatted', 'stock', 'in_stock', 'category'],
                ],
                'links',
                'meta',
            ])
            ->assertJsonPath('data.0.name', 'Чистый код')
            ->assertJsonPath('data.0.category.slug', 'books');
    }

    public function test_api_supports_search_and_sorting(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['name' => 'Дешёвый товар', 'price_cents' => 10000]);
        Product::factory()->for($category)->create(['name' => 'Дорогой товар', 'price_cents' => 90000]);

        $this->getJson('/api/products?sort=price_desc')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Дорогой товар');

        $this->getJson('/api/products?q=Дешёвый')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Дешёвый товар');
    }

    public function test_api_returns_not_found_for_inactive_product(): void
    {
        $product = Product::factory()->inactive()->create();

        $this->getJson('/api/products/'.$product->slug)->assertNotFound();
    }

    public function test_api_handles_product_without_category(): void
    {
        Product::factory()->create(['category_id' => null, 'is_active' => true]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('data.0.category', null);
    }
}

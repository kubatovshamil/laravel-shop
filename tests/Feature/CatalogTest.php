<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_active_products_only(): void
    {
        $category = Category::factory()->create();
        $active = Product::factory()->for($category)->create(['name' => 'Активный товар']);
        $inactive = Product::factory()->for($category)->create([
            'name' => 'Скрытый товар',
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($active->name);
        $response->assertDontSee($inactive->name);
        $response->assertSee($category->name);
    }

    public function test_catalog_can_be_filtered_by_search(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['name' => 'Механическая клавиатура']);
        Product::factory()->for($category)->create(['name' => 'Керамическая кружка']);

        $this->get('/catalog?q=клавиатура')
            ->assertOk()
            ->assertSee('Механическая клавиатура')
            ->assertDontSee('Керамическая кружка');
    }

    public function test_catalog_can_be_filtered_by_category_slug(): void
    {
        $books = Category::factory()->create(['name' => 'Книги', 'slug' => 'books']);
        $sport = Category::factory()->create(['name' => 'Спорт', 'slug' => 'sport']);
        Product::factory()->for($books)->create(['name' => 'Чистый код']);
        Product::factory()->for($sport)->create(['name' => 'Коврик для йоги']);

        $this->get('/catalog?category=books')
            ->assertOk()
            ->assertSee('Чистый код')
            ->assertDontSee('Коврик для йоги');
    }

    public function test_inactive_product_page_returns_not_found(): void
    {
        $product = Product::factory()->inactive()->create(['slug' => 'hidden-product']);

        $this->get('/catalog/'.$product->slug)->assertNotFound();
    }

    public function test_product_page_shows_active_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Кожаный кошелёк',
            'slug' => 'leather-wallet',
            'description' => 'Тонкий кошелёк на четыре карты.',
        ]);

        $this->get('/catalog/'.$product->slug)
            ->assertOk()
            ->assertSee('Кожаный кошелёк')
            ->assertSee('Тонкий кошелёк на четыре карты.');
    }
}

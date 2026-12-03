<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CatalogCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_cached_and_cache_is_reset_after_catalog_change(): void
    {
        $this->get('/')->assertOk();

        $this->assertTrue(Cache::has(CatalogCache::HOME_KEY));

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'name' => 'Товар после кэша',
                'price' => '1000',
                'stock' => 5,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/products');

        $this->assertFalse(Cache::has(CatalogCache::HOME_KEY));
    }
}

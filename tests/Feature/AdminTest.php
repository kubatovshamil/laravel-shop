<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_open_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Обзор');
    }

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'name' => 'Новый товар',
                'category_id' => $category->id,
                'price' => '1990.50',
                'stock' => 7,
                'description' => 'Описание товара',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', [
            'name' => 'Новый товар',
            'slug' => 'novyi-tovar',
            'price_cents' => 199050,
            'stock' => 7,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['price_cents' => 10000, 'stock' => 2]);

        $this->actingAs($admin)
            ->put('/admin/products/'.$product->slug, [
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => '250.00',
                'stock' => 9,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price_cents' => 25000,
            'stock' => 9,
        ]);
    }

    public function test_admin_can_change_order_status_along_allowed_flow(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Pending]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'paid'])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
    }

    public function test_admin_cannot_skip_order_status_flow(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Paid]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'completed'])
            ->assertSessionHasErrors('status');

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
    }

    public function test_non_admin_cannot_create_product(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/products', [])
            ->assertForbidden();
    }
}

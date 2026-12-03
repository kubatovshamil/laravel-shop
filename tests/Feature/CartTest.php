<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = Product::factory()->create(['stock' => 10, 'price_cents' => 100000]);

        $this->persistSession(
            $this->post(route('cart.store', $product), ['quantity' => 2])->assertRedirect()
        );

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->get('/cart')
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('2 000 ₽');
    }

    public function test_cannot_add_more_items_than_available_in_stock(): void
    {
        $product = Product::factory()->create(['stock' => 2]);

        $this->post(route('cart.store', $product), ['quantity' => 3])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_quantity_can_be_updated(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 1]));

        $item = CartItem::query()->firstOrFail();

        $this->patch(route('cart.update', $item), ['quantity' => 4])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 4,
        ]);
    }

    public function test_item_can_be_removed_from_cart(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 1]));

        $item = CartItem::query()->firstOrFail();

        $this->delete(route('cart.destroy', $item))->assertRedirect();

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_user_cannot_update_someone_elses_cart_item(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 1]));
        $item = CartItem::query()->firstOrFail();

        $stranger = User::factory()->create();

        $this->actingAs($stranger)
            ->patch(route('cart.update', $item), ['quantity' => 5])
            ->assertNotFound();
    }
}

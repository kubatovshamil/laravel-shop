<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_checkout_and_stock_is_reserved(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'stock' => 5,
            'price_cents' => 100000,
            'is_active' => true,
        ]);

        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 2]));

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Иван Петров',
            'customer_email' => 'ivan@example.com',
            'shipping_address' => 'Москва, ул. Ленина, 1',
        ]);

        $response->assertRedirect(route('checkout.success'));

        $order = Order::query()->firstOrFail();

        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(200000, $order->total_cents);
        $this->assertNull($order->user_id);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'subtotal_cents' => 200000,
        ]);

        Mail::assertSent(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) use ($order) {
            return $mail->hasTo('ivan@example.com')
                && $mail->order->is($order);
        });

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('Иван Петров');
    }

    public function test_checkout_fails_when_stock_is_not_enough(): void
    {
        $product = Product::factory()->create(['stock' => 1, 'is_active' => true]);
        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 1]));

        $product->update(['stock' => 0]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Иван Петров',
            'customer_email' => 'ivan@example.com',
            'shipping_address' => 'Москва, ул. Ленина, 1',
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 1]);
    }

    public function test_checkout_requires_valid_customer_data(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $this->persistSession($this->post(route('cart.store', $product), ['quantity' => 1]));

        $this->post(route('checkout.store'), [])
            ->assertSessionHasErrors(['customer_name', 'customer_email', 'shipping_address']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_authenticated_order_is_linked_to_user(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($user);
        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'shipping_address' => 'Санкт-Петербург, Невский пр., 10',
        ])->assertRedirect(route('checkout.success'));

        $this->assertDatabaseHas('orders', ['user_id' => $user->id]);
    }
}

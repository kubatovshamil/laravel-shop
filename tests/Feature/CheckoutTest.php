<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_checkout_reads_all_products_in_one_query(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->actingAs($user);
        $products = Product::factory()->count(3)->create([
            'stock' => 5, 'price_cents' => 1500, 'is_active' => true,
        ]);
        foreach ($products as $product) {
            $this->post(route('cart.store', $product), ['quantity' => 2])->assertSessionHasNoErrors();
        }

        $products->first()->update(['price_cents' => 2000]);
        $table = DB::connection()->getQueryGrammar()->wrapTable('products');
        DB::enableQueryLog();
        $this->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'shipping_address' => 'Москва, ул. Ленина, 1',
        ])->assertRedirect(route('checkout.success'));
        DB::disableQueryLog();

        $reads = array_filter(DB::getQueryLog(), fn (array $entry) => str_contains($entry['query'], "from $table"));
        $this->assertCount(1, $reads);
        $this->assertSame(10000, Order::query()->sole()->total_cents);
        $this->assertDatabaseCount('order_items', 3);
        foreach ($products as $product) {
            $this->assertSame(3, $product->fresh()->stock);
        }
    }

    public function test_shortage_on_second_item_rolls_back_the_whole_order(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->actingAs($user);
        $first = Product::factory()->create(['stock' => 5, 'is_active' => true]);
        $last = Product::factory()->create(['stock' => 2, 'is_active' => true]);
        $this->post(route('cart.store', $first), ['quantity' => 2])->assertSessionHasNoErrors();
        $this->post(route('cart.store', $last), ['quantity' => 2])->assertSessionHasNoErrors();
        $last->update(['stock' => 1]);

        $this->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'shipping_address' => 'Москва, ул. Ленина, 1',
        ])->assertSessionHasErrors('cart');

        $this->assertSame(5, $first->fresh()->stock);
        $this->assertSame(1, $last->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 2);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        Mail::assertNothingSent();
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

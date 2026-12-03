<?php

use App\Enums\AnalyticKey;
use App\Enums\ShippingStatus;
use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

/**
 * @return array<string, string>
 */
function shippingData(): array
{
    return [
        'shipping_name' => 'Ana López',
        'shipping_email' => 'ana@example.com',
        'shipping_address' => 'Calle Mayor 1',
        'shipping_city' => 'Madrid',
        'shipping_postal_code' => '28013',
    ];
}

test('guests are redirected to login when accessing the cart', function (): void {
    $this->get(route('cart.index'))->assertRedirect(route('login'));
});

test('a user can add a product to their cart', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10]);

    $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertSessionHasNoErrors();

    expect(Cart::query()->whereBelongsTo($user)->where('product_id', $product->id)->value('quantity'))->toBe(2);
    expect(Analytic::query()->where('key', AnalyticKey::ProductAddedToCart->value)->where('product_id', $product->id)->count())->toBe(1);
});

test('a user cannot add more units than the available stock', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 1]);

    $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 5,
    ])->assertSessionHasErrors('quantity');

    expect(Cart::query()->count())->toBe(0);
});

test('a user cannot modify another user cart item', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $cartItem = Cart::factory()->for($owner)->create();

    $this->actingAs($intruder)->delete(route('cart.destroy', $cartItem))->assertNotFound();

    expect(Cart::query()->find($cartItem->id))->not->toBeNull();
});

test('the full funnel from view to purchase is recorded', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 5, 'price' => 10]);

    $this->actingAs($user);

    $this->get(route('products.show', $product))->assertOk();
    $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);
    $this->get(route('orders.create'))->assertOk();

    $response = $this->post(route('orders.store'), shippingData());

    $order = Order::query()->whereBelongsTo($user)->firstOrFail();
    $response->assertRedirect(route('orders.show', $order));

    expect($order->shipping_status)->toBe(ShippingStatus::Pending)
        ->and((float) $order->total_amount)->toBe(20.0)
        ->and($order->items)->toHaveCount(1)
        ->and($product->fresh()->stock)->toBe(3)
        ->and(Cart::query()->whereBelongsTo($user)->count())->toBe(0);

    $recordedKeys = Analytic::query()->where('product_id', $product->id)->pluck('key')->all();

    expect($recordedKeys)->toContain(
        AnalyticKey::ProductViewed->value,
        AnalyticKey::ProductAddedToCart->value,
        AnalyticKey::CheckoutStarted->value,
        AnalyticKey::ProductPurchased->value,
    );

    expect(Analytic::query()->where('key', AnalyticKey::OrderCreated->value)->where('order_id', $order->id)->exists())->toBeTrue();
});

test('checkout with an empty cart redirects back to the cart', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('orders.create'))->assertRedirect(route('cart.index'));
});

test('a user cannot see another user order', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $order = Order::factory()->for($owner)->create();

    $this->actingAs($intruder)->get(route('orders.show', $order))->assertNotFound();
});

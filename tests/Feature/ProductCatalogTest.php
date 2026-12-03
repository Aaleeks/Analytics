<?php

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;

beforeEach(function (): void {
    $this->withoutVite();
});

test('the catalog lists active products only', function (): void {
    $visible = Product::factory()->create(['name' => 'Producto Visible']);
    $hidden = Product::factory()->inactive()->create(['name' => 'Producto Oculto']);

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee($visible->name)
        ->assertDontSee($hidden->name);
});

test('the catalog filters by category and price', function (): void {
    $audio = Category::factory()->create(['slug' => 'audio']);
    $gaming = Category::factory()->create(['slug' => 'gaming']);

    $cheapAudio = Product::factory()->for($audio)->create(['name' => 'Auriculares Baratos', 'price' => 20]);
    $expensiveAudio = Product::factory()->for($audio)->create(['name' => 'Auriculares Caros', 'price' => 300]);
    $gamingProduct = Product::factory()->for($gaming)->create(['name' => 'Teclado Gaming', 'price' => 25]);

    $this->get(route('products.index', ['category' => 'audio', 'max_price' => 50]))
        ->assertOk()
        ->assertSee($cheapAudio->name)
        ->assertDontSee($expensiveAudio->name)
        ->assertDontSee($gamingProduct->name);
});

test('searching the catalog records a search analytic with the result ids', function (): void {
    $product = Product::factory()->create(['name' => 'Monitor Ultrawide']);
    Product::factory()->create(['name' => 'Altavoz Portátil']);

    $this->get(route('products.index', ['search' => 'Ultrawide']))->assertOk();

    $analytic = Analytic::query()->where('key', AnalyticKey::ProductSearched->value)->firstOrFail();

    expect($analytic->metadata['results_count'])->toBe(1)
        ->and($analytic->metadata['product_ids'])->toBe([$product->id])
        ->and($analytic->product_id)->toBe($product->id);
});

test('viewing the catalog without filters does not record a search', function (): void {
    Product::factory()->create();

    $this->get(route('products.index'))->assertOk();

    expect(Analytic::query()->count())->toBe(0);
});

test('viewing a product records a view analytic', function (): void {
    $product = Product::factory()->create();

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee($product->name);

    expect(Analytic::query()->where('key', AnalyticKey::ProductViewed->value)->where('product_id', $product->id)->count())->toBe(1);
});

test('an inactive product page returns not found', function (): void {
    $product = Product::factory()->inactive()->create();

    $this->get(route('products.show', $product))->assertNotFound();
});

test('every seeded product has an image file that exists', function (): void {
    $this->seed();

    $products = Product::query()->get();

    expect($products)->not->toBeEmpty();

    foreach ($products as $product) {
        expect($product->image_url)->not->toBeNull()
            ->and(public_path($product->image_url))->toBeFile();
    }
});

test('the product image is shown in the catalog and the product page', function (): void {
    $product = Product::factory()->create(['image_url' => '/images/products/ultrabook-pro-14.svg']);

    $this->get(route('products.index'))->assertOk()->assertSee($product->image_url);
    $this->get(route('products.show', $product))->assertOk()->assertSee($product->image_url);
});

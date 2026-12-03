<?php

namespace Database\Seeders;

use App\Enums\AnalyticKey;
use App\Enums\ShippingStatus;
use App\Models\Analytic;
use App\Models\Category;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Administrador NovaStore',
            'email' => 'admin@novastore.test',
        ]);

        $customer = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+34 600 123 456',
            'address' => 'Calle Mayor 42',
            'city' => 'Madrid',
            'postal_code' => '28013',
        ]);

        $categories = collect([
            ['name' => 'Electrónica', 'slug' => 'electronica', 'description' => 'Portátiles, monitores y tecnología diaria.'],
            ['name' => 'Audio', 'slug' => 'audio', 'description' => 'Auriculares, altavoces y micrófonos de estudio.'],
            ['name' => 'Hogar Inteligente', 'slug' => 'hogar-inteligente', 'description' => 'Iluminación, sensores y automatización del hogar.'],
            ['name' => 'Gaming', 'slug' => 'gaming', 'description' => 'Periféricos mecánicos y accesorios de competición.'],
            ['name' => 'Accesorios', 'slug' => 'accesorios', 'description' => 'Cables, soportes, fundas y cargadores rápidos.'],
        ])->map(fn (array $data): Category => Category::query()->create($data));

        $catalog = [
            ['category' => 0, 'name' => 'Ultrabook Pro 14', 'brand' => 'NordicTech', 'price' => 1199.00, 'stock' => 12, 'featured' => true],
            ['category' => 0, 'name' => 'Monitor 4K IPS 27"', 'brand' => 'NordicTech', 'price' => 389.00, 'stock' => 18, 'featured' => true],
            ['category' => 1, 'name' => 'Auriculares ANC Studio', 'brand' => 'Solstice', 'price' => 199.00, 'stock' => 25, 'featured' => true],
            ['category' => 1, 'name' => 'Altavoz Bluetooth Compact', 'brand' => 'Solstice', 'price' => 79.90, 'stock' => 30, 'featured' => false],
            ['category' => 2, 'name' => 'Lámpara LED Ambiental', 'brand' => 'AuraHome', 'price' => 54.50, 'stock' => 40, 'featured' => false],
            ['category' => 2, 'name' => 'Termostato Wi-Fi Smart', 'brand' => 'AuraHome', 'price' => 129.00, 'stock' => 15, 'featured' => false],
            ['category' => 3, 'name' => 'Teclado Mecánico RGB 75%', 'brand' => 'Kinetix', 'price' => 109.00, 'stock' => 22, 'featured' => true],
            ['category' => 3, 'name' => 'Ratón Ultraligero Pro', 'brand' => 'Kinetix', 'price' => 69.00, 'stock' => 28, 'featured' => false],
            ['category' => 4, 'name' => 'Hub USB-C 8 en 1', 'brand' => 'Veloce', 'price' => 49.00, 'stock' => 35, 'featured' => false],
            ['category' => 4, 'name' => 'Cargador GaN 100W', 'brand' => 'Veloce', 'price' => 59.00, 'stock' => 24, 'featured' => false],
        ];

        $products = collect($catalog)->map(function (array $item, int $index) use ($categories): Product {
            $category = $categories->get($item['category']);

            $slug = Str::slug($item['name']);

            return Product::query()->create([
                'category_id' => $category->id,
                'name' => $item['name'],
                'slug' => $slug,
                'image_url' => "/images/products/{$slug}.svg",
                'sku' => sprintf('NVS-%04d', $index + 1),
                'brand' => $item['brand'],
                'description' => "{$item['name']} de {$item['brand']}, diseñado para ofrecer máximo rendimiento y fiabilidad en el día a día.",
                'price' => $item['price'],
                'stock' => $item['stock'],
                'is_active' => true,
                'is_featured' => $item['featured'],
            ]);
        });

        $sampleOrder = Order::query()->create([
            'order_number' => 'ORD-'.now()->format('Ymd').'-DEMO01',
            'user_id' => $customer->id,
            'shipping_status' => ShippingStatus::Shipped,
            'total_amount' => 308.00,
            'shipping_name' => $customer->name,
            'shipping_email' => $customer->email,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'shipping_postal_code' => $customer->postal_code,
            'shipped_at' => now()->subDay(),
        ]);

        $purchasedA = $products[2];
        $purchasedB = $products[6];

        OrderItem::query()->create([
            'order_id' => $sampleOrder->id,
            'product_id' => $purchasedA->id,
            'product_name' => $purchasedA->name,
            'product_sku' => $purchasedA->sku,
            'unit_price' => $purchasedA->price,
            'quantity' => 1,
            'subtotal' => $purchasedA->price,
        ]);

        OrderItem::query()->create([
            'order_id' => $sampleOrder->id,
            'product_id' => $purchasedB->id,
            'product_name' => $purchasedB->name,
            'product_sku' => $purchasedB->sku,
            'unit_price' => $purchasedB->price,
            'quantity' => 1,
            'subtotal' => $purchasedB->price,
        ]);

        Analytic::query()->create([
            'key' => AnalyticKey::UserRegistered->value,
            'user_id' => $customer->id,
            'metadata' => ['email' => $customer->email],
        ]);

        foreach ($products->take(5) as $product) {
            Analytic::query()->create([
                'key' => AnalyticKey::ProductSearched->value,
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'metadata' => ['filters' => ['search' => $product->brand]],
            ]);

            Analytic::query()->create([
                'key' => AnalyticKey::ProductViewed->value,
                'user_id' => $customer->id,
                'product_id' => $product->id,
            ]);
        }

        foreach ([$purchasedA, $purchasedB, $products[0]] as $product) {
            Analytic::query()->create([
                'key' => AnalyticKey::ProductAddedToCart->value,
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'metadata' => ['quantity' => 1],
            ]);
        }

        foreach ([$purchasedA, $purchasedB] as $product) {
            Analytic::query()->create([
                'key' => AnalyticKey::CheckoutStarted->value,
                'user_id' => $customer->id,
                'product_id' => $product->id,
            ]);

            Analytic::query()->create([
                'key' => AnalyticKey::ProductPurchased->value,
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'order_id' => $sampleOrder->id,
                'metadata' => ['quantity' => 1, 'unit_price' => (float) $product->price],
            ]);
        }

        Analytic::query()->create([
            'key' => AnalyticKey::OrderCreated->value,
            'user_id' => $customer->id,
            'order_id' => $sampleOrder->id,
            'metadata' => ['order_number' => $sampleOrder->order_number, 'total_amount' => 308.00],
        ]);

        ExceptionRecord::query()->create([
            'user_id' => $customer->id,
            'exception_class' => \RuntimeException::class,
            'message' => 'Ejemplo de error de stock capturado durante checkout.',
            'code' => '0',
            'file' => 'app/Http/Controllers/OrderController.php',
            'line' => 92,
            'method' => 'POST',
            'url' => 'http://localhost:8000/checkout',
            'ip_address' => '127.0.0.1',
            'context' => ['stage' => 'checkout'],
            'is_resolved' => false,
        ]);

        ExceptionRecord::query()->create([
            'user_id' => $admin->id,
            'exception_class' => \InvalidArgumentException::class,
            'message' => 'Ejemplo de error resuelto en catálogo.',
            'code' => '0',
            'file' => 'app/Http/Controllers/ProductController.php',
            'line' => 28,
            'method' => 'GET',
            'url' => 'http://localhost:8000/products',
            'ip_address' => '127.0.0.1',
            'context' => ['note' => 'Resuelto'],
            'is_resolved' => true,
            'resolved_at' => now()->subHours(3),
        ]);
    }
}

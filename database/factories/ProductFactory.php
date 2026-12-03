<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 99999),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-###-???')),
            'brand' => fake()->randomElement(['NordicTech', 'AuraHome', 'Veloce', 'Kinetix', 'Solstice']),
            'description' => fake()->paragraphs(2, true),
            'price' => fake()->randomFloat(2, 12, 499),
            'stock' => fake()->numberBetween(5, 80),
            'image_url' => null,
            'is_active' => true,
            'is_featured' => fake()->boolean(25),
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock' => 0,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}

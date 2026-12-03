<?php

namespace Database\Factories;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Analytic>
 */
class AnalyticFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->randomElement(AnalyticKey::cases())->value,
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'order_id' => null,
            'session_id' => fake()->uuid(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'url' => '/products',
            'metadata' => null,
        ];
    }
}

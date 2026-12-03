<?php

namespace Database\Factories;

use App\Models\Exception;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exception>
 */
class ExceptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'exception_class' => \RuntimeException::class,
            'message' => fake()->sentence(),
            'code' => '0',
            'file' => 'app/Http/Controllers/OrderController.php',
            'line' => fake()->numberBetween(20, 140),
            'trace' => '#0 app/Http/Controllers/OrderController.php(45): ...',
            'url' => 'http://localhost/checkout',
            'method' => 'POST',
            'ip_address' => fake()->ipv4(),
            'context' => ['source' => 'factory'],
            'is_resolved' => false,
            'resolved_at' => null,
        ];
    }
}

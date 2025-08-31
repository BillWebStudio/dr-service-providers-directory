<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceProvider>
 */
class ServiceProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //$img = fake()->image(storage_path('app/public/uploads/service-providers'), 640, 480, null, false);

        return [
            'name' => fake()->company() . ' ' . Str::random(10),
            'short_description' => fake()->text(),
            'logo' => fake()->imageUrl(),
            'category_id' => fake()->numberBetween(1, 20),
        ];
    }
}

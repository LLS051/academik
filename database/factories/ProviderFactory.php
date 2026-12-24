<?php

namespace Database\Factories;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'category' => 'Textiles',
            'city' => 'Managua',
            'contact_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+505 2250 1184',
            'website' => null,
            'description' => fake()->sentence(),
        ];
    }
}

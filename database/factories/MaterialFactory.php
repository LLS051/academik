<?php

namespace Database\Factories;

use App\Enums\MaterialAvailability;
use App\Models\Material;
use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => Provider::factory(),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'category' => 'Textiles',
            'unit' => 'unidad',
            'reference_price' => fake()->randomFloat(2, 10, 900),
            'availability' => MaterialAvailability::InStock,
        ];
    }
}

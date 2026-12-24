<?php

namespace Database\Factories;

use App\Enums\PublicationStatus;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'description' => fake()->sentence(),
            'category' => 'Producción',
            'status' => PublicationStatus::Published,
            'duration_hours' => fake()->numberBetween(10, 60),
            'instructor' => fake()->name(),
            'cover_tone' => 'blue',
        ];
    }

    /**
     * Indicate that the course is not visible to students yet.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => PublicationStatus::Draft]);
    }
}

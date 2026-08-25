<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'       => fake()->name(),
            'department' => fake()->randomElement([
                'Information Technology',
                'Computer Science',
                'Information Systems',
                'Mathematics',
                'English',
            ]),
            'age'        => fake()->numberBetween(25, 65),
        ];
    }

    // Assign the teacher to a specific department
    public function department(string $department): static
    {
        return $this->state(fn (array $attributes) => [
            'department' => $department,
        ]);
    }

    // Long time faculty member
    public function veteran(): static
    {
        return $this->state(fn (array $attributes) => [
            'age' => fake()->numberBetween(50, 65),
        ]);
    }

    // Newly hired faculty member
    public function newHire(): static
    {
        return $this->state(fn (array $attributes) => [
            'age' => fake()->numberBetween(25, 32),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'name'       => fake()->name(),
            'course'     => fake()->randomElement([
                'BSIT',
                'BSCS',
                'BSIS',
                'BSEMC',
            ]),
            'age'        => fake()->numberBetween(17, 30),
        ];
    }

    // Incoming first year students
    public function freshman(): static
    {
        return $this->state(fn (array $attributes) => [
            'age' => fake()->numberBetween(17, 19),
        ]);
    }

    // Graduating students
    public function senior(): static
    {
        return $this->state(fn (array $attributes) => [
            'age' => fake()->numberBetween(22, 30),
        ]);
    }

    // Lock the student to a specific course
    public function course(string $course): static
    {
        return $this->state(fn (array $attributes) => [
            'course' => $course,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'course' => fake()->randomElement([
                'BSIT',
                'BSCS',
                'BSIS',
                'BSA',
                'BSBA'
            ]),
            'year_level' => fake()->numberBetween(1, 4),
        ];
    }
}

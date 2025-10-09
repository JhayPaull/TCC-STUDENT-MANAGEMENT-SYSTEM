<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject_code' => strtoupper($this->faker->unique()->lexify('???')) . '-' . $this->faker->numberBetween(100, 999),
            'subject_title' => $this->faker->sentence(3),
            'subject_description' => $this->faker->paragraph(),
            'subject_lab_unit' => $this->faker->numberBetween(0, 3),
            'subject_lec_unit' => $this->faker->numberBetween(1, 4),
            'subject_total_unit' => $this->faker->numberBetween(1, 6),
            'department_id' => Department::factory(),
        ];
    }
}
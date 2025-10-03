<?php

namespace Database\Factories;

use App\Models\class_number;
use App\Models\User;
use Database\Seeders\ClassNumberSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedual>
 */
class SchedualFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'classNumber_id' => class_number::factory(), // Generates a ClassNumber record
            'currentWeekNumber' => $this->faker->numberBetween(0, 52), // Generates a week number between 0 and 52
        ];
    }
}

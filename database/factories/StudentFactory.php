<?php

namespace Database\Factories;

use App\Models\BusStop;
use App\Models\Student;
use App\Models\User;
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
     */protected $model = Student::class;
    public function definition(): array
    {
        return [
            'father_name' => $this->faker->name(),
            'mother_name' => $this->faker->name(),
            'father\'s_job' => $this->faker->jobTitle(),
            'mother\'s_job' => $this->faker->jobTitle(),
            'allergic' => $this->faker->word(),
            'user_id' => User::factory(),
            'bus_stop_id' => BusStop::factory(),
            'class_id' => 1,
            'attendance_days' => $this->faker->numberBetween(0, 30),
            'absence_days' => $this->faker->numberBetween(0, 30),
        ];
    }
}

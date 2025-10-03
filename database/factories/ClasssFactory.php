<?php

namespace Database\Factories;

use App\Models\SuperTeacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classs>
 */
class ClasssFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'super_teacher_id' => SuperTeacher::factory(),
        ];
    }
}

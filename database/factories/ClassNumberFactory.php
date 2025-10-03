<?php

namespace Database\Factories;

use App\Models\class_number;
use App\Models\classs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ClassNumber>
 */
class ClassNumberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = class_number::class;
    public function definition(): array
    {
        return [
            'ClassNumber' => $this->faker->randomDigitNotNull(),
            'classs_id' => Classs::factory(), // or Class
        ];
    }
}

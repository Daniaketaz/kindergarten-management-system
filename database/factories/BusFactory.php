<?php

namespace Database\Factories;

use App\Models\Bus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bus>
 */
class BusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Bus::class;
    public function definition(): array
    {
        return [
            'bus_rout' => $this->faker->word(),
            'bus_number'=>$this->faker->randomNumber(2),
            'driver_name' => $this->faker->name(),
            'driver_mobile' => $this->faker->randomNumber(3),
        ];
    }
}

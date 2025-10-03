<?php

namespace Database\Factories;

use App\Models\Bus;
use App\Models\BusStop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusStop>
 */
class BusStopFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = BusStop::class;
    public function definition(): array
    {
        return [
            'bus_stop_number' => $this->faker->unique()->numberBetween(1, 100),
            'bus_stop_location' => $this->faker->address(),
            'bus_id' => Bus::factory(),
            'students_number' => $this->faker->numberBetween(0, 50),
        ];
    }
}

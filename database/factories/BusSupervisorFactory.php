<?php

namespace Database\Factories;

use App\Models\Bus;
use App\Models\BusSupervisor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusSupervisor>
 */
class BusSupervisorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = BusSupervisor::class;
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bus_id' => Bus::factory(),
        ];
    }
}

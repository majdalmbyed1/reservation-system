<?php

namespace Database\Factories;

use App\Models\Cinema;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Theatre>
 */
class TheatreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'theatre_number' => fake()->unique()->randomDigit(),
            'cinema_id' => Cinema::inRandomOrder()->first()->id,
            'capacity' => fake()->randomNumber(2)
        ];
    }
}

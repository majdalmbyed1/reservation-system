<?php

namespace Database\Factories;

use App\Models\Theatre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seat>
 */
class SeatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'row_number' => fake()->randomLetter(),
            'theatre_id' => Theatre::inRandomOrder()->first()->id,
            'seat_number' => fake()->unique()
            // ->numberBetween(0, 150)
            ,
            'status' => 'available'
        ];
    }
}

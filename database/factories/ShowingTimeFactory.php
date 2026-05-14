<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\Theatre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShowingTime>
 */
class ShowingTimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'showing_time' => fake()->dateTime(),
            'movie_id' => Movie::inRandomOrder()->first()->id,
            'theatre_id' => Theatre::inRandomOrder()->first()->id,
        ];
    }
}

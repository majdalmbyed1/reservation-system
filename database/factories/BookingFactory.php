<?php

namespace Database\Factories;

use App\Models\ShowingTime;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_price' => fake()->randomFloat(2, 0, 1000),
            'showing_time_id' => ShowingTime::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'booking_time' => fake()->dateTime()
        ];
    }
}

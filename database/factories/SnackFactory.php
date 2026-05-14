<?php

namespace Database\Factories;

use App\Models\SnackType;
use Faker\Guesser\Name;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Snack>
 */
class SnackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->colorName(),
            'snack_type_id' => SnackType::inRandomOrder()->first()->id,
            'price' => fake()->randomFloat(2, 0, 50)
        ];
    }
}

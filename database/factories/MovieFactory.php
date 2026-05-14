<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\MovieStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            'movie_status_id' => MovieStatus::inRandomOrder()->first()->id,
            'name' => fake()->name(),
            'release_date' => fake()->dateTimeBetween('-1month', 'now'),
            'trailer' => fake()->url(),
            'description' => fake()->text(),
            'header_image' => fake()->imageUrl(),
            'poster_image' => fake()->imageUrl()
        ];
    }
}


//     public function definition(): array
//     {
//         return [
//             'name' => fake()->words(),

//             'trailer' => fake()->url(),
//             'description' => fake()->paragraph(),
//             'header_image' => fake()->imageUrl(),
//             'poster_image' => fake()->imageUrl(),
//             'movie_status_id' => MovieStatus::inRandomOrder()->first()->id,
//             'release_date' => fake()->date()
//         ];
//     }
// }

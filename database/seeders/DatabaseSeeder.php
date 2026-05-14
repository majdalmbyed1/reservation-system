<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\MovieStatus;
use App\Models\Seat;
use App\Models\ShowingTime;
use App\Models\Snack;
use App\Models\SnackType;
use App\Models\Theatre;
use App\Models\Ticket;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call(RolePermissionSeeder::class);
        User::factory()->count(49)->create();

        Genre::factory()->count(10)->create();
        Cinema::factory()->count(10)->create();
        Account::factory()->count(50)->create();
        MovieStatus::factory()->sequence(
            ['name' => 'Showing now'],
            ['name' => 'Coming soon']
        )->count(2)->create();
        SnackType::factory()->count(10)->create();
        Movie::factory()->count(50)->create();

        // Theatre::factory()->has(Seat::factory()->count(fn ($attributes) => $attributes->capacity)->sequence(fn($sequence) => [
        //     'seat_number' => $sequence->index + 1,
        // ]))->count(10)->create();

        // Theatre::factory()

        //     ->count(10)
        //     ->has(
        //         Seat::factory()
        //             ->count(fn($theatre) => $theatre->capacity)
        //             ->sequence(fn($sequence) => ['seat_number' => $sequence->index + 1]),
        //     )
        //     ->create();

        Theatre::factory()
            ->count(10)
            ->create()
            ->each(function ($theatre) {
                Seat::factory()
                    ->count($theatre->capacity)
                    ->sequence(fn($seq) => ['seat_number' => $seq->index + 1])
                    ->create(['theatre_id' => $theatre->id]);
            });
        // Seat::factory()->count(150)->create();
        ShowingTime::factory()->count(6)->create();
        Booking::factory()->count(50)->create();
        Ticket::factory()->count(50)->create();
        Snack::factory()->count(35)->create();
        Agent::factory()->count(35)->create();




        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}

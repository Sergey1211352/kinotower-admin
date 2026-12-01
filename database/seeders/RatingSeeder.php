<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $films = Film::all();

        if ($users->isEmpty() || $films->isEmpty()) {
            return;
        }

        foreach ($films as $index => $film) {
            foreach ($users as $uIndex => $user) {
                $ball = min(10, max(6, 10 - (($index + $uIndex) % 4)));

                Rating::firstOrCreate(
                    [
                        'film_id' => $film->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'ball' => $ball,
                    ]
                );
            }
        }
    }
}
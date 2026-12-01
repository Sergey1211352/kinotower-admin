<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $films = Film::all();

        if ($users->isEmpty() || $films->isEmpty()) {
            return;
        }

        $reviews = [
            [
                'film_id' => $films->firstWhere('name', 'Интерстеллар')?->id ?? $films->first()->id,
                'user_id' => $users->first()->id,
                'message' => 'Сильная научная фантастика и отличная музыка. Пересматривается на одном дыхании.',
                'is_approved' => 1,
            ],
            [
                'film_id' => $films->firstWhere('name', 'Начало')?->id ?? $films->first()->id,
                'user_id' => $users->get(1)?->id ?? $users->first()->id,
                'message' => 'Запутанный сюжет и классный экшен, концовка до сих пор вызывает споры.',
                'is_approved' => 0,
            ],
            [
                'film_id' => $films->firstWhere('name', 'Рэкетир')?->id ?? $films->first()->id,
                'user_id' => $users->last()->id,
                'message' => 'Культовое казахстанское кино, атмосфера передана очень точно.',
                'is_approved' => 1,
            ],
        ];

        foreach ($reviews as $reviewData) {
            Review::firstOrCreate(
                [
                    'film_id' => $reviewData['film_id'],
                    'user_id' => $reviewData['user_id'],
                    'message' => $reviewData['message'],
                ],
                $reviewData
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $usaId = Country::where('name', 'США')->value('id') ?? Country::first()?->id ?? 1;
        $kzId = Country::where('name', 'Казахстан')->value('id') ?? $usaId;
        $jpId = Country::where('name', 'Япония')->value('id') ?? $usaId;

        $films = [
            [
                'name' => 'Интерстеллар',
                'country_id' => $usaId,
                'duration' => 169,
                'year_of_issue' => 2014,
                'age' => 16,
                'link_img' => 'https://example.com/posters/interstellar.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/258687/',
                'link_video' => 'https://example.com/videos/interstellar.mp4',
                'categories' => ['Фантастика', 'Драмы'],
            ],
            [
                'name' => 'Начало',
                'country_id' => $usaId,
                'duration' => 148,
                'year_of_issue' => 2010,
                'age' => 12,
                'link_img' => 'https://example.com/posters/inception.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/447301/',
                'link_video' => 'https://example.com/videos/inception.mp4',
                'categories' => ['Боевики', 'Фантастика'],
            ],
            [
                'name' => 'Рэкетир',
                'country_id' => $kzId,
                'duration' => 82,
                'year_of_issue' => 2007,
                'age' => 18,
                'link_img' => 'https://example.com/posters/reketir.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/408764/',
                'link_video' => 'https://example.com/videos/reketir.mp4',
                'categories' => ['Драмы', 'Боевики'],
            ],
            [
                'name' => 'Унесённые призраками',
                'country_id' => $jpId,
                'duration' => 125,
                'year_of_issue' => 2001,
                'age' => 12,
                'link_img' => 'https://example.com/posters/spirited-away.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/370/',
                'link_video' => 'https://example.com/videos/spirited-away.mp4',
                'categories' => ['Фантастика', 'Приключения'],
            ],
        ];

        foreach ($films as $item) {
            $categoryNames = $item['categories'];
            unset($item['categories']);

            $film = Film::firstOrCreate(
                ['name' => $item['name'], 'year_of_issue' => $item['year_of_issue']],
                $item
            );

            $categoryIds = Category::whereIn('name', $categoryNames)->pluck('id')->all();
            if (!empty($categoryIds)) {
                $film->categories()->syncWithoutDetaching($categoryIds);
            }
        }
    }
}
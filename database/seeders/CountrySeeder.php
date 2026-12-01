<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['США', 'Казахстан', 'Россия', 'Великобритания', 'Франция', 'Япония'] as $name) {
            Country::firstOrCreate(['name' => $name]);
        }

        Country::factory()->count(4)->create();
    }
}
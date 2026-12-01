<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Фильмы' => ['Боевики', 'Комедии', 'Драмы', 'Фантастика'],
            'Сериалы' => ['Триллеры', 'Детективы', 'Приключения'],
        ];

        foreach ($tree as $parentName => $children) {
            $parent = Category::firstOrCreate(['name' => $parentName, 'parent_id' => null]);
            foreach ($children as $childName) {
                Category::firstOrCreate(['name' => $childName, 'parent_id' => $parent->id]);
            }
        }
    }
}
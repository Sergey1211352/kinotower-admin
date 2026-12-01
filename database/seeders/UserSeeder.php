<?php

namespace Database\Seeders;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $maleId = Gender::where('name', 'Мужской')->value('id') ?? Gender::first()?->id ?? 1;
        $femaleId = Gender::where('name', 'Женский')->value('id') ?? $maleId;

        $users = [
            [
                'fio' => 'Подшивалов Сергей Александрович',
                'birthday' => '2009-05-12',
                'gender_id' => $maleId,
                'email' => 'sergey@kinotower.local',
                'password' => Hash::make('password123'),
            ],
            [
                'fio' => 'Ахметова Алина Ерлановна',
                'birthday' => '2001-08-24',
                'gender_id' => $femaleId,
                'email' => 'alina@kinotower.local',
                'password' => Hash::make('password123'),
            ],
            [
                'fio' => 'Смирнов Дмитрий Олегович',
                'birthday' => '1998-03-15',
                'gender_id' => $maleId,
                'email' => 'dmitry@kinotower.local',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'meylin@gmail.com'],
            [
                'name' => 'Meylina',
                'password' => 'password',
            ]
        );

        User::firstOrCreate(
            ['email' => 'lia@gmail.com'],
            [
                'name' => 'Amalia',
                'password' => 'password',
            ]
        );
    }
}

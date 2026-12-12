<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Meylina',
            'email' => 'meylin@gmail.com',
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Amalia',
            'email' => 'lia@gmail.com',
            'password' => 'password',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::firstOrCreate(['name' => 'Sejarah']);
        Genre::firstOrCreate(['name' => 'Abcde']);
    }
}
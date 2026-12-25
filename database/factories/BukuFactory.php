<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'harga' => fake()->numberBetween(25000, 250000),
            'deskripsi' => fake()->paragraph(),
            'genre_id' => Genre::factory(),
            'gambar_cover' => null,
        ];
    }
}

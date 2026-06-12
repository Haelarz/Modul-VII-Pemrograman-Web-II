<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3), 
            'penulis' => fake()->name(), 
            'penerbit' => fake()->company(), 
            'tahun_terbit' => fake()->numberBetween(1801, 2023), 
        ];
    }
}
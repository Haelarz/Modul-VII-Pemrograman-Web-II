<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        Buku::factory(10)->create();
    }
}
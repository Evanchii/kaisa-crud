<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Genre;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Genre::create(['name' => 'Action']);
        Genre::create(['name' => 'Adventure']);
        Genre::create(['name' => 'RPG']);
        Genre::create(['name' => 'Platformer']);
        Genre::create(['name' => 'Puzzle']);
        Genre::create(['name' => 'Shooter']);
        Genre::create(['name' => 'Strategy']);
    }
}

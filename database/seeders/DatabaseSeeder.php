<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@flipplay.test',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@flipplay.test',
        ]);

        Media::create([
            'title' => 'Inception',
            'type' => 'movie',
            'genre' => 'Sci-Fi',
            'release_year' => 2010,
            'description' => 'A thief who steals corporate secrets through dream-sharing technology.',
        ]);

        Media::create([
            'title' => 'Dark',
            'type' => 'series',
            'genre' => 'Thriller',
            'release_year' => 2017,
            'description' => 'A family saga with a supernatural twist set in a German town.',
        ]);
    }
}

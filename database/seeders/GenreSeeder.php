<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = [
            ['name' => 'Action', 'color' => '#ef4444'],
            ['name' => 'Adventure', 'color' => '#f59e0b'],
            ['name' => 'Comedy', 'color' => '#eab308'],
            ['name' => 'Drama', 'color' => '#8b5cf6'],
            ['name' => 'Fantasy', 'color' => '#a855f7'],
            ['name' => 'Romance', 'color' => '#ec4899'],
            ['name' => 'Sci-Fi', 'color' => '#06b6d4'],
            ['name' => 'Horror', 'color' => '#374151'],
            ['name' => 'Mystery', 'color' => '#6366f1'],
            ['name' => 'Supernatural', 'color' => '#10b981'],
        ];

        foreach ($genres as $genre) {
            Genre::firstOrCreate(['name' => $genre['name']], $genre);
        }
    }
}
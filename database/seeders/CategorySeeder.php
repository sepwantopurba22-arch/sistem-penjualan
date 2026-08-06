<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Minuman', 'description' => 'Berbagai jenis minuman kemasan'],
            ['name' => 'Snack / Makanan Ringan', 'description' => 'Keripik, biskuit, permen, dan makanan ringan lainnya'],
            ['name' => 'Rokok', 'description' => 'Berbagai merek rokok'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}

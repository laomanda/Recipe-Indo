<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Breakfast', 'icon' => '🍳'],
            ['name' => 'Lunch', 'icon' => '🍱'],
            ['name' => 'Dinner', 'icon' => '🍽️'],
            ['name' => 'Dessert', 'icon' => '🍰'],
            ['name' => 'Snacks', 'icon' => '🍿'],
            ['name' => 'Drinks', 'icon' => '🥤'],
            ['name' => 'Traditional', 'icon' => '🍲'],
            ['name' => 'Healthy', 'icon' => '🥗'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                // Assuming schema might not have icon, but handy if it does. 
                // Migration 2025_01_24_024926_create_categories_table.php had id, name, slug. 
                // Let's stick to name and slug for now to be safe with existing migration.
            ]);
        }
    }
}

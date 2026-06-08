<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fresh Vegetables', 'slug' => 'fresh-vegetables', 'icon' => '🥬', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Fresh Fruits', 'slug' => 'fresh-fruits', 'icon' => '🍎', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Dairy & Eggs', 'slug' => 'dairy-eggs', 'icon' => '🥛', 'sort_order' => 3, 'is_featured' => true],
            ['name' => 'Snacks & Beverages', 'slug' => 'snacks-beverages', 'icon' => '🍿', 'sort_order' => 4, 'is_featured' => true],
            ['name' => 'Meat & Fish', 'slug' => 'meat-fish', 'icon' => '🥩', 'sort_order' => 5, 'is_featured' => true],
            ['name' => 'Household Essentials', 'slug' => 'household-essentials', 'icon' => '🏠', 'sort_order' => 6, 'is_featured' => true],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, [
                'description' => 'Explore our wide range of ' . strtolower($cat['name']),
                'is_active' => true,
            ]));
        }
    }
}

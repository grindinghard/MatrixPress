<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'Latest trends and insights in technology',
                'color' => '#00FF00',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Tips and stories about modern lifestyle',
                'color' => '#FF6B6B',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Business',
                'description' => 'Business strategies and entrepreneurship',
                'color' => '#4ECDC4',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Personal Development',
                'description' => 'Growth mindset and self-improvement',
                'color' => '#FFE66D',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Creative Writing',
                'description' => 'Fiction, poetry, and creative expression',
                'color' => '#A8E6CF',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

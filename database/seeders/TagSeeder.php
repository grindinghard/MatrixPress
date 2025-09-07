<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'AI', 'description' => 'Artificial Intelligence', 'color' => '#FF0000', 'is_active' => true],
            ['name' => 'Web Development', 'description' => 'Frontend and backend development', 'color' => '#00FF00', 'is_active' => true],
            ['name' => 'Productivity', 'description' => 'Tips for being more productive', 'color' => '#0066FF', 'is_active' => true],
            ['name' => 'Mindfulness', 'description' => 'Mental health and mindfulness', 'color' => '#FF6600', 'is_active' => true],
            ['name' => 'Startup', 'description' => 'Startup culture and entrepreneurship', 'color' => '#9900FF', 'is_active' => true],
            ['name' => 'Design', 'description' => 'UI/UX and graphic design', 'color' => '#FF0066', 'is_active' => true],
            ['name' => 'Marketing', 'description' => 'Digital marketing strategies', 'color' => '#00FFFF', 'is_active' => true],
            ['name' => 'Leadership', 'description' => 'Leadership and management', 'color' => '#FFFF00', 'is_active' => true],
            ['name' => 'Innovation', 'description' => 'Innovation and creativity', 'color' => '#FF3300', 'is_active' => true],
            ['name' => 'Remote Work', 'description' => 'Working from home tips', 'color' => '#33FF00', 'is_active' => true],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}

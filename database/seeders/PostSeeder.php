<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample author if no users exist
        $author = User::first();
        if (!$author) {
            $author = User::create([
                'name' => 'Alex Matrix',
                'email' => 'alex@matrixpress.com',
                'password' => bcrypt('password'),
                'pen_name' => 'Alex Matrix',
                'author_bio' => 'Entrepreneur, mindset coach, and freedom advocate helping people escape the matrix of limitation.',
                'author_tagline' => 'Breaking barriers, building empires.',
                'email_verified_at' => now(),
            ]);
        }

        // Get categories and tags
        $categories = Category::all();
        $tags = Tag::all();

        $posts = [
            [
                'title' => 'Breaking Free from the 9-to-5 Matrix: A Complete Guide',
                'excerpt' => 'Discover the exact strategies used by thousands to escape traditional employment and build location-independent businesses. This comprehensive guide reveals the mindset shifts, practical steps, and common pitfalls to avoid on your journey to freedom.',
                'content' => $this->getFullContent('matrix-guide'),
                'category_id' => $categories->where('name', 'Personal Development')->first()?->id,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'AI Tools That Will 10x Your Productivity',
                'excerpt' => 'Master cutting-edge AI tools that automate your workflow and amplify your creative output. From content creation to business automation.',
                'content' => $this->getFullContent('ai-productivity'),
                'category_id' => $categories->where('name', 'Technology')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Building a $100K Business in 90 Days',
                'excerpt' => 'The exact blueprint I used to scale from zero to six figures. No fluff, just actionable strategies that work in today\'s market.',
                'content' => $this->getFullContent('100k-business'),
                'category_id' => $categories->where('name', 'Business')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subWeek(),
            ],
            [
                'title' => 'The Psychology of Limitless Thinking',
                'excerpt' => 'Transform your mental programming and unlock your true potential. Learn the cognitive frameworks used by high achievers.',
                'content' => $this->getFullContent('limitless-thinking'),
                'category_id' => $categories->where('name', 'Personal Development')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subWeek(),
            ],
            [
                'title' => 'Coding Your Way to Financial Freedom',
                'excerpt' => 'From zero to full-stack developer in 6 months. The accelerated path to high-paying remote work and entrepreneurial success.',
                'content' => $this->getFullContent('coding-freedom'),
                'category_id' => $categories->where('name', 'Technology')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subWeeks(2),
            ],
            [
                'title' => 'Digital Nomad Business Models That Actually Work',
                'excerpt' => 'Proven business models for location independence. Real case studies from successful digital nomads earning $10K+ monthly.',
                'content' => $this->getFullContent('nomad-business'),
                'category_id' => $categories->where('name', 'Business')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subWeeks(2),
            ],
            [
                'title' => 'Mastering the Art of Creative Writing',
                'excerpt' => 'Unlock your creative potential and develop your unique voice. Essential techniques for aspiring writers and content creators.',
                'content' => $this->getFullContent('creative-writing'),
                'category_id' => $categories->where('name', 'Creative Writing')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subWeeks(3),
            ],
            [
                'title' => 'The Future of Remote Work and Digital Entrepreneurship',
                'excerpt' => 'How the digital revolution is reshaping work and creating unprecedented opportunities for location-independent entrepreneurs.',
                'content' => $this->getFullContent('remote-future'),
                'category_id' => $categories->where('name', 'Technology')->first()?->id,
                'status' => 'published',
                'published_at' => now()->subMonth(),
            ],
        ];

        foreach ($posts as $postData) {
            $postData['author_id'] = $author->id;
            $postData['views_count'] = rand(50, 1000);
            
            $post = Post::create($postData);

            // Attach random tags
            if ($tags->isNotEmpty()) {
                $randomTags = $tags->random(rand(1, 3));
                $post->tags()->attach($randomTags->pluck('id'));
            }
        }
    }

    private function getFullContent($type)
    {
        $contents = [
            'matrix-guide' => '<h2>Introduction: The Matrix of Modern Employment</h2>
<p>The traditional 9-to-5 employment model is a construct designed to keep you trapped in a cycle of dependency. This comprehensive guide will show you how to break free and build true financial independence.</p>

<h3>Step 1: Mindset Transformation</h3>
<p>Before you can escape the matrix, you must first recognize that you\'re in it. The employee mindset is programmed from childhood through education systems that prepare you to be a worker, not an owner.</p>

<h3>Step 2: Skill Development</h3>
<p>Identify high-value skills that can be monetized independently. Focus on digital skills that allow for location independence and scalability.</p>

<h3>Step 3: Building Your Escape Plan</h3>
<p>Create a systematic plan to transition from employee to entrepreneur. This includes building emergency funds, developing income streams, and creating systems for your business.</p>

<h3>Common Pitfalls to Avoid</h3>
<ul>
<li>Quitting your job too early without proper preparation</li>
<li>Underestimating the time and effort required</li>
<li>Failing to build systems and processes</li>
<li>Not investing in continuous learning and adaptation</li>
</ul>

<p>Remember, escaping the matrix isn\'t just about leaving your job—it\'s about fundamentally changing how you think about work, money, and freedom.</p>',

            'ai-productivity' => '<h2>The AI Revolution in Productivity</h2>
<p>Artificial Intelligence is not just the future—it\'s the present. Those who master AI tools today will have an unprecedented advantage in tomorrow\'s economy.</p>

<h3>Essential AI Tools for Content Creation</h3>
<ul>
<li><strong>GPT-4 and ChatGPT:</strong> For writing, brainstorming, and problem-solving</li>
<li><strong>Midjourney/DALL-E:</strong> For visual content creation</li>
<li><strong>Jasper AI:</strong> For marketing copy and content scaling</li>
</ul>

<h3>Business Automation with AI</h3>
<p>Automate repetitive tasks and focus on high-value activities. AI can handle customer service, data analysis, and even complex decision-making processes.</p>

<h3>The Competitive Advantage</h3>
<p>While others fear AI will replace them, smart entrepreneurs use AI to amplify their capabilities and create value at scale.</p>',

            'default' => '<h2>Transforming Your Mindset for Success</h2>
<p>Success begins in the mind. Every limitation you face is first a mental barrier before it becomes a physical reality.</p>

<h3>Key Principles</h3>
<ul>
<li>Challenge limiting beliefs daily</li>
<li>Embrace discomfort as growth</li>
<li>Focus on solutions, not problems</li>
<li>Take massive action consistently</li>
</ul>

<p>Remember, the only limits that truly exist are the ones you accept in your mind.</p>'
        ];

        return $contents[$type] ?? $contents['default'];
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $category;
    protected $tag;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test user
        $this->user = User::factory()->create([
            'name' => 'Test Author',
            'email' => 'test@example.com',
            'pen_name' => 'Test Writer',
            'author_bio' => 'A test author bio',
            'author_tagline' => 'Writing without limits'
        ]);

        // Create test category and tag
        $this->category = Category::create([
            'name' => 'Test Category',
            'description' => 'A test category',
            'color' => '#FF0000'
        ]);

        $this->tag = Tag::create([
            'name' => 'Test Tag',
            'description' => 'A test tag',
            'color' => '#00FF00'
        ]);
    }

    public function test_user_can_view_posts_index()
    {
        $response = $this->actingAs($this->user)->get(route('posts.index'));
        $response->assertStatus(200);
        $response->assertViewIs('posts.index');
    }

    public function test_user_can_view_create_post_form()
    {
        $response = $this->actingAs($this->user)->get(route('posts.create'));
        $response->assertStatus(200);
        $response->assertViewIs('posts.create');
    }

    public function test_user_can_create_post()
    {
        $postData = [
            'title' => 'Test Post Title',
            'content' => 'This is the test post content.',
            'excerpt' => 'Test excerpt',
            'status' => 'draft',
            'category_id' => $this->category->id,
            'tags' => [$this->tag->id],
            'is_featured' => false,
            'allow_comments' => true,
        ];

        $response = $this->actingAs($this->user)->post(route('posts.store'), $postData);

        $response->assertRedirect(route('posts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post Title',
            'author_id' => $this->user->id,
            'category_id' => $this->category->id,
            'status' => 'draft'
        ]);
    }

    public function test_user_can_view_own_post()
    {
        $post = Post::create([
            'title' => 'Test Post',
            'content' => 'Test content',
            'status' => 'draft',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('posts.show', $post));
        $response->assertStatus(200);
        $response->assertViewIs('posts.show');
    }

    public function test_user_cannot_view_others_post()
    {
        $otherUser = User::factory()->create();
        $post = Post::create([
            'title' => 'Other User Post',
            'content' => 'Test content',
            'status' => 'draft',
            'author_id' => $otherUser->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('posts.show', $post));
        $response->assertStatus(403);
    }

    public function test_user_can_update_own_post()
    {
        $post = Post::create([
            'title' => 'Original Title',
            'content' => 'Original content',
            'status' => 'draft',
            'author_id' => $this->user->id,
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'slug' => 'updated-title',
            'content' => 'Updated content',
            'status' => 'published',
            'is_featured' => 0,
            'allow_comments' => 1,
        ];

        $response = $this->actingAs($this->user)->put(route('posts.update', $post), $updateData);

        if ($response->status() === 500) {
            // Debug the error
            $this->fail('Update failed with 500 error: ' . $response->getContent());
        }

        $response->assertRedirect(route('posts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Title',
            'status' => 'published'
        ]);
    }

    public function test_user_can_delete_own_post()
    {
        $post = Post::create([
            'title' => 'Post to Delete',
            'content' => 'Content to delete',
            'status' => 'draft',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('posts.destroy', $post));

        $response->assertRedirect(route('posts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id
        ]);
    }

    public function test_post_validation_requires_title_and_content()
    {
        $response = $this->actingAs($this->user)->post(route('posts.store'), []);

        $response->assertSessionHasErrors(['title', 'content']);
    }

    public function test_post_statistics_are_calculated()
    {
        // Create some posts for the user
        Post::create([
            'title' => 'Published Post',
            'content' => 'Content',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $this->user->id,
            'views_count' => 100,
        ]);

        Post::create([
            'title' => 'Draft Post',
            'content' => 'Content',
            'status' => 'draft',
            'author_id' => $this->user->id,
            'views_count' => 50,
        ]);

        // Test the actual counts using the database queries
        $publishedCount = $this->user->posts()->where('status', 'published')->count();
        $draftCount = $this->user->posts()->where('status', 'draft')->count();
        $totalViews = $this->user->posts()->sum('views_count');

        $this->assertEquals(1, $publishedCount);
        $this->assertEquals(1, $draftCount);
        $this->assertEquals(150, $totalViews);
    }
}

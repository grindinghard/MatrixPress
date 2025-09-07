<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that authenticated users can access profile settings page.
     */
    public function test_authenticated_user_can_access_profile_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile/settings');

        $response->assertStatus(200);
        $response->assertViewIs('profile.settings');
        $response->assertViewHas('user', $user);
    }

    /**
     * Test that guests cannot access profile settings page.
     */
    public function test_guest_cannot_access_profile_settings(): void
    {
        $response = $this->get('/profile/settings');

        $response->assertRedirect('/login');
    }

    /**
     * Test profile update with valid data.
     */
    public function test_user_can_update_profile_with_valid_data(): void
    {
        $user = User::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'pen_name' => 'Author Pen Name',
            'author_bio' => 'This is my author biography.',
            'author_tagline' => 'Writing without limits',
            'website_url' => 'https://example.com',
            'social_links' => [
                'twitter' => 'https://twitter.com/username',
                'linkedin' => 'https://linkedin.com/in/username',
            ]
        ];

        $response = $this->actingAs($user)->post('/profile/settings', $updateData);

        $response->assertRedirect('/profile/settings');
        $response->assertSessionHas('success', 'Profile updated successfully!');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'pen_name' => 'Author Pen Name',
            'author_bio' => 'This is my author biography.',
            'author_tagline' => 'Writing without limits',
            'website_url' => 'https://example.com',
        ]);
    }

    /**
     * Test profile update validation.
     */
    public function test_profile_update_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/profile/settings', [
            'name' => '', // Required field
            'email' => 'invalid-email', // Invalid email
            'website_url' => 'not-a-url', // Invalid URL
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'website_url']);
    }

    /**
     * Test public author profile page.
     */
    public function test_public_author_profile_page(): void
    {
        $user = User::factory()->create([
            'pen_name' => 'Test Author',
            'author_bio' => 'Test biography',
            'author_tagline' => 'Test tagline',
        ]);

        $response = $this->get("/author/{$user->id}");

        $response->assertStatus(200);
        $response->assertViewIs('profile.public');
        $response->assertViewHas('user', $user);
        $response->assertSee('Test Author');
        $response->assertSee('Test biography');
        $response->assertSee('Test tagline');
    }
}

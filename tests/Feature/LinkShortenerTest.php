<?php

namespace Tests\Feature;

use App\Models\Link;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkShortenerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_short_link_and_persists_it_in_database(): void
    {
        $response = $this->postJson('/shorten', [
            'original_url' => 'https://example.com/articles/programming/backend-development',
            'custom_alias' => 'backend-dev',
        ]);

        $response
            ->assertStatus(201)
            ->assertJson([
                'short_code' => 'backend-dev',
                'short_url'  => url('/backend-dev'),
                'clicks'     => 0,
            ]);

        $this->assertDatabaseHas('links', [
            'original_url' => 'https://example.com/articles/programming/backend-development',
            'short_code'   => 'backend-dev',
            'clicks'       => 0,
        ]);
    }

    public function test_it_rejects_unsafe_or_local_urls(): void
    {
        $response = $this->postJson('/shorten', [
            'original_url' => 'http://127.0.0.1:8000/secret',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['original_url']);
    }

    public function test_it_redirects_to_original_url_and_increments_clicks(): void
    {
        $link = Link::create([
            'original_url' => 'https://laravel.com/docs/10.x',
            'short_code'   => 'laradocs',
            'clicks'       => 0,
        ]);

        $response = $this->get('/laradocs');

        $response
            ->assertStatus(302)
            ->assertRedirect('https://laravel.com/docs/10.x');

        $this->assertDatabaseHas('links', [
            'id'     => $link->id,
            'clicks' => 1,
        ]);
    }

    public function test_it_returns_410_for_expired_links(): void
    {
        Link::create([
            'original_url' => 'https://example.com/old-offer',
            'short_code'   => 'expired1',
            'expires_at'   => now()->subHour(),
            'clicks'       => 0,
        ]);

        $response = $this->get('/expired1');

        $response->assertStatus(410);
    }
}

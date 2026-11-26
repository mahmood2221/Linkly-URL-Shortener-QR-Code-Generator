<?php

namespace Tests\Feature;

use App\Models\Link;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkApiAndQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_shorten_creates_link_and_returns_qr_data(): void
    {
        $response = $this->postJson('/api/shorten', [
            'original_url' => 'https://laravel.com/docs/10.x/testing',
            'custom_alias' => 'api-test-1',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'short_url',
                'short_code',
                'qr_url',
                'qr_svg',
                'clicks',
                'expires_at',
            ])
            ->assertJson([
                'short_code' => 'api-test-1',
                'short_url'  => url('/api-test-1'),
                'clicks'     => 0,
            ]);

        $this->assertStringContainsString('<svg', (string) $response->json('qr_svg'));

        $this->assertDatabaseHas('links', [
            'short_code'   => 'api-test-1',
            'original_url' => 'https://laravel.com/docs/10.x/testing',
        ]);
    }

    public function test_api_shorten_rejects_unsafe_url(): void
    {
        $response = $this->postJson('/api/shorten', [
            'original_url' => 'http://localhost:8000/admin',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['original_url']);
    }

    public function test_qr_endpoint_returns_svg_for_existing_link(): void
    {
        Link::create([
            'original_url' => 'https://example.com/qr-target',
            'short_code'   => 'qrc01',
            'clicks'       => 0,
        ]);

        $response = $this->get('/api/links/qrc01/qr');

        $response
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->assertStringContainsString('<svg', $response->getContent());
    }

    public function test_qr_endpoint_returns_404_for_unknown_code(): void
    {
        $response = $this->get('/api/links/nonexistent99/qr');

        $response->assertStatus(404);
    }
}

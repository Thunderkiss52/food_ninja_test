<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortLinkRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirect_tracks_click_and_ip_address(): void
    {
        $shortLink = ShortLink::factory()->create([
            'original_url' => 'https://example.com/menu',
            'slug' => 'abc123',
        ]);

        $this->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.10',
        ])->get('/abc123')
            ->assertRedirect('https://example.com/menu');

        $this->assertDatabaseHas('short_links', [
            'id' => $shortLink->id,
            'clicks_count' => 1,
        ]);

        $this->assertDatabaseHas('visits', [
            'short_link_id' => $shortLink->id,
            'ip_address' => '203.0.113.10',
        ]);
    }
}

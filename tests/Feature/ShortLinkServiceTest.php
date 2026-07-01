<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use App\Models\User;
use App\Services\ShortLinks\ShortLinkService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortLinkServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_creates_and_updates_short_link_for_owner(): void
    {
        $user = User::factory()->create();
        $service = app(ShortLinkService::class);

        $shortLink = $service->createForUser($user, 'https://example.com/original');

        $this->assertSame($user->id, $shortLink->user_id);
        $this->assertSame('https://example.com/original', $shortLink->original_url);
        $this->assertNotEmpty($shortLink->slug);

        $updated = $service->updateForUser($user, $shortLink, 'https://example.com/updated');

        $this->assertSame('https://example.com/updated', $updated->original_url);
    }

    public function test_service_rejects_foreign_link_deletion(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $shortLink = ShortLink::factory()->for($owner)->create();

        $this->expectException(AuthorizationException::class);

        app(ShortLinkService::class)->deleteForUser($intruder, $shortLink);
    }
}

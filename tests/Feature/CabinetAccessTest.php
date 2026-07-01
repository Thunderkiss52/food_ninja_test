<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CabinetAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_cabinet_login_from_root(): void
    {
        $this->get('/')
            ->assertRedirect('/cabinet');
    }

    public function test_authenticated_user_sees_only_their_short_links(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $ownLink = ShortLink::factory()->for($user)->create([
            'original_url' => 'https://example.com/own-link',
        ]);

        ShortLink::factory()->for($anotherUser)->create([
            'original_url' => 'https://example.com/foreign-link',
        ]);

        $this->actingAs($user)
            ->get('/cabinet/short-links')
            ->assertOk()
            ->assertSee($ownLink->slug)
            ->assertSee('https://example.com/own-link')
            ->assertDontSee('https://example.com/foreign-link');
    }
}

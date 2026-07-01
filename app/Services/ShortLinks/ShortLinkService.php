<?php

namespace App\Services\ShortLinks;

use App\Models\ShortLink;
use App\Models\User;
use App\Repositories\Contracts\ShortLinkRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;

class ShortLinkService
{
    public function __construct(
        private readonly ShortLinkRepositoryInterface $shortLinkRepository,
    ) {}

    public function createForUser(User $user, string $originalUrl): ShortLink
    {
        return $this->shortLinkRepository->createForUser($user, [
            'original_url' => trim($originalUrl),
            'slug' => $this->generateUniqueSlug(),
        ]);
    }

    public function updateForUser(User $user, ShortLink $shortLink, string $originalUrl): ShortLink
    {
        $this->assertOwnership($user, $shortLink);

        return $this->shortLinkRepository->update($shortLink, [
            'original_url' => trim($originalUrl),
        ]);
    }

    public function deleteForUser(User $user, ShortLink $shortLink): void
    {
        $this->assertOwnership($user, $shortLink);

        $this->shortLinkRepository->delete($shortLink);
    }

    private function assertOwnership(User $user, ShortLink $shortLink): void
    {
        if ($shortLink->user_id !== $user->id) {
            throw new AuthorizationException('You cannot manage this short link.');
        }
    }

    private function generateUniqueSlug(): string
    {
        do {
            $slug = Str::lower(Str::random(6));
        } while ($this->shortLinkRepository->slugExists($slug));

        return $slug;
    }
}

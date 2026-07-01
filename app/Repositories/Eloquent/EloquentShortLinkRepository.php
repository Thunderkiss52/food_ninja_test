<?php

namespace App\Repositories\Eloquent;

use App\Models\ShortLink;
use App\Models\User;
use App\Repositories\Contracts\ShortLinkRepositoryInterface;

class EloquentShortLinkRepository implements ShortLinkRepositoryInterface
{
    public function createForUser(User $user, array $attributes): ShortLink
    {
        return $user->shortLinks()->create($attributes);
    }

    public function update(ShortLink $shortLink, array $attributes): ShortLink
    {
        $shortLink->fill($attributes);
        $shortLink->save();

        return $shortLink->refresh();
    }

    public function delete(ShortLink $shortLink): void
    {
        $shortLink->delete();
    }

    public function findBySlug(string $slug): ?ShortLink
    {
        return ShortLink::query()->where('slug', $slug)->first();
    }

    public function slugExists(string $slug): bool
    {
        return ShortLink::query()->where('slug', $slug)->exists();
    }

    public function touchVisitStats(ShortLink $shortLink): void
    {
        $shortLink->forceFill([
            'clicks_count' => $shortLink->clicks_count + 1,
            'last_visited_at' => now(),
        ])->save();
    }
}

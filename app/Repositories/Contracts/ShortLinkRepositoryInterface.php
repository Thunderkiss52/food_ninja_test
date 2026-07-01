<?php

namespace App\Repositories\Contracts;

use App\Models\ShortLink;
use App\Models\User;

interface ShortLinkRepositoryInterface
{
    public function createForUser(User $user, array $attributes): ShortLink;

    public function update(ShortLink $shortLink, array $attributes): ShortLink;

    public function delete(ShortLink $shortLink): void;

    public function findBySlug(string $slug): ?ShortLink;

    public function slugExists(string $slug): bool;

    public function touchVisitStats(ShortLink $shortLink): void;
}

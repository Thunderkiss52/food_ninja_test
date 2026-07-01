<?php

namespace App\Services\ShortLinks;

use App\Models\ShortLink;
use App\Repositories\Contracts\ShortLinkRepositoryInterface;
use App\Repositories\Contracts\VisitRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShortLinkRedirectService
{
    public function __construct(
        private readonly ShortLinkRepositoryInterface $shortLinkRepository,
        private readonly VisitRepositoryInterface $visitRepository,
    ) {}

    public function resolveAndTrack(string $slug, ?string $ipAddress): ShortLink
    {
        $shortLink = $this->shortLinkRepository->findBySlug($slug);

        if (! $shortLink) {
            throw (new ModelNotFoundException)->setModel(ShortLink::class, [$slug]);
        }

        $this->visitRepository->record($shortLink, $ipAddress, now());
        $this->shortLinkRepository->touchVisitStats($shortLink);

        return $shortLink->refresh();
    }
}

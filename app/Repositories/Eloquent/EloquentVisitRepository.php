<?php

namespace App\Repositories\Eloquent;

use App\Models\ShortLink;
use App\Models\Visit;
use App\Repositories\Contracts\VisitRepositoryInterface;
use Carbon\CarbonInterface;

class EloquentVisitRepository implements VisitRepositoryInterface
{
    public function record(ShortLink $shortLink, ?string $ipAddress, CarbonInterface $visitedAt): Visit
    {
        return $shortLink->visits()->create([
            'ip_address' => $ipAddress,
            'visited_at' => $visitedAt,
        ]);
    }
}

<?php

namespace App\Repositories\Contracts;

use App\Models\ShortLink;
use App\Models\Visit;
use Carbon\CarbonInterface;

interface VisitRepositoryInterface
{
    public function record(ShortLink $shortLink, ?string $ipAddress, CarbonInterface $visitedAt): Visit;
}

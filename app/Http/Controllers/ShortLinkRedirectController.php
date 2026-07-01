<?php

namespace App\Http\Controllers;

use App\Services\ShortLinks\ShortLinkRedirectService;
use Illuminate\Http\RedirectResponse;

class ShortLinkRedirectController extends Controller
{
    public function __invoke(string $slug, ShortLinkRedirectService $redirectService): RedirectResponse
    {
        $shortLink = $redirectService->resolveAndTrack($slug, request()->ip());

        return redirect()->away($shortLink->original_url);
    }
}

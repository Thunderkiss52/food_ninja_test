<?php

use App\Http\Controllers\ShortLinkRedirectController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cabinet');

Route::get('/{slug}', ShortLinkRedirectController::class)
    ->where('slug', '^(?!cabinet$|up$)[A-Za-z0-9]{6}$');

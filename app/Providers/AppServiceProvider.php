<?php

namespace App\Providers;

use App\Repositories\Contracts\ShortLinkRepositoryInterface;
use App\Repositories\Contracts\VisitRepositoryInterface;
use App\Repositories\Eloquent\EloquentShortLinkRepository;
use App\Repositories\Eloquent\EloquentVisitRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShortLinkRepositoryInterface::class, EloquentShortLinkRepository::class);
        $this->app->bind(VisitRepositoryInterface::class, EloquentVisitRepository::class);
    }

    public function boot(): void {}
}

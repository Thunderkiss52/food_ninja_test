<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Resources\ShortLinkResource;
use App\Services\ShortLinks\ShortLinkService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateShortLink extends CreateRecord
{
    protected static string $resource = ShortLinkResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(ShortLinkService::class)->createForUser(auth()->user(), $data['original_url']);
    }
}

<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Resources\ShortLinkResource;
use App\Services\ShortLinks\ShortLinkService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditShortLink extends EditRecord
{
    protected static string $resource = ShortLinkResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(ShortLinkService::class)->updateForUser(auth()->user(), $record, $data['original_url']);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->action(function (Model $record): void {
                    app(ShortLinkService::class)->deleteForUser(auth()->user(), $record);
                    $this->redirect(ShortLinkResource::getUrl());
                }),
        ];
    }
}

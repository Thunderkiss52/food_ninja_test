<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShortLinkResource\Pages;
use App\Filament\Resources\ShortLinkResource\RelationManagers\VisitsRelationManager;
use App\Models\ShortLink;
use App\Services\ShortLinks\ShortLinkService;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShortLinkResource extends Resource
{
    protected static ?string $model = ShortLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Short links';

    protected static ?string $modelLabel = 'short link';

    protected static ?string $pluralModelLabel = 'short links';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('original_url')
                    ->label('Original URL')
                    ->url()
                    ->required()
                    ->maxLength(2048)
                    ->columnSpanFull(),
                Placeholder::make('slug')
                    ->label('Slug')
                    ->content(fn (?ShortLink $record): string => $record?->slug ?? 'Will be generated automatically'),
                Placeholder::make('short_url')
                    ->label('Short URL')
                    ->content(fn (?ShortLink $record): string => $record?->short_url ?? 'Will be available after creation'),
                Placeholder::make('clicks_count')
                    ->label('Total clicks')
                    ->content(fn (?ShortLink $record): string => (string) ($record?->clicks_count ?? 0)),
                Placeholder::make('last_visited_at')
                    ->label('Last click at')
                    ->content(fn (?ShortLink $record): string => $record?->last_visited_at?->format('Y-m-d H:i:s') ?? 'No clicks yet'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('short_url')
                    ->label('Short URL')
                    ->state(fn (ShortLink $record): string => $record->short_url)
                    ->copyable(),
                TextColumn::make('original_url')
                    ->label('Original URL')
                    ->limit(50)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('clicks_count')
                    ->label('Clicks')
                    ->sortable(),
                TextColumn::make('last_visited_at')
                    ->label('Last click')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable()
                    ->placeholder('No clicks yet'),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                EditAction::make()->label('Details'),
                DeleteAction::make()
                    ->action(fn (ShortLink $record) => app(ShortLinkService::class)->deleteForUser(auth()->user(), $record)),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            VisitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShortLinks::route('/'),
            'create' => Pages\CreateShortLink::route('/create'),
            'edit' => Pages\EditShortLink::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereBelongsTo(auth()->user());
    }
}

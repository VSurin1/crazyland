<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Services\HomeContentService;
use App\Filament\Resources\HomePage\Pages\ListLocations;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

class LocationResource extends ContentResource
{
    protected static ?string $model = Location::class;

    protected static ?string $modelLabel = 'Локація';

    protected static ?string $pluralModelLabel = 'Локації';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::MapPin;

    protected static ?int $navigationSort = 70;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('city', 'Місто'),
            static::code(),
            static::text('address', 'Адреса'),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('city', 'Місто'),
            static::column('address', 'Адреса'),
            IconColumn::make('page_settings_exists')->label('Основна')->boolean(),
            static::positionColumn(),
        ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withExists('pageSettings'))
            ->pushRecordActions([
                Action::make('makeDefault')
                    ->label('Зробити основною')
                    ->icon(Heroicon::MapPin)
                    ->requiresConfirmation()
                    ->authorize(fn (Location $record): bool => Gate::allows('update', $record))
                    ->hidden(fn (Location $record): bool => (bool) $record->page_settings_exists)
                    ->successNotificationTitle('Основну локацію оновлено.')
                    ->action(function (Location $record, Action $action): void {
                        app(HomeContentService::class)->setDefaultLocation($record);
                        $action->success();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListLocations::route('/')];
    }
}

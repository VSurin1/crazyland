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

    protected static string $translationKey = 'location';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::MapPin;

    protected static ?int $navigationSort = 70;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('city', __('home_admin.fields.city')),
            static::code(),
            static::text('address', __('home_admin.fields.address')),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('city', __('home_admin.fields.city')),
            static::column('address', __('home_admin.fields.address')),
            IconColumn::make('page_settings_exists')->label(__('home_admin.fields.default_location'))->boolean(),
            static::positionColumn(),
        ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withExists('pageSettings'))
            ->pushRecordActions([
                Action::make('makeDefault')
                    ->label(__('home_admin.actions.make_default'))
                    ->icon(Heroicon::MapPin)
                    ->requiresConfirmation()
                    ->authorize(fn (Location $record): bool => Gate::allows('update', $record))
                    ->hidden(fn (Location $record): bool => (bool) $record->page_settings_exists)
                    ->successNotificationTitle(__('home_admin.messages.default_updated'))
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

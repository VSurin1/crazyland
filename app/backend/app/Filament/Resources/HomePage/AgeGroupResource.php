<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\AgeGroup;
use App\Domains\HomePage\Models\Attraction;
use App\Filament\Resources\HomePage\Pages\ListAgeGroups;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AgeGroupResource extends ContentResource
{
    protected static ?string $model = AgeGroup::class;

    protected static string $translationKey = 'age_group';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?int $navigationSort = 50;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('name', __('home_admin.fields.name')),
            static::code(),
            static::number('minimum_age', __('home_admin.fields.minimum_age'), 255),
            static::number('maximum_age', __('home_admin.fields.maximum_age'), 255)->gte('minimum_age'),
            Select::make('theme')->label(__('home_admin.fields.theme'))->options([
                'orange' => __('home_admin.themes.orange'),
                'pink' => __('home_admin.themes.pink'),
                'blue' => __('home_admin.themes.blue'),
            ])->required()->in(['orange', 'pink', 'blue']),
            static::number('autoplay_delay', __('home_admin.fields.autoplay_delay'))
                ->default(0)->helperText(__('home_admin.help.autoplay_delay')),
            static::position(),
            Textarea::make('note')->label(__('home_admin.fields.note'))->required()->columnSpanFull(),
            Select::make('attraction_ids')->label(__('home_admin.resources.attraction.plural'))
                ->multiple()->reorderable()->searchable()
                ->options(fn (): array => Attraction::orderBy('title')->pluck('title', 'id')->all())
                ->exists('home_attractions', 'id')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('name', __('home_admin.fields.name')),
            static::column('minimum_age', __('home_admin.fields.minimum_age')),
            static::column('maximum_age', __('home_admin.fields.maximum_age')),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListAgeGroups::route('/')];
    }

    protected static function editAction(): EditAction
    {
        return parent::editAction()
            ->mutateRecordDataUsing(function (array $data, AgeGroup $record): array {
                $data['attraction_ids'] = $record->attractions()->pluck('home_attractions.id')->all();

                return $data;
            });
    }
}

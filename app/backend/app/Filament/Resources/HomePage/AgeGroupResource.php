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

    protected static ?string $modelLabel = 'Вікова група';

    protected static ?string $pluralModelLabel = 'Вікові групи';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?int $navigationSort = 50;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('name', 'Назва'),
            static::code(),
            static::number('minimum_age', 'Від (років)', 255),
            static::number('maximum_age', 'До (років)', 255)->gte('minimum_age'),
            Select::make('theme')->label('Оформлення')->options([
                'orange' => 'Помаранчеве',
                'pink' => 'Рожеве',
                'blue' => 'Блакитне',
            ])->required()->in(['orange', 'pink', 'blue']),
            static::number('autoplay_delay', 'Інтервал автопрокручування (мс)')
                ->default(0)->helperText('0 вимикає автопрокручування.'),
            static::position(),
            Textarea::make('note')->label('Примітка')->required()->columnSpanFull(),
            Select::make('attraction_ids')->label('Атракціони')
                ->multiple()->reorderable()->searchable()
                ->options(fn (): array => Attraction::orderBy('title')->pluck('title', 'id')->all())
                ->exists('home_attractions', 'id')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('name', 'Назва'),
            static::column('minimum_age', 'Від (років)'),
            static::column('maximum_age', 'До (років)'),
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

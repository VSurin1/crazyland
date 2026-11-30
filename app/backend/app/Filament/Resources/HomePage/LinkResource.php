<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Link;
use App\Filament\Resources\HomePage\Pages\ListLinks;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class LinkResource extends ContentResource
{
    protected static ?string $model = Link::class;

    protected static ?string $modelLabel = 'Посилання';

    protected static ?string $pluralModelLabel = 'Посилання';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Link;

    protected static ?int $navigationSort = 90;

    private const PLACEMENTS = [
        'navigation' => 'Меню',
        'legal' => 'Документи',
        'social' => 'Соцмережі',
        'standalone' => 'Окремі кнопки',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', 'Назва'),
            static::code(),
            static::href(),
            Select::make('placement')->label('Розташування')->options(
                fn (?Link $record): array => $record?->placement === 'standalone'
                    ? self::PLACEMENTS
                    : array_diff_key(self::PLACEMENTS, ['standalone' => true]),
            )->required()->disabled(fn (?Link $record): bool => $record?->isFixed() ?? false)->live(),
            static::position(unique: false)
                ->unique(modifyRuleUsing: function (Unique $rule, Get $get, ?Link $record): Unique {
                    $placement = $record?->isFixed() ? $record->placement : $get('placement');

                    return $rule->where('placement', $placement);
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', 'Назва'),
            TextColumn::make('placement')->label('Розташування')->formatStateUsing(fn (string $state): string => self::PLACEMENTS[$state] ?? $state)->sortable(),
            static::column('href', 'Посилання'),
            static::positionColumn(),
        ])->defaultSort(fn (Builder $query) => $query->orderBy('placement')->orderBy('position'));
    }

    public static function getPages(): array
    {
        return ['index' => ListLinks::route('/')];
    }
}

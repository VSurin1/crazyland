<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Promotion;
use App\Filament\Resources\HomePage\Pages\ListPromotions;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PromotionResource extends ContentResource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $modelLabel = 'Акція';

    protected static ?string $pluralModelLabel = 'Умови акцій';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Tag;

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', 'Заголовок'),
            static::text('badge', 'Позначка знижки'),
            static::text('condition', 'Умова'),
            static::code(),
            Textarea::make('details')->label('Деталі')->columnSpanFull(),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', 'Акція'),
            static::column('badge', 'Позначка'),
            static::column('condition', 'Умова'),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPromotions::route('/')];
    }
}

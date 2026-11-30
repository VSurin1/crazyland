<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Attraction;
use App\Filament\Resources\HomePage\Pages\ListAttractions;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AttractionResource extends ContentResource
{
    protected static ?string $model = Attraction::class;

    protected static ?string $modelLabel = 'Атракціон';

    protected static ?string $pluralModelLabel = 'Атракціони';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Sparkles;

    protected static ?int $navigationSort = 60;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', 'Назва'),
            static::href()->unique(),
            static::image('image', 'Фото')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', 'Назва'),
            static::column('href', 'Посилання'),
        ], 'title');
    }

    public static function getPages(): array
    {
        return ['index' => ListAttractions::route('/')];
    }
}

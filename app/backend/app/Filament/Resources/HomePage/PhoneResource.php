<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Phone;
use App\Filament\Resources\HomePage\Pages\ListPhones;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PhoneResource extends ContentResource
{
    protected static ?string $model = Phone::class;

    protected static ?string $modelLabel = 'Телефон';

    protected static ?string $pluralModelLabel = 'Телефони';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Phone;

    protected static ?int $navigationSort = 80;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('label', 'Номер для показу', 50),
            static::text('number', 'Номер для дзвінка', 25)->regex('/^\+?[0-9]+$/D')->unique(),
            static::position()->helperText('На банері показується телефон із найменшою позицією.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('label', 'Номер для показу'),
            static::column('number', 'Номер для дзвінка'),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPhones::route('/')];
    }
}

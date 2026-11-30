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

    protected static string $translationKey = 'attraction';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Sparkles;

    protected static ?int $navigationSort = 60;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', __('home_admin.fields.name')),
            static::href()->unique(),
            static::image('image', __('home_admin.fields.photo'))->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', __('home_admin.fields.name')),
            static::column('href', __('home_admin.fields.link')),
        ], 'title');
    }

    public static function getPages(): array
    {
        return ['index' => ListAttractions::route('/')];
    }
}

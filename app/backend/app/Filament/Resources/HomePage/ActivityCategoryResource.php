<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\ActivityCategory;
use App\Filament\Resources\HomePage\Pages\ListActivityCategories;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActivityCategoryResource extends ContentResource
{
    protected static ?string $model = ActivityCategory::class;

    protected static string $translationKey = 'activity_category';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Squares2x2;

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', __('home_admin.fields.name')),
            static::code(),
            Textarea::make('description')->label(__('home_admin.fields.description'))->required()->columnSpanFull(),
            static::image('image', __('home_admin.fields.photo'))->required(),
            static::href(),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', __('home_admin.fields.name')),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListActivityCategories::route('/')];
    }
}

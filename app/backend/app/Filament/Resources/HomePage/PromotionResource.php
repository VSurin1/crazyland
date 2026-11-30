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

    protected static string $translationKey = 'promotion';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Tag;

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', __('home_admin.fields.title')),
            static::text('badge', __('home_admin.fields.discount_badge')),
            static::text('condition', __('home_admin.fields.condition')),
            static::code(),
            Textarea::make('details')->label(__('home_admin.fields.details'))->columnSpanFull(),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', __('home_admin.resources.promotion.singular')),
            static::column('badge', __('home_admin.fields.badge')),
            static::column('condition', __('home_admin.fields.condition')),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPromotions::route('/')];
    }
}

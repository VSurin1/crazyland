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

    protected static string $translationKey = 'phone';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Phone;

    protected static ?int $navigationSort = 80;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('label', __('home_admin.fields.phone_label'), 50),
            static::text('number', __('home_admin.fields.phone_number'), 25)->regex('/^\+?[0-9]+$/D')->unique(),
            static::position()->helperText(__('home_admin.help.phone_position')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('label', __('home_admin.fields.phone_label')),
            static::column('number', __('home_admin.fields.phone_number')),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPhones::route('/')];
    }
}

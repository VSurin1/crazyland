<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Link;
use App\Domains\HomePage\Models\Slide;
use App\Filament\Resources\HomePage\Pages\ListSlides;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SlideResource extends ContentResource
{
    protected static ?string $model = Slide::class;

    protected static string $translationKey = 'slide';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', __('home_admin.fields.title')),
            static::code(),
            Textarea::make('description')->label(__('home_admin.fields.description'))->columnSpanFull(),
            static::image('background', __('home_admin.fields.background'))->required(),
            static::image('image', __('home_admin.fields.slide_image'))->required(),
            Textarea::make('image_alt')->label(__('home_admin.fields.image_alt'))->required()->columnSpanFull(),
            Select::make('link_id')->label(__('home_admin.fields.button_link'))->options(fn (): array => Link::orderBy('title')->pluck('title', 'id')->all())->searchable()->exists('home_links', 'id'),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', __('home_admin.fields.title')),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListSlides::route('/')];
    }
}

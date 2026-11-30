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

    protected static ?string $modelLabel = 'Слайд';

    protected static ?string $pluralModelLabel = 'Банери й тарифи';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', 'Заголовок'),
            static::code(),
            Textarea::make('description')->label('Опис')->columnSpanFull(),
            static::image('background', 'Фон')->required(),
            static::image('image', 'Зображення з умовами або тарифами')->required(),
            Textarea::make('image_alt')->label('Альтернативний текст зображення')->required()->columnSpanFull(),
            Select::make('link_id')->label('Посилання кнопки')->options(fn (): array => Link::orderBy('title')->pluck('title', 'id')->all())->searchable()->exists('home_links', 'id'),
            static::position(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            static::column('title', 'Заголовок'),
            static::positionColumn(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListSlides::route('/')];
    }
}

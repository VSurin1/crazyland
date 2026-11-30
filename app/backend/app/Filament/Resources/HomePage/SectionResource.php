<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Models\Section;
use App\Filament\Resources\HomePage\Pages\ListSections;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;

class SectionResource extends ContentResource
{
    protected static ?string $model = Section::class;

    protected static ?string $modelLabel = 'Розділ';

    protected static ?string $pluralModelLabel = 'Тексти розділів';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', 'Заголовок')->columnSpanFull(),
            static::text('title_suffix', 'Друга частина заголовка')
                ->required(false)
                ->visible(fn (Section $record): bool => in_array($record->code, ['birthday', 'activities'], true)),
            Textarea::make('description')->label('Опис')->columnSpanFull()
                ->visible(fn (Section $record): bool => in_array($record->code, ['birthday', 'activities', 'unlimited'], true)),
            static::image('image', 'Фото')->required()
                ->visible(fn (Section $record): bool => $record->code === 'birthday'),
            static::text('image_alt', 'Альтернативний текст фото')->required(false)
                ->visible(fn (Section $record): bool => $record->code === 'birthday'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('code')->label('Розділ')->formatStateUsing(fn (string $state): string => match ($state) {
                'activities' => 'Види розваг',
                'birthday' => 'День народження',
                'locations' => 'Локації в пошуку',
                'promotions' => 'Діалог умов акцій',
                'unlimited' => 'Безлімітні розваги',
                default => $state,
            }),
            static::column('title', 'Заголовок'),
        ], 'code');
    }

    public static function getPages(): array
    {
        return ['index' => ListSections::route('/')];
    }

    public static function getCreateAuthorizationResponse(): Response
    {
        return Response::deny();
    }
}

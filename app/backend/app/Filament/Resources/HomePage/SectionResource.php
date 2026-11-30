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

    protected static string $translationKey = 'section';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            static::text('title', __('home_admin.fields.title'))->columnSpanFull(),
            static::text('title_suffix', __('home_admin.fields.title_suffix'))
                ->required(false)
                ->visible(fn (Section $record): bool => in_array($record->code, ['birthday', 'activities'], true)),
            Textarea::make('description')->label(__('home_admin.fields.description'))->columnSpanFull()
                ->visible(fn (Section $record): bool => in_array($record->code, ['birthday', 'activities', 'unlimited'], true)),
            static::image('image', __('home_admin.fields.photo'))->required()
                ->visible(fn (Section $record): bool => $record->code === 'birthday'),
            static::text('image_alt', __('home_admin.fields.photo_alt'))->required(false)
                ->visible(fn (Section $record): bool => $record->code === 'birthday'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::contentTable($table, [
            TextColumn::make('code')->label(__('home_admin.resources.section.singular'))->formatStateUsing(fn (string $state): string => match ($state) {
                'activities' => __('home_admin.sections.activities'),
                'birthday' => __('home_admin.sections.birthday'),
                'locations' => __('home_admin.sections.locations'),
                'promotions' => __('home_admin.sections.promotions'),
                'unlimited' => __('home_admin.sections.unlimited'),
                default => $state,
            }),
            static::column('title', __('home_admin.fields.title')),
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

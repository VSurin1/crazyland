<?php

namespace App\Filament\Resources\HomePage;

use App\Domains\HomePage\Services\HomeContentService;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

abstract class ContentResource extends Resource
{
    protected static string $translationKey;

    public static function getModelLabel(): string
    {
        return __('home_admin.resources.'.static::$translationKey.'.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('home_admin.resources.'.static::$translationKey.'.plural');
    }

    public static function getNavigationGroup(): string
    {
        return __('home_admin.navigation.group');
    }

    public static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->using(fn (array $data): Model => app(HomeContentService::class)->save(static::getModel()::make(), $data));
    }

    protected static function editAction(): EditAction
    {
        return EditAction::make()
            ->using(fn (Model $record, array $data): Model => app(HomeContentService::class)->save($record, $data));
    }

    protected static function contentTable(Table $table, array $columns, string $sort = 'position'): Table
    {
        return $table
            ->defaultSort($sort)
            ->columns($columns)
            ->recordActions([
                static::editAction(),
                DeleteAction::make()
                    ->using(fn (Model $record): bool => app(HomeContentService::class)->delete($record))
                    ->failureNotificationTitle(__('home_admin.messages.delete_failed')),
            ]);
    }

    protected static function text(string $name, string $label, int $maxLength = 255): TextInput
    {
        return TextInput::make($name)->label($label)->maxLength($maxLength)->required();
    }

    protected static function code(): TextInput
    {
        return static::text('code', __('home_admin.fields.code'), 40)
            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')
            ->helperText(__('home_admin.help.code'))
            ->unique()
            ->disabledOn('edit');
    }

    protected static function number(string $name, string $label, int $max = 65535): TextInput
    {
        return TextInput::make($name)->label($label)->integer()->minValue(0)->maxValue($max)->required();
    }

    protected static function position(bool $unique = true): TextInput
    {
        return static::number('position', __('home_admin.fields.position'))
            ->helperText(__('home_admin.help.position'))
            ->when($unique, fn (TextInput $field) => $field->unique());
    }

    protected static function href(): TextInput
    {
        return static::text('href', __('home_admin.fields.link'))
            ->regex('~^(?:https?://[^/\s?#\\\\]+[^\s\\\\]*|/(?!/)[^\s\\\\]*|\#[^\s\\\\]+)$~iD')
            ->helperText(__('home_admin.help.link'));
    }

    protected static function image(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120)
            ->disk('public')
            ->directory('home/uploads')
            ->visibility('public')
            ->fetchFileInformation(fn (?Model $record): bool => ! static::isPublicImageUrl($record?->getAttribute($name)))
            ->getUploadedFileUsing(function (FileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                if (! static::isPublicImageUrl($file)) {
                    return $component->getUploadedFile($file, $storedFileNames);
                }

                return [
                    'name' => basename(parse_url($file, PHP_URL_PATH) ?: $file),
                    'size' => 0,
                    'type' => null,
                    'url' => Str::sanitizeUrl($file),
                ];
            })
            ->preventFilePathTampering();
    }

    private static function isPublicImageUrl(?string $path): bool
    {
        return $path !== null && Str::startsWith($path, ['/', 'http://', 'https://']);
    }

    protected static function column(string $name, string $label): TextColumn
    {
        return TextColumn::make($name)->label($label)->searchable()->sortable();
    }

    protected static function positionColumn(): TextColumn
    {
        return TextColumn::make('position')->label(__('home_admin.fields.position'))->sortable();
    }
}

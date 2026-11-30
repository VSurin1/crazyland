<?php

namespace App\Filament\Resources\HomePage\Pages;

use Filament\Resources\Pages\ListRecords;

abstract class ListContent extends ListRecords
{
    protected function authorizeAccess(): void
    {
        static::getResource()::authorizeViewAny();
    }

    protected function getHeaderActions(): array
    {
        $resource = static::getResource();

        return $resource::canCreate() ? [$resource::createAction()] : [];
    }
}

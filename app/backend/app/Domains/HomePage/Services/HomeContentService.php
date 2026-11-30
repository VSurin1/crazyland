<?php

namespace App\Domains\HomePage\Services;

use App\Domains\HomePage\Models\AgeGroup;
use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Models\PageSetting;
use App\Domains\HomePage\Models\Slide;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HomeContentService
{
    public function save(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            if ($record->exists) {
                $record = $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
            }

            if ($record instanceof AgeGroup) {
                $attractionIds = array_values($data['attraction_ids']);
                unset($data['attraction_ids']);
            }

            if ($record instanceof Slide && $record->image !== $data['image']) {
                $path = Storage::disk('public')->path($data['image']);
                $dimensions = is_file($path) ? getimagesize($path) : false;

                if ($dimensions === false || max($dimensions[0], $dimensions[1]) > 65535) {
                    throw ValidationException::withMessages(['image' => __('home_admin.messages.invalid_image_dimensions')]);
                }

                [$data['image_width'], $data['image_height']] = $dimensions;
            }

            $record->fill($data)->save();

            if ($record instanceof AgeGroup) {
                $attractions = [];
                foreach ($attractionIds as $position => $id) {
                    $attractions[$id] = ['position' => $position];
                }

                $record->attractions()->detach();
                $record->attractions()->attach($attractions);
            }

            return $record;
        });
    }

    public function delete(Model $record): bool
    {
        try {
            return (bool) $record->delete();
        } catch (ForeignKeyConstraintViolationException $exception) {
            if (! $record instanceof Location) {
                throw $exception;
            }

            return false;
        }
    }

    public function setDefaultLocation(Location $location): void
    {
        DB::transaction(function () use ($location): void {
            $location = Location::query()->lockForUpdate()->findOrFail($location->getKey());
            PageSetting::updateOrCreate(['page' => 'home'], ['default_location_id' => $location->getKey()]);
        });
    }
}

<?php

namespace App\Domains\HomePage\Services;

use App\Domains\HomePage\Models\ActivityCategory;
use App\Domains\HomePage\Models\AgeGroup;
use App\Domains\HomePage\Models\Link;
use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Models\PageSetting;
use App\Domains\HomePage\Models\Phone;
use App\Domains\HomePage\Models\Promotion;
use App\Domains\HomePage\Models\Section;
use App\Domains\HomePage\Models\Slide;

class HomePageService
{
    public function findLocationByCode(string $code): ?Location
    {
        return Location::query()->where('code', $code)->first();
    }

    public function get(): array
    {
        return [
            'sections' => Section::all()->keyBy('code'),
            'slides' => Slide::with('link')->orderBy('position')->get(),
            'promotions' => Promotion::orderBy('position')->get(),
            'links' => Link::orderBy('position')->get()->groupBy('placement'),
            'phones' => Phone::orderBy('position')->get(),
            'locations' => Location::orderBy('position')->get(),
            'defaultLocation' => PageSetting::with('defaultLocation')->find('home')?->defaultLocation->code,
            'activities' => ActivityCategory::orderBy('position')->get(),
            'ageGroups' => AgeGroup::with('attractions')->orderBy('position')->get(),
        ];
    }
}

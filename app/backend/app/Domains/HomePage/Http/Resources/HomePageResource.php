<?php

namespace App\Domains\HomePage\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomePageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $page = $this->resource;

        return [
            'sections' => $page['sections']->map(fn ($section) => [
                'title' => $section->title,
                'titleSuffix' => $section->title_suffix,
                'description' => $section->description,
                'image' => $this->imageUrl($section->image),
                'imageAlt' => $section->image_alt,
            ]),
            'slides' => $page['slides']->map(fn ($slide) => [
                'code' => $slide->code,
                'title' => $slide->title,
                'description' => $slide->description,
                'background' => $this->imageUrl($slide->background),
                'image' => $this->imageUrl($slide->image),
                'alt' => $slide->image_alt,
                'width' => $slide->image_width,
                'height' => $slide->image_height,
                'href' => $slide->link?->href,
            ]),
            'promotions' => $page['promotions']->map->only(['code', 'title', 'badge', 'condition', 'details']),
            'links' => [
                'navigation' => ($page['links']['navigation'] ?? collect())->map->only(['code', 'title', 'href']),
                'legal' => ($page['links']['legal'] ?? collect())->map->only(['code', 'title', 'href']),
                'social' => ($page['links']['social'] ?? collect())->map->only(['code', 'title', 'href']),
                'standalone' => ($page['links']['standalone'] ?? collect())->keyBy('code')->map->only(['title', 'href']),
            ],
            'phones' => $page['phones']->map(fn ($phone) => [
                'label' => $phone->label,
                'href' => 'tel:'.$phone->number,
            ]),
            'locations' => $page['locations']->map->only(['code', 'city', 'address']),
            'defaultLocation' => $page['defaultLocation'],
            'activities' => $page['activities']->map(fn ($activity) => [
                'code' => $activity->code,
                'title' => $activity->title,
                'description' => $activity->description,
                'image' => $this->imageUrl($activity->image),
                'href' => $activity->href,
            ]),
            'ageGroups' => $page['ageGroups']->map(fn ($group) => [
                'code' => $group->code,
                'minimumAge' => $group->minimum_age,
                'maximumAge' => $group->maximum_age,
                'name' => $group->name,
                'theme' => $group->theme,
                'autoplayDelay' => $group->autoplay_delay,
                'note' => $group->note,
                'activities' => $group->attractions->map(fn ($attraction) => [
                    'title' => $attraction->title,
                    'image' => $this->imageUrl($attraction->image),
                    'href' => $attraction->href,
                ]),
            ]),
        ];
    }

    private function imageUrl(?string $path): ?string
    {
        if ($path === null || Str::startsWith($path, ['/', 'http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

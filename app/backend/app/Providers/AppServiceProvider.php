<?php

namespace App\Providers;

use App\Domains\HomePage\Models\ActivityCategory;
use App\Domains\HomePage\Models\AgeGroup;
use App\Domains\HomePage\Models\Attraction;
use App\Domains\HomePage\Models\Link;
use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Models\Phone;
use App\Domains\HomePage\Models\Promotion;
use App\Domains\HomePage\Models\Section;
use App\Domains\HomePage\Models\Slide;
use App\Domains\HomePage\Policies\ContentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([ActivityCategory::class, AgeGroup::class, Attraction::class, Link::class, Location::class, Phone::class, Promotion::class, Section::class, Slide::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }
    }
}

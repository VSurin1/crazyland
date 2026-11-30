<?php

namespace App\Domains\HomePage\Http\Controllers;

use App\Domains\HomePage\Http\Requests\ShowHomePageRequest;
use App\Domains\HomePage\Http\Resources\HomePageResource;
use App\Domains\HomePage\Services\HomePageService;
use App\Http\Controllers\Controller;

class HomePageController extends Controller
{
    public function __construct(private HomePageService $homePage) {}

    public function show(ShowHomePageRequest $request): HomePageResource
    {
        return new HomePageResource($this->homePage->get());
    }
}

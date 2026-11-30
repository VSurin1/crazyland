<?php

namespace App\Http\Controllers\HomePage;

use App\Domains\HomePage\Services\HomePageService;
use App\Http\Controllers\Controller;
use App\Http\Resources\HomePage\HomePageResource;

class HomePageController extends Controller
{
    public function __construct(private HomePageService $homePage) {}

    public function show(): HomePageResource
    {
        return new HomePageResource($this->homePage->get());
    }
}

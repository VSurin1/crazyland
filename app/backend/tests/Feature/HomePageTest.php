<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_the_migrated_content_in_display_order(): void
    {
        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.sections.birthday.image', '/media/home/birthday.webp')
            ->assertJsonPath('data.slides.0.code', 'offers')
            ->assertJsonPath('data.slides.1.href', 'https://crazyland.ua/tickets')
            ->assertJsonCount(5, 'data.promotions')
            ->assertJsonCount(10, 'data.links.navigation')
            ->assertJsonCount(2, 'data.links.legal')
            ->assertJsonCount(4, 'data.links.social')
            ->assertJsonCount(3, 'data.phones')
            ->assertJsonCount(4, 'data.locations')
            ->assertJsonPath('data.defaultLocation', 'kropyvnytskyi')
            ->assertJsonCount(7, 'data.activities')
            ->assertJsonCount(3, 'data.ageGroups')
            ->assertJsonCount(8, 'data.ageGroups.0.activities')
            ->assertJsonCount(5, 'data.ageGroups.1.activities')
            ->assertJsonCount(5, 'data.ageGroups.2.activities')
            ->assertJsonPath('data.ageGroups.0.activities.0.title', 'Мультимедійна кімната');
    }

    public function test_database_changes_are_reflected_in_the_home_page_response(): void
    {
        DB::table('home_sections')->where('code', 'birthday')->update(['title' => 'Святкування']);
        DB::table('home_links')->where('code', 'tickets')->update(['href' => 'https://crazyland.ua/new-tickets']);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.sections.birthday.title', 'Святкування')
            ->assertJsonPath('data.links.navigation.2.href', 'https://crazyland.ua/new-tickets')
            ->assertJsonPath('data.slides.1.href', 'https://crazyland.ua/new-tickets');
    }
}

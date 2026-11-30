<?php

namespace Tests\Feature;

use Database\Seeders\HomePageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = HomePageSeeder::class;

    public function test_home_page_returns_the_seeded_content_in_display_order(): void
    {
        $disk = Storage::disk('public');
        $disk->assertExists('home/birthday.webp');
        $this->assertDatabaseHas('home_sections', ['code' => 'birthday', 'image' => 'home/birthday.webp']);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.sections.birthday.image', $disk->url('home/birthday.webp'))
            ->assertJsonPath('data.slides.0.code', 'offers')
            ->assertJsonPath('data.slides.0.image', $disk->url('home/promotions/offers.webp'))
            ->assertJsonPath('data.slides.0.background', $disk->url('home/promotions/party-pattern.webp'))
            ->assertJsonPath('data.slides.1.href', 'https://crazyland.ua/tickets')
            ->assertJsonCount(5, 'data.promotions')
            ->assertJsonCount(10, 'data.links.navigation')
            ->assertJsonCount(2, 'data.links.legal')
            ->assertJsonCount(4, 'data.links.social')
            ->assertJsonCount(3, 'data.phones')
            ->assertJsonCount(4, 'data.locations')
            ->assertJsonPath('data.defaultLocation', 'kropyvnytskyi')
            ->assertJsonCount(7, 'data.activities')
            ->assertJsonPath('data.activities.0.image', $disk->url('home/hero.webp'))
            ->assertJsonCount(3, 'data.ageGroups')
            ->assertJsonCount(8, 'data.ageGroups.0.activities')
            ->assertJsonCount(5, 'data.ageGroups.1.activities')
            ->assertJsonCount(5, 'data.ageGroups.2.activities')
            ->assertJsonPath('data.ageGroups.0.activities.0.title', 'Мультимедійна кімната')
            ->assertJsonPath('data.ageGroups.0.activities.0.image', $disk->url('home/catalog/multiediina-kimnata.webp'));
    }

    public function test_reseeding_preserves_existing_home_page_content(): void
    {
        DB::table('home_sections')->where('code', 'birthday')->update([
            'title' => 'Святкування',
            'image' => 'home/new-birthday.webp',
        ]);
        DB::table('home_links')->where('code', 'tickets')->update(['href' => 'https://crazyland.ua/new-tickets']);

        $this->seed(HomePageSeeder::class);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.sections.birthday.title', 'Святкування')
            ->assertJsonPath('data.sections.birthday.image', Storage::disk('public')->url('home/new-birthday.webp'))
            ->assertJsonPath('data.links.navigation.2.href', 'https://crazyland.ua/new-tickets')
            ->assertJsonPath('data.slides.1.href', 'https://crazyland.ua/new-tickets');
    }

    public function test_legacy_image_paths_are_upgraded_without_changing_new_uploads(): void
    {
        DB::table('home_slides')->where('code', 'offers')->update([
            'image' => '/media/home/promotions/offers.webp',
            'background' => 'home/new-background.webp',
        ]);

        $migration = require database_path('migrations/2026_11_30_120002_move_home_page_images_to_public_disk.php');
        $migration->up();

        $this->assertDatabaseHas('home_slides', [
            'code' => 'offers',
            'image' => 'home/promotions/offers.webp',
            'background' => 'home/new-background.webp',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Domains\HomePage\Models\AgeGroup;
use App\Domains\HomePage\Models\Link;
use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Models\Phone;
use App\Domains\HomePage\Models\Section;
use App\Domains\HomePage\Models\Slide;
use App\Filament\Resources\HomePage\Pages\ListAgeGroups;
use App\Filament\Resources\HomePage\Pages\ListLinks;
use App\Filament\Resources\HomePage\Pages\ListLocations;
use App\Filament\Resources\HomePage\Pages\ListPhones;
use App\Filament\Resources\HomePage\Pages\ListSections;
use App\Filament\Resources\HomePage\Pages\ListSlides;
use App\Models\User;
use Database\Seeders\HomePageSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomePageAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = HomePageSeeder::class;

    public function test_home_content_requires_admin_access(): void
    {
        $url = '/admin/home-page/sections';

        $this->get($url)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();

        $this->signInAsAdmin();
        $this->get($url)->assertOk()->assertSee('Тексти розділів');
    }

    public function test_editing_a_section_publishes_the_new_text(): void
    {
        $this->signInAsAdmin();
        $birthday = Section::query()->where('code', 'birthday')->firstOrFail();

        Livewire::test(ListSections::class)
            ->callAction(TestAction::make('edit')->table($birthday), data: ['title' => 'Святкування'])
            ->assertHasNoFormErrors();

        $this->getJson('/api/home')
            ->assertJsonPath('data.sections.birthday.title', 'Святкування')
            ->assertJsonPath('data.sections.birthday.image', '/storage/home/birthday.webp');
    }

    public function test_editing_a_slide_preserves_existing_public_image_urls(): void
    {
        $this->signInAsAdmin();
        $slide = Slide::query()->where('code', 'offers')->firstOrFail();
        $slide->update(['image' => 'https://crazyland.ua/banner.webp', 'background' => '/storage/home/hero.webp']);

        Livewire::test(ListSlides::class)
            ->callAction(TestAction::make('edit')->table($slide), data: ['title' => 'Нові акції'])
            ->assertHasNoFormErrors();

        $this->getJson('/api/home')
            ->assertJsonPath('data.slides.0.title', 'Нові акції')
            ->assertJsonPath('data.slides.0.image', 'https://crazyland.ua/banner.webp')
            ->assertJsonPath('data.slides.0.background', '/storage/home/hero.webp');
    }

    public function test_replacing_a_slide_image_updates_its_size_and_public_url(): void
    {
        $this->signInAsAdmin();
        $path = Storage::disk('public')->path('home/hero.webp');
        [$width, $height] = getimagesize($path);
        $image = UploadedFile::fake()->createWithContent('banner.webp', file_get_contents($path));
        $slide = Slide::query()->where('code', 'offers')->firstOrFail();
        $background = Storage::disk('public')->get($slide->background);
        Storage::fake('public')->put($slide->background, $background);

        Livewire::test(ListSlides::class)
            ->callAction(TestAction::make('edit')->table($slide), data: ['image' => [$image]])
            ->assertHasNoFormErrors();

        $slide->refresh();
        Storage::disk('public')->assertExists($slide->image);
        $this->getJson('/api/home')
            ->assertJsonPath('data.slides.0.image', Storage::disk('public')->url($slide->image))
            ->assertJsonPath('data.slides.0.width', $width)
            ->assertJsonPath('data.slides.0.height', $height);
    }

    public function test_age_group_order_is_saved_with_its_attractions(): void
    {
        $this->signInAsAdmin();
        $group = AgeGroup::query()->orderBy('position')->firstOrFail();
        $attractions = $group->attractions()->get()->take(2)->reverse()->values();

        Livewire::test(ListAgeGroups::class)
            ->callAction(TestAction::make('edit')->table($group), data: ['attraction_ids' => $attractions->modelKeys()])
            ->assertHasNoFormErrors();

        $this->getJson('/api/home')
            ->assertJsonCount(2, 'data.ageGroups.0.activities')
            ->assertJsonPath('data.ageGroups.0.activities.0.title', $attractions[0]->title)
            ->assertJsonPath('data.ageGroups.0.activities.1.title', $attractions[1]->title);
    }

    public function test_default_location_is_published_and_protected_from_deletion(): void
    {
        $this->signInAsAdmin();
        $location = Location::query()->where('code', 'poltava')->firstOrFail();

        Livewire::test(ListLocations::class)
            ->callAction(TestAction::make('makeDefault')->table($location))
            ->assertActionHidden(TestAction::make('delete')->table($location));

        $this->getJson('/api/home')->assertJsonPath('data.defaultLocation', 'poltava');
    }

    public function test_navigation_links_accept_anchors_and_reject_script_urls(): void
    {
        $this->signInAsAdmin();
        $link = Link::query()->where('code', 'tickets')->firstOrFail();
        $edit = TestAction::make('edit')->table($link);

        Livewire::test(ListLinks::class)
            ->assertActionHidden(TestAction::make('delete')->table($link))
            ->callAction($edit, data: ['href' => 'javascript:alert(1)'])
            ->assertHasFormErrors(['href' => 'regex']);

        Livewire::test(ListLinks::class)
            ->callAction($edit, data: ['href' => '#activities'])
            ->assertHasNoFormErrors();

        $this->getJson('/api/home')->assertJsonPath('data.slides.1.href', '#activities');
    }

    public function test_phone_creation_validates_order_and_allows_deletion(): void
    {
        $this->signInAsAdmin();
        $phone = ['label' => '+380501234567', 'number' => '+380501234567', 'position' => 0];

        Livewire::test(ListPhones::class)
            ->callAction('create', data: $phone)
            ->assertHasFormErrors(['position' => 'unique']);

        $phone['position'] = 99;
        Livewire::test(ListPhones::class)
            ->callAction('create', data: $phone)
            ->assertHasNoFormErrors();

        $record = Phone::query()->where('number', $phone['number'])->firstOrFail();
        $this->getJson('/api/home')->assertJsonPath('data.phones.3.href', 'tel:'.$phone['number']);

        Livewire::test(ListPhones::class)->callAction(TestAction::make('delete')->table($record));

        $this->assertModelMissing($record);
    }

    private function signInAsAdmin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }
}

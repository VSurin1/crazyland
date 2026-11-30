<?php

namespace Tests\Feature;

use App\Domains\Account\Models\CustomerProfile;
use App\Domains\HomePage\Models\Location;
use App\Models\User;
use Database\Seeders\HomePageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = HomePageSeeder::class;

    public function test_registration_creates_a_customer_and_starts_a_separate_session(): void
    {
        $this->getJson('/api/account')->assertOk()->assertExactJson(['data' => null]);

        $this->postJson('/api/account/register', [...$this->details(), 'is_admin' => true])
            ->assertCreated()
            ->assertExactJson(['data' => ['name' => 'Олена Петренко']]);

        $user = User::query()->where('email', 'customer@example.test')->firstOrFail();
        $profile = CustomerProfile::query()->findOrFail($user->getKey());

        $this->assertFalse($user->is_admin);
        $this->assertTrue(Hash::check($this->details()['password'], $user->password));
        $this->assertSame('+380501234567', $profile->phone);
        $this->assertSame(Location::query()->where('code', 'kropyvnytskyi')->value('id'), $profile->preferred_location_id);
        $this->assertNotNull($profile->privacy_accepted_at);
        $this->assertAuthenticatedAs($user, 'customer');
        $this->assertGuest('web');
        $this->getJson('/api/account')->assertJsonPath('data.name', $user->name);
    }

    public function test_customer_can_sign_out_and_sign_back_in_with_a_normalized_phone_number(): void
    {
        $this->postJson('/api/account/register', $this->details())->assertCreated();
        $this->postJson('/api/account/logout')->assertNoContent();
        $this->assertGuest('customer');

        $credentials = ['phone' => '050 123 45 67', 'password' => $this->details()['password']];

        $this->postJson('/api/account/login', [...$credentials, 'password' => 'incorrect'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');

        $this->postJson('/api/account/login', $credentials)->assertOk()->assertJsonPath('data.name', 'Олена Петренко');
        $this->assertAuthenticated('customer');
    }

    public function test_consent_and_a_valid_location_are_required(): void
    {
        $this->withHeader('Accept-Language', '');

        $this->postJson('/api/account/register', [...$this->details(), 'privacy_accepted' => false])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('privacy_accepted')
            ->assertJsonPath('errors.privacy_accepted.0', 'Підтвердьте, що ознайомилися з політикою конфіденційності.');

        $this->postJson('/api/account/register', [...$this->details(), 'location' => 'unavailable'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('location')
            ->assertJsonPath('errors.location.0', 'Оберіть доступний центр розваг.');

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('customer_profiles', 0);
    }

    public function test_registration_cannot_replace_an_existing_email_or_phone_number(): void
    {
        $this->postJson('/api/account/register', $this->details())->assertCreated();
        $this->postJson('/api/account/logout')->assertNoContent();

        $this->postJson('/api/account/register', [...$this->details(), 'phone' => '0501234567'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'phone']);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('customer_profiles', 1);
    }

    public function test_account_api_localizes_validation_for_english_clients(): void
    {
        $headers = ['Accept-Language' => 'en-US'];

        $this->postJson('/api/account/register', [...$this->details(), 'password' => 'abc'], $headers)
            ->assertUnprocessable()
            ->assertJsonPath('errors.password.0', 'Your password must be at least 4 characters long.');

        $this->postJson('/api/account/register', [...$this->details(), 'location' => 'unavailable'], $headers)
            ->assertUnprocessable()
            ->assertJsonPath('errors.location.0', 'Choose an available entertainment center.');

        $this->postJson('/api/account/login', ['phone' => '0501234567', 'password' => 'wrong'], $headers)
            ->assertUnprocessable()
            ->assertJsonPath('errors.phone.0', 'The phone number or password is incorrect.');
    }

    private function details(): array
    {
        return [
            'name' => 'Олена Петренко',
            'phone' => '+38 (050) 123-45-67',
            'email' => 'Customer@example.test',
            'location' => 'kropyvnytskyi',
            'privacy_accepted' => true,
            'password' => '4826',
        ];
    }
}

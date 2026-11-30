<?php

namespace Tests\Feature;

use App\Domains\Account\Models\CustomerProfile;
use App\Domains\Account\Notifications\CustomerPasswordReset;
use App\Domains\Account\Notifications\CustomerRegistered;
use App\Domains\HomePage\Models\Location;
use App\Models\User;
use Database\Seeders\HomePageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RedisException;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = HomePageSeeder::class;

    public function test_registration_creates_a_customer_and_starts_a_separate_session(): void
    {
        config(['mail.default' => 'array']);
        $transport = Mail::mailer('array')->getSymfonyTransport();
        $this->withHeader('Accept-Language', 'uk');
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

        $email = $transport->messages()->sole()->getOriginalMessage();
        $this->assertSame('Crazy Land', $email->getFrom()[0]->getName());
        $this->assertSame($user->email, $email->getTo()[0]->getAddress());
        $this->assertSame('Вітаємо в Crazy Land!', $email->getSubject());
        $this->assertStringContainsString('Ваш обліковий запис створено.', $email->getHtmlBody());
        $this->assertStringContainsString('Ваш обліковий запис створено.', $email->getTextBody());
    }

    public function test_customer_emails_are_queued_for_the_mail_worker(): void
    {
        Queue::fake();
        $this->withHeader('Accept-Language', 'en-US');

        $this->postJson('/api/account/register', $this->details())->assertCreated();
        $this->postJson('/api/account/logout')->assertNoContent();
        $this->postJson('/api/account/forgot-password', ['email' => 'missing@example.test'])->assertNoContent();
        $this->postJson('/api/account/forgot-password', ['email' => $this->details()['email']])->assertNoContent();

        Queue::assertPushedOn('mail', SendQueuedNotifications::class, fn (SendQueuedNotifications $job) => $job->notification instanceof CustomerRegistered && $job->notification->locale === 'en');
        Queue::assertPushedOn('mail', SendQueuedNotifications::class, fn (SendQueuedNotifications $job) => $job->notification instanceof CustomerPasswordReset && $job->notification->locale === 'en' && $job->shouldBeEncrypted);
        Queue::assertCount(2);
    }

    public function test_registration_succeeds_when_redis_is_unavailable(): void
    {
        Exceptions::fake();
        Queue::partialMock()->shouldReceive('connection')->once()->andThrow(new RedisException('Redis unavailable'));

        $this->postJson('/api/account/register', $this->details())->assertCreated();

        $this->assertAuthenticated('customer');
        $this->assertDatabaseCount('customer_profiles', 1);
        Exceptions::assertReported(RedisException::class);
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

    public function test_customer_can_reset_their_password_once_using_the_emailed_link(): void
    {
        config(['mail.default' => 'array']);
        $transport = Mail::mailer('array')->getSymfonyTransport();
        $this->withHeader('Accept-Language', 'uk');
        $this->postJson('/api/account/register', $this->details())->assertCreated();
        $this->postJson('/api/account/logout')->assertNoContent();

        $transport->flush();
        $this->postJson('/api/account/forgot-password', ['email' => 'missing@example.test'])->assertNoContent();
        $this->assertCount(0, $transport->messages());
        $this->postJson('/api/account/forgot-password', ['email' => 'CUSTOMER@example.test'])->assertNoContent();

        $email = $transport->messages()->sole()->getOriginalMessage();
        $this->assertSame('Crazy Land', $email->getFrom()[0]->getName());
        $this->assertSame('customer@example.test', $email->getTo()[0]->getAddress());
        $this->assertStringContainsString('Створити новий пароль', $email->getHtmlBody());
        $this->assertStringContainsString('Якщо кнопка не відкривається', $email->getHtmlBody());
        $this->assertStringContainsString('cid:'.$email->getAttachments()[0]->getContentId(), $email->getHtmlBody());
        $this->assertSame('inline', $email->getAttachments()[0]->getDisposition());
        $this->assertSame(1, preg_match('~^https?://\S+$~m', $email->getTextBody(), $links));
        $this->assertStringContainsString(e($links[0]), $email->getHtmlBody());

        $fragment = parse_url($links[0], PHP_URL_FRAGMENT);
        $this->assertStringStartsWith('reset-password?', $fragment);
        parse_str(substr($fragment, strlen('reset-password?')), $credentials);
        $this->assertSame('customer@example.test', $credentials['email']);
        $newPassword = 'new-customer-password';
        $data = [...$credentials, 'password' => $newPassword, 'password_confirmation' => $newPassword];

        $this->postJson('/api/account/reset-password', [...$data, 'password_confirmation' => 'different'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');
        $this->postJson('/api/account/reset-password', $data)->assertNoContent();
        $this->postJson('/api/account/reset-password', $data)->assertUnprocessable()->assertJsonValidationErrors('token');
        $this->postJson('/api/account/login', ['phone' => $this->details()['phone'], 'password' => $newPassword])
            ->assertOk();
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

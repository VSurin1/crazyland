<?php

namespace App\Domains\Account\Services;

use App\Domains\Account\Models\CustomerProfile;
use App\Domains\Account\Notifications\CustomerPasswordReset;
use App\Domains\Account\Notifications\CustomerRegistered;
use App\Domains\HomePage\Services\HomePageService;
use App\Models\User;
use Closure;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RedisException;

class AccountService
{
    public function __construct(private HomePageService $homePage) {}

    public function register(array $data): User
    {
        try {
            $user = DB::transaction(function () use ($data): User {
                $location = $this->homePage->findLocationByCode($data['location']);

                if ($location === null) {
                    throw ValidationException::withMessages(['location' => __('account.location.invalid')]);
                }

                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);

                CustomerProfile::create([
                    'user_id' => $user->getKey(),
                    'phone' => $data['phone'],
                    'preferred_location_id' => $location->getKey(),
                    'privacy_accepted_at' => now(),
                ]);

                return $user;
            });
        } catch (UniqueConstraintViolationException $exception) {
            if (User::query()->where('email', $data['email'])->exists()) {
                throw ValidationException::withMessages(['email' => __('account.email.unique')]);
            }

            if (CustomerProfile::query()->where('phone', $data['phone'])->exists()) {
                throw ValidationException::withMessages(['phone' => __('account.phone.unique')]);
            }

            throw $exception;
        }

        $notification = (new CustomerRegistered)->locale(app()->getLocale());
        DB::afterCommit(function () use ($user, $notification): void {
            try {
                $user->notify($notification);
            } catch (RedisException $exception) {
                report($exception);
            }
        });

        return $user;
    }

    public function findUserIdByPhone(string $phone): ?int
    {
        return CustomerProfile::query()->where('phone', $phone)->value('user_id');
    }

    public function sendPasswordResetLink(string $email): void
    {
        $notification = DB::transaction(fn () => Password::broker('users')->sendResetLink(
            [$this->lockCustomer(), 'email' => $email],
            fn (User $user, string $token) => [$user, new CustomerPasswordReset($token)],
        ));

        if (is_array($notification)) {
            [$user, $message] = $notification;
            $user->notify($message->locale(app()->getLocale()));
        }
    }

    public function resetPassword(array $data): void
    {
        $user = null;
        $status = DB::transaction(function () use ($data, &$user): string {
            return Password::broker('users')->reset(
                [$this->lockCustomer(), ...$data],
                function (User $customer, string $password) use (&$user): void {
                    $customer->password = $password;
                    $customer->setRememberToken(Str::random(60));
                    $customer->save();
                    $user = $customer;
                },
            );
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['token' => __('account.reset.invalid')]);
        }

        event(new PasswordReset($user));
    }

    private function lockCustomer(): Closure
    {
        return fn (Builder $query) => $query
            ->whereExists(CustomerProfile::query()->whereColumn('customer_profiles.user_id', 'users.id'))
            ->lockForUpdate();
    }
}

<?php

namespace App\Domains\Account\Services;

use App\Domains\Account\Models\CustomerProfile;
use App\Domains\HomePage\Services\HomePageService;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountService
{
    public function __construct(private HomePageService $homePage) {}

    public function register(array $data): User
    {
        try {
            return DB::transaction(function () use ($data): User {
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
    }

    public function findUserIdByPhone(string $phone): ?int
    {
        return CustomerProfile::query()->where('phone', $phone)->value('user_id');
    }
}

<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('horizon:snapshot')->everyFiveMinutes();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:access {email} {--revoke}', function () {
    $user = User::query()->where('email', $this->argument('email'))->first();

    if ($user === null) {
        $this->error(__('admin_access.user_not_found'));

        return 1;
    }

    $allow = ! $this->option('revoke');
    $user->forceFill(['is_admin' => $allow])->save();
    $this->info($allow ? __('admin_access.granted') : __('admin_access.revoked'));

    return 0;
})->purpose(__('admin_access.description'));

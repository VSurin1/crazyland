<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:access {email} {--revoke}', function () {
    $user = User::query()->where('email', $this->argument('email'))->first();

    if ($user === null) {
        $this->error('Користувача з цією адресою не знайдено.');

        return 1;
    }

    $allow = ! $this->option('revoke');
    $user->forceFill(['is_admin' => $allow])->save();
    $this->info($allow ? 'Доступ до адмінпанелі надано.' : 'Доступ до адмінпанелі відкликано.');

    return 0;
})->purpose('Grant or revoke access to the Crazy Land admin panel');

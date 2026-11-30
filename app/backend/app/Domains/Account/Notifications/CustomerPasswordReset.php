<?php

namespace App\Domains\Account\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerPasswordReset extends Notification
{
    public function __construct(public readonly string $token) {}

    public function via(User $user): array
    {
        return ['mail'];
    }

    public function toMail(User $user): MailMessage
    {
        $query = http_build_query([
            'token' => $this->token,
            'email' => $user->getEmailForPasswordReset(),
        ], '', '&', PHP_QUERY_RFC3986);
        $url = rtrim(config('app.url'), '/').'/#reset-password?'.$query;

        return (new MailMessage)
            ->from(config('mail.from.address'), 'Crazy Land')
            ->subject(__('account.reset.subject'))
            ->action(__('account.reset.action'), $url)
            ->view([
                'html' => 'mail.account.password-reset',
                'text' => 'mail.account.password-reset-text',
            ], [
                'expires' => config('auth.passwords.users.expire'),
            ]);
    }
}

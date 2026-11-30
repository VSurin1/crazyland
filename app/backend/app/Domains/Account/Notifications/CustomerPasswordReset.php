<?php

namespace App\Domains\Account\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

class CustomerPasswordReset extends Notification implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $token)
    {
        $this->onQueue('mail')->afterCommit();
    }

    public function via(User $user): array
    {
        return ['mail'];
    }

    public function shouldSend(User $user, string $channel): bool
    {
        return Password::broker('users')->tokenExists($user, $this->token);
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

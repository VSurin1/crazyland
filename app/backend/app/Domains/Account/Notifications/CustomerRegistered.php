<?php

namespace App\Domains\Account\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->onQueue('mail');
    }

    public function via(User $user): array
    {
        return ['mail'];
    }

    public function toMail(User $user): MailMessage
    {
        return (new MailMessage)
            ->from(config('mail.from.address'), 'Crazy Land')
            ->subject(__('account.registration.subject'))
            ->view([
                'html' => 'mail.account.registered',
                'text' => 'mail.account.registered-text',
            ]);
    }
}

<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PasswordResetNotification extends Notification
{
    public function __construct(
        private string $token
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $expiry = config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Password BRAVE')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun BRAVE kamu.')
            ->action('Atur Ulang Password', $url)
            ->line('Tautan ini berlaku selama ' . $expiry . ' menit.')
            ->line('Apabila kamu tidak meminta pengaturan ulang password, abaikan email ini. Password akunmu tidak akan berubah.')
            ->salutation('Salam, Tim BRAVE');
    }
}
<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Atur ulang password MT LKS')
            ->view(
                ['html' => 'mail.reset-password', 'text' => 'mail.reset-password-text'],
                [
                    'name' => $notifiable->name,
                    'url' => $this->resetUrl($notifiable),
                    'expireMinutes' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
                ],
            );
    }
}

<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends BaseVerifyEmail
{
    protected function buildMailMessage($url): MailMessage
    {
        $appName = config('app.name', 'ChakriBazar');

        return (new MailMessage)
            ->subject("Verify your {$appName} email address")
            ->greeting('Welcome to '.$appName.'!')
            ->line('Please click the button below to verify your email address. You need a verified email before you can apply for jobs or post listings.')
            ->action('Verify Email Address', $url)
            ->line('This verification link will expire in '.config('auth.verification.expire', 60).' minutes.')
            ->line('If you did not create an account, no further action is required.');
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        $name = trim(($notifiable->fname ?? '') . ' ' . ($notifiable->lname ?? ''));

        return (new MailMessage)
        ->subject('Password Reset')
            ->view('emails.reset-password', [
                'name' => $name ?: 'Customer',
                'url' => $url,
                'appName' => config('app.name', 'Lalela Survey System')
            ]);
    }
}
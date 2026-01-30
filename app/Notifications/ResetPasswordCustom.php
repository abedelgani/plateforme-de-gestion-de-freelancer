<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordCustom extends Notification
{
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

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting('Bonjour ' . $notifiable->name . ' 👋')
            ->line('Vous avez demandé à réinitialiser votre mot de passe.')
            ->line('Cliquez sur le bouton ci-dessous pour continuer :')
            ->action('Réinitialiser mon mot de passe', $url)
            ->line('Si vous n’êtes pas à l’origine de cette demande, ignorez cet email.')
            ->salutation('Cordialement, L’équipe UpKurs');
    }
}

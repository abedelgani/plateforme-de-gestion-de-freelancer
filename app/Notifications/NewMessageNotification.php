<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $message;
    protected $sender;

    public function __construct($message, $sender)
    {
        $this->message = $message;
        $this->sender = $sender;
    }

    // Canals de notification (email et base de données)
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // Email
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Nouveau message reçu')
                    ->greeting('Bonjour ' . $notifiable->nom)
                    ->line('Vous avez reçu un nouveau message de ' . $this->sender->nom . ' ' . $this->sender->prenom . '.')
                    ->line('Message : "' . $this->message->message . '"')
                    ->action('Voir le message', url(route('messages.show', $this->sender->id)))
                    ->line('Merci d’utiliser notre plateforme !');
    }

    // Stocker dans la table notifications
    public function toDatabase($notifiable)
    {
        return [
            'message_id' => $this->message->id,
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->nom . ' ' . $this->sender->prenom,
            'message' => $this->message->message,
        ];
    }
}

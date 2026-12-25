<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class DevisRefuseNotification extends Notification
{
    use Queueable;

    public $devis;

    public function __construct($devis)
    {
        $this->devis = $devis;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }



    /**
     * 🔴 Broadcast (temps réel – Echo / Pusher)
     */
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'devis_id' => $this->devis->id,
            'message'  => 'Votre devis a été refusé.',
        ]);
    }


    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Devis refusé',
            'message' => "Votre devis #{$this->devis->id} a été refusé.",
            'devis_id' => $this->devis->id,
        ];
    }
}

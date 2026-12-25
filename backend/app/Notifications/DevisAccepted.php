<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DevisAccepted extends Notification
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

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Devis accepté',
            'url' => route('devis.index'),
            'message' => 'Votre devis a été accepté ✅',
            'devis_id' => $this->devis->id,
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Votre devis a été accepté ✅',
            'devis_id' => $this->devis->id,
        ];
    }
}

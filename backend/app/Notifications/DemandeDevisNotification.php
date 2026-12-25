<?php

namespace App\Notifications;

use App\Models\Devis;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DemandeDevisNotification extends Notification
{
    use Queueable;

    public function __construct(public Devis $devis) {}

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'devis_client',
            'devis_id' => $this->devis->id,
            'reference' => $this->devis->id,
            'client' => $this->devis->client->nom,
            'url' => route('devis.index'),
            'message' => '📩 Nouvelle demande de devis',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => '📩 Nouvelle demande de devis',
            'body' => 'Client : ' . $this->devis->client->nom,
            'url' => route('devis.index'),
        ]);
    }
}

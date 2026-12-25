<?php

namespace App\Notifications;

use App\Models\Devis;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DevisCreeAdminNotification extends Notification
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
            'type' => 'devis_admin',
            'devis_id' => $this->devis->id,
            'reference' => $this->devis->id,
            'url' => route('devis.show', $this->devis->id),
            'message' => '📄 Un devis a été créé pour vous',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => '📄 Nouveau devis',
            'body' => 'Un devis est disponible',
            'url' => route('devis.show', $this->devis->id),
        ]);
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DevisAccepteNotification extends Notification
{
    use Queueable;

    public $devis;

    public function __construct($devis)
    {
        $this->devis = $devis;
    }

    /**
     * Canaux utilisés
     */
    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    /**
     * Notification stockée en DB
     */
    public function toDatabase($notifiable)
    {
        return [
            'devis_id'   => $this->devis->id,
            'url'        => route('devis.index'),
            'message'    => 'Votre devis a été accepté. Vous pouvez maintenant le convertir en contrat.',
            'montant'    => $this->devis->montant_total,
            'date_debut' => $this->devis->date_debut,
            'date_fin'   => $this->devis->date_fin,
        ];
    }

    /**
     * 🔴 Broadcast (temps réel – Echo / Pusher)
     */
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'devis_id' => $this->devis->id,
            'message'  => 'Votre devis a été accepté.',
        ]);
    }

    /**
     * (OPTIONNEL) Email
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Devis accepté')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Votre devis a été accepté.')
            ->action('Voir le devis', route('devis.index'))
            ->line('Vous pouvez maintenant le convertir en contrat.');
    }

    
}

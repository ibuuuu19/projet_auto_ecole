<?php

namespace App\Notifications;

use App\Models\Contrat;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewContratCreated extends Notification
{
    use Queueable;

    public function __construct(public Contrat $contrat)
    {}

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'id'          => $this->id,
            'type'       => 'contrat',
            'contrat_id' => $this->contrat->id,
            'reference'  => $this->contrat->reference,
            'admin'      => auth()->user()->name,
            'montant'    => $this->contrat->montant_total,
            'url'        => route('contrats.show', $this->contrat),
            'created_at' => now()->toDateTimeString(),

        ];
    }

     public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }
}

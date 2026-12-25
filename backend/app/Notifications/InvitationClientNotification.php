<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Password;


class InvitationClientNotification extends Notification
{
    use Queueable;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Canaux utilisés
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Email d'invitation
     */
    public function toMail($notifiable)
    {
        // Génère un token de reset
        $token = Password::createToken($this->user);

        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->user->email,
        ], false));

        return (new MailMessage)
            ->subject('Invitation - Créer votre compte')
            ->greeting("Bonjour " . $this->user->name . ",")
            ->line("Vous avez été ajouté comme client sur notre plateforme.")
            ->line("Cliquez sur le bouton ci-dessous pour créer votre mot de passe et accéder à votre espace.")
            ->action('Créer mon mot de passe', $url)
            ->line("Si vous n'avez pas demandé cette invitation, vous pouvez ignorer cet email.");
    }
}

<?php

namespace App\Mail;

use App\Models\Contrat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contrat;

    /**
     * Crée une nouvelle instance du Mailable.
     */
    public function __construct(Contrat $contrat)
    {
        $this->contrat = $contrat;
    }

    /**
     * Construire le message.
     */
    public function build()
    {
        $reference = $this->contrat->reference;
        $pdfPath = storage_path("app/private/pdf/contrat_{$reference}.pdf");

        $mail = $this->subject("Votre contrat {$reference} est prêt")
            ->view('emails.confirmation')
            ->with([
                'contrat' => $this->contrat,
                'client'  => $this->contrat->client,
                'voiture' => $this->contrat->voiture,
            ]);

        if (is_file($pdfPath)) {
            $mail->attach($pdfPath, [
                'as' => "Contrat-{$reference}.pdf",
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}

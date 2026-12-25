<?php

namespace App\Mail;

use App\Models\Devis;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminDevisNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $devis;

    public function __construct(Devis $devis)
    {
        $this->devis = $devis;
    }

    public function build()
{
    $mail = $this
        ->subject(__('Nouvelle demande de devis'))
        ->view('emails.admin.devis');

    if (
        $this->devis->contrat &&
        $this->devis->contrat->pdf_path &&
        file_exists(storage_path('app/public/' . $this->devis->contrat->pdf_path))
    ) {
        $mail->attach(
            storage_path('app/public/' . $this->devis->contrat->pdf_path),
            [
                'as' => 'Contrat_' . $this->devis->contrat->reference . '.pdf',
                'mime' => 'application/pdf',
            ]
        );
    }

    return $mail;
}

}

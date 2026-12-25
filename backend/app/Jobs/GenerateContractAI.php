<?php

namespace App\Jobs;

use App\Models\Contrat;
use App\Services\CohereContractService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateContractAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $contrat;

    public function __construct(Contrat $contrat)
    {
        $this->contrat = $contrat;
    }

    public function handle(CohereContractService $ai)
    {
        $data = [
            'client' => $this->contrat->client->nom,
            'piece' => $this->contrat->client->piece_identite,
            'vehicule' => $this->contrat->voiture->marque . ' ' . $this->contrat->voiture->modele,
            'immatriculation' => $this->contrat->voiture->immatriculation,
            'periode' => $this->contrat->date_debut->format('d/m/Y') . ' au ' . $this->contrat->date_fin->format('d/m/Y'),
            'jours' => $this->contrat->jours,
            'couleur' => $this->contrat->voiture->couleur,
            'carburant' => $this->contrat->voiture->carburant,
            'type_contrat' => $this->contrat->type_contrat,
            'tarif' => $this->contrat->tarif_journalier,
            'montant' => $this->contrat->montant_total,
        ];

        // Générer le texte
        $texte = $ai->generate($data);

        // 1) Mettre à jour le contenu IA
        $this->contrat->update([
            'contenu_ia' => $texte
        ]);

        // 2) Générer le PDF (vue blade à créer)
        $pdf = Pdf::loadView('contrats.pdf', [
            'contrat' => $this->contrat
        ]);

        // 3) Nom du fichier
        $filename = 'contrat-'.$this->contrat->reference.'.pdf';

        // 4) Enregistrer le PDF
        Storage::put('public/contrats/'.$filename, $pdf->output());

        // 5) Enregistrer le chemin du PDF dans la DB
        $this->contrat->update([
            'pdf_path' => 'contrats/'.$filename
        ]);
    }
}

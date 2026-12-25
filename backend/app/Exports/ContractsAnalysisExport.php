<?php

namespace App\Exports;

use App\Models\Contrat;

class ContractsAnalysisExport
{
    public function __construct(
        private readonly string $title = 'Contrats'
    ) {}

    public function rows(): array
    {
        return Contrat::query()
            ->with(['client', 'voiture', 'creator'])
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->get()
            ->map(function (Contrat $contrat): array {
                $client = $contrat->client;
                $voiture = $contrat->voiture;
                $creator = $contrat->creator;

                $dateDebut = $contrat->date_debut?->copy()->startOfDay();
                $dateFin = $contrat->date_fin?->copy()->startOfDay();
                $jours = (int) ($contrat->jours
                    ?? (($dateDebut && $dateFin) ? $dateDebut->diffInDays($dateFin) + 1 : 0));

                $montantTotal = round((float) ($contrat->montant_total ?? 0), 2);
                $montantEncaisse = $contrat->montant_encaisse !== null
                    ? round((float) $contrat->montant_encaisse, 2)
                    : null;
                $montantRestant = $montantEncaisse !== null
                    ? round($montantTotal - $montantEncaisse, 2)
                    : $montantTotal;
                $tauxEncaissement = ($montantEncaisse !== null && $montantTotal > 0)
                    ? round(($montantEncaisse / $montantTotal) * 100, 2)
                    : null;

                return array_values([
                    'id' => $contrat->id,
                    'reference' => $contrat->reference,
                    'data_source' => $contrat->is_historique ? 'historique' : 'application',
                    'is_historique' => $contrat->is_historique ? 1 : 0,
                    'devis_id' => $contrat->devis_id,
                    'user_id' => $contrat->user_id,
                    'created_by' => $contrat->created_by,
                    'admin_name' => $creator?->name,
                    'admin_email' => $creator?->email,
                    'client_id' => $contrat->client_id,
                    'client_name' => $client?->nom,
                    'client_email' => $client?->email,
                    'client_phone' => $client?->telephone,
                    'client_identity_doc' => $client?->piece_identite,
                    'vehicle_id' => $contrat->voiture_id,
                    'vehicle_brand' => $voiture?->marque,
                    'vehicle_model' => $voiture?->modele,
                    'vehicle_plate' => $voiture?->immatriculation,
                    'vehicle_year' => $voiture?->annee,
                    'vehicle_status' => $voiture?->statut,
                    'vehicle_is_historique' => $voiture?->is_historique ? 1 : 0,
                    'date_debut' => $dateDebut?->format('Y-m-d'),
                    'date_fin' => $dateFin?->format('Y-m-d'),
                    'jours' => $jours,
                    'start_month' => $dateDebut?->month,
                    'start_year' => $dateDebut?->year,
                    'start_quarter' => $dateDebut?->quarter,
                    'start_week_of_year' => $dateDebut?->weekOfYear,
                    'start_day_of_week' => $dateDebut?->dayOfWeekIso,
                    'tarif_journalier' => round((float) ($contrat->tarif_journalier ?? 0), 2),
                    'montant_total' => $montantTotal,
                    'montant_encaisse' => $montantEncaisse,
                    'montant_restant' => $montantRestant,
                    'taux_encaissement_pct' => $tauxEncaissement,
                    'type_contrat' => $contrat->type_contrat,
                    'statut' => $contrat->statut,
                    'created_at' => $contrat->created_at?->format('Y-m-d H:i:s'),
                    'updated_at' => $contrat->updated_at?->format('Y-m-d H:i:s'),
                ]);
            })
            ->values()
            ->all();
    }

    public function headings(): array
    {
        return [
            'id',
            'reference',
            'data_source',
            'is_historique',
            'devis_id',
            'user_id',
            'created_by',
            'admin_name',
            'admin_email',
            'client_id',
            'client_name',
            'client_email',
            'client_phone',
            'client_identity_doc',
            'vehicle_id',
            'vehicle_brand',
            'vehicle_model',
            'vehicle_plate',
            'vehicle_year',
            'vehicle_status',
            'vehicle_is_historique',
            'date_debut',
            'date_fin',
            'jours',
            'start_month',
            'start_year',
            'start_quarter',
            'start_week_of_year',
            'start_day_of_week',
            'tarif_journalier',
            'montant_total',
            'montant_encaisse',
            'montant_restant',
            'taux_encaissement_pct',
            'type_contrat',
            'statut',
            'created_at',
            'updated_at',
        ];
    }

    public function title(): string
    {
        return $this->title;
    }

    public function toArray(): array
    {
        return array_merge([$this->headings()], $this->rows());
    }
}

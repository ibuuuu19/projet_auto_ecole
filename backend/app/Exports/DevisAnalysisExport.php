<?php

namespace App\Exports;

use App\Models\Devis;
use Carbon\Carbon;

class DevisAnalysisExport
{
    public function __construct(
        private readonly string $title = 'Devis'
    ) {}

    public function rows(): array
    {
        return Devis::query()
            ->with(['client', 'voiture', 'creator', 'contrat'])
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->get()
            ->map(function (Devis $devis): array {
                $client = $devis->client;
                $voiture = $devis->voiture;
                $creator = $devis->creator;
                $contrat = $devis->contrat;

                $dateDebut = $devis->date_debut ? Carbon::parse($devis->date_debut)->startOfDay() : null;
                $dateFin = $devis->date_fin ? Carbon::parse($devis->date_fin)->startOfDay() : null;
                $jours = (int) ($devis->jours
                    ?? (($dateDebut && $dateFin) ? $dateDebut->diffInDays($dateFin) + 1 : 0));

                return array_values([
                    'id' => $devis->id,
                    'reference' => $devis->reference,
                    'user_id' => $devis->user_id,
                    'created_by' => $devis->created_by,
                    'admin_name' => $creator?->name,
                    'admin_email' => $creator?->email,
                    'client_id' => $devis->client_id,
                    'client_name' => $client?->nom,
                    'client_email' => $client?->email,
                    'client_phone' => $client?->telephone,
                    'client_identity_doc' => $client?->piece_identite,
                    'vehicle_id' => $devis->voiture_id,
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
                    'tarif_journalier' => round((float) ($devis->tarif_journalier ?? 0), 2),
                    'montant_total' => round((float) ($devis->montant_total ?? 0), 2),
                    'type_devis' => $devis->type_devis,
                    'methode_paiement' => $devis->methode_paiement,
                    'statut' => $devis->statut,
                    'contrat_genere_id' => $contrat?->id,
                    'contrat_genere_reference' => $contrat?->reference,
                    'converted_to_contract' => ($devis->statut === 'converti' || $contrat) ? 1 : 0,
                    'created_at' => $devis->created_at?->format('Y-m-d H:i:s'),
                    'updated_at' => $devis->updated_at?->format('Y-m-d H:i:s'),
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
            'type_devis',
            'methode_paiement',
            'statut',
            'contrat_genere_id',
            'contrat_genere_reference',
            'converted_to_contract',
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

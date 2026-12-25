<?php

namespace App\Jobs;

use App\Models\Contrat;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/**
 * Exporte TOUS les contrats (historiques + contrats normaux créés dans l'app)
 * vers un CSV enrichi pour l'entraînement du modèle ML Python.
 *
 * Ce job est déclenché :
 *  - Automatiquement après un import Excel (ContratsHistoriqueImport)
 *  - Manuellement depuis la page contrats/index via le bouton "Exporter pour ML"
 *  - Manuellement depuis la page import/historique via le bouton "Entraîner le modèle ML"
 *
 * Features exportées (17 colonnes) :
 *  Temporelles : mois, jour_semaine, trimestre, saison, est_weekend, est_fin_mois
 *  Durée       : nb_jours, type_contrat_enc
 *  Client hist.: client_nb_contrats_avant, client_montant_moyen_avant,
 *                client_duree_moyenne_avant, client_jours_depuis_dernier
 *  Véhicule    : voiture_age, voiture_tarif_journalier, voiture_km,
 *                voiture_carburant_enc, voiture_transmission_enc
 *  Cible       : montant_total
 */
class ExportForMLJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int    $adminId;
    private bool   $forceFull; // true = tous les contrats, false = depuis la date de coupure

    public function __construct(int $adminId, bool $forceFull = true)
    {
        $this->adminId   = $adminId;
        $this->forceFull = $forceFull;
    }

    public function handle(): void
    {
        // ── Récupère TOUS les contrats valides ──────────────────────────────
        // Plus de filtre is_historique — on inclut les contrats créés normalement
        // dans l'app ET ceux importés depuis Excel.
        $contrats = Contrat::with(['client', 'voiture'])
            ->whereNotNull('date_debut')
            ->whereNotNull('date_fin')
            ->where('montant_total', '>', 0)
            ->orderBy('date_debut')
            ->get();

        if ($contrats->isEmpty()) {
            \Log::info('ExportForML : aucun contrat à exporter.');
            return;
        }

        // ── Calcule les stats par client ────────────────────────────────────
        // Pour chaque client, on agrège l'historique AVANT chaque contrat.
        // Tri chronologique déjà assuré par orderBy('date_debut').
        $clientStats = [];
        foreach ($contrats->groupBy('client_id') as $clientId => $clientContrats) {
            $sorted = $clientContrats->sortByDesc('date_fin');
            $clientStats[$clientId] = [
                'nb_contrats'          => $clientContrats->count(),
                'montant_total_cumul'  => $clientContrats->sum('montant_total'),
                'montant_moyen'        => $clientContrats->avg('montant_total'),
                'duree_moyenne'        => $clientContrats->avg('jours'),
                'dernier_contrat_date' => $sorted->first()?->date_fin,
            ];
        }

        // ── Encodages catégoriels ───────────────────────────────────────────
        $typeMap         = ['location_jour' => 0, 'location_mois' => 1, 'location_long_terme' => 2];
        $carburantMap    = ['essence' => 0, 'diesel' => 1, 'hybride' => 2, 'electrique' => 3];
        $transmissionMap = ['manuelle' => 0, 'automatique' => 1];

        // ── Header CSV ──────────────────────────────────────────────────────
        $rows = [];
        $rows[] = [
            // Identifiants (non-features, gardés pour traçabilité et débogage)
            'contrat_id', 'client_id', 'voiture_id', 'is_historique',
            // Features temporelles
            'annee', 'mois', 'jour_semaine', 'trimestre', 'saison', 'est_weekend', 'est_fin_mois',
            // Features durée
            'nb_jours', 'type_contrat_enc',
            // Features client (historique croisé)
            'client_nb_contrats_avant', 'client_montant_moyen_avant',
            'client_duree_moyenne_avant', 'client_jours_depuis_dernier',
            // Features véhicule
            'voiture_age', 'voiture_tarif_journalier', 'voiture_km',
            'voiture_carburant_enc', 'voiture_transmission_enc',
            // Variable cible
            'montant_total',
        ];

        // ── Compteur de contrats par client (pour calcul "avant") ───────────
        // On va recalculer ligne à ligne pour avoir le vrai "nb avant ce contrat"
        $clientContratCount   = [];
        $clientMontantCumul   = [];
        $clientDureeCumul     = [];
        $clientDernierContrat = [];

        foreach ($contrats as $c) {
            $debut = $c->date_debut instanceof Carbon
                ? $c->date_debut
                : Carbon::parse($c->date_debut);

            $mois   = (int) $debut->format('n');
            $saison = match(true) {
                in_array($mois, [12, 1, 2]) => 0,
                in_array($mois, [3, 4, 5])  => 1,
                in_array($mois, [6, 7, 8])  => 2,
                default                      => 3,
            };

            $cid = $c->client_id;

            // Stats avant CE contrat (pas celui-ci inclus)
            $nbAvant        = $clientContratCount[$cid]  ?? 0;
            $montantMoyAvant = $nbAvant > 0
                ? round(($clientMontantCumul[$cid] ?? 0) / $nbAvant, 2)
                : 0.0;
            $dureeMoyAvant  = $nbAvant > 0
                ? round(($clientDureeCumul[$cid] ?? 0) / $nbAvant, 2)
                : 0.0;

            // Jours depuis dernier contrat (999 si premier)
            $joursDernier = 999;
            if (isset($clientDernierContrat[$cid])) {
                $joursDernier = $clientDernierContrat[$cid]->diffInDays($debut);
            }

            // Véhicule
            $voiture    = $c->voiture;
            $voitureAge = $voiture
                ? max(0, now()->year - (int) ($voiture->annee ?? now()->year))
                : 0;

            $rows[] = [
                $c->id,
                $cid,
                $c->voiture_id,
                (int) ($c->is_historique ?? 0), // 0 = contrat normal, 1 = importé Excel

                (int) $debut->format('Y'),
                $mois,
                (int) $debut->format('N'),      // 1=lundi … 7=dimanche
                (int) ceil($mois / 3),
                $saison,
                (int) $debut->isWeekend(),
                (int) ($debut->day >= 25),

                (int) ($c->jours ?? max(1, $debut->diffInDays(
                    $c->date_fin instanceof Carbon ? $c->date_fin : Carbon::parse($c->date_fin)
                ) + 1)),
                $typeMap[$c->type_contrat] ?? 0,

                $nbAvant,
                $montantMoyAvant,
                $dureeMoyAvant,
                $joursDernier,

                $voitureAge,
                (float) ($voiture?->tarif_journalier ?? $c->tarif_journalier ?? 0),
                (int)   ($voiture?->kilometrage      ?? 0),
                $carburantMap[$voiture?->carburant    ?? ''] ?? 0,
                $transmissionMap[$voiture?->transmission ?? ''] ?? 0,

                round((float) $c->montant_total, 2),
            ];

            // Met à jour les compteurs APRÈS (pour le prochain contrat de ce client)
            $jours = (int) ($c->jours ?? 1);
            $clientContratCount[$cid]   = ($clientContratCount[$cid]  ?? 0) + 1;
            $clientMontantCumul[$cid]   = ($clientMontantCumul[$cid]  ?? 0.0) + (float) $c->montant_total;
            $clientDureeCumul[$cid]     = ($clientDureeCumul[$cid]    ?? 0) + $jours;
            $clientDernierContrat[$cid] = $c->date_fin instanceof Carbon
                ? $c->date_fin
                : Carbon::parse($c->date_fin);
        }

        // ── Écriture CSV propre via fputcsv ─────────────────────────────────
        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        $nbLignes = count($rows) - 1; // -1 pour le header

        Storage::disk('local')->put('ml/contrats_features.csv', $csvContent);
        Storage::disk('local')->put('ml/export_meta.json', json_encode([
            'exported_at'    => now()->toISOString(),
            'nb_lignes'      => $nbLignes,
            'nb_clients'     => count($clientContratCount),
            'nb_historiques' => $contrats->where('is_historique', true)->count(),
            'nb_normaux'     => $contrats->where('is_historique', false)->count(),
            'montant_min'    => $contrats->min('montant_total'),
            'montant_max'    => $contrats->max('montant_total'),
            'montant_moyen'  => round($contrats->avg('montant_total'), 2),
            'periode_debut'  => $contrats->min('date_debut'),
            'periode_fin'    => $contrats->max('date_fin'),
            'admin_id'       => $this->adminId,
        ]));

        \Log::info("ExportForML — {$nbLignes} contrats exportés ({$contrats->where('is_historique',false)->count()} normaux + {$contrats->where('is_historique',true)->count()} historiques).");
    }
}
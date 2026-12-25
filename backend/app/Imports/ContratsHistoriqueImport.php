<?php

namespace App\Imports;

use App\Models\Contrat;
use App\Models\Client;
use App\Models\Voiture;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Import Excel multi-feuilles pour l'historique AE-Fagaru.
 *
 * Structure attendue du fichier Excel :
 *
 * Feuille 1 — "contrats"
 * ┌──────────────────┬──────────────────────────────────────────────────────────────────────────┐
 * │ Colonne          │ Description                                                              │
 * ├──────────────────┼──────────────────────────────────────────────────────────────────────────┤
 * │ client_nom       │ Nom du client (requis)                                                   │
 * │ client_email     │ Email du client (requis, unique)                                         │
 * │ client_telephone │ Téléphone                                                                │
 * │ client_piece_id  │ Pièce d'identité                                                        │
 * │ voiture_marque   │ Marque du véhicule (requis)                                              │
 * │ voiture_modele   │ Modèle                                                                   │
 * │ voiture_immat    │ Immatriculation (unique)                                                 │
 * │ date_debut       │ Date début (dd/mm/yyyy ou yyyy-mm-dd)                                   │
 * │ date_fin         │ Date fin                                                                 │
 * │ tarif_journalier │ Tarif en FCFA                                                            │
 * │ montant_total    │ Montant total FCFA (calculé si absent)                                   │
 * │ type_contrat     │ location_jour / location_mois / location_long_terme                      │
 * │ statut           │ actif / terminé / inactif                                                │
 * │ reference        │ Référence unique du contrat (auto-générée si absente)                    │
 * └──────────────────┴──────────────────────────────────────────────────────────────────────────┘
 *
 * Usage :
 *   Excel::import(new ContratsHistoriqueImport($adminId), $file);
 */
class ContratsHistoriqueImport implements
    ToCollection,
    WithHeadingRow,
    WithBatchInserts,
    WithChunkReading,
    SkipsOnError
{
    use SkipsErrors;

    private int   $adminId;
    private array $stats    = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
    private array $clientCache  = [];
    private array $voitureCache = [];

    public function __construct(int $adminId)
    {
        $this->adminId = $adminId;
    }

    /**
     * Traitement principal de la collection de lignes.
     */
    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $index => $row) {
                try {
                    $this->processRow($row->toArray(), $index + 2); // +2 car ligne 1 = header
                } catch (\Throwable $e) {
                    $this->stats['errors'][] = [
                        'line'    => $index + 2,
                        'message' => $e->getMessage(),
                        'data'    => $row->toArray(),
                    ];
                    $this->stats['skipped']++;
                    Log::warning("Import contrat ligne " . ($index + 2) . " : " . $e->getMessage());
                }
            }
        });
    }

    /**
     * Traite une ligne individuelle.
     */
    private function processRow(array $row, int $lineNumber): void
    {
        // Nettoyage des clés (gère espaces, accents, majuscules)
        $row = $this->normalizeKeys($row);

        // Validation minimale
        if (empty($row['client_nom']) || empty($row['client_email'])) {
            $this->stats['skipped']++;
            return;
        }

        // ── 1. Client — upsert par email ──
        $client = $this->upsertClient($row);

        // ── 2. Voiture — upsert par immatriculation ──
        $voiture = $this->upsertVoiture($row);

        if (!$voiture) {
            $this->stats['errors'][] = ['line' => $lineNumber, 'message' => 'Véhicule non identifiable'];
            $this->stats['skipped']++;
            return;
        }

        // ── 3. Dates ──
        $dateDebut = $this->parseDate($row['date_debut'] ?? null);
        $dateFin   = $this->parseDate($row['date_fin']   ?? null);

        if (!$dateDebut || !$dateFin) {
            $this->stats['errors'][] = ['line' => $lineNumber, 'message' => 'Dates invalides ou manquantes'];
            $this->stats['skipped']++;
            return;
        }

        // ── 4. Calculs ──
        $jours          = $dateDebut->diffInDays($dateFin) + 1;
        $tarifJournalier = (float) ($row['tarif_journalier'] ?? $voiture->tarif_journalier ?? 0);
        $montantTotal    = (float) ($row['montant_total'] ?? ($tarifJournalier * $jours));

        // ── 5. Référence unique ──
        $reference = $row['reference'] ?? null;
        if (empty($reference)) {
            $reference = 'HIST-' . strtoupper(substr($client->nom, 0, 3))
                . '-' . $dateDebut->format('Ymd')
                . '-' . random_int(1000, 9999);
        }

        // ── 6. Contrat — upsert par référence ──
        $contrat = Contrat::updateOrCreate(
            ['reference' => $reference],
            [
                'client_id'        => $client->id,
                'voiture_id'       => $voiture->id,
                'created_by'       => $this->adminId,
                'date_debut'       => $dateDebut,
                'date_fin'         => $dateFin,
                'jours'            => $jours,
                'tarif_journalier' => $tarifJournalier,
                'montant_total'    => $montantTotal,
                'type_contrat'     => $this->normalizeTypeContrat($row['type_contrat'] ?? 'location_jour'),
                'statut'           => $this->normalizeStatut($row['statut'] ?? 'terminé'),
                'nom'              => $client->nom,
                'email'            => $client->email,
                'telephone'        => $client->telephone,
                'date_naissance'   => $client->date_naissance,
                'lieu_naissance'   => $client->lieu_naissance,
                'piece_identite'   => $client->piece_identite,
                'is_historique'    => true, // champ flag pour distinguer les imports
            ]
        );

        $contrat->wasRecentlyCreated
            ? $this->stats['created']++
            : $this->stats['updated']++;
    }

    // ─────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────

    private function upsertClient(array $row): Client
    {
        $email = strtolower(trim($row['client_email']));

        if (isset($this->clientCache[$email])) {
            return $this->clientCache[$email];
        }

        $client = Client::updateOrCreate(
            ['email' => $email],
            [
                'nom'            => trim($row['client_nom']),
                'telephone'      => $row['client_telephone']  ?? null,
                'piece_identite' => $row['client_piece_id']   ?? null,
                'date_naissance' => $this->parseDate($row['client_naissance'] ?? null),
                'lieu_naissance' => $row['client_lieu_naissance'] ?? null,
                'created_by'     => $this->adminId,
            ]
        );

        $this->clientCache[$email] = $client;
        return $client;
    }

    private function upsertVoiture(array $row): ?Voiture
    {
        $immat = strtoupper(trim($row['voiture_immat'] ?? ''));
        $marque = trim($row['voiture_marque'] ?? '');

        if (empty($immat) && empty($marque)) {
            return null;
        }

        $cacheKey = $immat ?: $marque . ($row['voiture_modele'] ?? '');

        if (isset($this->voitureCache[$cacheKey])) {
            return $this->voitureCache[$cacheKey];
        }

        $query = Voiture::query();
        if ($immat) {
            $voiture = $query->where('immatriculation', $immat)->first();
        } else {
            $voiture = $query->where('marque', $marque)
                             ->where('modele', $row['voiture_modele'] ?? '')
                             ->first();
        }

        if (!$voiture && $marque) {
            $voiture = Voiture::create([
                'marque'           => $marque,
                'modele'           => $row['voiture_modele'] ?? 'Inconnu',
                'immatriculation'  => $immat ?: 'IMPORT-' . random_int(10000, 99999),
                'annee'            => (int) ($row['voiture_annee'] ?? now()->year),
                'carburant'        => $row['voiture_carburant'] ?? 'essence',
                'transmission'     => $row['voiture_transmission'] ?? 'manuelle',
                'kilometrage'      => (int) ($row['voiture_km'] ?? 0),
                'tarif_journalier' => (float) ($row['tarif_journalier'] ?? 0),
                'couleur'          => $row['voiture_couleur'] ?? null,
                'statut'           => 'disponible',
                'created_by'       => $this->adminId,
                'is_historique'    => true,
            ]);
        }

        if ($voiture) {
            $this->voitureCache[$cacheKey] = $voiture;
        }

        return $voiture;
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (empty($value)) return null;

        // Gère les timestamps Excel (nombre de jours depuis 1900)
        if (is_numeric($value)) {
            try {
                return Carbon::createFromTimestamp(
                    ($value - 25569) * 86400
                );
            } catch (\Exception $e) {}
        }

        $formats = ['d/m/Y', 'Y-m-d', 'd-m-Y', 'd.m.Y', 'Y/m/d'];
        foreach ($formats as $fmt) {
            try {
                return Carbon::createFromFormat($fmt, trim($value));
            } catch (\Exception $e) {}
        }

        return null;
    }

    private function normalizeTypeContrat(string $value): string
    {
        $map = [
            'jour'       => 'location_jour',
            'journée'    => 'location_jour',
            'journalier' => 'location_jour',
            'mois'       => 'location_mois',
            'mensuel'    => 'location_mois',
            'long'       => 'location_long_terme',
            'long terme' => 'location_long_terme',
            'longue'     => 'location_long_terme',
        ];

        $v = strtolower(trim($value));
        foreach ($map as $key => $normalized) {
            if (str_contains($v, $key)) return $normalized;
        }

        return in_array($v, ['location_jour', 'location_mois', 'location_long_terme'])
            ? $v
            : 'location_jour';
    }

    private function normalizeStatut(string $value): string
    {
        $v = strtolower(trim($value));
        $map = ['actif' => 'actif', 'actif' => 'actif', 'terminé' => 'terminé', 'termine' => 'terminé', 'inactif' => 'inactif'];
        return $map[$v] ?? 'terminé';
    }

    /**
     * Normalise les clés de ligne (gère majuscules, espaces, tirets).
     */
    private function normalizeKeys(array $row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $k = strtolower(trim((string) $key));
            $k = str_replace([' ', '-', "'", 'é', 'è', 'ê', 'à', 'â'], ['_', '_', '', 'e', 'e', 'e', 'a', 'a'], $k);
            $normalized[$k] = $value;
        }
        return $normalized;
    }

    public function batchSize(): int  { return 100; }
    public function chunkSize(): int  { return 200; }

    public function getStats(): array { return $this->stats; }
}
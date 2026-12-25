<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contrat;

class SyncContratsStatus extends Command
{
    protected $signature = 'contrats:sync-status';
    protected $description = 'Synchronise automatiquement les statuts des contrats et locations selon les dates';

    public function handle()
    {
        $now = now();

        $updatedTermines = 0;
        $updatedActifs = 0;

        // --- Contrats terminés ---
        Contrat::with('location')
            ->where('date_fin', '<', $now)
            ->chunkById(100, function ($contrats) use (&$updatedTermines) {

                foreach ($contrats as $contrat) {

                    $wasUpdated = false;

                    if ($contrat->statut !== 'terminé') {
                        $contrat->statut = 'terminé';

                        // ⚡ Fixer le montant encaissé une seule fois
                        if (is_null($contrat->montant_encaisse)) {
                            $contrat->montant_encaisse = $contrat->montant_total;
                        }

                        $updatedTermines++;
                        $wasUpdated = true;
                    }

                    if ($contrat->location && $contrat->location->etat !== 'terminée') {
                        $contrat->location->etat = 'terminée';
                        $contrat->location->save();
                    }

                    if ($wasUpdated) {
                        $contrat->save();
                    }
                }
            });

        // --- Contrats actifs ---
        Contrat::with('location')
            ->whereDate('date_debut', '<=', $now)
            ->whereDate('date_fin', '>=', $now)
            ->where('statut', '!=', 'terminé')
            ->chunkById(100, function ($contrats) use (&$updatedActifs) {

                foreach ($contrats as $contrat) {

                    $wasUpdated = false;

                    if ($contrat->statut !== 'actif') {
                        $contrat->statut = 'actif';
                        $updatedActifs++;
                        $wasUpdated = true;
                    }

                    if ($contrat->location && $contrat->location->etat !== 'en_cours') {
                        $contrat->location->etat = 'en_cours';
                        $contrat->location->save();
                    }

                    if ($wasUpdated) {
                        $contrat->save();
                    }
                }
            });

        $this->info("✅ Synchronisation terminée !");
        $this->info("➡️ Contrats passés en 'terminé' : $updatedTermines");
        $this->info("➡️ Contrats passés en 'actif' : $updatedActifs");

        return Command::SUCCESS;
    }
}

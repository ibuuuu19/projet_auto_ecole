<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contrat;
use Illuminate\Support\Facades\DB;

class FixMontantEncaisse extends Command
{
    // La commande à taper dans le terminal
    protected $signature = 'contrats:fix-encaisse';
    
    // Description affichée dans `php artisan list`
    protected $description = 'Fixe le montant_encaisse pour tous les contrats terminés non encore mis à jour';

    public function handle()
    {
        // On met à jour tous les contrats terminés avec montant_encaisse null
        $count = Contrat::where('statut', 'terminé')
            ->whereNull('montant_encaisse')
            ->update(['montant_encaisse' => DB::raw('montant_total')]);

        // Affichage clair dans le terminal
        if ($count > 0) {
            $this->info("✅ Montant encaissé fixé pour $count contrats terminés !");
        } else {
            $this->info("ℹ️ Aucun contrat à corriger. Tout est déjà à jour !");
        }
    }
}

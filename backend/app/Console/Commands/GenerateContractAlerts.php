<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contrat;
use App\Models\AlerteContrat;
use Carbon\Carbon;

class GenerateContractAlerts extends Command
{
    protected $signature = 'alerts:contracts';
    protected $description = 'Génère les alertes pour les contrats arrivant à expiration';

    public function handle()
    {
        $today = Carbon::today();
        $alertDays = [30, 7, 1];

        foreach ($alertDays as $days) {
            $targetDate = $today->copy()->addDays($days);

            $contrats = Contrat::whereDate('date_fin', $targetDate)->get();

            foreach ($contrats as $contrat) {
                AlerteContrat::firstOrCreate([
                    'contrat_id' => $contrat->id,
                    'date_alerte' => $targetDate,
                ]);
            }
        }

        $this->info('Alertes contrats générées avec succès.');
        return Command::SUCCESS;
    }
}


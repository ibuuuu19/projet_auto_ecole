<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use App\Models\Contrat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Location;
use Illuminate\Support\Collection;


class PrevisionVoitureController extends Controller
{
    /**
     * Voitures actuellement disponibles
     */
     public function voituresDisponibles()
    {
        $voitures = Voiture::all()->filter(
            fn ($v) => $v->statutReel() === 'disponible'
        );

        return view('previsions.disponibles', compact('voitures'));
    }

    /**
     * Prévision des voitures qui terminent une location
     */
    public function prevision(Request $request)
{

    $today = now()->startOfDay();
    // Horizon sécurisé (1 à 365 jours)
    $horizon = max(1, min(365, (int) $request->input('horizon', 10)));

    $debut = now()->startOfDay();
    $fin   = now()->addDays($horizon)->endOfDay();

    /*
    |--------------------------------------------------------------------------
    | LOCATIONS RÉELLES (SOURCE DE VÉRITÉ)
    |--------------------------------------------------------------------------
    */
    $locations = Location::with(['contrat.client', 'voiture'])
        ->whereIn('etat', ['en_cours', 'planifiée'])
        ->whereDate('date_debut', '<=', $today)
        ->whereDate('date_fin', '>=', $today)
        ->get();


    $graph = collect();

    for ($i = 0; $i <= $horizon; $i++) {
        $day = now()->addDays($i)->startOfDay();

        $encaissé = $locations->filter(function ($loc) use ($day) {
            return $loc->etat === 'terminée'
                && $loc->date_fin->isSameDay($day);
        })->sum(fn ($loc) => $loc->contrat?->montant_total ?? 0);

        $previsionnel = $locations->filter(function ($loc) use ($day) {
            return in_array($loc->etat, ['en_cours', 'planifiée'])
                && $loc->date_fin->isSameDay($day);
        })->sum(fn ($loc) => $loc->contrat?->montant_total ?? 0);

        $graph->push([
            'date'         => $day->format('d/m'),
            'encaissé'     => $encaissé,
            'previsionnel' => $previsionnel,
        ]);
    }
    

    /*
    |--------------------------------------------------------------------------
    | CONTRATS (via les locations)
    |--------------------------------------------------------------------------
    */
    $contrats = $locations
        ->pluck('contrat')
        ->filter()
        ->unique('id')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | VOITURES CONCERNÉES
    |--------------------------------------------------------------------------
    */
    $voitures = $locations
        ->pluck('voiture')
        ->filter()
        ->unique('id')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | REVENU PRÉVISIONNEL RÉEL
    |--------------------------------------------------------------------------
    */
    $revenuEncaisse = $locations
    ->where('etat', 'terminée')
    ->sum(fn ($l) => $l->contrat?->montant_total ?? 0);

    $revenuPrevisionnel = $locations
        ->whereIn('etat', ['en_cours', 'planifiée'])
        ->sum(fn ($l) => $l->contrat?->montant_total ?? 0);



    return view('previsions.prevision', compact(
        'voitures',
        'contrats',
        'locations',
        'horizon',
        'graph',
        'revenuEncaisse',
        'revenuPrevisionnel'
    ));
}




    /**
     * Toutes les voitures
     */
    public function index()
    {
        $voitures = Voiture::all();
        return view('previsions.index', compact('voitures'));
    }

    /**
     * Détails d'une voiture
     */
    public function show($id)
    {
        $voiture = Voiture::findOrFail($id);
        return view('previsions.show', compact('voiture'));
    }
}

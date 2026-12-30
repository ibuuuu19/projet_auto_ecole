<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Voiture;
use App\Models\User;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:access-admin-area');
    }

    public function dashboard()
    {
        $now     = now();
        $adminId = Auth::id();

        /* ═══════════════════════════════════════
           KPI CONTRATS
        ═══════════════════════════════════════ */

        $contratsActifs = Contrat::where('created_by', $adminId)
            ->actifs()
            ->count();

        $contratsTermines = Contrat::where('created_by', $adminId)
            ->termines()
            ->count();

        $contratsTotaux = Contrat::where('created_by', $adminId)->count();

        /* ═══════════════════════════════════════
           KPI FLOTTE
        ═══════════════════════════════════════ */

        $totalVoitures = Voiture::whereHas('locations', function ($q) use ($adminId) {
            $q->whereHas('contrat', fn ($q2) => $q2->where('created_by', $adminId));
        })->count();

        /* ═══════════════════════════════════════
           KPI UTILISATEURS
        ═══════════════════════════════════════ */

        $totalUsers = User::count();

        /* ═══════════════════════════════════════
           KPI REVENUS
        ═══════════════════════════════════════ */

        $revenuEncaisse = (float) (Contrat::where('created_by', $adminId)
            ->termines()
            ->select(DB::raw("SUM(COALESCE(montant_encaisse, montant_total)) as total"))
            ->value('total') ?? 0);

        $revenuPrevisionnel = (float) Contrat::where('created_by', $adminId)
            ->actifs()
            ->sum('montant_total');

        $revenuTotal = $revenuEncaisse + $revenuPrevisionnel;

        /* ═══════════════════════════════════════
           STATUT VOITURES
        ═══════════════════════════════════════ */

        $voitureStatut = [
            'disponible'   => 0,
            'louée'        => 0,
            'maintenance'  => 0,
            'indisponible' => 0,
        ];

        $voitures = Voiture::whereHas('locations', function ($q) use ($adminId) {
            $q->whereHas('contrat', fn ($q2) => $q2->where('created_by', $adminId));
        })->with('locations')->get();

        foreach ($voitures as $voiture) {
            $statut = $voiture->statutReel();
            $voitureStatut[$statut] = ($voitureStatut[$statut] ?? 0) + 1;
        }

        /* ═══════════════════════════════════════
           GRAPHIQUE — 12 mois glissants
        ═══════════════════════════════════════ */

        $startDate = now()->subMonths(6)->startOfMonth();
        $endDate   = now()->addMonths(5)->endOfMonth();

        // Labels mois Y-m pour la logique + labels affichables
        $mois       = [];
        $labelsMois = [];
        $moisFr     = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];

        for ($i = -6; $i <= 5; $i++) {
            $d            = now()->addMonths($i);
            $mois[]       = $d->format('Y-m');
            $labelsMois[] = $moisFr[$d->month - 1] . ' ' . $d->format('y');
        }

        $driver      = DB::getDriverName();
        $sqlFormatFin = match ($driver) {
            'sqlite' => "strftime('%Y-%m', date_fin)",
            'pgsql'  => "TO_CHAR(date_fin, 'YYYY-MM')",
            default  => "DATE_FORMAT(date_fin, '%Y-%m')",
        };

        // Encaissé groupé par mois de fin
        $revenuEncaisseParMois = Contrat::where('created_by', $adminId)
            ->termines()
            ->whereBetween('date_fin', [$startDate, $endDate])
            ->select(
                DB::raw("$sqlFormatFin as mois"),
                DB::raw("SUM(COALESCE(montant_encaisse, montant_total)) as total")
            )
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        // Prévisionnel par mois (chevauchement)
        $revenuPrevisionnelParMois = [];
        foreach ($mois as $m) {
            $monthStart = Carbon::createFromFormat('Y-m', $m)->startOfMonth();
            $monthEnd   = Carbon::createFromFormat('Y-m', $m)->endOfMonth();

            $revenuPrevisionnelParMois[$m] = (float) Contrat::where('created_by', $adminId)
                ->actifs()
                ->where('date_debut', '<=', $monthEnd)
                ->where('date_fin', '>=', $monthStart)
                ->sum('montant_total');
        }

        // Séries indexées (sans accent pour la vue)
        $serieEncaisse     = [];
        $seriePrevisionnel = [];

        foreach ($mois as $m) {
            $serieEncaisse[]     = (float) ($revenuEncaisseParMois[$m] ?? 0);
            $seriePrevisionnel[] = (float) ($revenuPrevisionnelParMois[$m] ?? 0);
        }

        /* ═══════════════════════════════════════
           CONTRATS RÉCENTS
        ═══════════════════════════════════════ */

        $contratsRecents = Contrat::where('created_by', $adminId)
            ->with('voiture')
            ->latest()
            ->take(10)
            ->get();

        /* ═══════════════════════════════════════
           LOCATIONS PAR MARQUE (pour side panel)
        ═══════════════════════════════════════ */

        $locationsParMarque = Location::whereHas('contrat', fn ($q) => $q->where('created_by', $adminId))
            ->whereIn('etat', ['en_cours', 'terminée'])
            ->with('voiture')
            ->get()
            ->filter(fn ($loc) => $loc->voiture)
            ->groupBy(fn ($loc) => $loc->voiture->marque)
            ->map(fn ($group) => $group->count())
            ->sortByDesc(fn ($v) => $v)
            ->toArray();

        return view('admin.dashboard', compact(
            // KPI contrats
            'contratsTotaux',
            'contratsActifs',
            'contratsTermines',
            // KPI flotte & users
            'totalVoitures',
            'totalUsers',
            // KPI revenus
            'revenuTotal',
            'revenuEncaisse',
            'revenuPrevisionnel',
            // Statut voitures
            'voitureStatut',
            // Graphique
            'mois',
            'labelsMois',
            'serieEncaisse',
            'seriePrevisionnel',
            // Table
            'contratsRecents',
            // Side panel
            'locationsParMarque'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Contact;
use App\Models\Contrat;
use App\Models\Devis;
use App\Models\Statistique;
use App\Models\Voiture;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PrincipalAdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user->is_principal_admin && !$user->is_super_admin) {
                abort(403, 'Accès réservé à l’Administrateur Principal');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $now = now();
        $adminId = Auth::id();

        /* ================= KPI ================= */
        $contratsActifs   = Contrat::actifs()->count();
        $contratsTermines = Contrat::termines()->count();
        $contratsTotaux   = $contratsActifs + $contratsTermines;
        $today = $now->toDateString();
        $last7Days = $now->copy()->subDays(6);

        $totalUsers    = User::count();
        $totalVoitures = Voiture::count();
        $visiteursTotal = (int) round((float) Statistique::where('nom', 'visiteurs')->sum('valeur'));
        $visiteursAujourdhui = (int) round((float) (Statistique::where('nom', 'visiteurs')->whereDate('date', $today)->value('valeur') ?? 0));
        $visiteurs7Jours = (int) round((float) Statistique::where('nom', 'visiteurs')
            ->whereBetween('date', [$last7Days->toDateString(), $today])
            ->sum('valeur'));
        $visiteursMoyens7Jours = $visiteurs7Jours > 0 ? round($visiteurs7Jours / 7, 1) : 0;
        $visiteursParJour = Statistique::where('nom', 'visiteurs')
            ->whereBetween('date', [$last7Days->toDateString(), $today])
            ->pluck('valeur', 'date');
        $visiteursLabels = [];
        $visiteursSeries = [];

        foreach (range(6, 0) as $i) {
            $date = $now->copy()->subDays($i);
            $key = $date->toDateString();
            $visiteursLabels[] = $date->translatedFormat('D');
            $visiteursSeries[] = (int) round((float) ($visiteursParJour[$key] ?? 0));
        }

        $devisTotal = Devis::count();
        $devis7Jours = Devis::where('created_at', '>=', $last7Days->copy()->startOfDay())->count();
        $contactsTotal = Contact::count();
        $contacts7Jours = Contact::where('created_at', '>=', $last7Days->copy()->startOfDay())->count();
        $tauxConversionVisiteurs = $visiteursTotal > 0 ? round(($devisTotal / $visiteursTotal) * 100, 1) : 0;

        // Revenu encaissé (terminé ou date_fin passée)
        $revenuEncaisse = (float) Contrat::termines()
        
            ->select(DB::raw("SUM(COALESCE(montant_encaisse, montant_total)) as total"))
            ->value('total') ?? 0;

        // Revenu prévisionnel (contrats actifs)
        $revenuPrevisionnel = (float) Contrat::actifs()->sum('montant_total');

        $revenuTotal = $revenuEncaisse + $revenuPrevisionnel;

        /* ================= STATUT VOITURES ================= */
        $voitureStatut = Voiture::select('statut', DB::raw('COUNT(*) as total'))
            ->groupBy('statut')
            ->pluck('total', 'statut');

        /* ================= MINI GRAPHS (7 jours) ================= */
        $days = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('Y-m-d'));

        $miniContrats = [];
        $miniUsers    = [];
        $miniVoitures = [];
        $miniRevenus  = [];

        foreach ($days as $day) {
            $startDay = Carbon::parse($day)->startOfDay();
            $endDay   = Carbon::parse($day)->endOfDay();

            $miniContrats[] = Contrat::where('statut', 'actif')
                ->where('date_debut', '<=', $endDay)
                ->where('date_fin', '>=', $startDay)
                ->count();

            $miniUsers[]    = User::whereBetween('created_at', [$startDay, $endDay])->count();
            $miniVoitures[] = Voiture::whereBetween('created_at', [$startDay, $endDay])->count();

            $miniRevenus[] = (float) Contrat::whereBetween('date_fin', [$startDay, $endDay])
                ->where(function ($q) use ($now) {
                    $q->where('statut', 'terminé')
                      ->orWhere('date_fin', '<', $now);
                })
                ->select(DB::raw("SUM(COALESCE(montant_encaisse, montant_total)) as total"))
                ->value('total') ?? 0;
        }

        /* ================= GRAPHIQUE FINANCIER (12 mois glissants) ================= */
        $months = collect(range(-6, 5))->map(fn($i) => now()->addMonths($i)->format('Y-m'))->toArray();

        $labelsMois = collect($months)
            ->map(fn($ym) => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y'))
            ->toArray();

        $startRange = now()->subMonths(6)->startOfMonth();
        $endRange   = now()->addMonths(5)->endOfMonth();

        $driver = DB::getDriverName();
        $sqlMonthFin = match ($driver) {
            'sqlite' => "strftime('%Y-%m', date_fin)",
            'pgsql'  => "TO_CHAR(date_fin, 'YYYY-MM')",
            default  => "DATE_FORMAT(date_fin, '%Y-%m')",
        };

        // Encaissement par mois
        $encaissesParMois = Contrat::termines()
            ->whereBetween('date_fin', [$startRange, $endRange])
            ->select(
                DB::raw("$sqlMonthFin as mois"),
                DB::raw("SUM(COALESCE(montant_encaisse, montant_total)) as total")
            )
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        // Prévisionnel par mois (contrats actifs chevauchant le mois)
        $contratsActifsPeriode = Contrat::actifs()
            ->whereDate('date_fin', '>=', $startRange)
            ->whereDate('date_debut', '<=', $endRange)
            ->get(['date_debut', 'date_fin', 'montant_total']);

        $previsionnelsParMois = array_fill_keys($months, 0);

        foreach ($contratsActifsPeriode as $c) {
            $debut = Carbon::parse($c->date_debut);
            $fin   = Carbon::parse($c->date_fin);

            foreach ($months as $ym) {
                $monthStart = Carbon::createFromFormat('Y-m', $ym)->startOfMonth();
                $monthEnd   = Carbon::createFromFormat('Y-m', $ym)->endOfMonth();

                if ($debut <= $monthEnd && $fin >= $monthStart) {
                    $previsionnelsParMois[$ym] += (float) $c->montant_total;
                }
            }
        }

        $serieEncaisse = [];
        $seriePrevisionnel = [];
        foreach ($months as $ym) {
            $serieEncaisse[]      = (float) ($encaissesParMois[$ym] ?? 0);
            $seriePrevisionnel[]  = (float) ($previsionnelsParMois[$ym] ?? 0);
        }

        $totalEncaissé     = array_sum($serieEncaisse);
        $totalPrevisionnel = array_sum($seriePrevisionnel);

        /* ================= KPI REVENUS (GLOBAL) ================= */
        $kpiEncaisse     = $totalEncaissé;
        $kpiPrevisionnel = $totalPrevisionnel;
        $kpiRevenuTotal  = $kpiEncaisse + $kpiPrevisionnel;


        /* ================= ADMIN STATS ================= */
        $userDistribution = [
            'Super Admin'     => User::where('is_super_admin', true)->count(),
            'Admin Principal' => User::where('is_principal_admin', true)->count(),
            'Admin'           => User::where('is_admin', true)
                                    ->where('is_principal_admin', false)
                                    ->count(),
            'Clients'         => User::where('is_admin', false)->count(),
        ];

        $contratsParAdmin = User::where('is_admin', true)
            ->withCount('contratsCrees')
            ->get()
            ->map(function ($admin) {
                $contratsActifsAdmin = Contrat::where('created_by', $admin->id)
                    ->actifs()
                    ->count();

                return [
                    'id'              => $admin->id,
                    'name'            => $admin->name,
                    'email'           => $admin->email,
                    'total_contrats'  => $admin->contrats_crees_count,
                    'contrats_actifs' => $contratsActifsAdmin,
                ];
            });
  
        $recentUsers = User::latest()->take(5)->get();

        $contratsRecents = Contrat::where('created_by', $adminId)
            ->with('voiture')
            ->latest()
            ->take(10)
            ->get();
         /* ═══════════════════════════════════════════════════════════════
           🤖 ML INSIGHTS - DONNÉES DYNAMIQUES
           ═══════════════════════════════════════════════════════════════ */
 
        // 1️⃣ Récupérer TOUTES les voitures
        $tousLesVehicules = Voiture::all();
 
        // 2️⃣ Compter les contrats par voiture
        $contratsParVoiture = Contrat::groupBy('voiture_id')
            ->selectRaw('voiture_id, count(*) as count')
            ->pluck('count', 'voiture_id')
            ->toArray();
 

        /* ================= VIEW ================= */
        return view('admin.principal.dashboard', compact(
            'contratsActifs',
            'contratsTermines',
            'contratsTotaux',
            'totalUsers',
            'totalVoitures',
            'visiteursTotal',
            'visiteursAujourdhui',
            'visiteurs7Jours',
            'visiteursMoyens7Jours',
            'visiteursLabels',
            'visiteursSeries',
            'devisTotal',
            'devis7Jours',
            'contactsTotal',
            'contacts7Jours',
            'tauxConversionVisiteurs',
            'revenuTotal',
            'revenuEncaisse',
            'revenuPrevisionnel',
            'voitureStatut',
            'days',
            'miniContrats',
            'miniUsers',
            'miniVoitures',
            'miniRevenus',
            'serieEncaisse',
            'seriePrevisionnel',
            'userDistribution',
            'contratsParAdmin',
            'labelsMois',
            'recentUsers',
            'totalEncaissé',
            'contratsRecents',
            'totalPrevisionnel',
            'kpiEncaisse',
            'tousLesVehicules',
            'contratsParVoiture',
            'kpiPrevisionnel',
            'kpiRevenuTotal'
        ));
    }
}

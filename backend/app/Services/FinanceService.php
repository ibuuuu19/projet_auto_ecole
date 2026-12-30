<?php

namespace App\Services;

use App\Models\Contrat;
use App\Models\Voiture;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    /**
     * Vérifie si l'utilisateur est un admin global
     */
    private function isGlobalAdmin(): bool
    {
        $user = Auth::user();
        return $user && ($user->is_super_admin || $user->is_principal_admin);
    }

    /**
     * Base query filtrée selon rôle
     */
    private function contratsQuery()
    {
        $user = Auth::user();
        $query = Contrat::query();

        if ($this->isGlobalAdmin()) {
            return $query;
        }

        if ($user && $user->is_admin) {
            return $query->where('created_by', $user->id);
        }

        return $query;
    }

    private function encaisseExpression(): string
    {
        return "COALESCE(montant_encaisse, montant_total)";
    }

    private function sumEncaisse($query): float
    {
        return (float) $query->sum(DB::raw($this->encaisseExpression()));
    }

    private function percentageChange(float $current, float $previous): ?float
    {
        if ($previous === 0.0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / abs($previous)) * 100, 1);
    }

    public function dashboardData(): array
    {
        $series = $this->series12Months();

        return array_merge($series, $this->overviewData($series), [
            'recentContracts' => $this->recentContracts(),
        ]);
    }

    public function overviewData(array $series = []): array
    {
        if ($series === []) {
            $series = $this->series12Months();
        }

        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $previousMonth = $now->copy()->subMonthNoOverflow();
        $previousMonthStart = $previousMonth->copy()->startOfMonth();
        $previousMonthEnd = $previousMonth->copy()->endOfMonth();
        $next30DaysEnd = $now->copy()->addDays(30)->endOfDay();
        $next7DaysEnd = $now->copy()->addDays(7)->endOfDay();

        $encaisses = $this->totalEncaisse();
        $previsionnels = $this->totalPrevisionnel();
        $revenuTotal = $encaisses + $previsionnels;

        $activeContractsCount = $this->contratsQuery()->actifs()->count();
        $completedContractsCount = $this->contratsQuery()->termines()->count();
        $uniqueClientsCount = $this->contratsQuery()
            ->whereNotNull('client_id')
            ->distinct()
            ->count('client_id');
        $engagedVehiclesCount = $this->contratsQuery()
            ->actifs()
            ->whereNotNull('voiture_id')
            ->distinct()
            ->count('voiture_id');

        $encaisseCurrentMonth = $this->sumEncaisse(
            $this->contratsQuery()
                ->termines()
                ->whereBetween('date_fin', [$monthStart, $monthEnd])
        );

        $encaissePreviousMonth = $this->sumEncaisse(
            $this->contratsQuery()
                ->termines()
                ->whereBetween('date_fin', [$previousMonthStart, $previousMonthEnd])
        );

        $previsionCurrentMonth = (float) $this->contratsQuery()
            ->actifs()
            ->whereBetween('date_fin', [$monthStart, $monthEnd])
            ->sum('montant_total');

        $projectionNext30Days = (float) $this->contratsQuery()
            ->actifs()
            ->whereBetween('date_fin', [$now->copy()->startOfDay(), $next30DaysEnd])
            ->sum('montant_total');

        $endingSoonCount = $this->contratsQuery()
            ->actifs()
            ->whereBetween('date_fin', [$now->copy()->startOfDay(), $next7DaysEnd])
            ->count();

        $averageTicket = $completedContractsCount > 0
            ? round($encaisses / $completedContractsCount, 2)
            : 0.0;

        $collectionRate = $revenuTotal > 0
            ? round(($encaisses / $revenuTotal) * 100, 1)
            : 0.0;

        $forecastRate = $revenuTotal > 0
            ? round(($previsionnels / $revenuTotal) * 100, 1)
            : 0.0;

        $currentMonthPotential = $encaisseCurrentMonth + $previsionCurrentMonth;
        $currentMonthShare = $revenuTotal > 0
            ? round(($currentMonthPotential / $revenuTotal) * 100, 1)
            : 0.0;

        $peakEncaisseValue = !empty($series['serieEncaisse']) ? max($series['serieEncaisse']) : 0.0;
        $peakPrevisionValue = !empty($series['seriePrevisionnel']) ? max($series['seriePrevisionnel']) : 0.0;
        $peakEncaisseIndex = $peakEncaisseValue > 0 ? array_search($peakEncaisseValue, $series['serieEncaisse'], true) : null;
        $peakPrevisionIndex = $peakPrevisionValue > 0 ? array_search($peakPrevisionValue, $series['seriePrevisionnel'], true) : null;

        return [
            'encaisses' => $encaisses,
            'previsionnels' => $previsionnels,
            'revenuTotal' => $revenuTotal,
            'activeContractsCount' => $activeContractsCount,
            'completedContractsCount' => $completedContractsCount,
            'uniqueClientsCount' => $uniqueClientsCount,
            'engagedVehiclesCount' => $engagedVehiclesCount,
            'averageTicket' => $averageTicket,
            'encaisseCurrentMonth' => $encaisseCurrentMonth,
            'encaissePreviousMonth' => $encaissePreviousMonth,
            'previsionCurrentMonth' => $previsionCurrentMonth,
            'projectionNext30Days' => $projectionNext30Days,
            'endingSoonCount' => $endingSoonCount,
            'collectionRate' => $collectionRate,
            'forecastRate' => $forecastRate,
            'monthlyGrowth' => $this->percentageChange($encaisseCurrentMonth, $encaissePreviousMonth),
            'currentMonthPotential' => $currentMonthPotential,
            'currentMonthShare' => $currentMonthShare,
            'peakEncaisseLabel' => $peakEncaisseIndex !== null ? ($series['mois'][$peakEncaisseIndex] ?? null) : null,
            'peakEncaisseValue' => $peakEncaisseValue,
            'peakPrevisionLabel' => $peakPrevisionIndex !== null ? ($series['mois'][$peakPrevisionIndex] ?? null) : null,
            'peakPrevisionValue' => $peakPrevisionValue,
        ];
    }

    public function recentContracts(int $limit = 8)
    {
        return $this->contratsQuery()
            ->with([
                'client:id,nom,telephone',
                'voiture:id,marque,modele,immatriculation',
                'location:id,contrat_id,etat,date_debut,date_fin,montant_total',
            ])
            ->orderByDesc('date_fin')
            ->limit($limit)
            ->get();
    }

    /* ================= KPI GLOBAUX ================= */

    public function totalEncaisse(): float
    {
        return $this->sumEncaisse(
            $this->contratsQuery()->termines()
        );
    }

    public function totalPrevisionnel(): float
    {
        return (float) $this->contratsQuery()
            ->actifs()
            ->sum('montant_total');
    }

    public function total(): float
    {
        return $this->totalEncaisse() + $this->totalPrevisionnel();
    }

    /* ================= SÉRIES GRAPHIQUES ================= */

    /**
     * Séries 12 mois glissants (6 passés + mois courant + 5 futurs)
     */
    public function series12Months(): array
    {
        $now = now();
        $driver = DB::getDriverName();

        // période
        $startRange = $now->copy()->subMonths(6)->startOfMonth();
        $endRange   = $now->copy()->addMonths(5)->endOfMonth();

        $months = collect(range(-6, 5))
            ->map(fn($i) => $now->copy()->addMonths($i)->format('Y-m'))
            ->values();

        $labelsMois = $months->map(fn($ym) => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y'))->toArray();

        $sqlMonthFin = match ($driver) {
            'sqlite' => "strftime('%Y-%m', date_fin)",
            'pgsql'  => "TO_CHAR(date_fin, 'YYYY-MM')",
            default  => "DATE_FORMAT(date_fin, '%Y-%m')",
        };
        $encaisseExpression = $this->encaisseExpression();

        $now = now();

        // ENCAISSÉ par mois
        $encaissesParMois = $this->contratsQuery()
            ->whereBetween('date_fin', [$startRange, $endRange])
            ->termines()
            ->select(
                DB::raw("$sqlMonthFin as mois"),
                DB::raw("SUM($encaisseExpression) as total")
            )
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        // PRÉVISIONNEL par mois (contrats actifs chevauchant)
        $contratsActifs = $this->contratsQuery()
            ->actifs()
            ->whereDate('date_fin', '>=', $startRange)
            ->whereDate('date_debut', '<=', $endRange)
            ->get(['date_debut', 'date_fin', 'montant_total']);

        $previsionnelsParMois = array_fill_keys($months->toArray(), 0);

        foreach ($contratsActifs as $c) {
            $debut = Carbon::parse($c->date_debut)->startOfDay();
            $fin   = Carbon::parse($c->date_fin)->endOfDay();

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

        return [
            'mois'               => $labelsMois,
            'serieEncaisse'      => $serieEncaisse,
            'seriePrevisionnel'  => $seriePrevisionnel,
            'totalEncaisse'      => array_sum($serieEncaisse),
            'totalPrevisionnel'  => array_sum($seriePrevisionnel),
            'kpiEncaisse'        => array_sum($serieEncaisse),
            'kpiPrevisionnel'    => array_sum($seriePrevisionnel),
            'kpiRevenuTotal'     => array_sum($serieEncaisse) + array_sum($seriePrevisionnel),
        ];
    }

    /* ================= MINI GRAPHS 7 JOURS ================= */

    public function last7DaysSeries(): array
    {
        $now = now();
        $days = collect(range(6, 0))
            ->map(fn($i) => $now->copy()->subDays($i)->format('Y-m-d'));

        $miniContrats = [];
        $miniUsers    = [];
        $miniVoitures = [];
        $miniRevenus  = [];

        foreach ($days as $day) {
            $startDay = Carbon::parse($day)->startOfDay();
            $endDay   = Carbon::parse($day)->endOfDay();

            $miniContrats[] = $this->contratsQuery()
                ->where('statut', 'actif')
                ->where('date_debut', '<=', $endDay)
                ->where('date_fin', '>=', $startDay)
                ->count();

            $miniUsers[] = User::whereBetween('created_at', [$startDay, $endDay])->count();
            $miniVoitures[] = Voiture::whereBetween('created_at', [$startDay, $endDay])->count();

            $miniRevenus[] = (float) $this->contratsQuery()
                ->whereBetween('date_fin', [$startDay, $endDay])
                ->where(function ($q) use ($now) {
                    $q->where('statut', 'terminé')
                      ->orWhere('date_fin', '<', $now);
                })
                ->sum(DB::raw($this->encaisseExpression()));
        }

        return [
            'days'          => $days,
            'miniContrats'  => $miniContrats,
            'miniUsers'     => $miniUsers,
            'miniVoitures'  => $miniVoitures,
            'miniRevenus'   => $miniRevenus,
        ];
    }
}

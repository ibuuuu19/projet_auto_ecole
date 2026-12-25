<?php

namespace App\Http\Controllers;

use App\Models\AlerteContrat;
use App\Models\Contrat;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class AlerteContratController extends Controller
{
    /* =======================
     * BADGE ALERTES (NAVBAR) OPTIMISÉ
     * ======================= */
    public static function getPendingAlertsCount(): int
    {
        $user = Auth::user();
        if (!$user) return 0;

        $query = AlerteContrat::query()->where('status', 'pending');

        if ($user->is_super_admin || $user->is_admin_principal) {
            // Toutes les alertes
            return $query->count();
        }

        if ($user->is_admin) {
            // Seulement les contrats créés par l'admin
            return $query->whereHas('contrat', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->count();
        }

        // Client : seulement ses contrats
        return $query->whereHas('contrat', function($q) use ($user) {
            $q->whereHas('client', function($q2) use ($user) {
                $q2->where('email', $user->email);
            });
        })->count();
    }

    /* =======================
     * LISTE DES ALERTES OPTIMISÉE
     * ======================= */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        $query = AlerteContrat::query()
            ->with(['contrat.client'])
            ->latest();

        if ($user->is_super_admin || $user->is_admin_principal) {
            $scope = $query;
        } elseif ($user->is_admin) {
            $scope = $query->whereHas('contrat', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } else {
            $scope = $query->whereHas('contrat', function($q) use ($user) {
                $q->whereHas('client', function($q2) use ($user) {
                    $q2->where('email', $user->email);
                });
            });
        }

        $status = request('status');
        if (in_array($status, ['pending', 'resolved'], true)) {
            $scope->where('status', $status);
        }

        $alertes = $scope->get();

        $statsQuery = clone $scope;
        if (in_array($status, ['pending', 'resolved'], true)) {
            $statsQuery = AlerteContrat::query()
                ->with(['contrat.client'])
                ->latest();

            if ($user->is_super_admin || $user->is_admin_principal) {
                // aucune restriction supplémentaire
            } elseif ($user->is_admin) {
                $statsQuery->whereHas('contrat', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
            } else {
                $statsQuery->whereHas('contrat', function($q) use ($user) {
                    $q->whereHas('client', function($q2) use ($user) {
                        $q2->where('email', $user->email);
                    });
                });
            }
        }

        $statsCollection = $statsQuery->get();
        $stats = [
            'total' => $statsCollection->count(),
            'pending' => $statsCollection->where('status', 'pending')->count(),
            'resolved' => $statsCollection->where('status', 'resolved')->count(),
            'contracts' => $statsCollection->pluck('contrat_id')->filter()->unique()->count(),
        ];

        return view('alertes.index', compact('alertes', 'stats'));
    }

    /* =======================
     * CRON : GÉNÉRATION ALERTES
     * ======================= */
    public function checkAndGenerateAlerts()
    {
        // Suppression alertes expirées
        AlerteContrat::whereHas('contrat', function($q) {
            $q->where('date_fin', '<', now());
        })->delete();

        // Génération alertes pour contrats finissants dans 5 jours
        $dateLimite = now()->addDays(5);
        $contratsAlerte = Contrat::whereBetween('date_fin', [now(), $dateLimite])->get();

        foreach ($contratsAlerte as $contrat) {
            // Vérifie si une alerte existe déjà
            if ($contrat->alertes()->exists()) continue;

            // Vérifie que le contrat a bien un client
            if (!$contrat->client) continue;

            AlerteContrat::create([
                'contrat_id'  => $contrat->id,
                'date_alerte' => $contrat->date_fin,
                'message'     => "{$contrat->client->nom}, votre contrat expire le {$contrat->date_fin->format('d/m/Y')}.",
                'status'      => 'pending',
            ]);
        }

        return redirect()->route('alertes.index')
            ->with('success', __('alerts.updated_success'));
    }

    /* =======================
     * MARQUER COMME LUE
     * ======================= */
    public function markAsRead(AlerteContrat $alerte)
    {
        $user = Auth::user();
        if (!$user) abort(403);

        // Vérifie l'accès
        if (
            $user->is_admin && $alerte->contrat->created_by !== $user->id &&
            !$user->is_super_admin && !$user->is_admin_principal
        ) {
            abort(403);
        }

        $alerte->update(['status' => 'resolved']);

        return back()->with('success', 'Alerte marquée comme lue.');
    }

    /* =======================
     * SUPPRESSION
     * ======================= */
    public function destroy(AlerteContrat $alerte)
    {
        $user = Auth::user();
        if (!$user || !$user->is_super_admin) abort(403); // Seul super admin peut supprimer

        $alerte->delete();

        return back()->with('success', 'Alerte supprimée.');
    }
}

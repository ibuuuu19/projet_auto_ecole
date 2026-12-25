<?php

namespace App\Http\Controllers;

use App\Models\AlerteContrat;
use App\Models\Client;
use App\Models\Contrat;
use App\Services\VehicleRecommendationService;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    /**
     * Protege ce controleur pour les utilisateurs connectes.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tableau de bord utilisateur (non administrateur).
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $client = Client::where('email', $user->email)->first();

        $contrats = collect();
        $locationsActuelles = collect();
        $locationsTerminees = collect();
        $totalFavoris = 0;
        $pendingAlertsCount = 0;

        if ($client) {
            $contrats = Contrat::with(['voiture', 'location'])
                ->where('client_id', $client->id)
                ->orderBy('date_fin', 'desc')
                ->get();

            $locationsActuelles = $contrats->filter(fn ($contrat) => $contrat->statutReel() === 'actif');
            $locationsTerminees = $contrats->filter(fn ($contrat) => $contrat->statutReel() === 'terminé');
            $totalFavoris = $client->favoris()->count();

            $pendingAlertsCount = AlerteContrat::whereIn('contrat_id', $contrats->pluck('id'))
                ->where('status', 'pending')
                ->count();
        }

        $vehicleRecommendations = app(VehicleRecommendationService::class)->recommendForUser($user, $client);

        return view('user.dashboard', [
            'user' => $user,
            'client' => $client,
            'locationsActuelles' => $locationsActuelles,
            'locationsTerminees' => $locationsTerminees,
            'totalFavoris' => $totalFavoris,
            'pendingAlertsCount' => $pendingAlertsCount,
            'vehicleRecommendations' => $vehicleRecommendations,
        ]);
    }
}

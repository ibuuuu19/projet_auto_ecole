<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Voiture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FavorisController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $client = $this->resolveClient();

        if (! $client) {
            return redirect()->back()->with('error', 'Vous n\'avez pas encore de profil client.');
        }

        $favoris = $client->favoris()
            ->orderBy('marque')
            ->orderBy('modele')
            ->get();

        return view('favoris.index', [
            'favoris' => $favoris,
            'favoriteStats' => [
                'count' => $favoris->count(),
                'brands' => $favoris->pluck('marque')->filter()->unique()->count(),
                'average_price' => (int) round($favoris->avg('tarif_journalier') ?? 0),
            ],
        ]);
    }

    public function adminIndex(): View
    {
        abort_unless($this->canAccessAdminFavorites(), 403, 'Accès réservé au Super Admin.');

        $clients = Client::with(['user', 'favoris' => function ($query) {
            $query->orderBy('marque')->orderBy('modele');
        }])
            ->withCount('favoris')
            ->whereHas('favoris')
            ->orderByDesc('favoris_count')
            ->orderBy('nom')
            ->get();

        return view('admin.principal.favorites.index', [
            'clients' => $clients,
            'favoriteStats' => [
                'clients' => $clients->count(),
                'favorites' => (int) $clients->sum('favoris_count'),
                'vehicles' => (int) DB::table('favoris')->distinct('voiture_id')->count('voiture_id'),
            ],
        ]);
    }

    public function toggle(Voiture $voiture): RedirectResponse
    {
        $client = $this->resolveClient();

        if (! $client) {
            return back()->with('error', 'Vous n\'avez pas encore de profil client.');
        }

        $alreadyFavorite = $client->favoris()->whereKey($voiture->id)->exists();
        $client->favoris()->toggle($voiture->id);

        return back()->with(
            'success',
            $alreadyFavorite
                ? 'Voiture retirée des favoris avec succès.'
                : 'Voiture ajoutée aux favoris avec succès.'
        );
    }

    protected function resolveClient(): ?Client
    {
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        return $user->relationLoaded('client')
            ? $user->client
            : $user->client()->first();
    }

    protected function canAccessAdminFavorites(): bool
    {
        $user = Auth::user();

        return $user && $user->isSuperAdmin();
    }
}

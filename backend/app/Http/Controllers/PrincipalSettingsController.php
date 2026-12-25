<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PrincipalSettingsController extends Controller
{
    public function __construct()
    {
        // Protection automatique : Admin Principal uniquement
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->is_principal_admin) {
                abort(403, __('settings.restricted'));
            }
            return $next($request);
        });
    }

    /**
     * Affichage des paramètres système
     */
    public function index()
    {
        return view('admin.principal.settings.index');
    }

    /**
     * (PRÊT POUR LE FUTUR)
     * Sauvegarde des paramètres système
     */
    public function update()
    {
        // Exemple futur :
        // Settings::update([...]);

        return redirect()
            ->back()
            ->with('success', __('Paramètres mis à jour avec succès'));
    }
}

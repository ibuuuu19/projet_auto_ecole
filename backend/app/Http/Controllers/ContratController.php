<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Contrat;
use App\Models\Voiture;
use App\Models\Location;
use App\Models\Statistique;
use App\Mail\ConfirmationMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Services\AiContractService;
use OpenAI\Laravel\Facades\OpenAI;
use App\Services\CohereContractService;
use App\Jobs\GenerateContractAI;
use App\Models\User;
use App\Notifications\NewContratCreated;


class ContratController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =========================================================
     * INDEX
     ========================================================= */
        public function index(Request $request)
    {
        $user = Auth::user();

        $query = Contrat::with(['client', 'voiture', 'creator']);

        // 🔹 Restrictions selon type d'utilisateur
        if (!($user->is_super_admin || $user->is_admin_principal)) {

            if ($user->is_admin) {
                $query->where('created_by', $user->id);

            } else {
                $client = Client::where('email', $user->email)->first();
                $query->where('client_id', $client?->id ?? 0);
            }
           
        }

        // 🔹 Filtre admin (super admins)
        if (
            ($user->is_super_admin || $user->is_admin_principal)
            && $request->filled('admin_id')
        ) {
            $query->where('created_by', $request->admin_id);
        }

        // 🔹 Recherche
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                ->orWhereHas('client', fn ($q) =>
                        $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('piece_identite', 'like', "%{$search}%")
                    )
                ->orWhereHas('voiture', fn ($q) =>
                        $q->where('marque', 'like', "%{$search}%")
                        ->orWhere('modele', 'like', "%{$search}%")
                        ->orWhere('immatriculation', 'like', "%{$search}%")
                    );
            });
        }

        // 🟣 Filtre contrats générés par IA
        if ($request->boolean('ia')) {
            $query->whereNotNull('contenu_ia');
        }

        // 🔹 Tri
        $allowedSorts = ['client_id', 'date_debut', 'montant_total', 'statut'];
        $sortField = in_array($request->query('sort'), $allowedSorts)
            ? $request->query('sort')
            : 'date_debut';

        $sortDirection = $request->query('direction') === 'asc'
            ? 'asc'
            : 'desc';

        $contrats = $query->orderBy($sortField, $sortDirection)
            ->paginate(15)
            ->withQueryString();

   

        /* =============================
        * LISTE DES ADMINS (FILTRE)
        ============================= */
        $admins = \App\Models\User::where(function ($q) {
                $q->where('is_admin', true)
                ->orWhere('is_admin_principal', true);
            })
            ->orderBy('name')
            ->get();


        $stats = [
            'total' => Contrat::count(),
            'revenu' => Contrat::sum('montant_total'),
            'actifs' => Contrat::where('statut','actif')->count(),
            'termines' => Contrat::where('statut','terminé')->count(),
        ];


        /* revenus mensuels compatible SQLITE */

        $mois = ['Jan','Fev','Mar','Avr','Mai','Jun','Jul','Aou','Sep','Oct','Nov','Dec'];

        $revenus = array_fill(0,12,0);

        $data = Contrat::selectRaw("strftime('%m', created_at) as mois, SUM(montant_total) as total")
            ->groupBy('mois')
            ->pluck('total','mois');

        foreach ($data as $moisNum => $total) {
            $revenus[(int)$moisNum - 1] = $total;
        }   

        /* =============================
        * RETOUR VUE
        ============================= */
        return view('contrats.index', compact(
            'contrats',
            'sortField',
            'stats',
            'revenus',
            'mois',
            'sortDirection',
            'admins'
        ));
    }


    /* =========================================================
     * CREATE
     ========================================================= */
    public function create()
    {
        abort_unless(Auth::user()->is_admin, 403, 'Seuls les administrat.eurs.rices peuvent y accéder');

        $clients = Client::all();
        $voitures = Voiture::with('locations')
            ->get()
            ->filter(fn($v) => $v->statutReel() === 'disponible')
            ->values(); // IMPORTANT
        // ->values() remet les index à 0, sinon json peut poser problème

        return view('contrats.create', compact('clients', 'voitures'));
    }


    /* =========================================================
     * STORE
     ========================================================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'piece_identite' => 'required|string|min:6',
            'email' => 'required|email',
            'telephone' => 'nullable|string|max:50',
            'voiture_id' => 'required|exists:voitures,id',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'tarif_journalier' => 'required|numeric|min:0',
            'montant_total' => 'required|numeric|min:0',
            'type_contrat' => 'required|string'
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {

                $client = Client::where('email', $validated['email'])->first();

                if ($client) {
                    // Mise à jour si nécessaire
                    $client->update([
                        'nom' => $validated['nom'],
                        'piece_identite' => $validated['piece_identite'],
                        'date_naissance' => $validated['date_naissance'],
                        'telephone' => $request->telephone,
                        'lieu_naissance' => $request->lieu_naissance,
                    ]);
                } else {
                    // Création si inexistant
                    $client = Client::create([
                        'nom' => $validated['nom'],
                        'email' => $validated['email'],
                        'piece_identite' => $validated['piece_identite'],
                        'date_naissance' => $validated['date_naissance'],
                        'telephone' => $request->telephone,
                        'lieu_naissance' => $request->lieu_naissance,
                    ]);
                }


                $voiture = Voiture::lockForUpdate()->findOrFail($validated['voiture_id']);

                $chevauchement = Location::where('voiture_id', $validated['voiture_id'])
                ->where('etat', 'en_cours')
                ->whereDate('date_fin', '>=', now()) // 🔥 IMPORTANT
                ->where(function ($q) use ($validated) {
                    $q->whereDate('date_debut', '<=', $validated['date_fin'])
                    ->whereDate('date_fin', '>=', $validated['date_debut']);
                })
                ->exists();

                if ($chevauchement) {
                    throw new \Exception("❌ La voiture est déjà louée sur cette période.");
                }



                $jours = Carbon::parse($validated['date_debut'])
                            ->diffInDays($validated['date_fin']) + 1;

                $contrat = Contrat::create([
                    'created_by'       => auth()->id(),
                    'user_id'          => auth()->id(),
                    'client_id'        => $client->id,
                    'voiture_id'       => $voiture->id,
                    'reference'        => 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'tarif_journalier' => $validated['tarif_journalier'],
                    'montant_total'    => $validated['montant_total'],
                    'date_debut'       => $validated['date_debut'],
                    'date_fin'         => $validated['date_fin'],
                    'jours'            => $jours,
                    'type_contrat'     => $validated['type_contrat'],
                    'statut'           => 'actif',
                ]);

                // 🔔 Notification Super Admin
                $superAdmins = User::where('is_super_admin', true)
                    ->orWhere('is_admin_principal', true)
                    ->orwhere(function ($q) {
                        $q->where('is_admin', true)
                          ->where('id', auth()->id());
                    })
                    ->get();

                foreach ($superAdmins as $superAdmin) {
                    // éviter auto-notification
                    if ($superAdmin->id !== auth()->id()) {
                        $superAdmin->notify(new NewContratCreated($contrat));
                    }
                }

                Location::create([
                    'contrat_id'       => $contrat->id,
                    'voiture_id'       => $voiture->id,
                    'date_debut'       => $contrat->date_debut,
                    'date_fin'         => $contrat->date_fin,
                    'tarif_journalier' => $contrat->tarif_journalier,
                    'jours'            => $contrat->jours,
                    'montant_total'    => $contrat->montant_total,
                    'etat'             => 'en_cours',
                ]);

                $voiture->update(['statut' => 'louée']);

                // ================= STATISTIQUES =================
                $stat = Statistique::where('nom', 'revenu_total')
                                   ->where('date', now()->toDateString())
                                   ->first();

                if (!$stat) {
                    $stat = Statistique::create([
                        'nom' => 'revenu_total',
                        'date' => now()->toDateString(),
                        'valeur' => 0,
                    ]);
                }

                $stat->increment('valeur', $contrat->montant_total);

                if ($request->mode !== 'preview') {
                    $this->generateAndSendPdf($contrat);
                }

            });

            return redirect()->route('contrats.index')
                             ->with('success', 'Contrat créé avec succès.');

        } catch (\Throwable $e) {
            Log::error('Erreur création contrat : ' . $e->getMessage());
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
    /* =========================================================
     * EDIT
     ========================================================= */
    public function edit(Contrat $contrat)
    {
        abort_unless(Auth::user()->is_admin, 403);

        $clients = Client::all();
        $voitures = Voiture::where('statut', 'disponible')
            ->orWhere('id', $contrat->voiture_id)
            ->get();

        return view('contrats.edit', compact('contrat', 'clients', 'voitures'));
    }

    /* =========================================================
     * UPDATE
     ========================================================= */
    public function update(Request $request, Contrat $contrat)
{
    abort_unless(auth()->user()->is_admin, 403);

    $validated = $request->validate([
    'voiture_id' => 'required|exists:voitures,id',
    'date_debut' => 'required|date',
    'date_fin'   => 'required|date|after_or_equal:date_debut',
    'tarif_journalier' => 'required|numeric|min:0',
    'montant_total'    => 'required|numeric|min:0',
    'type_contrat'     => 'required|string',
]);


    try {
        DB::transaction(function () use ($validated, $contrat) {

            $ancienMontant = $contrat->montant_total;
            $ancienneVoitureId = $contrat->voiture_id;

            /* =========================
             * 🚗 GESTION DE LA VOITURE
             ========================= */
            $nouvelleVoiture = Voiture::lockForUpdate()->findOrFail($validated['voiture_id']);

            if (
                $ancienneVoitureId !== $nouvelleVoiture->id &&
                $nouvelleVoiture->statutReel() !== 'disponible'
            ) {
                throw new \Exception("❌ La voiture sélectionnée n'est pas disponible.");
            }

            /* =========================
             * 🔒 VÉRIFICATION CHEVAUCHEMENT
             ========================= */
            $chevauchement = Location::where('voiture_id', $validated['voiture_id'])
                ->where('etat', 'en_cours')
                ->where('contrat_id', '!=', $contrat->id)
                ->where(function ($q) use ($validated) {
                    $q->whereDate('date_debut', '<=', $validated['date_fin'])
                    ->whereDate('date_fin', '>=', $validated['date_debut']);
                })
                ->exists();

            if ($chevauchement) {
                throw new \Exception("❌ La voiture est déjà louée sur cette période.");
            }

 
            /* =========================
             * 📆 CALCUL DES JOURS
             ========================= */
            $jours = Carbon::parse($validated['date_debut'])
                ->diffInDays(Carbon::parse($validated['date_fin'])) + 1;

            /* =========================
             * 📄 MISE À JOUR DU CONTRAT
             ========================= */
            $contrat->update([
                'voiture_id'       => $nouvelleVoiture->id,
                'date_debut'       => $validated['date_debut'],
                'date_fin'         => $validated['date_fin'],
                'tarif_journalier' => $validated['tarif_journalier'],
                'montant_total'    => $validated['montant_total'],
                'jours'            => $jours,
                'type_contrat'     => $validated['type_contrat'],
            ]);

            /* =========================
             * 🔁 MISE À JOUR / CRÉATION LOCATION
             ========================= */
            if ($contrat->location) {
                $contrat->location->update([
                    'voiture_id'       => $nouvelleVoiture->id,
                    'date_debut'       => $validated['date_debut'],
                    'date_fin'         => $validated['date_fin'],
                    'tarif_journalier' => $validated['tarif_journalier'],
                    'jours'            => $jours,
                    'montant_total'    => $validated['montant_total'],
                ]);
            } else {
                Location::create([
                    'contrat_id'       => $contrat->id,
                    'voiture_id'       => $nouvelleVoiture->id,
                    'date_debut'       => $validated['date_debut'],
                    'date_fin'         => $validated['date_fin'],
                    'tarif_journalier' => $validated['tarif_journalier'],
                    'jours'            => $jours,
                    'montant_total'    => $validated['montant_total'],
                    'etat'             => 'en_cours',
                ]);
            }

            /* =========================
             * 🚘 STATUT DES VOITURES
             ========================= */
            if ($ancienneVoitureId !== $nouvelleVoiture->id) {
                Voiture::where('id', $ancienneVoitureId)
                    ->update(['statut' => 'disponible']);

                $nouvelleVoiture->update(['statut' => 'louée']);
            }

            /* =========================
             * 📈 STATISTIQUES
             ========================= */
            $stat = Statistique::firstOrCreate(
                ['nom' => 'revenu_total', 'date' => now()->toDateString()],
                ['valeur' => 0]
            );

            $difference = $validated['montant_total'] - $ancienMontant;
            if ($difference != 0) {
                $stat->increment('valeur', $difference);
            }
        });

        return redirect()
            ->route('contrats.index')
            ->with('success', __('contrats.updated_success'));

    } catch (\Throwable $e) {
        Log::error('Erreur MAJ contrat', [
            'contrat_id' => $contrat->id,
            'message' => $e->getMessage(),
        ]);

        return back()->with('error', $e->getMessage())->withInput();
    }
}



    /* =========================================================
     * DESTROY
     ========================================================= */
    public function destroy(Contrat $contrat)
    {
        abort_unless(Auth::user()->is_admin, 403);
        $contrat->delete();

        return redirect()->route('contrats.index')->with('success', 'Contrat supprimé.');
    }

    /* =========================================================
     * SHOW
     ========================================================= */
    public function show(Contrat $contrat)
{
    // Toutes les voitures (pour changement éventuel)
    $voitures = Voiture::with('locations')->get();

    return view('contrats.show', compact('contrat', 'voitures'));
}

    /* =========================================================
     * DOWNLOAD PDF
     ========================================================= */
    public function download(Contrat $contrat)
    {
        $path = "pdf/contrat_{$contrat->reference}.pdf";
        abort_unless(Storage::exists($path), 404);
        return Storage::download($path);
    }

    /* =========================================================
     * RETOUR DE LA VOITURE
     ========================================================= */
    public function retour(Contrat $contrat)
{
    abort_unless(Auth::user()->is_admin, 403);

    if ($contrat->statutReel() !== 'actif') {
        return back()->with('error', 'Contrat déjà clôturé.');
    }

    DB::transaction(function () use ($contrat) {

        $today = now()->startOfDay();

        // ✅ Contrat
        $contrat->update([
            'statut'   => 'terminé',
            'date_fin' => $today,
        ]);

        // ✅ Location (LA CLE DU BUG)
        if ($contrat->location) {
            $contrat->location->update([
                'etat'     => 'terminée',
                'date_fin'=> $today,
            ]);
        }

        // ✅ Voiture dispo
        if ($contrat->voiture) {
            $contrat->voiture->update(['statut' => 'disponible']);
        }
    });

    return back()->with('success', '✅ Voiture retournée avec succès.');
}

    /* =========================================================
     * GENERATE PDF + MAIL
     ========================================================= */
    private function generateAndSendPdf(Contrat $contrat)
    {
        $contrat->date_debut = Carbon::parse($contrat->date_debut);
        $contrat->date_fin = Carbon::parse($contrat->date_fin);

        $pdf = Pdf::loadView('pdf.contrat', [
            'contrat' => $contrat,
            'client' => $contrat->client,
            'voiture' => $contrat->voiture,
        ]);

        $path = "pdf/contrat_{$contrat->reference}.pdf";
        Storage::put($path, $pdf->output());

        try {
            Mail::to($contrat->client->email)->send(new ConfirmationMail($contrat));
        } catch (\Exception $e) {
            Log::warning("Email non envoyé au client ({$contrat->client->email}) : " . $e->getMessage());
        }
    }

    public function availableVoitures(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = $request->date_debut;
        $dateFin = $request->date_fin;

        $voitures = Voiture::whereDoesntHave('locations', function ($q) use ($dateDebut, $dateFin) {
            $q->whereIn('etat', ['en_cours', 'en_attente'])
            ->where(function ($q2) use ($dateDebut, $dateFin) {
                $q2->where('date_debut', '<=', $dateFin)
                    ->where('date_fin', '>=', $dateDebut);
            });
        })->get();

        return response()->json($voitures);
    }

   
        public function generateIA(Contrat $contrat)
        {
            abort_unless(auth()->user()->is_admin, 403);

            GenerateContractAI::dispatch($contrat);

            return back()->with('success', '📄 Génération du contrat en cours. Veuillez patienter.');
        }


    /* =========================================================
    | * REACTIVER CONTRAT
    ========================================================= */
public function reactiver(Contrat $contrat)
{
    abort_unless(auth()->check() && auth()->user()->isAnyAdmin(), 403);

    $contrat = Contrat::with(['location', 'voiture'])->findOrFail($contrat->id);

    if ($contrat->statutReel() !== 'terminé') {
        return back()->with('error', 'Seuls les contrats terminés peuvent être réactivés.');
    }

    if (!$contrat->voiture || $contrat->voiture->statutReel() !== 'disponible') {
        return back()->with('error', 'Impossible de réactiver : la voiture n’est pas disponible.');
    }


    DB::transaction(function () use ($contrat) {
        $now = now()->startOfDay();
        $jours = max(
            1,
            (int) ($contrat->jours ?: Carbon::parse($contrat->date_debut)->diffInDays(Carbon::parse($contrat->date_fin)) + 1)
        );

        $nouvelleDateDebut = $now;
        $nouvelleDateFin = $now->copy()->addDays($jours - 1)->endOfDay();

        $contrat->update([
            'date_debut' => $nouvelleDateDebut,
            'date_fin'   => $nouvelleDateFin,
            'statut'     => 'actif',
            'jours'      => $jours,
        ]);

        if ($contrat->location) {
            $contrat->location->update([
                'voiture_id'       => $contrat->voiture_id,
                'date_debut' => $nouvelleDateDebut,
                'date_fin'   => $nouvelleDateFin,
                'etat'       => 'en_cours',
                'jours'      => $jours,
                'tarif_journalier' => $contrat->tarif_journalier,
                'montant_total'    => $contrat->montant_total,
            ]);
        } else {
            $contrat->location()->create([
                'voiture_id'       => $contrat->voiture_id,
                'date_debut'       => $nouvelleDateDebut,
                'date_fin'         => $nouvelleDateFin,
                'tarif_journalier' => $contrat->tarif_journalier,
                'jours'            => $jours,
                'montant_total'    => $contrat->montant_total,
                'etat'             => 'en_cours',
            ]);
        }

        if ($contrat->voiture) {
            $contrat->voiture->update([
                'statut' => 'louée'
            ]);
        }
    });

    return back()->with('success', '✅ Contrat réactivé à partir d’aujourd’hui.');
}




}

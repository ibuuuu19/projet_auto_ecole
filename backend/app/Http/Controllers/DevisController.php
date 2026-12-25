<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Client;
use App\Models\Voiture;
use App\Models\Contrat;
use App\Models\Location;
use App\Models\User;
use App\Notifications\DevisAccepteNotification;
use App\Notifications\DevisRefuseNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Notifications\DemandeDevisNotification;
use App\Notifications\DevisCreeAdminNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Mail\ConfirmationMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class DevisController extends Controller
{
    public function __construct()
    {
        // ✅ Guests peuvent créer et stocker les devis
        // ✅ Auth required pour index, accept, reject, destroy, convert
    }

    /* ================= INDEX ================= */
    /**
     * ✅ FIXÉ POUR LARAVEL 12 - Utilise with() au lieu de load()
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // ✅ SUPER ADMINS + ADMIN PRINCIPAL
        if ($user->is_super_admin || $user->is_admin_principal) {
            // ✅ with() AVANT get() = Eager loading = pas de load() après
            $devis = Devis::with(['client', 'voiture', 'contrat', 'creator'])
                ->distinct()
                ->orderBy('created_at', 'desc')
                ->get();
        }
        // ✅ ADMINS NORMAUX
        elseif ($user->is_admin) {
            // ✅ with() AVANT get() = Eager loading
            $devis = Devis::with(['client', 'voiture', 'contrat', 'creator'])
                ->where('created_by', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        // ✅ CLIENTS
        else {
            $client = Client::where('user_id', $user->id)->first();
            if ($client) {
                // ✅ with() AVANT get() = Eager loading
                $devis = Devis::with(['client', 'voiture', 'contrat', 'creator'])
                    ->where('client_id', $client->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $devis = collect();
            }
        }

        // ✅ SEARCH
        if ($search = $request->get('search')) {
            $devis = $devis->filter(function ($d) use ($search) {
                return 
                    stripos($d->client?->nom ?? '', $search) !== false ||
                    stripos($d->voiture?->marque ?? '', $search) !== false ||
                    stripos($d->voiture?->modele ?? '', $search) !== false ||
                    stripos($d->statut ?? '', $search) !== false;
            });
        }

        // ✅ APPLY SORTING
        $sort = $request->get('sort', 'recent');
        if ($sort !== 'recent') {
            switch ($sort) {
                case 'oldest':
                    $devis = $devis->sortBy('created_at');
                    break;
                case 'amount_high':
                    $devis = $devis->sortByDesc('montant_total');
                    break;
                case 'amount_low':
                    $devis = $devis->sortBy('montant_total');
                    break;
            }
        }

        return view('devis.index', compact('devis'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $user = Auth::user();
        $canSelectClients = $user && (
            $user->is_admin ||
            $user->is_super_admin ||
            $user->is_admin_principal
        );

        $clientOptions = collect();
        if ($canSelectClients) {
            $clientOptions = Client::orderBy('nom')
                ->get()
                ->map(fn (Client $client) => [
                    'id' => $client->id,
                    'nom' => $client->nom,
                    'email' => $client->email,
                    'telephone' => $client->telephone,
                    'date_naissance' => $client->date_naissance
                        ? Carbon::parse($client->date_naissance)->format('Y-m-d')
                        : null,
                    'lieu_naissance' => $client->lieu_naissance,
                    'piece_identite' => $client->piece_identite,
                ])
                ->values();
        }

        $voitures = Voiture::with('locations')
            ->get()
            ->filter(fn ($v) => $v->statutReel() === 'disponible');

        return view('devis.create', compact('voitures', 'clientOptions', 'canSelectClients'));
    }

    public function waveCheckout(Request $request)
    {
        $payment = $this->validatedPaymentPreview($request);
        $apiKey = config('services.wave.api_key');

        if (!$apiKey) {
            return response()->json([
                'message' => "La clé API Wave n'est pas encore configurée. Renseignez WAVE_API_KEY dans l'environnement.",
            ], 422);
        }

        $payload = [
            'amount' => $payment['amount'],
            'currency' => 'XOF',
            'client_reference' => $payment['reference'],
            'success_url' => config('services.wave.success_url') ?: route('devis.create', ['payment' => 'wave-success']),
            'error_url' => config('services.wave.error_url') ?: route('devis.create', ['payment' => 'wave-error']),
        ];

        if (!empty($payment['telephone'])) {
            $payload['restrict_payer_mobile'] = $payment['telephone'];
        }

        $response = Http::acceptJson()
            ->asJson()
            ->withToken($apiKey)
            ->timeout(15)
            ->post(
                rtrim((string) config('services.wave.base_url', 'https://api.wave.com'), '/') . '/v1/checkout/sessions',
                $payload
            );

        if ($response->failed()) {
            Log::error('Wave checkout creation failed', [
                'status' => $response->status(),
                'body' => $response->json() ?: $response->body(),
            ]);

            return response()->json([
                'message' => "Impossible d'ouvrir Wave pour le moment. Vérifiez la configuration ou réessayez plus tard.",
            ], 422);
        }

        $data = $response->json();
        $launchUrl = $data['wave_launch_url'] ?? null;

        if (!$launchUrl) {
            Log::error('Wave checkout missing launch url', ['response' => $data]);

            return response()->json([
                'message' => "Wave n'a pas renvoyé de lien d'ouverture exploitable.",
            ], 422);
        }

        return response()->json([
            'launch_url' => $launchUrl,
            'provider' => 'wave',
            'session_id' => $data['id'] ?? null,
        ]);
    }

    public function orangeMoneyLaunch(Request $request)
    {
        $payment = $this->validatedPaymentPreview($request);
        $launchUrl = $this->buildOrangeMoneyLaunchUrl($payment);

        return response()->json([
            'launch_url' => $launchUrl,
            'provider' => 'omoney',
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'              => 'required|string|max:255',
            'telephone'        => 'nullable|string|max:255',
            'date_naissance'   => 'required|date',
            'lieu_naissance'   => 'nullable|string|max:255',
            'piece_identite'   => 'required|string|min:8|max:14',
            'email'            => 'required|email',
            'voiture_id'       => 'required|exists:voitures,id',
            'date_debut'       => 'required|date|after_or_equal:today',
            'date_fin'         => 'required|date|after_or_equal:date_debut',
            'tarif_journalier' => 'required|numeric|min:0',
            'type_devis'       => 'required|in:location_jour,location_mois,location_long_terme',
            'methode_paiement' => 'required|in:virement,wave,omoney,especes,carte',
        ]);

        try {
            $user = Auth::user(); // admin ou null

            $isAdmin = $user && (
                $user->is_admin ||
                $user->is_super_admin ||
                $user->is_admin_principal
            );

            $devis = null;
            $password = null;
            $email = $validated['email'];
            $userClientCreated = false;

            DB::transaction(function () use ($validated, $user, $isAdmin, &$devis, &$password, &$userClientCreated) {

                /* ================= CLIENT (avec user_id correct) ================= */

                // 🔍 Cherche le user client par email
                $userClient = User::where('email', $validated['email'])->first();

                // ⚠️ Si pas trouvé, on le crée automatiquement
                if (!$userClient) {
                    $password = 'passer1234'; // Mot de passe sécurisé
                    $userClient = User::create([
                        'name' => $validated['nom'],
                        'email' => $validated['email'],
                        'password' => bcrypt($password),
                    ]);
                    $userClientCreated = true;
                }

                $client = Client::updateOrCreate(
                    ['piece_identite' => $validated['piece_identite']],
                    [
                        'nom'            => $validated['nom'],
                        'email'          => $validated['email'],
                        'telephone'      => $validated['telephone'] ?? null,
                        'date_naissance' => $validated['date_naissance'],
                        'lieu_naissance' => $validated['lieu_naissance'] ?? null,
                        'user_id'        => $userClient->id, // 🔥 IMPORTANT
                    ]
                );

                /* ================= DATES ================= */
                $dateDebut = Carbon::parse($validated['date_debut']);
                $dateFin   = Carbon::parse($validated['date_fin']);
                $jours     = $dateDebut->diffInDays($dateFin) + 1;
                $montant   = $jours * $validated['tarif_journalier'];

                /* ================= VOITURE ================= */
                $voiture = Voiture::lockForUpdate()->findOrFail($validated['voiture_id']);

                $chevauchement = Location::where('voiture_id', $voiture->id)
                    ->where('etat', 'en_cours')
                    ->where(function ($q) use ($dateDebut, $dateFin) {
                        $q->whereBetween('date_debut', [$dateDebut, $dateFin])
                          ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                          ->orWhere(function ($q) use ($dateDebut, $dateFin) {
                              $q->where('date_debut', '<=', $dateDebut)
                                ->where('date_fin', '>=', $dateFin);
                          });
                    })
                    ->exists();

                if ($chevauchement) {
                    throw new \Exception("Cette voiture est déjà louée sur cette période.");
                }

                /* ================= STATUT & CREATEUR ================= */
                $statut    = $isAdmin ? 'accepté' : 'en_attente';
                $createdBy = $isAdmin ? $user->id : null;

                /* ================= DEVIS ================= */
                $devis = Devis::create([
                    'created_by'       => $createdBy,
                    'client_id'        => $client->id,
                    'voiture_id'       => $voiture->id,
                    'date_debut'       => $dateDebut,
                    'date_fin'         => $dateFin,
                    'tarif_journalier' => $validated['tarif_journalier'],
                    'jours'            => $jours,
                    'type_devis'       => $validated['type_devis'],
                    'methode_paiement' => $validated['methode_paiement'],
                    'montant_total'    => $montant,
                    'statut'           => $statut,
                ]);

                $devis->load('client.user');
            });

            /* 🔔 NOTIFICATIONS - ✅ FIX DOUBLONS: UNE SEULE NOTIFICATION ================= */
            
            // ✅ GUEST CRÉE LE DEVIS → NOTIFIER LE PREMIER ADMIN (UNE SEULE FOIS)
            if (!$isAdmin) {
                // Priorité: super_admin > admin_principal > admin normal
                $adminToNotify = User::where('is_super_admin', true)->first()
                    ?? User::where('is_admin_principal', true)->first()
                    ?? User::where('is_admin', true)->first();

                if ($adminToNotify) {
                    $adminToNotify->notify(
                        new DemandeDevisNotification($devis)
                    );
                    
                    Log::info('Devis créé - Notification envoyée à un seul admin', [
                        'devis_id' => $devis->id,
                        'admin_id' => $adminToNotify->id,
                        'admin_name' => $adminToNotify->name
                    ]);
                }
            }

            // ✅ ADMIN CRÉE LE DEVIS → NOTIFIER LE CLIENT (SEULEMENT SI CLIENT A UN USER)
            if ($isAdmin && $devis->client->user) {
                $devis->client->user->notify(
                    new DevisCreeAdminNotification($devis)
                );
            }

            /* 🔔 REDIRECTION AVEC MESSAGE ================= */
            
            // ✅ POUR GUESTS AVEC NOUVEAU COMPTE
            if ($userClientCreated && $password) {
                Log::info('Nouveau compte créé - Affichage message info avec password', [
                    'email' => $email,
                    'userClientCreated' => $userClientCreated,
                    'password' => $password
                ]);
                
                return redirect()->route('devis.create')->with([
                    'success' => '✅ Devis créé avec succès !',
                    'devis_id' => $devis->id,
                    'info' => "
                        <strong>📧 Un compte a été créé pour vous.</strong><br><br>
                        <strong>Identifiants de connexion:</strong><br>
                        <strong>Email:</strong> <code style='background-color: rgba(16, 185, 129, 0.2); padding: 4px 8px; border-radius: 4px; font-weight: bold;'>{$email}</code><br>
                        <strong>Mot de passe:</strong> <code style='background-color: rgba(16, 185, 129, 0.2); padding: 4px 8px; border-radius: 4px; font-weight: bold;'>{$password}</code><br><br>
                        <strong>⚠️ Important:</strong> Modifiez votre mot de passe dès votre première connexion.
                    "
                ]);
            } 
            // ✅ POUR GUESTS AVEC COMPTE EXISTANT
            else if (!$isAdmin && !$userClientCreated) {
                Log::info('Compte existant - Affichage message confirmation', [
                    'email' => $email,
                    'userClientCreated' => $userClientCreated
                ]);
                
                return redirect()->route('devis.create')->with([
                    'success' => '✅ Devis créé avec succès !',
                    'devis_id' => $devis->id,
                    'info' => "
                        <strong>📧 Merci pour votre demande !</strong><br>
                        Votre devis a été reçu et sera traité dans les plus brefs délais.<br>
                        Vous recevrez une notification à l'adresse <strong>{$email}</strong>
                        dès que votre devis sera accepté ou si nous avons besoin de plus d'informations.
                    "
                ]);
            } 
            // ✅ POUR ADMINS
            else {
                Log::info('Admin crée le devis', [
                    'isAdmin' => $isAdmin
                ]);
                
                return redirect()->route('devis.index', ['highlight' => $devis->id])->with([
                    'success' => '✅ Devis créé avec succès !',
                    'devis_id' => $devis->id,
                    'info' => "Devis <strong>#".$devis->id."</strong> créé et accepté automatiquement."
                ]);
            }

        } catch (\Throwable $e) {
            Log::error('Erreur création devis : ' . $e->getMessage(), ['exception' => $e]);
            return back()
                ->withInput()
                ->with('error', '❌ Erreur lors de la création du devis : ' . $e->getMessage());
        }
    }

    /* ================= CONVERT ================= */
    public function convert($id)
    {
        $devis = Devis::with(['client', 'voiture', 'contrat'])->findOrFail($id);

        if ($devis->contrat || $devis->statut !== 'accepté') {
            return back()->with('error', 'Ce devis ne peut pas être converti.');
        }

        $user = Auth::user();
        $client = Client::where('email', $user->email)->first();

        if (!$client || $client->id !== $devis->client_id) {
            return back()->with('error', 'Accès refusé.');
        }

        try {
            $contrat = null;

            DB::transaction(function () use ($devis, &$contrat) {

                do {
                    $reference = 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
                } while (Contrat::where('reference', $reference)->exists());

                $contrat = Contrat::create([
                    'devis_id'         => $devis->id,
                    'created_by'       => $devis->created_by,
                    'client_id'        => $devis->client_id,
                    'voiture_id'       => $devis->voiture_id,
                    'reference'        => $reference,
                    'tarif_journalier' => $devis->tarif_journalier,
                    'jours'            => $devis->jours,
                    'date_debut'       => $devis->date_debut,
                    'date_fin'         => $devis->date_fin,
                    'type_contrat'     => $devis->type_devis,
                    'montant_total'    => $devis->montant_total,
                    'statut'           => 'actif',
                ]);

                Location::create([
                    'contrat_id'       => $contrat->id,
                    'voiture_id'       => $devis->voiture_id,
                    'date_debut'       => $devis->date_debut,
                    'date_fin'         => $devis->date_fin,
                    'tarif_journalier' => $devis->tarif_journalier,
                    'jours'            => $devis->jours,
                    'montant_total'    => $devis->montant_total,
                    'etat'             => 'en_cours',
                ]);

                $devis->voiture->update(['statut' => 'louée']);
            });

            // ✅ Générer PDF après conversion
            $this->generateAndSendPdf($contrat);

            return redirect()->route('devis.index', ['highlight' => $contrat->id])
                ->with('success', '✅ Devis converti avec succès.')
                ->with('devis_id', $contrat->id);

        } catch (\Throwable $e) {
            Log::error('Erreur conversion devis : ' . $e->getMessage());
            return back()->with('error', '❌ Erreur lors de la conversion: ' . $e->getMessage());
        }


        ## 
    }

    /* ================= PDF & EMAIL ================= */
    private function generateAndSendPdf(Contrat $contrat)
    {
        try {
            $contrat->date_debut = Carbon::parse($contrat->date_debut);
            $contrat->date_fin   = Carbon::parse($contrat->date_fin);

            $pdf = Pdf::loadView('pdf.contrat', [
                'contrat' => $contrat,
                'client'  => $contrat->client,
                'voiture' => $contrat->voiture,
            ]);

            $path = "pdf/contrat_{$contrat->reference}.pdf";
            Storage::put($path, $pdf->output());

            try {
                Mail::to($contrat->client->email)->send(new ConfirmationMail($contrat));
            } catch (\Exception $e) {
                Log::warning("Email non envoyé au client ({$contrat->client->email}) : " . $e->getMessage());
            }
        } catch (\Exception $e) {
            Log::warning("Erreur génération PDF : " . $e->getMessage());
        }
    }

    public function show($id)
    {
        $devis = Devis::with(['client', 'voiture', 'contrat'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->is_admin && !$user->is_super_admin && !$user->is_admin_principal) {
            $client = Client::where('email', $user->email)->first();
            if (!$client || $client->id !== $devis->client_id) {
                abort(403);
            }
        }
        return view('devis.show', compact('devis'));
    }   

    /* ================= ACCEPT ================= */
    public function accept($id)
    {
        $devis = Devis::with('client.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->is_admin && !$user->is_super_admin && !$user->is_admin_principal) {
            abort(403);
        }

        if ($devis->statut !== 'en_attente') {
            return back()->with('error', 'Ce devis ne peut plus être accepté.');
        }

        $devis->update(['statut' => 'accepté']);

        // 🔔 Notification temps réel au client
        if ($devis->client && $devis->client->user) {
            $devis->client->user->notify(
                new DevisAccepteNotification($devis)
            );
        }

        return back()->with('success', '✅ Devis accepté avec succès.');
    }

    /* ================= REJECT ================= */
    public function reject($id)
    {
        $devis = Devis::with('client.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->is_admin && !$user->is_super_admin && !$user->is_admin_principal) {
            abort(403);
        }

        if ($devis->statut !== 'en_attente') {
            return back()->with('error', 'Ce devis ne peut plus être refusé.');
        }

        $devis->update(['statut' => 'refusé']);

        // 🔔 Notification temps réel au client
        if ($devis->client && $devis->client->user) {
            $devis->client->user->notify(
                new DevisRefuseNotification($devis)
            );
        }

        return back()->with('success', '❌ Devis refusé avec succès.');
    }

    /* ================= DESTROY ================= */
    public function destroy($id)
    {
        $devis = Devis::findOrFail($id);
        $user = Auth::user();

        if (!$user->is_admin && !$user->is_super_admin && !$user->is_admin_principal) {
            abort(403, 'Accès refusé.');
        }

        try {
            $devis->delete();

            return redirect()->route('devis.index')
                ->with('success', '✅ Devis supprimé avec succès.');

        } catch (\Throwable $e) {
            Log::error('Erreur suppression devis : ' . $e->getMessage());
            return back()->with('error', '❌ Erreur lors de la suppression du devis.');
        }
    }

    private function validatedPaymentPreview(Request $request): array
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:100',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email',
            'client_name' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
        ]);

        $validated['amount'] = (int) round((float) $validated['amount']);
        $validated['telephone'] = $this->normalizeMobileNumber($validated['telephone'] ?? null);
        $validated['reference'] = $validated['reference'] ?: 'DEVIS-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

        return $validated;
    }

    private function buildOrangeMoneyLaunchUrl(array $payment): string
    {
        $template = config('services.orange_money.checkout_url')
            ?: config('services.orange_money.app_url', 'tel:*144%23');

        return strtr($template, [
            '{amount}' => (string) $payment['amount'],
            '{currency}' => 'XOF',
            '{reference}' => rawurlencode($payment['reference']),
            '{phone}' => rawurlencode($payment['telephone'] ?? ''),
            '{email}' => rawurlencode($payment['email'] ?? ''),
            '{client_name}' => rawurlencode($payment['client_name'] ?? ''),
        ]);
    }

    private function normalizeMobileNumber(?string $telephone): ?string
    {
        if (!$telephone) {
            return null;
        }

        $normalized = preg_replace('/\D+/', '', $telephone);

        if (!$normalized) {
            return null;
        }

        if (str_starts_with($normalized, '00')) {
            $normalized = substr($normalized, 2);
        }

        if (str_starts_with($normalized, '221')) {
            return $normalized;
        }

        if (strlen($normalized) === 9) {
            return '221' . $normalized;
        }

        return $normalized;
    }
}

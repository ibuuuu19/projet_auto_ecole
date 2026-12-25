<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $factures = Facture::with('client')
            ->orderByDesc('date_facture')
            ->orderByDesc('id')
            ->paginate(15);

        return view('factures.index', compact('factures'));
    }

    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        $clients = Client::orderBy('nom')->get(['id', 'nom', 'telephone']);

        return view('factures.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'client_nom' => ['nullable', 'string', 'max:255', 'required_without:client_id'],
            'client_telephone' => ['nullable', 'string', 'max:50'],
            'date_facture' => ['required', 'date'],
            'mode_paiement' => ['nullable', 'string', 'max:50'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.designation' => ['required', 'string', 'max:255'],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
        ]);

        $client = isset($validated['client_id'])
            ? Client::findOrFail($validated['client_id'])
            : null;

        $lignes = collect($validated['lignes'])->map(function (array $ligne): array {
            $quantite = round((float) $ligne['quantite'], 2);
            $prixUnitaire = round((float) $ligne['prix_unitaire'], 2);

            return [
                'designation' => $ligne['designation'],
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'montant' => round($quantite * $prixUnitaire, 2),
            ];
        });

        $facture = DB::transaction(function () use ($request, $validated, $client, $lignes) {
            $facture = Facture::create([
                'numero' => $this->nextNumber(),
                'client_id' => $client?->id,
                'created_by' => $request->user()->id,
                'client_nom' => $client?->nom ?? $validated['client_nom'],
                'client_telephone' => $client?->telephone ?? ($validated['client_telephone'] ?? null),
                'date_facture' => $validated['date_facture'],
                'mode_paiement' => $validated['mode_paiement'] ?? null,
                'statut' => 'emise',
                'montant_total' => $lignes->sum('montant'),
            ]);

            $facture->lignes()->createMany($lignes->all());

            return $facture;
        });

        return redirect()
            ->route('factures.show', $facture)
            ->with('success', 'La facture a été créée avec succès.');
    }

    public function show(Request $request, Facture $facture)
    {
        $this->ensureAdmin($request);

        $facture->load(['client', 'creator', 'lignes']);

        return view('factures.show', compact('facture'));
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAnyAdmin(), 403, 'Accès réservé aux administrateurs.');
    }

    private function nextNumber(): string
    {
        $prefix = 'FAC-' . now()->format('Y') . '-';
        $lastNumber = Facture::query()
            ->where('numero', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('numero');

        $sequence = $lastNumber
            ? ((int) substr($lastNumber, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}

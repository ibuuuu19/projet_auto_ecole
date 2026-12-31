<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class VoitureController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show', 'ficheTechnique', 'voituresDisponibles', 'voituresLouees', 'voituresMaintenance']);
    }

    /* ==========================
       INDEX – toutes les voitures
    =========================== */
    public function index(Request $request)
{
    $query = Voiture::query();

    // Charger les locations (utile pour afficher le badge)
    $query->with('locations');

    // 
    if ($request->boolean('rented')) {
        $query->whereHas('locations', function ($q) {
            $q->whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now());
        });
    }

    // Pagination
    $voitures = $query->latest()->paginate(10)->withQueryString();

    return view('voitures.index', compact('voitures'));
}


    /* ==========================
       SHOW – fiche voiture
    =========================== */
    public function show($id)
    {
        $voiture = Voiture::findOrFail($id);
        return view('voitures.show', compact('voiture'));
    }

    /* ==========================
       CREATE – formulaire
    =========================== */
    public function create()
    {
        return view('voitures.create');
    }

    /* ==========================
       STORE – ajouter une voiture
    =========================== */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'annee' => 'required|integer|min:2000|max:' . date('Y'),
            'kilometrage' => 'nullable|integer|min:0',
            'couleur' => 'required|string|max:255',
            'puissance' => 'required|integer|min:0',
            'transmission' => 'required|in:automatique,manuelle',
            'places' => 'required|integer|in:2,4,5,7',
            'immatriculation' => 'required|string|unique:voitures,immatriculation',
            'carburant' => 'required|in:super,gasoil',
            'statut' => 'required|in:disponible,louée,maintenance,indisponible',
            'tarif_journalier' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'etat_general' => 'required|in:Excellent,Bon,Moyen,Mauvais',
            'derniere_revision' => 'required|date',
        ]);

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->hashName();
            $request->file('image')->move(public_path('images/voitures'), $filename);
            $validatedData['image'] = 'images/voitures/' . $filename;
        }

        Voiture::create($validatedData);

        return redirect()->route('voitures.index')
            ->with('success', "La voiture {$request->marque} {$request->modele} a été ajoutée avec succès.");
    }

    /* ==========================
       EDIT – formulaire édition
    =========================== */
    public function edit($id)
    {
        $voiture = Voiture::findOrFail($id);
        return view('voitures.edit', compact('voiture'));
    }

    /* ==========================
       UPDATE – mise à jour
    =========================== */
    public function update(Request $request, $id)
    {
        $voiture = Voiture::findOrFail($id);

        $validatedData = $request->validate([
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'annee' => 'required|integer|min:2000|max:' . date('Y'),
            'kilometrage' => 'nullable|integer|min:0',
            'couleur' => 'required|string|max:255',
            'puissance' => 'required|integer|min:0',
            'transmission' => 'required|in:automatique,manuelle',
            'places' => 'required|integer|in:2,4,5,7',
            'immatriculation' => 'required|string|unique:voitures,immatriculation,' . $id,
            'carburant' => 'required|in:super,gasoil',
            'statut' => 'required|in:disponible,louée,maintenance',
            'tarif_journalier' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'etat_general' => 'required|in:Excellent,Bon,Moyen,Mauvais',
            'derniere_revision' => 'required|date',
        ]);

        // Gestion de l'image
        if ($request->hasFile('image')) {
            if ($voiture->image && file_exists(public_path($voiture->image))) {
                unlink(public_path($voiture->image));
            }
            $filename = $request->file('image')->hashName();
            $request->file('image')->move(public_path('images/voitures'), $filename);
            $validatedData['image'] = 'images/voitures/' . $filename;
        }

        $voiture->update($validatedData);

        return redirect()->route('voitures.index')
            ->with('success', "La voiture {$voiture->marque} {$voiture->modele} a été mise à jour avec succès.");
    }

    /* ==========================
       DESTROY – suppression
    =========================== */
    public function destroy($id)
    {
        $voiture = Voiture::findOrFail($id);

        if ($voiture->statutReel() === 'louée') {
            return back()->with('error', 'Impossible de supprimer une voiture louée.');
        }

        if ($voiture->image && file_exists(public_path($voiture->image))) {
            unlink(public_path($voiture->image));
        }

        $voiture->delete();

        return redirect()->route('voitures.index')
            ->with('success', "Voiture supprimée avec succès.");
    }

    /* ==========================
       FILTRES PAR STATUT REEL
    =========================== */
    public function voituresDisponibles()
    {
        $voitures = Voiture::with('locations')->get()
            ->filter(fn($v) => $v->statutReel() === 'disponible');
        return view('voitures.disponibles', compact('voitures'));
    }

    public function voituresLouees()
    {
        $voitures = Voiture::with('locations')->get()
            ->filter(fn($v) => $v->statutReel() === 'louée');
        return view('voitures.louees', compact('voitures'));
    }

    public function voituresMaintenance()
    {
        $voitures = Voiture::with('locations')->get()
            ->filter(fn($v) => $v->statutReel() === 'maintenance');
        return view('voitures.maintenance', compact('voitures'));
    }

    /* ==========================
       FICHE TECHNIQUE
    =========================== */
    public function ficheTechnique($id)
    {
        $voiture = Voiture::findOrFail($id);
        return view('voitures.fiche_technique', compact('voiture'));
    }
}

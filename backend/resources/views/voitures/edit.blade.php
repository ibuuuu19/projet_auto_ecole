@extends('layouts.app')

@section('title', 'Modifier le véhicule')

@section('content')

<div class="min-h-screen bg-gray-50/50 py-12 px-4 sm:px-6 lg:px-8">
<div class="max-w-5xl mx-auto">
<!-- En-tête -->
<div class="mb-10 text-center">
<div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-2xl shadow-lg mb-4 transform rotate-3 hover:rotate-0 transition-transform duration-300">
<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
</svg>
</div>
<h1 class="text-4xl font-black text-gray-900 tracking-tight">Modifier le Véhicule</h1>
<p class="mt-2 text-gray-500 font-medium text-lg italic">
Révision de : <span class="text-indigo-600 font-bold">{{ $voiture->marque }} {{ $voiture->modele }}</span>
</p>
</div>

    @if($errors->any())
    <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-6 rounded-xl shadow-sm">
        <div class="flex">
            <div class="ml-3">
                <h3 class="text-sm font-bold text-red-800 uppercase tracking-wider">Erreurs de validation</h3>
                <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.voitures.update', $voiture->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Corps Principal -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Section Identité -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center mb-6 space-x-3 border-b border-gray-50 pb-4">
                        <span class="p-2 bg-blue-50 rounded-lg text-blue-600 font-bold text-xs uppercase">Édition</span>
                        <h2 class="text-xl font-bold text-gray-800">Détails du Modèle</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Marque</label>
                            <input type="text" name="marque" value="{{ old('marque', $voiture->marque) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Modèle</label>
                            <input type="text" name="modele" value="{{ old('modele', $voiture->modele) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Immatriculation</label>
                            <input type="text" name="immatriculation" value="{{ 'immatriculation', $voiture->immatriculation }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Couleur</label>
                            <input type="text" name="couleur" value="{{ old('couleur', $voiture->couleur) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        <div class="md:col-span-2 space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Description</label>
                            <textarea name="description" rows="4" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">{{ old('description', $voiture->description) }}</textarea>
                        </div>


                    </div>
                </div>

                <!-- Section Technique -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center mb-6 space-x-3 border-b border-gray-50 pb-4">
                        <span class="p-2 bg-indigo-50 rounded-lg text-indigo-600 font-bold text-xs uppercase">Fiche Tech</span>
                        <h2 class="text-xl font-bold text-gray-800">Spécifications</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Puissance (CV)</label>
                            <input type="number" name="puissance" value="{{ old('puissance', $voiture->puissance) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                    
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Dernière révision</label>
                            <input type="date" name="derniere_revision" value="{{ old('derniere_revision', $voiture->derniere_revision) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Année</label>
                            <input type="number" name="annee" value="{{ old('annee', $voiture->annee) }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Kilométrage</label>
                            <input type="number" name="kilometrage" value="{{'kilometrage', $voiture->kilometrage }}" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                        </div>
                        
                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Transmission</label>
                            <select name="transmission" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                               <option value="automatique" {{ $voiture->transmission == 'automatique' ? 'selected' : '' }}>Automatique</option> 
                               <option value="manuelle" {{ $voiture->transmission == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">Nombre de Places</label>
                            <select name="places" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                                @foreach([2, 4, 5, 7] as $nb)
                                    <option value="{{ $nb }}" {{ $voiture->places == $nb ? 'selected' : '' }}>{{ $nb }} Places</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-bold text-gray-700">État Général</label>
                            <select name="etat_general" class="w-full bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 py-3">
                                @foreach(['Excellent', 'Bon', 'Moyen', 'Mauvais'] as $etat)
                                    <option value="{{ $etat }}" {{ $voiture->etat_general == $etat ? 'selected' : '' }}>{{ $etat }}</option>
                                @endforeach
                            </select>
                            
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Latérale -->
            <div class="space-y-8">
                <!-- Aperçu Image Actuelle -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 text-center">
                    <h3 class="text-sm font-black text-gray-800 mb-4 uppercase tracking-widest italic">Visuel Actuel</h3>
                    <div class="mb-6 group relative">
                        @if($voiture->image)
                            <img src="{{ asset('storage/images' . $voiture->image) }}" class="rounded-2xl w-full h-48 object-cover shadow-lg border border-gray-100" alt="Véhicule">
                            <div class="space-y-2">
                                <div class="mx-auto h-12 w-12 text-gray-400 group-hover:text-purple-500 transition-colors">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </div>
                                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Cliquez pour téléverser une nouvelle image</p>
                                <p class="text-xs text-gray-400 italic">PNG, JPG up to 10MB</p>
                            </div>
                        @else
                            <div class="w-full h-48 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">Pas d'image</div>
                        @endif
                    </div>
                    <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>

                <!-- Paramètres de Statut & Prix -->
                <div class="bg-slate-900 rounded-3xl shadow-xl p-8 text-white">
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Tarif Journalier (FCFA)</label>
                            <input type="number" name="tarif_journalier" value="{{ old('tarif_journalier', $voiture->tarif_journalier) }}" class="w-full bg-white/10 border-0 rounded-xl focus:ring-2 focus:ring-blue-400 text-white py-3">
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Disponibilité</label>
                            <select name="statut" class="w-full bg-white/10 border-0 rounded-xl focus:ring-2 focus:ring-blue-400 py-3 text-white">
                                <option value="disponible" {{ $voiture->statut == 'disponible' ? 'selected' : '' }} class="text-black">Disponible</option>
                                <option value="louée" {{ $voiture->statut == 'louée' ? 'selected' : '' }} class="text-black">Louée</option>
                                <option value="maintenance" {{ $voiture->statut == 'maintenance' ? 'selected' : '' }} class="text-black">Maintenance</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase">Carburant</label>
                            <select name="carburant" class="w-full bg-white/10 border-0 rounded-xl focus:ring-2 focus:ring-blue-400 py-3 text-white">
                                <option value="super" {{ $voiture->carburant == 'super' ? 'selected' : '' }} class="text-black">Super / Essence</option>
                                <option value="diesel" {{ $voiture->carburant == 'gasoil' ? 'selected' : '' }} class="text-black">Diesel / Gasoil</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-12 bg-white/50 backdrop-blur-sm p-6 rounded-2xl border border-white">
            <a href="{{ route('voitures.index') }}" class="px-8 py-3 text-gray-500 font-bold hover:text-gray-900 transition-colors">
                Annuler les changements
            </a>
            <button type="submit" class="px-12 py-4 bg-indigo-600 text-white font-black rounded-xl shadow-lg hover:bg-indigo-700 hover:shadow-indigo-200 transition-all transform hover:-translate-y-1">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>


</div>

@endsection
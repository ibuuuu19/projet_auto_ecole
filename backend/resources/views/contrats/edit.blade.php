@extends('layouts.app')

@section('title', 'Modifier contrat')

@section('content')
<div class="relative min-h-screen overflow-x-hidden
            bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100
            dark:from-gray-950 dark:via-indigo-950 dark:to-black
            py-16 px-4">

    <div class="max-w-4xl mx-auto">

        <header class="mb-12 text-center">
            <h1 class="text-4xl sm:text-5xl font-black
                       bg-gradient-to-r from-indigo-600 to-purple-600
                       bg-clip-text text-transparent">
                ✏️ Modifier le contrat
            </h1>
            <p class="mt-3 text-gray-700 dark:text-gray-400 text-lg">
                Mettre à jour les informations du client et du contrat
            </p>
        </header>

        <form method="POST" action="{{ route('contrats.update', $contrat) }}" class="space-y-12 p-8
                    bg-white/70 dark:bg-gray-900/70 backdrop-blur-xl
                    shadow-2xl rounded-3xl border border-white/30 dark:border-gray-700">
            @csrf
            @method('PUT')
 
            {{-- CLIENT --}}
            <section class="space-y-6">
                <span class="inline-block px-4 py-1 rounded-full bg-indigo-600 text-white font-semibold shadow-lg">
                    👤 Client
                </span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300">Nom complet</label>
                        <input name="nom" value="{{ $contrat->client->nom }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-indigo-500/40">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300">Email</label>
                        <input name="email" type="email" value="{{ $contrat->client->email }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-indigo-500/40">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300">Pièce d'identité</label>
                        <input name="piece_identite" value="{{ $contrat->client->piece_identite }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-indigo-500/40">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300">Téléphone</label>
                        <input name="telephone" value="{{ $contrat->client->telephone }}" 
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-indigo-500/40">
                    </div>
                </div>
            </section>

            {{-- VOITURE --}}
            <section class="space-y-6">
                <span class="inline-block px-4 py-1 rounded-full bg-purple-600 text-white font-semibold shadow-lg">
                    🚗 Véhicule
                </span>
                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-300">Voiture</label>
                    <select name="voiture_id" class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-purple-500/40">
                        @foreach($voitures as $v)
                            <option value="{{ $v->id }}" {{ $v->id == $contrat->voiture_id ? 'selected' : '' }}>
                                {{ $v->marque }} {{ $v->modele }} ({{ $v->immatriculation }}) - {{ number_format($v->tarif_journalier,0,' ',' ') }} FCFA/j
                            </option>
                        @endforeach
                    </select>
                </div>
            </section>

            {{-- PERIODE --}}
            <section class="space-y-6">
                <span class="inline-block px-4 py-1 rounded-full bg-yellow-500 text-white font-semibold shadow-lg">
                    📅 Période
                </span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label>Date début</label>
                        <input type="date" name="date_debut" value="{{ $contrat->date_debut->format('Y-m-d') }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-yellow-500/40">
                    </div>
                    <div>
                        <label>Date fin</label>
                        <input type="date" name="date_fin" value="{{ $contrat->date_fin->format('Y-m-d') }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-yellow-500/40">
                    </div>
                </div>
            </section>

            {{-- TARIFICATION --}}
            <section class="space-y-6">
                <span class="inline-block px-4 py-1 rounded-full bg-green-600 text-white font-semibold shadow-lg">
                    💰 Tarification
                </span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label>Tarif journalier</label>
                        <input name="tarif_journalier" value="{{ $contrat->tarif_journalier }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-gray-100 dark:bg-gray-800 font-bold text-green-600 border border-gray-300 dark:border-gray-600">
                    </div>
                    <div>
                        <label>Montant total</label>
                        <input name="montant_total" value="{{ $contrat->montant_total }}" required
                               class="mt-2 block w-full rounded-xl p-3 bg-gray-100 dark:bg-gray-800 font-bold text-green-600 border border-gray-300 dark:border-gray-600">
                    </div>
                </div>
            </section>

            {{-- TYPE CONTRAT --}}
            <section class="space-y-6">
                <label>Type de contrat</label>
                <select name="type_contrat" class="mt-2 block w-full rounded-xl p-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:ring-4 focus:ring-indigo-500/40">
                    @foreach(['location_jour','location_mois','location_long_terme'] as $type)
                        <option value="{{ $type }}" {{ $contrat->type_contrat == $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$type)) }}
                        </option>
                    @endforeach
                </select>
            </section>

            {{-- BOUTONS --}}
            @auth
                @if(auth()->user()->is_admin)
                    <div class="flex justify-end gap-4 mt-8">
                        <a href="{{ route('contrats.index') }}"
                           class="px-6 py-3 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-semibold hover:scale-105 transition transform">
                            Annuler
                        </a>
                        <button type="submit"
                                class="px-8 py-3 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold shadow-xl hover:scale-110 transition transform">
                            💾 Mettre à jour
                        </button>
                    </div>
                @else
                    <div class="mt-4 p-4 bg-red-100 text-red-700 rounded-xl">
                        ⛔ Seuls les administrateurs peuvent modifier ce contrat.
                    </div>
                @endif
            @endauth

        </form>
    </div>
</div>
@endsection

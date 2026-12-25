@extends('layouts.app')

@section('title', __('devis.summary_title'))

@section('content')
<div class="max-w-4xl mx-auto py-20 px-4 sm:px-6 lg:px-8 space-y-10">

    <h1 class="text-4xl font-extrabold text-indigo-900 dark:text-indigo-100 text-center mb-12">
        {{ __('devis.summary_title') }}
    </h1>

    {{-- CLIENT INFO --}}
    <section class="p-8 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 transition hover:shadow-indigo-500/30">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-gray-200">{{ __('devis.client_info') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300">
            <p><strong>{{ __('devis.name') }}:</strong> {{ $contrat->client->nom }}</p>
            <p><strong>{{ __('devis.email') }}:</strong> {{ $contrat->client->email }}</p>
            <p><strong>{{ __('devis.identity') }}:</strong> {{ $contrat->client->piece_identite }}</p>
            <p><strong>{{ __('devis.phone') }}:</strong> {{ $contrat->client->telephone ?? '-' }}</p>
            @if($contrat->client->date_naissance)
            <p><strong>{{ __('devis.birth_date') }}:</strong> {{ \Carbon\Carbon::parse($contrat->client->date_naissance)->format('d/m/Y') }}</p>
            @endif
            @if($contrat->client->lieu_naissance)
            <p><strong>{{ __('devis.birth_place') }}:</strong> {{ $contrat->client->lieu_naissance }}</p>
            @endif
        </div>
    </section>

    {{-- RENTAL DETAILS --}}
    <section class="p-8 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 transition hover:shadow-green-500/30">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-gray-200">{{ __('devis.rental_details') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300">
            <p><strong>{{ __('devis.vehicle') }}:</strong> {{ $contrat->voiture->marque }} {{ $contrat->voiture->modele }} ({{ $contrat->voiture->couleur }})</p>
            <p><strong>{{ __('devis.daily_price') }}:</strong> {{ number_format($contrat->tarif_journalier,0,',',' ') }} FCFA</p>
            <p><strong>{{ __('devis.start_date') }}:</strong> {{ \Carbon\Carbon::parse($contrat->date_debut)->format('d/m/Y') }}</p>
            <p><strong>{{ __('devis.end_date') }}:</strong> {{ \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') }}</p>
            <p><strong>{{ __('devis.duration') }}:</strong> {{ $contrat->jours }} {{ __('devis.days') }}</p>
            <p><strong>{{ __('devis.total') }}:</strong> {{ number_format($contrat->montant_total,0,',',' ') }} FCFA</p>
            <p><strong>{{ __('devis.contract_type') }}:</strong> {{ ucfirst(str_replace('_',' ',$contrat->type_contrat)) }}</p>
        </div>
    </section>

    {{-- REGISTER PROMPT --}}
    <section class="p-8 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 transition hover:shadow-purple-500/30">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-gray-200">{{ __('devis.register_prompt') }}</h2>
        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="email" value="{{ $contrat->client->email }}">

            <div>
                <label class="block mb-2 font-medium text-gray-700 dark:text-gray-200">{{ __('auth.register.name') }}</label>
                <input type="text" name="name" value="{{ $contrat->client->nom }}" class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 transition" required>
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700 dark:text-gray-200">{{ __('auth.register.password') }}</label>
                <input type="password" name="password" class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 transition" required>
            </div>

            <button type="submit"
                class="w-full md:w-auto px-12 py-4 rounded-full font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 shadow-lg hover:scale-105 transition transform">
                {{ __('devis.register') }}
            </button>
        </form>
    </section>
</div>
@endsection

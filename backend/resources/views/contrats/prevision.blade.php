@extends('layouts.app')

@section('title', 'Prévisions de Location')

@section('content')

<div class="w-full max-w-4xl bg-white rounded-xl shadow-2xl p-8 mx-auto mt-10 border border-gray-100">
<h1 class="text-4xl font-extrabold text-gray-800 text-center mb-2">Prévisions de location</h1>
<p class="text-xl text-gray-600 text-center mb-6 border-b pb-4">
Analyse des retours et revenus prévus sur les {{ $horizon }} prochains jours.
</p>

{{-- Indicateur du revenu total prévu --}}
<div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl shadow-lg mb-8 flex justify-between items-center transform hover:scale-[1.01] transition-transform duration-300">
    <h2 class="text-2xl font-bold text-green-800">Revenu total prévu :</h2>
    <span class="text-4xl font-extrabold text-green-700 tracking-wider">
        {{ number_format($total, 0, ',', ' ') }} FCFA
    </span>
</div>

{{-- Formulaire pour ajuster l'horizon --}}
<div class="mb-10 p-4 bg-white rounded-lg border border-gray-200">
    {{-- Assurez-vous que cette route existe (ex: previsions.prevision) --}}
    <form action="{{ route('previsions.prevision') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
        <label for="horizon" class="text-gray-700 font-medium whitespace-nowrap text-lg">Horizon de prévision (en jours) :</label>
        <input 
            type="number" 
            name="horizon" 
            id="horizon" 
            value="{{ $horizon }}" 
            min="1" 
            max="365" 
            required
            class="form-input rounded-xl shadow-inner border-gray-300 w-full sm:w-32 p-3 border focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out text-center"
        >
        <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-xl shadow-md hover:bg-blue-700 transition-colors duration-200 w-full sm:w-auto transform hover:scale-105">
            Mettre à jour
        </button>
    </form>
</div>

<h2 class="text-2xl font-bold text-gray-800 mb-5 border-b pb-2">Détails des locations en fin de contrat :</h2>
@if($contrats->isEmpty())
    <div class="text-center p-8 bg-yellow-50 border border-yellow-200 rounded-xl shadow-inner">
        <p class="text-xl text-yellow-700 font-semibold">
            <i class="fas fa-exclamation-triangle mr-2"></i> 
            Aucune location ne se termine dans l'horizon de **{{ $horizon }}** jours sélectionné.
        </p>
    </div>
@else
    <ul class="space-y-4">
        @foreach($contrats as $contrat)
            <li class="bg-white p-6 rounded-xl shadow-md flex flex-col md:flex-row justify-between items-start md:items-center border border-gray-100 transition-all duration-300 hover:shadow-lg hover:bg-gray-50">
                
                {{-- Informations sur la Voiture --}}
                <div class="mb-3 md:mb-0 md:w-1/2">
                    <p class="text-xl font-bold text-indigo-700">
                        <i class="fas fa-car mr-2"></i> {{ $contrat->voiture->marque }} {{ $contrat->voiture->modele }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Plaque : <span class="font-mono text-gray-700">{{ $contrat->voiture->immatriculation }}</span>
                    </p>
                </div>

                {{-- Détails de la Location --}}
                <div class="md:w-1/2 text-left md:text-right space-y-1">
                    <p class="text-lg text-gray-700">
                        Durée : <span class="font-semibold text-gray-800">{{ $contrat->jours }} jours</span>
                    </p>
                    <p class="text-lg text-gray-700">
                        Retour prévu : 
                        @if($contrat->date_fin)
                            <span class="font-bold text-red-500">{{ $contrat->date_fin->format('d/m/Y') }}</span>
                        @else
                            <span class="font-bold text-red-500">Date inconnue</span>
                        @endif
                    </p>
                    <p class="text-xl font-bold text-green-600">
                        Montant : 
                        <span class="text-green-700">{{ number_format($contrat->tarif_total, 0, ',', ' ') }} FCFA</span>
                    </p>
                </div>
            </li>
        @endforeach
    </ul>
@endif

<div class="mt-10 text-center border-t pt-6">
    {{-- Assurez-vous que cette route existe (ex: previsions.index) --}}
    <a href="{{ route('previsions.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-lg transition-colors duration-200 flex items-center justify-center">
        <i class="fas fa-arrow-left mr-2"></i> Retour à la liste complète des voitures
    </a>
</div>


</div>

@endsection
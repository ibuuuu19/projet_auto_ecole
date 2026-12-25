@extends('layouts.app')

@section('title', __('voitures.title_add'))

@section('content')

<style>
    .car-image {
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    backface-visibility: hidden;
    transform: translateZ(0);
}

</style>
<div class="relative min-h-screen overflow-x-hidden
            bg-gradient-to-br from-gray-100 via-purple-50 to-gray-200
            dark:from-gray-950 dark:via-purple-950 dark:to-black
            py-14 px-4">

<div class="max-w-5xl mx-auto">

<!-- ================= HEADER ================= -->
<div class="mb-12 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16
                bg-gradient-to-tr from-purple-600 to-indigo-600
                rounded-2xl shadow-xl mb-4
                transform -rotate-3 hover:rotate-0 transition">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
    </div>

    <h1 class="text-4xl font-black tracking-tight
               text-gray-900 dark:text-gray-100">
        {{ __('voitures.title_add') }}
    </h1>

    <p class="mt-2 text-lg font-medium
              text-gray-500 dark:text-gray-400">
        {{ __('voitures.subtitle') }}
    </p>
</div>

<!-- ================= ERRORS ================= -->
@if($errors->any())
<div class="mb-8 bg-red-50 dark:bg-red-950/40
            border-l-4 border-red-500 p-6 rounded-xl">
    <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.voitures.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

<!-- ================= MAIN ================= -->
<div class="lg:col-span-2 space-y-8">

<!-- IDENTITÉ -->
<div class="bg-white/80 dark:bg-gray-900/70
            backdrop-blur-xl rounded-3xl
            border border-gray-100 dark:border-gray-800
            p-8 shadow-sm hover:shadow-md transition">

    <div class="flex items-center gap-3 mb-6 border-b pb-4
                border-gray-100 dark:border-gray-800">
        <span class="px-3 py-1 text-sm font-black rounded-lg
                     bg-purple-100 text-purple-700
                     dark:bg-purple-900 dark:text-purple-200">
            01
        </span>
        <h2 class="text-xl font-bold italic
                   text-gray-800 dark:text-gray-200">
            {{ __('voitures.sections.identity') }}
        </h2>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @include('components.form-group', ['name'=>'marque','label'=>__('voitures.fields.brand')])
        @include('components.form-group', ['name'=>'modele','label'=>__('voitures.fields.model')])
        @include('components.form-group', ['name'=>'immatriculation','label'=>__('voitures.fields.plate')])
        @include('components.form-group', ['name'=>'couleur','label'=>__('voitures.fields.color')])
        <div class="md:col-span-2">
            @include('components.form-group', ['name'=>'description','label'=>__('voitures.fields.description')])
        </div>
    </div>
</div>

<!-- TECHNIQUE -->
<div class="bg-white/80 dark:bg-gray-900/70
            backdrop-blur-xl rounded-3xl
            border border-gray-100 dark:border-gray-800
            p-8 shadow-sm hover:shadow-md transition">

    <div class="flex items-center gap-3 mb-6 border-b pb-4
                border-gray-100 dark:border-gray-800">
        <span class="px-3 py-1 text-sm font-black rounded-lg
                     bg-indigo-100 text-indigo-700
                     dark:bg-indigo-900 dark:text-indigo-200">
            02
        </span>
        <h2 class="text-xl font-bold italic
                   text-gray-800 dark:text-gray-200">
            {{ __('voitures.sections.technical') }}
        </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        @include('components.form-group', ['name'=>'puissance','label'=>__('voitures.fields.power'),'type'=>'number'])
        @include('components.form-group', ['name'=>'annee','label'=>__('voitures.fields.year'),'type'=>'number'])
        @include('components.form-group', ['name'=>'kilometrage','label'=>__('voitures.fields.mileage'),'type'=>'number'])

        <!-- TRANSMISSION -->
        <div>
            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300">
                {{ __('voitures.fields.transmission') }}
            </label>
            <select name="transmission"
                    class="w-full bg-gray-50 dark:bg-gray-800
                           text-gray-900 dark:text-gray-100
                           rounded-xl py-3 focus:ring-2 focus:ring-purple-500">
                <option value="manuelle">Manuelle</option>
                <option value="automatique">Automatique</option>
            </select>
        </div>

        <!-- PLACES -->
        <div>
            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300">
                {{ __('voitures.fields.seats') }}
            </label>
            <select name="places"
                    class="w-full bg-gray-50 dark:bg-gray-800
                           text-gray-900 dark:text-gray-100
                           rounded-xl py-3">
                <option value="2">2</option>
                <option value="4">4</option>
                <option value="5" selected>5</option>
                <option value="7">7</option>
            </select>
        </div>

        <!-- ÉTAT -->
        <div>
            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300">
                {{ __('voitures.fields.condition') }}
            </label>
            <select name="etat_general"
                    class="w-full bg-gray-50 dark:bg-gray-800
                           text-gray-900 dark:text-gray-100
                           rounded-xl py-3">
                <option>Excellent</option>
                <option>Bon</option>
                <option>Moyen</option>
                <option>Mauvais</option>
            </select>
        </div>

    </div>
</div>
</div>

<!-- ================= SIDEBAR ================= -->
<div class="space-y-8">

<!-- IMAGE -->
<div class="bg-white/80 dark:bg-gray-900/70
            backdrop-blur-xl rounded-3xl p-8
            border border-gray-100 dark:border-gray-800
            shadow-sm hover:shadow-md transition">

    <h3 class="font-bold mb-4 text-gray-800 dark:text-gray-200">
        {{ __('voitures.sections.media') }}
    </h3>

    <input type="file" name="image"
           class="block w-full text-sm
                  text-gray-500 dark:text-gray-400
                  file:mr-4 file:rounded-xl
                  file:border-0 file:bg-purple-600
                  file:px-4 file:py-2
                  file:text-white file:font-bold
                  hover:file:bg-purple-700 ">
</div>

<!-- GESTION -->
<div class="bg-gradient-to-br from-gray-900 to-gray-800
            dark:from-black dark:to-gray-900
            rounded-3xl p-8 shadow-2xl text-black space-y-6  ">

    <h3 class="text-xs uppercase text-white tracking-widest opacity-70 ">
        {{ __('voitures.sections.management') }}
    </h3>

    @include('components.form-group', ['name'=>'tarif_journalier','label'=>__('voitures.fields.price'),'type'=>'number','dark'=>true])
    @include('components.form-group', ['name'=>'derniere_revision','label'=>__('voitures.fields.revision'),'type'=>'date','dark'=>true])

    <!-- STATUT -->
    <div>
        <label class="block text-xs text-white font-bold uppercase opacity-60 mb-2">
            {{ __('voitures.fields.status') }}
        </label>
        <select name="statut"
                class="w-full bg-gray border-b border-white/30
                       py-2 focus:border-white focus:ring-0 ">
            <option value="disponible">Disponible</option>
            <option value="louée">Louée</option>
            <option value="maintenance">Maintenance</option>
        </select>
    </div>

    <!-- CARBURANT -->
    <div>
        <label class="block text-xs text-white font-bold uppercase opacity-60 mb-2">
            {{ __('voitures.fields.fuel') }}
        </label>
        <select name="carburant"
                class="w-full bg-gray border-b border-white/30
                       py-2 focus:border-white focus:ring-0">
            <option value="super">Super / Essence</option>
            <option value="gasoil">Gasoil / Diesel</option>
        </select>
    </div>
</div>
</div>
</div>

<!-- ================= FOOTER ================= -->
<div class="sticky bottom-6 mt-12">
    <div class="bg-white/80 dark:bg-gray-900/80
                backdrop-blur-xl
                border border-white/40 dark:border-gray-800
                rounded-2xl shadow-xl
                p-4 flex justify-between items-center">

        <a href="{{ route('voitures.index') }}"
           class="px-6 py-3 font-bold
                  text-gray-600 dark:text-gray-400
                  hover:text-gray-900 dark:hover:text-white transition">
            {{ __('voitures.actions.cancel') }}
        </a>

        <button type="submit"
                class="px-10 py-4 rounded-xl
                       bg-gradient-to-r from-purple-600 to-indigo-600
                       text-white font-black tracking-wide
                       shadow-lg shadow-purple-400/30
                       hover:scale-105 transition">
            {{ __('voitures.actions.save') }}
        </button>
    </div>
</div>

</form>
</div>
</div>
@endsection

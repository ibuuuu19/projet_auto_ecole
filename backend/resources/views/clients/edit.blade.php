@extends('layouts.app')

@section('title', __('client_edit.title') . ' · ' . $client->nom)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50 dark:from-gray-900 dark:to-indigo-950 py-12 px-4">
    <div class="max-w-2xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-extrabold text-indigo-700 dark:text-indigo-400 tracking-tight">
                {{ __('client_edit.title') }}
            </h1>
            <p class="mt-2 text-gray-600 dark:text-gray-300 text-lg">
                {{ __('client_edit.subtitle') }}
            </p>
            <span class="inline-block mt-3 px-4 py-1 rounded-full bg-indigo-100 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-200 font-semibold shadow-sm">
                {{ $client->nom }}
            </span>
        </div>

        {{-- CARD --}}
        <div class="bg-white/90 dark:bg-gray-900/80 backdrop-blur-lg border border-gray-200 dark:border-gray-700 rounded-2xl shadow-2xl p-8 transition-colors">

            <form action="{{ route('admin.clients.update', $client) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nom --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nom"
                           value="{{ old('nom', $client->nom) }}" required
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                    @error('nom') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.email') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email"
                           value="{{ old('email', $client->email) }}" required
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Pièce --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.identity') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="piece_identite"
                           value="{{ old('piece_identite', $client->piece_identite) }}" required
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                    @error('piece_identite') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Téléphone --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.phone') }}
                    </label>
                    <input type="text" name="telephone"
                           value="{{ old('telephone', $client->telephone) }}"
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                </div>

                {{-- Date naissance --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.birth_date') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_naissance"
                           value="{{ old('date_naissance', optional($client->date_naissance)->format('Y-m-d')) }}" required
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                </div>

                {{-- Lieu --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ __('client_edit.fields.birth_place') }}
                    </label>
                    <input type="text" name="lieu_naissance"
                           value="{{ old('lieu_naissance', $client->lieu_naissance) }}"
                           class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-4 py-3
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
                </div>

                {{-- ACTIONS --}}
                <div class="pt-6 flex justify-end gap-4">
                    <a href="{{ route('admin.clients.show', $client) }}"
                       class="px-6 py-3 rounded-full border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200
                              hover:bg-gray-100 dark:hover:bg-gray-700 transition font-semibold">
                        {{ __('client_edit.actions.cancel') }}
                    </a>

                    <button type="submit"
                            class="px-8 py-3 rounded-full bg-indigo-600 dark:bg-indigo-500 text-white font-bold
                                   shadow-lg hover:bg-indigo-700 dark:hover:bg-indigo-600 hover:shadow-xl
                                   transform hover:scale-105 transition">
                        💾 {{ __('client_edit.actions.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

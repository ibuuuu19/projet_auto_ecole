@extends('layouts.app')

@section('title', __('client.add_title'))

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-950 py-12 px-4 sm:px-6 lg:px-8 transition-colors">

    <div class="max-w-xl mx-auto">

        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-14 h-14
                        bg-gradient-to-br from-purple-600 to-indigo-600
                        rounded-2xl shadow-lg mb-4">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M18 9l-6-6-6 6m12 0v6a6 6 0 01-12 0V9"/>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                {{ __('client.add_heading') }}
            </h1>

            <p class="mt-2 text-gray-500 dark:text-gray-400">
                {{ __('client.add_subtitle') }}
            </p>
        </div>

        <!-- Card -->
        <div class="bg-white dark:bg-gray-900
                    border border-gray-200 dark:border-gray-800
                    rounded-2xl shadow-xl p-8 transition-all">

            <form action="{{ route('admin.clients.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Nom --}}
                <x-input
                    name="nom"
                    :label="__('client.full_name')"
                    required
                />

                {{-- Email --}}
                <x-input
                    name="email"
                    type="email"
                    :label="__('client.email')"
                    required
                />

                {{-- Pièce d'identité --}}
                <x-input
                    name="piece_identite"
                    :label="__('client.identity_number')"
                    required
                />

                {{-- Téléphone --}}
                <x-input
                    name="telephone"
                    :label="__('client.phone')"
                />

                {{-- Date de naissance --}}
                <x-input
                    name="date_naissance"
                    type="date"
                    :label="__('client.birth_date')"
                    required
                />

                {{-- Lieu de naissance --}}
                <x-input
                    name="lieu_naissance"
                    :label="__('client.birth_place')"
                />

                <!-- Actions -->
                <div class="pt-6 flex justify-between items-center gap-4">

                    <a href="clients.index"
                       class="inline-flex items-center gap-2
                              text-sm font-semibold
                              text-gray-500 dark:text-gray-400
                              hover:text-gray-900 dark:hover:text-white
                              transition-colors">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                  d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>

                        {{ __('ui.cancel') }}
                    </a>

                    <button type="submit"
                            class="relative inline-flex items-center gap-3
                                   px-6 py-3 rounded-xl
                                   font-extrabold text-sm uppercase tracking-wide
                                   text-white
                                   bg-gradient-to-r from-purple-600 via-indigo-600 to-purple-700
                                   shadow-lg shadow-purple-500/30
                                   hover:shadow-purple-500/50
                                   transition-all duration-300">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        {{ __('client.save') }}
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection

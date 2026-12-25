@php
    $client = $user->client ?? new \App\Models\Client();
@endphp

@extends('layouts.app')

@section('title', __('profile.edit_title'))

@section('content')

<div class="min-h-screen py-16
            bg-gradient-to-br from-gray-100 via-gray-200 to-gray-100
            dark:from-[#060B17] dark:via-[#0B1224] dark:to-[#060B17]
            transition-colors duration-500">

    <div class="max-w-4xl mx-auto px-4">

        <div class="relative rounded-[2.5rem]
                    bg-white/60 dark:bg-[#0B1224]/70
                    backdrop-blur-2xl
                    border border-gray-200/60 dark:border-white/10
                    shadow-[0_40px_80px_-20px_rgba(0,0,0,0.6)]
                    p-10 sm:p-14">

            {{-- Glow --}}
            <div class="absolute -top-32 -right-32 w-96 h-96
                        bg-gradient-to-tr from-indigo-500/30 to-purple-500/30
                        blur-[140px] rounded-full"></div>

            {{-- TITRE --}}
            <h1 class="text-center text-5xl font-extrabold mb-14
                       bg-clip-text text-transparent
                       bg-gradient-to-r from-indigo-400 to-purple-500">
                {{ __('profile.edit_title') }}
            </h1>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-14">
                @csrf
                @method('PATCH')

                {{-- SECTION --}}
                <x-profile-section title="{{ __('profile.account_section') }}">
                    <x-input icon="user" name="name" label="{{ __('profile.name') }}"
                             value="{{ old('name', $user->name) }}" />

                    <x-input icon="envelope" name="email" type="email"
                             label="{{ __('profile.email') }}"
                             value="{{ old('email', $user->email) }}" />
                </x-profile-section>

                <x-profile-section title="{{ __('profile.client_section') }}">
                    <div class="grid sm:grid-cols-2 gap-6">
                        <x-input icon="calendar" name="date_naissance" type="date"
                                 label="{{ __('profile.birth_date') }}"
                                 value="{{ old('date_naissance', $client->date_naissance) }}" />

                        <x-input icon="map-marker-alt" name="lieu_naissance"
                                 label="{{ __('profile.birth_place') }}"
                                 value="{{ old('lieu_naissance', $client->lieu_naissance) }}" />
                    </div>

                    <x-input icon="id-card" name="piece_identite"
                             label="{{ __('profile.identity') }}"
                             value="{{ old('piece_identite', $client->piece_identite) }}" />

                    <x-input icon="phone" name="telephone"
                             label="{{ __('profile.phone') }}"
                             value="{{ old('telephone', $client->telephone) }}" />
                </x-profile-section>

                <x-profile-section title="{{ __('profile.password_section') }}">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                        {{ __('profile.password_hint') }}
                    </p>

                    <x-input icon="lock" name="password" type="password"
                             label="{{ __('profile.password') }}" />

                    <x-input icon="lock" name="password_confirmation" type="password"
                             label="{{ __('profile.password_confirmation') }}" />
                </x-profile-section>

                {{-- BOUTON --}}
                <a href="{{ route('profile.show') }}"
                    class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium transition">
                     ← {{ __('profile_show.back_profile') }}
                </a>
                
                <div class="flex justify-center pt-10">

                
                    <button type="submit"
                        class="px-16 py-4 rounded-full font-bold text-white text-lg
                               bg-gradient-to-r from-indigo-600 to-purple-600
                               shadow-[0_20px_60px_-15px_rgba(99,102,241,0.8)]
                               transition-all duration-300
                               hover:scale-105 hover:shadow-[0_30px_80px_-20px_rgba(168,85,247,1)]">
                        {{ __('profile.save') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

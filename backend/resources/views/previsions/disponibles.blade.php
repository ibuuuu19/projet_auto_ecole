@extends('layouts.app')

@section('title', __('available_cars.title'))

@section('content')
<div class="min-h-screen py-16 px-4 sm:px-6 lg:px-8
            bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))]
            from-slate-100 via-slate-50 to-indigo-50/30
            dark:from-gray-900 dark:via-gray-950 dark:to-indigo-950/30">

    <div class="max-w-8xl mx-auto">

        {{-- HEADER --}}
        <div class="relative mb-16 p-8 rounded-[2.5rem]
                    bg-white/40 dark:bg-gray-900/40
                    backdrop-blur-xl border border-white/60 dark:border-gray-700
                    shadow-2xl text-center overflow-hidden">

            <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>

            <h1 class="relative z-10 text-4xl lg:text-5xl font-black text-slate-900 dark:text-white">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">
                    🚗 {{ __('available_cars.header') }}
                </span>
            </h1>

            <p class="relative z-10 mt-3 text-lg text-slate-500 dark:text-gray-400 font-medium max-w-2xl mx-auto">
                {{ __('available_cars.subheader') }}
            </p>
        </div>

        {{-- EMPTY STATE --}}
        @if($voitures->isEmpty())
            <div class="bg-white/60 dark:bg-gray-900/60
                        backdrop-blur-md border-2 border-dashed border-yellow-300 dark:border-yellow-700
                        rounded-[3rem] p-20 text-center shadow-xl">

                <div class="text-7xl mb-6">🚫</div>

                <h2 class="text-3xl font-black text-slate-800 dark:text-white">
                    {{ __('available_cars.empty_title') }}
                </h2>

                <p class="text-slate-500 dark:text-gray-400 mt-3 max-w-md mx-auto">
                    {{ __('available_cars.empty_text') }}
                </p>
            </div>
        @else

        {{-- GRID --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
        @foreach($voitures as $voiture)
            @php
                $statut = $voiture->statutReel();

                $labels = [
                    'disponible'  => __('fleet.status_available'),
                    'louée'       => __('fleet.status_rented'),
                    'maintenance' => __('fleet.status_maintenance'),
                ];

                $gradients = [
                    'disponible'  => 'from-green-400 to-emerald-600',
                    'louée'       => 'from-yellow-400 to-amber-600',
                    'maintenance' => 'from-orange-400 to-red-500',
                ];
            @endphp

            <div class="group relative rounded-[2.5rem]
                        bg-white/70 dark:bg-gray-900/70
                        backdrop-blur-xl
                        border border-white/60 dark:border-gray-700
                        shadow-xl hover:shadow-2xl
                        transition-all duration-500
                        hover:-translate-y-2
                        overflow-hidden">

                {{-- GLOW --}}
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition">
                    <div class="absolute -top-24 -right-24 w-64 h-64
                                bg-indigo-500/20 rounded-full blur-3xl"></div>
                </div>

                {{-- IMAGE --}}
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $voiture->image
                        ? asset('storage/'.$voiture->image)
                        : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1000'
                    }}"
                    alt="{{ $voiture->modele }}"
                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">

                    {{-- BADGE STATUT --}}
                    <span class="absolute top-4 left-4 px-4 py-1.5
                                 text-xs font-black uppercase tracking-wider
                                 rounded-full text-white
                                 bg-gradient-to-r {{ $gradients[$statut] ?? 'from-gray-400 to-gray-600' }}
                                 shadow-lg backdrop-blur">
                        {{ $labels[$statut] ?? ucfirst($statut) }}
                    </span>
                </div>

                {{-- CONTENT --}}
                <div class="relative p-7 flex flex-col h-full text-center">

                    <p class="text-xs uppercase tracking-widest font-bold text-indigo-500 mb-1">
                        {{ $voiture->marque }}
                    </p>

                    <h2 class="text-2xl font-black text-slate-900 dark:text-white leading-tight">
                        {{ $voiture->modele }}
                    </h2>

                    {{-- INFOS --}}
                    <div class="grid grid-cols-2 gap-4 my-6 text-sm">
                        <div class="rounded-xl bg-slate-100 dark:bg-gray-800 p-3">
                            <p class="text-xs uppercase text-gray-400">{{ __('fleet.year') }}</p>
                            <p class="font-bold text-slate-900 dark:text-white">
                                {{ $voiture->annee ?? '—' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-100 dark:bg-gray-800 p-3">
                            <p class="text-xs uppercase text-gray-400">{{ __('fleet.fuel') }}</p>
                            <p class="font-bold text-slate-900 dark:text-white">
                                {{ ucfirst($voiture->carburant ?? '—') }}
                            </p>
                        </div>
                    </div>

                    {{-- PRIX --}}
                    <div class="mb-6">
                        <p class="text-3xl font-black text-green-600 dark:text-green-400">
                            {{ number_format($voiture->tarif_journalier ?? 75000, 0, ',', ' ') }} FCFA
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            / {{ __('available_cars.per_day') }}
                        </p>
                    </div>

                    {{-- CTA --}}
                    <a href="{{ route('previsions.show', $voiture->id) }}"
                       class="mt-auto inline-flex items-center justify-center
                              gap-2 px-6 py-4 rounded-2xl
                              font-black text-white
                              bg-gradient-to-r from-indigo-600 to-purple-600
                              shadow-xl transition-all duration-300
                              hover:scale-105 hover:shadow-2xl">
                        🔍 {{ __('available_cars.view_details') }}
                    </a>
                </div>
            </div>
        @endforeach
        </div>
        @endif

        {{-- BACK --}}
        <div class="mt-20 text-center">
            <a href="{{ route('previsions.index') }}"
               class="inline-flex items-center gap-2
                      text-indigo-600 dark:text-indigo-400
                      font-black text-lg hover:underline">
                ← {{ __('available_cars.back') }}
            </a>
        </div>

    </div>
</div>
@endsection

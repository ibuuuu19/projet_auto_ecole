@extends('layouts.app')

@section('title', 'Liste des profils')

@section('content')
<div class="min-h-screen py-20 px-4
            bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))]
            from-slate-100 via-indigo-50 to-purple-100/40
            dark:from-gray-950 dark:via-indigo-950 dark:to-black">

    <div class="max-w-6xl mx-auto space-y-8">

        {{-- HEADER --}}
        <div class="text-center">
            <h1 class="text-4xl font-black text-slate-900 dark:text-white">
                👤 Liste des Profils Clients
            </h1>
            <p class="mt-3 text-slate-600 dark:text-gray-300">
                Consultez les informations des utilisateurs et leurs données client.
            </p>
        </div>

        {{-- SEARCH --}}
        <form method="GET" class="flex flex-col md:flex-row gap-4 items-center">
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher (nom, email, téléphone, pièce...)"
                   class="flex-1 px-5 py-3 rounded-full border
                          bg-white dark:bg-gray-800
                          text-gray-900 dark:text-gray-100
                          focus:ring-2 focus:ring-indigo-500 shadow-sm transition"/>

            <button type="submit"
                    class="px-8 py-3 rounded-full bg-indigo-600 hover:bg-indigo-700
                           text-white font-bold transition">
                <i class="fas fa-search mr-2"></i> Rechercher
            </button>

            @if(request('search'))
                <a href="{{ route('profile.index') }}"
                   class="px-6 py-3 rounded-full bg-gray-200 dark:bg-gray-700
                          text-gray-800 dark:text-gray-200 transition">
                    Réinitialiser
                </a>
            @endif
        </form>

        {{-- TABLE --}}
        <div class="overflow-x-auto rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Nom</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Téléphone</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Pièce</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Lieu naissance</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase">Date naissance</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($users as $user)
                    <tr class="hover:bg-indigo-50 dark:hover:bg-gray-700/40 transition">

                        <td class="px-6 py-4 font-bold text-gray-900 dark:text-gray-100">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                            {{ $user->client?->telephone ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                            {{ $user->client?->piece_identite ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                            {{ $user->client?->lieu_naissance ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                            {{ $user->client?->date_naissance ? \Carbon\Carbon::parse($user->client->date_naissance)->format('d/m/Y') : '—' }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('profile.edit') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                                      bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition">
                                ✏️ Modifier
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-500 italic">
                            Aucun profil trouvé.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="flex justify-center">
            {{ $users->links('pagination::tailwind') }}
        </div>

    </div>
</div>
@endsection

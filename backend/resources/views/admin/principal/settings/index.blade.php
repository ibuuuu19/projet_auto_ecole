@extends('layouts.app')

@section('title', __('settings.title'))

@section('content')
<div class="max-w-6xl mx-auto py-12 px-6 space-y-8">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold
                   text-gray-900 dark:text-gray-100 flex items-center gap-3">
            ⚙️ {{ __('settings.header') }}
        </h1>

        <span class="px-4 py-1 rounded-full text-sm font-semibold
                     bg-red-100 text-red-700
                     dark:bg-red-900/40 dark:text-red-300">
            {{ __('settings.restricted') }}
        </span>
    </div>

    {{-- DESCRIPTION --}}
    <p class="text-gray-600 dark:text-gray-300 max-w-3xl">
        {{ __('settings.description') }}
    </p>

    {{-- SETTINGS GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        {{-- GENERAL --}}
        <div class="bg-white dark:bg-gray-900
                    border border-gray-200 dark:border-gray-700
                    rounded-2xl shadow p-6 space-y-3">
            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                🧩 {{ __('settings.general.title') }}
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('settings.general.desc') }}
            </p>

            <ul class="text-sm space-y-1 text-gray-700 dark:text-gray-300">
                <li>• {{ __('settings.general.site_name') }}</li>
                <li>• {{ __('settings.general.language') }}</li>
                <li>• {{ __('settings.general.maintenance') }}</li>
            </ul>
        </div>

        {{-- USERS & ROLES --}}
        <div class="bg-white dark:bg-gray-900
                    border border-gray-200 dark:border-gray-700
                    rounded-2xl shadow p-6 space-y-3">
            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                👥 {{ __('settings.users.title') }}
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('settings.users.desc') }}
            </p>

            <ul class="text-sm space-y-1 text-gray-700 dark:text-gray-300">
                <li>• {{ __('settings.users.roles') }}</li>
                <li>• {{ __('settings.users.permissions') }}</li>
                <li>• {{ __('settings.users.security') }}</li>
            </ul>
        </div>

        {{-- BUSINESS --}}
        <div class="bg-white dark:bg-gray-900
                    border border-gray-200 dark:border-gray-700
                    rounded-2xl shadow p-6 space-y-3">
            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                📊 {{ __('settings.business.title') }}
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('settings.business.desc') }}
            </p>

            <ul class="text-sm space-y-1 text-gray-700 dark:text-gray-300">
                <li>• {{ __('settings.business.devis') }}</li>
                <li>• {{ __('settings.business.contrats') }}</li>
                <li>• {{ __('settings.business.tarifs') }}</li>
            </ul>
        </div>

        {{-- SYSTEM --}}
        <div class="bg-white dark:bg-gray-900
                    border border-gray-200 dark:border-gray-700
                    rounded-2xl shadow p-6 space-y-3 md:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                🛡 {{ __('settings.system.title') }}
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('settings.system.desc') }}
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-lg
                            bg-gray-100 dark:bg-gray-800
                            text-gray-700 dark:text-gray-300">
                    🔐 {{ __('settings.system.logs') }}
                </div>

                <div class="p-4 rounded-lg
                            bg-gray-100 dark:bg-gray-800
                            text-gray-700 dark:text-gray-300">
                    💾 {{ __('settings.system.backups') }}
                </div>
            </div>
        </div>

    </div>

    {{-- FOOTER NOTE --}}
    <div class="mt-6 p-5 rounded-xl
                bg-yellow-50 dark:bg-yellow-900/30
                text-yellow-800 dark:text-yellow-300 text-sm">
        ⚠️ {{ __('settings.warning') }}
    </div>

</div>
@endsection

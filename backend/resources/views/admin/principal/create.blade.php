@extends('layouts.app')

@section('title', __('admins.create.title'))

@section('content')
<div class="max-w-xl mx-auto py-10 px-6">

    <h1 class="text-2xl font-extrabold mb-6 text-gray-900 dark:text-white">
        ➕ {{ __('admins.create.header') }}
    </h1>

    <form method="POST"
          action="{{ route('principal.admins.store') }}"
          class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow space-y-5">
        @csrf

        {{-- Nom --}}
        <div>
            <label class="block font-medium mb-1 text-gray-700 dark:text-gray-300">
                {{ __('admins.create.fields.name') }}
            </label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border-gray-300
                          dark:border-gray-700
                          bg-white dark:bg-gray-800
                          text-gray-900 dark:text-white
                          focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Email --}}
        <div>
            <label class="block font-medium mb-1 text-gray-700 dark:text-gray-300">
                {{ __('admins.create.fields.email') }}
            </label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border-gray-300
                          dark:border-gray-700
                          bg-white dark:bg-gray-800
                          text-gray-900 dark:text-white
                          focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Mot de passe --}}
        <div>
            <label class="block font-medium mb-1 text-gray-700 dark:text-gray-300">
                {{ __('admins.create.fields.password') }}
            </label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border-gray-300
                          dark:border-gray-700
                          bg-white dark:bg-gray-800
                          text-gray-900 dark:text-white">
        </div>

        {{-- Confirmation --}}
        <div>
            <label class="block font-medium mb-1 text-gray-700 dark:text-gray-300">
                {{ __('admins.create.fields.password_confirm') }}
            </label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-lg border-gray-300
                          dark:border-gray-700
                          bg-white dark:bg-gray-800
                          text-gray-900 dark:text-white">
        </div>

        {{-- Niveau d’accès --}}
        <div class="bg-indigo-50 dark:bg-indigo-900/30 p-4 rounded-lg space-y-3">
            <p class="font-semibold text-indigo-700 dark:text-indigo-300">
                🔐 {{ __('admins.create.access.title') }}
            </p>

            <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                <input type="radio" name="role" value="admin" checked>
                <span>🛠 {{ __('admins.create.access.admin') }}</span>
            </label>

            <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                <input type="radio" name="role" value="principal">
                <span>👑 {{ __('admins.create.access.principal') }}</span>
            </label>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('principal.admins.index') }}"
               class="px-4 py-2 rounded-lg
                      bg-gray-200 text-gray-800
                      hover:bg-gray-300
                      dark:bg-gray-700 dark:text-gray-200
                      dark:hover:bg-gray-600 transition">
                {{ __('admins.create.actions.cancel') }}
            </a>

            <button
                class="px-5 py-2 rounded-lg
                       bg-indigo-600 text-white
                       hover:bg-indigo-700 transition">
                {{ __('admins.create.actions.save') }}
            </button>
        </div>
    </form>

</div>
@endsection

@extends('layouts.app')

@section('title', __('admins.edit.title'))

@section('content')
<div class="max-w-2xl mx-auto py-10 px-6">

    <h1 class="text-2xl font-extrabold mb-6 text-gray-900 dark:text-white">
        ✏️ {{ __('admins.edit.header') }}
    </h1>

    <form method="POST"
          action="{{ route('principal.admins.update', $admin) }}"
          class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow space-y-6">
        @csrf
        @method('PUT')

        {{-- NOM --}}
        <div>
            <label class="block mb-1 font-medium text-gray-700 dark:text-gray-300">
                {{ __('admins.edit.fields.name') }}
            </label>
            <input type="text" name="name"
                   value="{{ old('name', $admin->name) }}"
                   required
                   class="w-full rounded-lg
                          bg-white dark:bg-gray-800
                          border-gray-300 dark:border-gray-700
                          text-gray-900 dark:text-white
                          focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="block mb-1 font-medium text-gray-700 dark:text-gray-300">
                {{ __('admins.edit.fields.email') }}
            </label>
            <input type="email" name="email"
                   value="{{ old('email', $admin->email) }}"
                   required
                   class="w-full rounded-lg
                          bg-white dark:bg-gray-800
                          border-gray-300 dark:border-gray-700
                          text-gray-900 dark:text-white">
        </div>

        {{-- PASSWORD --}}
        <div>
            <label class="block mb-1 font-medium text-gray-700 dark:text-gray-300">
                {{ __('admins.edit.fields.password') }}
            </label>
            <input type="password" name="password"
                   placeholder="••••••••"
                   class="w-full rounded-lg
                          bg-white dark:bg-gray-800
                          border-gray-300 dark:border-gray-700
                          text-gray-900 dark:text-white">
            <p class="text-xs mt-1 text-gray-500 dark:text-gray-400">
                {{ __('admins.edit.fields.password_hint') }}
            </p>
        </div>

        {{-- ROLE --}}
        <div class="bg-indigo-50 dark:bg-indigo-900/30 p-4 rounded-xl">
            <p class="font-semibold mb-3 text-indigo-700 dark:text-indigo-300">
                🔐 {{ __('admins.edit.fields.role') }}
            </p>

            <div class="space-y-2 text-gray-700 dark:text-gray-300">

                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="admin"
                           {{ old('role', $admin->is_admin && !$admin->is_principal_admin && !$admin->is_super_admin ? 'admin' : '') === 'admin' ? 'checked' : '' }}>
                    {{ __('admins.edit.roles.admin') }}
                </label>

                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="principal"
                           {{ old('role', $admin->is_principal_admin ? 'principal' : '') === 'principal' ? 'checked' : '' }}>
                    {{ __('admins.edit.roles.principal') }}
                </label>

                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="super"
                           {{ old('role', $admin->is_super_admin ? 'super' : '') === 'super' ? 'checked' : '' }}>
                    {{ __('admins.edit.roles.super') }}
                </label>

            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('principal.admins.index') }}"
               class="px-4 py-2 rounded-lg
                      bg-gray-200 text-gray-800
                      hover:bg-gray-300
                      dark:bg-gray-700 dark:text-gray-200
                      dark:hover:bg-gray-600 transition">
                {{ __('admins.edit.actions.cancel') }}
            </a>

            <button
                class="px-6 py-2 rounded-lg
                       bg-indigo-600 text-white
                       hover:bg-indigo-700 transition">
                {{ __('admins.edit.actions.update') }}
            </button>
        </div>

    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', __('users.edit_title', ['name' => $user->name]))

@section('content')

<div class="min-h-screen
            bg-gradient-to-br
            from-gray-50 via-indigo-50 to-gray-100
            dark:from-gray-950 dark:via-indigo-950 dark:to-gray-900
            py-10 px-4">

    <div class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <header class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-black tracking-tight
                           text-indigo-700 dark:text-indigo-400">
                    {{ __('users.edit_heading') }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('users.edit_subtitle') }}
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
               class="text-sm font-semibold
                      text-indigo-600 dark:text-indigo-400
                      hover:text-indigo-800 dark:hover:text-indigo-300 transition">
                ← {{ __('users.cancel') }}
            </a>
        </header>

        {{-- CARD --}}
        <div class="bg-white/80 dark:bg-gray-900/80
                    backdrop-blur-xl shadow-2xl rounded-2xl
                    border border-gray-200 dark:border-gray-700
                    p-6 sm:p-8">

            <form action="{{ route('admin.users.update', $user) }}"
                  method="POST"
                  class="space-y-8">
                @csrf
                @method('PUT')

                {{-- IDENTITÉ --}}
                <div class="grid gap-6 sm:grid-cols-2">

                    {{-- NAME --}}
                    <div>
                        <label class="block text-sm font-semibold
                                      text-gray-600 dark:text-gray-300 mb-1">
                            {{ __('users.name') }}
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border
                                      border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-800
                                      text-gray-900 dark:text-white
                                      shadow-sm
                                      focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 transition
                                      @error('name') border-red-500 @enderror">
                        @error('name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div>
                        <label class="block text-sm font-semibold
                                      text-gray-600 dark:text-gray-300 mb-1">
                            {{ __('users.email') }}
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border
                                      border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-800
                                      text-gray-900 dark:text-white
                                      shadow-sm
                                      focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 transition
                                      @error('email') border-red-500 @enderror">
                        @error('email')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                </div>

                {{-- PASSWORD --}}
                <div class="border-t border-gray-200 dark:border-gray-700 pt-8">
                    <h3 class="text-lg font-bold
                               text-gray-700 dark:text-gray-200 mb-1">
                        {{ __('users.password_section') }}
                    </h3>
                    <p class="text-sm
                              text-gray-500 dark:text-gray-400 mb-6">
                        {{ __('users.password_hint') }}
                    </p>

                    <div class="grid gap-6 sm:grid-cols-2">

                        {{-- PASSWORD --}}
                        <div>
                            <label class="block text-sm font-semibold
                                          text-gray-600 dark:text-gray-300 mb-1">
                                {{ __('users.new_password') }}
                            </label>
                            <input type="password"
                                   name="password"
                                   class="w-full px-4 py-2.5 rounded-xl border
                                          border-gray-300 dark:border-gray-600
                                          bg-white dark:bg-gray-800
                                          text-gray-900 dark:text-white
                                          shadow-sm
                                          focus:ring-2 focus:ring-indigo-500
                                          focus:border-indigo-500 transition
                                          @error('password') border-red-500 @enderror">
                            @error('password')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- CONFIRM --}}
                        <div>
                            <label class="block text-sm font-semibold
                                          text-gray-600 dark:text-gray-300 mb-1">
                                {{ __('users.password_confirmation') }}
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="w-full px-4 py-2.5 rounded-xl border
                                          border-gray-300 dark:border-gray-600
                                          bg-white dark:bg-gray-800
                                          text-gray-900 dark:text-white
                                          shadow-sm
                                          focus:ring-2 focus:ring-indigo-500
                                          focus:border-indigo-500 transition">
                        </div>

                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="pt-8 border-t border-gray-200 dark:border-gray-700
                            flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2
                                   bg-indigo-600 hover:bg-indigo-700
                                   dark:bg-indigo-500 dark:hover:bg-indigo-600
                                   text-white font-semibold
                                   px-7 py-3 rounded-xl
                                   shadow-lg hover:shadow-xl
                                   transition transform hover:scale-[1.03]">
                        ✔ {{ __('users.save') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="themeManager()"
      x-init="initTheme()"
      :class="{ 'dark': isDark }">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Auto-École AE-FAGARU | Formation & Excellence')</title>
    <link class="rounded-full " rel="icon" href="{{ asset('images/logo_fagaru.png') }}" type="image/x-icon">
    <meta name="description" content="@yield('meta_description', 'Auto-École AE-FAGARU – Formation de conduite premium, sécurité, excellence et réussite garantie.')">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0A121E">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('meta_description')">
    <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- AlpineJS --}}
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

<div class="min-h-screen flex flex-col">

    {{-- ================= TOP CONTACT BAR ================= --}}
    <div class="fixed top-0 inset-x-0 z-50 bg-indigo-600 text-white text-sm">
        <div class="max-w-7xl mx-auto px-6 h-10 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="mailto:contact@aefagaru-sn.com" class="flex items-center gap-2 hover:no-underline">
                    <i class="fas fa-envelope"></i>
                    <span class="hidden sm:inline">contact@aefagaru-sn.com</span>
                </a>
                <a href="tel:+221775316596" class="flex items-center gap-2 hover:underline">
                    <i class="fas fa-phone-alt"></i>
                    <span>77 531 65 96  -  78 126 27 19</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="https://facebook.com class="hover:opacity-80"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" class="hover:opacity-80"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/221775316596" class="hover:opacity-80"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>

    {{-- ================= NAVIGATION ================= --}}
    <nav x-data="{ mobile:false }"
         class="fixed top-10 inset-x-0 z-40 bg-white/80 dark:bg-gray-900/95 backdrop-blur border-b border-gray-200/50 dark:border-gray-700/50">

        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <svg class="w-9 h-9 transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110" fill="none" viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#ef4444"/>
                            <stop offset="100%" stop-color="#4f46e5"/>
                        </linearGradient>
                    </defs>
                    <path stroke="url(#logoGrad)" stroke-width="2.5" stroke-linecap="round" d="M12 19l9 2-9-18-9 18 9-2z"/>
                </svg>
                <span class="text-xl font-extrabold text-gray-900 dark:text-white">
                    AE-<span class="text-red-500">FAGARU</span>
                </span>
            </a>

            {{-- DESKTOP MENU --}}
            <ul class="hidden md:flex items-center gap-3 text-sm font-medium" x-data>
                {{-- Dashboard par rôle --}}
                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <li><a href="{{ route('principal.dashboard') }}" class="premium-link px-4 py-2 rounded-xl bg-indigo-600/10 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 font-semibold hover:bg-indigo-600 hover:text-white">🛡 {{ __('ui.dashboard_super_admin') }}</a></li>
                    @elseif(auth()->user()->isPrincipalAdmin())
                        <li><a href="{{ route('principal.dashboard') }}" class="premium-link px-4 py-2 rounded-xl bg-indigo-600/10 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 font-semibold hover:bg-indigo-600 hover:text-white">🛡 {{ __('ui.dashboard_principal_admin') }}</a></li>
                    @elseif(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}" class="premium-link px-4 py-2 rounded-xl text-blue-500 dark:text-blue-400 font-semibold hover:bg-blue-500 hover:text-white">🧩 {{ __('ui.dashboard_admin') }}</a></li>
                    @else
                        <li><a href="{{ route('user.dashboard') }}" class="premium-link px-4 py-2 rounded-xl bg-emerald-600/10 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 font-semibold hover:bg-emerald-600 hover:text-white">👤 {{ __('ui.dashboard_user') }}</a></li>
                    @endif
                @endauth

                {{-- Home --}}
                <li><a href="{{ url('a-propos') }}" class="premium-link px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400">{{ __('footer.links.home') }}</a></li>

                {{-- Services Dropdown --}}
                <li class="relative" x-data>
                    <button @mouseenter="$store.dropdowns.open('services')" @mouseleave="$store.dropdowns.close('services')"
                            class="premium-link flex items-center gap-1 px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400">
                        {{ __('ui.services') }} 
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="$store.dropdowns.isOpen('services') ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="$store.dropdowns.isOpen('services')"
                         @mouseenter="$store.dropdowns.open('services')" 
                         @mouseleave="$store.dropdowns.close('services')" 
                         @click.outside="$store.dropdowns.close('services')"
                         x-transition
                         x-cloak
                         class="absolute left-0 mt-3 w-72 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 shadow-2xl p-2">
                        @php
                        $serviceItems = [
                            ['route'=>'/', 'label'=>__('ui.info_sheet'), 'icon'=>'fas fa-id-card-alt', 'color'=>'text-teal-500', 'public'=>true],
                            ['route'=>'devis.create', 'label'=>__('ui.quote_request'), 'icon'=>'fas fa-file-invoice', 'color'=>'text-purple-500', 'public'=>true],
                            ['route'=>'devis.index', 'label'=>__('ui.quotes_history'), 'icon'=>'fas fa-history', 'color'=>'text-blue-500', 'public'=>true],
                            ['route'=>'previsions.index', 'label'=>__('ui.forecasts'), 'icon'=>'fas fa-chart-line', 'color'=>'text-red-500', 'public'=>true],
                            ['route'=>'alertes.index', 'label'=>__('ui.alerts'), 'icon'=>'fas fa-exclamation-triangle', 'color'=>'text-red-600', 'auth'=>true],
                            ['route'=>'voitures.index', 'label'=>__('ui.parking'), 'icon'=>'fas fa-parking', 'color'=>'text-gray-500', 'public'=>true],
                            ['route'=>'voitures.disponibles', 'label'=>__('ui.available_cars'), 'icon'=>'fas fa-car', 'color'=>'text-blue-500', 'public'=>true],
                            ['route'=>'contrats.create', 'label'=>__('ui.generate_contract'), 'icon'=>'fas fa-file-contract', 'color'=>'text-orange-500', 'auth'=>true],
                            ['route'=>'contrats.index', 'label'=>__('ui.contracts_history'), 'icon'=>'fas fa-history', 'color'=>'text-green-500', 'auth'=>true],
                            ['route'=>'admin.contacts.index', 'label'=>__('ui.contacts_history'), 'icon'=>'fas fa-history', 'color'=>'text-orange-500', 'auth'=>true],
                        
                        ];
                        @endphp

                        @foreach($serviceItems as $item)
                            @if(($item['public'] ?? false) || (auth()->check() && ($item['auth'] ?? false)))
                                <a href="{{ $item['route']=='/' ? url('/') : route($item['route']) }}"
                                   class="flex items-center gap-4 px-5 py-4 rounded-xl text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400">
                                    <i class="{{ $item['icon'] }} {{ $item['color'] }} dark:opacity-80"></i>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </li>

                {{-- Contact --}}
                <li><a href="{{ route('contact.index') }}" class="premium-link px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400">{{ __('ui.contact') }}</a></li>

                {{-- Langue Dropdown --}}
                <li class="relative" x-data>
                    <button @mouseenter="$store.dropdowns.open('lang')" @mouseleave="$store.dropdowns.close('lang')"
                            class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/80 dark:bg-slate-800/80 backdrop-blur border border-slate-200 dark:border-slate-700 shadow hover:shadow-lg transition">
                        <span class="font-semibold text-slate-700 dark:text-slate-200 flex items-center gap-2">
                            @if(app()->getLocale() === 'fr')
                                <img src="{{ asset('images/flags/fr.png') }}" class="w-5 h-5 rounded-full"> Fr
                            @elseif(app()->getLocale() === 'wo')
                                <img src="{{ asset('images/flags/wo.png') }}" class="w-5 h-5 rounded-full"> Wo
                            @else
                                <img src="{{ asset('images/flags/en.png') }}" class="w-5 h-5 rounded-full"> En
                            @endif
                        </span>

                        <i class="fas fa-chevron-down text-xs dark:text-slate-200 transition-transform duration-200"
                           :class="$store.dropdowns.isOpen('lang') ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="$store.dropdowns.isOpen('lang')"
                         @mouseenter="$store.dropdowns.open('lang')"
                         @mouseleave="$store.dropdowns.close('lang')"
                         @click.outside="$store.dropdowns.close('lang')"
                         x-transition
                         x-cloak
                         class="absolute right-0 mt-2 w-36 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-lg overflow-hidden z-50">
                        
                        <a href="{{ route('lang.switch','fr') }}" class="flex items-center gap-2 px-4 py-3 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <img src="{{ asset('images/flags/fr.png') }}" class="w-5 h-5 rounded-full"> Fr
                        </a>
                        <a href="{{ route('lang.switch','wo') }}" class="flex items-center gap-2 px-4 py-3 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <img src="{{ asset('images/flags/wo.png') }}" class="w-5 h-5 rounded-full"> Wo
                        </a>
                        <a href="{{ route('lang.switch','en') }}" class="flex items-center gap-2 px-4 py-3 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <img src="{{ asset('images/flags/en.png') }}" class="w-5 h-5 rounded-full"> En
                        </a>

                    </div>
                </li>

                {{-- NOTIFICATIONS caché l'icon si il n'y a pas de notifications --}}
                
                @auth
                @if(auth()->user()->unreadNotifications->count() > 0)
                <li class="relative" x-data="{ open:false }" >
                    <button @click="open=!open"
                            class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition focus:outline-none  ">
                        🔔
                        <span id="notif-badge"
                            class="absolute -top-1 -right-1 bg-red-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center animate-pulse
                            {{ auth()->user()->unreadNotifications->count() ? '' : 'hidden' }}">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    </button>

                    {{-- DROPDOWN NOTIFICATIONS --}}
                    <div x-show="open"
                        id="notif-list"
                         @click.outside="open = false"
                         x-transition
                         x-cloak
                         class="absolute right-0 mt-3 w-96 bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">

                        @forelse(auth()->user()->unreadNotifications as $notification)
                            <a href="{{ route('devis.index') }}?highlight={{ $notification->data['devis_id'] ?? '' }}"
                               onclick="fetch('{{ route('notifications.read.one', $notification->id) }}', {
                                   method: 'POST',
                                   headers: {
                                       'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                       'Accept': 'application/json'
                                   }
                               })"
                               class="block px-4 py-3 text-sm hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-gray-700 dark:text-gray-200">

                                {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </div>
                            </a>

                            {{-- 🟣 NOUVEAU CONTRAT --}}
                            @if(isset($notification->data['contrat_id']))
                                <a href="{{ $notification->data['url'] }}"
                                onclick="fetch('{{ route('notifications.read.one', $notification->id) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                })"
                                class="block px-4 py-3 text-sm hover:bg-indigo-50 dark:hover:bg-indigo-900/30">

                                    <div class="font-semibold text-indigo-700 dark:text-indigo-400">
                                        📄 Nouveau contrat créé
                                    </div>

                                    <div class="text-gray-700 dark:text-gray-200">
                                        Réf : <span class="font-mono">{{ $notification->data['reference'] }}</span>
                                    </div>

                                    <div class="text-xs text-gray-400 mt-1">
                                        Par {{ $notification->data['admin'] }} • {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </a>

                            {{-- 🔵 AUTRES NOTIFICATIONS (devis, alertes, etc.) --}}
                            @else
                                <a href="{{ $notification->data['url'] ?? '#' }}"
                                onclick="fetch('{{ route('notifications.read.one', $notification->id) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                })"
                                class="block px-4 py-3 text-sm hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-gray-700 dark:text-gray-200">

                                    {{ $notification->data['message'] ?? 'Nouvelle notification' }}

                                    <div class="text-xs text-gray-400 mt-1">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </a>
                            @endif

                            @empty
                            <div class="px-4 py-4 text-center text-gray-400 text-sm">
                                Aucune notification
                            </div>
                        @endforelse

                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <form method="POST" action="{{ route('notifications.read') }}">
                                @csrf
                                <button class="w-full text-center py-2 text-sm text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30">
                                    Marquer tout comme lu
                                </button>
                            </form>
                        @endif
                    </div>
                </li>
                @endif
                @endauth
                


                {{-- User Dropdown --}}
                @auth
                <li class="relative" x-data>
                    <button @click="$store.dropdowns.isOpen('user') ? $store.dropdowns.close('user') : $store.dropdowns.open('user')"
                            class="premium-link flex items-center gap-2 px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('images/default-avatar.png') }}"
                             class="w-8 h-8 rounded-full object-cover border-2 border-gray-300 dark:border-gray-600">
                        <span>{{ Auth::user()->name }}</span>
                    </button>

                    <div x-show="$store.dropdowns.isOpen('user')"
                         @click.outside="$store.dropdowns.close('user')"
                         x-transition
                         x-cloak
                         class="absolute right-0 mt-3 w-56 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-xl">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            ⚙ {{ __('ui.profile_settings') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10">
                                {{ __('ui.logout') }}
                            </button>
                        </form>
                    </div>
                </li>
                @endauth
                

                {{-- Guest Login --}}
                @guest
                <li>
                    <a href="{{ route('login') }}" class="premium-link px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                        🔑 {{ __('ui.login') }}
                    </a>
                </li>
                @endguest
            </ul>

            {{-- HAMBURGER MOBILE --}}
            <button @click="mobile=!mobile"
                    class="md:hidden fixed top-12 right-4 z-50 w-12 h-12 flex items-center justify-center rounded-xl bg-white/90 dark:bg-gray-800/90 backdrop-blur border border-gray-200 dark:border-gray-700 shadow hover:shadow-lg transition">
                <svg x-show="!mobile" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800 dark:text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobile" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800 dark:text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>

        {{-- MOBILE MENU --}}
        <div x-show="mobile" x-transition
             class="md:hidden fixed inset-x-0 top-28 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 shadow-xl rounded-b-3xl overflow-hidden z-40">
            <ul class="px-4 py-6 space-y-2 text-sm font-medium">

                
                <li><a href="{{ url('/') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">🏠 {{ __('footer.links.home') }}</a></li>

                {{-- SERVICES MOBILE --}}
                <li x-data="{ open:false }">
                    <button @click="open=!open"
                            class="w-full flex justify-between items-center px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">
                        🧩 {{ __('ui.services') }}
                        <i class="fas fa-chevron-down transition-transform duration-200" :class="open && 'rotate-180'"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-2 ml-2 space-y-1">
                        @foreach($serviceItems as $item)
                            @if(($item['public'] ?? false) || (auth()->check() && ($item['auth'] ?? false)))
                                <a href="{{ $item['route']=='/' ? url('/') : route($item['route']) }}"
                                   class="flex items-center gap-3 px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-indigo-100 dark:hover:bg-indigo-800">
                                    <i class="{{ $item['icon'] }} {{ $item['color'] }}"></i>
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </li>

                <li><a href="{{ route('contact.index') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">📞 {{ __('ui.contact') }}</a></li>

                {{-- USER --}}
                @auth
                <li x-data="{ open:false }">
                    <button @click="open=!open"
                            class="w-full flex justify-between items-center px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">
                        👤 {{ Auth::user()->name }}
                        <i class="fas fa-chevron-down transition-transform duration-200" :class="open && 'rotate-180'"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-2 ml-2 space-y-1">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">⚙ {{ __('ui.profile_settings') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-red-600 rounded-xl hover:bg-red-50 dark:hover:bg-red-500/10">{{ __('ui.logout') }}</button>
                        </form>
                    </div>
                </li>
                @endauth

                {{-- LANG --}}
                <li x-data="{ open:false }">
                    <button @click="open=!open"
                            class="w-full flex justify-between items-center px-4 py-3 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">
                        🌐 Langue
                        <i class="fas fa-chevron-down transition-transform duration-200" :class="open && 'rotate-180'"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-2 ml-2 space-y-1">
                        <a href="{{ route('lang.switch','fr') }}" class="block px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">🇫🇷 Fr</a>
                        <a href="{{ route('lang.switch','en') }}" class="block px-4 py-2 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">🇬🇧 En</a>
                    </div>
                </li>

                @guest
                <li>
                    <a href="{{ route('login') }}" class="block w-full px-4 py-3 rounded-xl bg-indigo-600 text-white text-center font-bold">🔑 {{ __('ui.login') }}</a>
                </li>
                @endguest
            </ul>
        </div>

    </nav>

    {{-- FLASH MESSAGES --}}
    @if (session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,8000)" x-transition
         class="fixed top-24 left-1/2 -translate-x-1/2 z-[9999] w-full max-w-3xl px-4">
        @if(session('success'))
            <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-800 shadow-xl border border-green-300">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-800 shadow-xl border border-red-300">❌ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-800 shadow-xl border border-red-300">
                <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="flex-1 pt-32">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('components.footer')
  
</div>

{{-- THEME SWITCH --}}

<button @click="toggle()" x-transition class="fixed bottom-6 right-6 z-50 p-4 rounded-full bg-white dark:bg-slate-800 shadow-xl hover:scale-110 transition-transform duration-300">
    <span x-show="!isDark" x-transition>🌙</span>
    <span x-show="isDark" x-transition>☀️</span>
    
</button>


<!-- sounds notifications -->
<audio id="notification-sound" src="{{ asset('sounds/notifications.mp3') }}" preload="auto"></audio>

<script>
function playNotificationSound() {
    const sound = document.getElementById('notification-sound');
    if (sound) {
        sound.currentTime = 0;
        sound.play().catch(() => {});
    }
}
</script>

{{-- Pusher Notifications --}}
@auth
<script>
    window.userId = {{ auth()->id() }};

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.Echo === 'undefined') {
            console.error('Echo non initialisé');
            return;
        }

        
    });
</script>
@endauth

@auth
<script>
document.addEventListener('DOMContentLoaded', () => {

    if (!window.Echo || !window.userId) return;

    const badge = document.getElementById('notif-badge');
    const list  = document.getElementById('notif-list');

    let unread = parseInt(badge?.innerText || 0);

    window.Echo
        .private(`App.Models.User.${window.userId}`)
        .notification((notif) => {

            // 🔊 son
            playNotificationSound();

            // 🔢 badge
            unread++;
            if (badge) {
                badge.innerText = unread;
                badge.classList.remove('hidden');
            }

            // 📥 insertion HTML
            if (!list) return;

            const link = document.createElement('a');
            link.href = notif.url ?? '#';
            link.className = `
                block px-4 py-3 text-sm
                hover:bg-indigo-50 dark:hover:bg-indigo-900/30
                border-b border-gray-100 dark:border-gray-800
            `;

            link.innerHTML = `
                <div class="font-semibold text-indigo-700 dark:text-indigo-400">
                    📄 Nouveau contrat
                </div>
                <div class="text-gray-700 dark:text-gray-200">
                    Réf : <span class="font-mono">${notif.reference ?? ''}</span>
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    ${notif.admin ?? 'Système'} • à l’instant
                </div>
            `;

            // 🔝 en haut de la liste
            list.prepend(link);
        });
});
</script>
@endauth

{{-- Alpine Store + Theme --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('dropdowns', {
        openDropdown: null,
        open(name){ this.openDropdown = name; },
        close(name){ if(this.openDropdown===name) this.openDropdown = null; },
        isOpen(name){ return this.openDropdown===name; }
    });
});

function themeManager() {
    return {
        isDark:false,
        initTheme(){
            const t=localStorage.getItem('theme');
            if(t==='dark'){this.isDark=true;document.documentElement.classList.add('dark');}
            else if(t==='light'){this.isDark=false;document.documentElement.classList.remove('dark');}
            else{this.isDark=window.matchMedia('(prefers-color-scheme: dark)').matches;if(this.isDark)document.documentElement.classList.add('dark');else document.documentElement.classList.remove('dark');}
        },
        toggle(){this.isDark=!this.isDark;if(this.isDark){document.documentElement.classList.add('dark');localStorage.setItem('theme','dark');}else{document.documentElement.classList.remove('dark');localStorage.setItem('theme','light');}}
    }
}
</script>
@auth
<script>
    window.USER_ROLE = {
        is_super_admin: @json(auth()->user()->is_super_admin),
        is_admin_principal: @json(auth()->user()->is_admin_principal),
        is_admin: @json(auth()->user()->is_admin),
    };
</script>
@endauth

<!-- AI Chatbot Component for AE-FAGARU — Real Claude/OpenAI Integration -->
<!-- Add this before closing </body> tag -->

<div class="chatbot-container" x-data="aiChatbot()" x-show="isOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-cloak style="display:none">
    <div class="chatbot-window">
        <div class="chatbot-header">
            <div style="display:flex;align-items:center;gap:8px">
                <span style="width:8px;height:8px;border-radius:50%;background:#4ade80;animation:pulse 2s infinite"></span>
                <span>🤖 Assistant IA AE-FAGARU</span>
            </div>
            <button @click="closeChat()" class="chatbot-close">&times;</button>
        </div>
        <div class="chatbot-messages" x-ref="messages">
            <div class="message bot">Bonjour 👋 Je suis l'assistant IA d'AE-FAGARU. Je peux vous aider avec :<br>
            • 🚗 Informations sur les formations de conduite<br>
            • 💰 Tarifs et offres spéciales<br>
            • 📅 Disponibilités et réservations<br>
            • ❓ Questions générales<br><br>
            Comment puis-je vous aider aujourd'hui ?</div>
        </div>
        <div class="chatbot-input">
            <input type="text" x-model="userInput" @keydown.enter="sendMessage()" placeholder="Posez votre question..." :disabled="isWaiting"/>
            <button @click="sendMessage()" :disabled="isWaiting" style="opacity:" :style="isWaiting && 'opacity:.6;cursor:not-allowed'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
            </button>
        </div>
    </div>
</div>

<button class="chatbot-toggle" @click="toggleChat()" x-show="!isOpen">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
    </svg>
</button>

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
.chatbot-container {
    position: fixed;
    bottom: 100px;
    right: 20px;
    width: 380px;
    height: 560px;
    z-index: 1000;
    box-shadow: 0 12px 48px rgba(0,0,0,.35);
    border-radius: 16px;
    overflow: hidden;
    background: var(--ink2);
    border: 1px solid var(--line);
    display: flex;
    flex-direction: column;
}
html:not(.dark) .chatbot-container {
    background: #fff;
    border-color: rgba(0,0,0,.1);
    box-shadow: 0 10px 40px rgba(0,0,0,.15);
}
.chatbot-window {
    display: flex;
    flex-direction: column;
    height: 100%;
}
.chatbot-header {
    background: linear-gradient(135deg, var(--red) 0%, #7c1525 50%, var(--gold) 100%);
    color: #fff;
    padding: 14px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    font-size: 14px;
}
.chatbot-close {
    background: none;
    border: none;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform .2s;
}
.chatbot-close:hover { transform: rotate(90deg); }
.chatbot-messages {
    flex: 1;
    padding: 14px;
    overflow-y: auto;
    background: var(--ink);
    display: flex;
    flex-direction: column;
    gap: 10px;
}
html:not(.dark) .chatbot-messages { background: #f9fafb; }
.message {
    margin-bottom: 0;
    padding: 10px 14px;
    border-radius: 12px;
    max-width: 85%;
    font-size: 13px;
    line-height: 1.5;
    word-wrap: break-word;
    animation: fadeUp .3s ease-out;
}
.message.bot {
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.85);
    align-self: flex-start;
    border-left: 3px solid var(--gold);
}
html:not(.dark) .message.bot {
    background: #e5e7eb;
    color: #1f2937;
    border-left-color: var(--red);
}
.message.user {
    background: linear-gradient(135deg, var(--red), #7c1525);
    color: #fff;
    align-self: flex-end;
    margin-left: auto;
}
.message.loading {
    display: flex;
    gap: 4px;
    align-items: center;
    justify-content: center;
    padding: 14px;
}
.message.loading span {
    width: 6px;
    height: 6px;
    background: rgba(255,255,255,.4);
    border-radius: 50%;
    animation: bounce 1.4s infinite;
}
.message.loading span:nth-child(1) { animation-delay: 0s; }
.message.loading span:nth-child(2) { animation-delay: .2s; }
.message.loading span:nth-child(3) { animation-delay: .4s; }
@keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
.chatbot-input {
    display: flex;
    padding: 12px;
    background: var(--ink2);
    border-top: 1px solid var(--line);
    gap: 8px;
}
html:not(.dark) .chatbot-input {
    background: #f3f4f6;
    border-top-color: rgba(0,0,0,.1);
}
.chatbot-input input {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 8px;
    background: rgba(255,255,255,.05);
    color: rgba(255,255,255,.9);
    font-size: 13px;
    font-family: var(--sans);
    transition: all .2s;
}
html:not(.dark) .chatbot-input input {
    background: #fff;
    border-color: rgba(0,0,0,.15);
    color: #1f2937;
}
.chatbot-input input:focus {
    outline: none;
    border-color: var(--red);
    background: rgba(255,255,255,.08);
}
html:not(.dark) .chatbot-input input:focus {
    border-color: var(--red);
    background: #fff;
}
.chatbot-input input::placeholder {
    color: rgba(255,255,255,.35);
}
html:not(.dark) .chatbot-input input::placeholder { color: rgba(0,0,0,.4); }
.chatbot-input button {
    width: 38px;
    height: 38px;
    padding: 0;
    background: linear-gradient(135deg, var(--red), #7c1525);
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s;
    flex-shrink: 0;
}
.chatbot-input button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(192,37,59,.35);
}
.chatbot-input button:disabled { opacity: .6; cursor: not-allowed; }
.chatbot-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--red), #7c1525);
    border: none;
    color: #fff;
    cursor: pointer;
    box-shadow: 0 6px 24px rgba(192,37,59,.4);
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: float 3s ease-in-out infinite;
    transition: all .3s;
}
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
.chatbot-toggle:hover {
    transform: scale(1.1) translateY(-8px);
    box-shadow: 0 8px 32px rgba(192,37,59,.5);
}
.chatbot-toggle svg { width: 24px; height: 24px; }
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(192,37,59,.3); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: rgba(192,37,59,.5); }
@media(max-width:500px) {
    .chatbot-container { width: calc(100% - 32px); right: 16px; left: 16px; bottom: 80px; height: 480px; }
}
</style>

<script>
function aiChatbot() {
    return {
        isOpen: false,
        userInput: '',
        messages: [],
        isWaiting: false,
        endpoint: @json(route('ai.chat')),
        
        toggleChat() {
            this.isOpen = !this.isOpen;
            if(this.isOpen) this.$nextTick(() => this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight);
        },
        closeChat() {
            this.isOpen = false;
        },
        
        async sendMessage() {
            if (!this.userInput.trim() || this.isWaiting) return;
            
            const userMsg = this.userInput;
            this.userInput = '';
            this.messages.push({ type: 'user', text: userMsg });
            this.isWaiting = true;
            
            this.$nextTick(() => {
                this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
            });
            
            try {
                const response = await this.getAIResponse(userMsg);
                this.messages.push({ type: 'bot', text: response });
            } catch (error) {
                this.messages.push({ 
                    type: 'bot', 
                    text: '❌ Désolé, une erreur s\'est produite. Veuillez réessayer ou contacter directement : 77 531 65 96' 
                });
            }
            
            this.isWaiting = false;
            this.$nextTick(() => {
                this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
            });
        },
        
        async getAIResponse(userMessage) {
            try {
                const response = await fetch(this.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        message: userMessage,
                        context: 'general'
                    })
                });

                if (!response.ok) {
                    if ([401, 419, 422].includes(response.status)) {
                        return this.getFallbackResponse(userMessage);
                    }
                    throw new Error(`API Error (${response.status})`);
                }
                
                const data = await response.json();
                return (data.answer || data.response || '').trim() || this.getFallbackResponse(userMessage);
                
            } catch (error) {
                console.error('Chat API Error:', error);
                return this.getFallbackResponse(userMessage);
            }
        },

        getFallbackResponse(message) {
            const lowerMsg = message.toLowerCase();
            
            const responses = {
                prix: 'Nos formules dépendent du parcours choisi. Pour un tarif exact et à jour, le plus fiable est de contacter AE-FAGARU au 77 531 65 96 ou au 78 126 27 19, ou de demander un devis.',
                tarif: 'Nos formules dépendent du parcours choisi. Pour un tarif exact et à jour, le plus fiable est de contacter AE-FAGARU au 77 531 65 96 ou au 78 126 27 19, ou de demander un devis.',
                permis: 'AE-FAGARU accompagne les candidats dans la formation de conduite, l\'orientation et le suivi. Si vous voulez, je peux aussi vous indiquer les démarches d\'inscription.',
                horaire: 'AE-FAGARU vous accueille habituellement du lundi au samedi, de 8h à 18h. Pour confirmer un créneau précis, appelez le 77 531 65 96.',
                horaires: 'AE-FAGARU vous accueille habituellement du lundi au samedi, de 8h à 18h. Pour confirmer un créneau précis, appelez le 77 531 65 96.',
                contact: 'Contact AE-FAGARU :\nEmail : contact@fagaru.com\nTéléphones : 77 531 65 96 / 78 126 27 19\nHoraires : lundi à samedi, 8h à 18h',
                telephone: 'Téléphones AE-FAGARU : 77 531 65 96 / 78 126 27 19',
                email: 'Email AE-FAGARU : contact@fagaru.com',
                formation: 'AE-FAGARU propose un accompagnement autour de la formation de conduite, de l\'inscription et du suivi. Dites-moi votre besoin précis et je vous oriente.',
                reservation: 'Pour demander un créneau, une disponibilité ou une orientation personnalisée, contactez directement AE-FAGARU au 77 531 65 96.',
                inscription: 'Pour vous inscrire, le plus simple est de contacter l\'équipe afin d\'être orienté vers la bonne formule. En général, préparez votre pièce d\'identité et vos coordonnées.',
                default: 'Je peux vous aider sur les tarifs, l\'inscription, les horaires, les documents utiles et les contacts AE-FAGARU. Si votre demande est très spécifique, appelez directement le 77 531 65 96.'
            };

            for (const [key, text] of Object.entries(responses)) {
                if (lowerMsg.includes(key)) return text;
            }
            return responses.default;
        }
    };
}
</script>

</body>
</html>

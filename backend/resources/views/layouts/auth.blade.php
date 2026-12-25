<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="themeManager()"
      x-init="initTheme()"
      :class="{ 'dark': isDark }">

<head>
    <title>@yield('title', 'Auto-École AE-FAGARU | Formation & Excellence')</title>
    <link rel="icon" href="{{ asset('images/autoecole.jpeg') }}" type="image/x-icon">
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
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

<div class="min-h-screen flex flex-col">

    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- FLASH MESSAGES --}}
    @if(session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }"
         x-show="show"
         x-init="setTimeout(() => show=false, 4000)"
         x-transition
         class="fixed top-24 left-1/2 -translate-x-1/2 z-[9999] w-full max-w-3xl px-4">
        @if(session('success'))
            <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-800 shadow-xl border border-green-300">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-800 shadow-xl border border-red-300">
                ❌ {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-800 shadow-xl border border-red-300">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @endif

    {{-- Page Heading --}}
    @isset($header)
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')
</div>

{{-- 🌙 / ☀️ Theme Switch --}}
<button @click="toggle()"
        class="fixed bottom-6 right-6 z-50 p-4 rounded-full bg-white dark:bg-slate-800 shadow-xl hover:scale-110 transition-all duration-300">
    <span x-show="!isDark">🌙</span>
    <span x-show="isDark">☀️</span>
</button>

{{-- AlpineJS Dropdown / Theme Helpers --}}
<script>
function dropdown(){
    return {
        open:false,
        closeTimer:null,
        enter(){ clearTimeout(this.closeTimer); this.open=true; },
        leave(){ this.closeTimer=setTimeout(()=>this.open=false,200); }
    }
}

function themeManager() {
    return {
        isDark:false,
        initTheme(){
            const t=localStorage.getItem('theme');
            if(t==='dark'){ this.isDark=true; document.documentElement.classList.add('dark'); }
            else if(t==='light'){ this.isDark=false; document.documentElement.classList.remove('dark'); }
            else{ this.isDark=window.matchMedia('(prefers-color-scheme: dark)').matches;
                  if(this.isDark) document.documentElement.classList.add('dark'); 
                  else document.documentElement.classList.remove('dark'); }
        },
        toggle(){
            this.isDark=!this.isDark;
            if(this.isDark){ document.documentElement.classList.add('dark'); localStorage.setItem('theme','dark'); }
            else{ document.documentElement.classList.remove('dark'); localStorage.setItem('theme','light'); }
        }
    }
}
</script>

{{-- Styles Premium --}}
<style>
.form-input-premium { @apply w-full rounded-xl bg-gray-50 border-0 px-4 py-3 text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-200; }
.form-select-premium { @apply w-full rounded-xl bg-gray-50 border-0 px-4 py-3 focus:ring-2 focus:ring-purple-500 transition-all; }
.card-premium { @apply rounded-3xl p-8 bg-white/90 backdrop-blur border border-gray-100 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.15)]; }
</style>

</body>
</html>

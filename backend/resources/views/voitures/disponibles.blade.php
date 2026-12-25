@extends('layouts.app')

@section('title', __('fleet.title'))

@section('content')

<style>
    /* === ANIMATIONS === */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.92);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(50px) scale(0.92);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-60px) scale(0.92);
        }
        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(60px) scale(0.92);
        }
        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    @keyframes shimmerGradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-20px) scale(1.03); }
    }

    @keyframes glow {
        0%, 100% { box-shadow: 0 0 30px rgba(168, 85, 247, 0.5); }
        50% { box-shadow: 0 0 60px rgba(168, 85, 247, 0.9); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.75; }
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes borderGlow {
        0%, 100% { border-color: rgba(168, 85, 247, 0.3); }
        50% { border-color: rgba(168, 85, 247, 0.8); }
    }

    @keyframes cardFloat {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-10px) scale(1.01); }
    }

    /* === UTILITY ANIMATIONS === */
    .animate-fade-in { animation: fadeInDown 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
    .animate-slide-up { animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
    .animate-slide-left { animation: slideInLeft 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
    .animate-slide-right { animation: slideInRight 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
    .animate-float { animation: float 5s ease-in-out infinite; }
    .animate-glow { animation: glow 3.5s ease-in-out infinite; }
    .animate-pulse { animation: pulse 2.5s ease-in-out infinite; }

    .delay-100 { animation-delay: 100ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-300 { animation-delay: 300ms; }
    .delay-400 { animation-delay: 400ms; }
    .delay-500 { animation-delay: 500ms; }

    /* === GLASS MORPHISM ULTRA === */
    .glass-ultra {
        backdrop-filter: blur(50px) saturate(220%) brightness(1.2);
        -webkit-backdrop-filter: blur(50px) saturate(220%) brightness(1.2);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.85));
        border: 2px solid rgba(255, 255, 255, 0.7);
        box-shadow: 0 10px 40px rgba(31, 38, 135, 0.2), inset 0 1px 0 rgba(255,255,255,0.4);
    }

    .dark .glass-ultra {
        backdrop-filter: blur(50px) saturate(220%) brightness(1.15);
        -webkit-backdrop-filter: blur(50px) saturate(220%) brightness(1.15);
        background: linear-gradient(135deg, rgba(20, 30, 48, 0.95), rgba(12, 20, 35, 0.88));
        border: 2px solid rgba(168, 139, 250, 0.25);
        box-shadow: 0 10px 40px rgba(99, 102, 241, 0.2), inset 0 1px 0 rgba(168,139,250,0.15);
    }

    /* === CARD STYLING === */
    .fleet-card {
        animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        opacity: 0;
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: 2px solid transparent;
    }

    .fleet-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(99, 102, 241, 0.1));
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 0;
    }

    .fleet-card:hover::before {
        opacity: 1;
    }

    .fleet-card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 30px 80px rgba(168, 85, 247, 0.3);
        border-color: rgba(168, 85, 247, 0.4);
    }

    .fleet-card:nth-child(1) { animation-delay: 100ms; }
    .fleet-card:nth-child(2) { animation-delay: 150ms; }
    .fleet-card:nth-child(3) { animation-delay: 200ms; }
    .fleet-card:nth-child(4) { animation-delay: 250ms; }
    .fleet-card:nth-child(5) { animation-delay: 300ms; }
    .fleet-card:nth-child(6) { animation-delay: 350ms; }

    /* === IMAGE CONTAINER === */
    .card-image {
        position: relative;
        overflow: hidden;
        height: 16rem;
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .fleet-card:hover .card-image img {
        transform: scale(1.15) rotate(2deg);
        filter: brightness(1.1) contrast(1.1);
    }

    .card-image::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.2) 0%, rgba(99, 102, 241, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 1;
    }

    .fleet-card:hover .card-image::after {
        opacity: 1;
    }

    /* === PRICE BADGE === */
    .price-badge {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.9), rgba(236, 72, 153, 0.8));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 0.875rem 1.5rem;
        border-radius: 1.25rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 10px 30px rgba(168, 85, 247, 0.4);
        z-index: 10;
        animation: slideInRight 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s both;
    }

    .price-badge-value {
        font-weight: 950;
        font-size: 1.375rem;
        background: linear-gradient(135deg, #fff, #fef2f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    }

    .price-badge-unit {
        font-weight: 800;
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.9);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* === HEADER SECTION === */
    .header-section {
        animation: fadeInDown 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .header-title {
        font-size: 3.5rem;
        font-weight: 950;
        letter-spacing: -2px;
        color: #111827;
        line-height: 1.1;
    }

    .dark .header-title {
        color: #f1f5f9;
    }

    .header-title-highlight {
        background: linear-gradient(135deg, #a855f7, #ec4899, #f472b6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% 200%;
        animation: shimmerGradient 4s ease infinite;
    }

    .header-subtitle {
        font-size: 1.25rem;
        font-weight: 700;
        color: #6b7280;
        margin-top: 0.75rem;
    }

    .dark .header-subtitle {
        color: #cbd5e1;
    }

    /* === AVAILABLE BADGE === */
    .available-badge {
        animation: slideInRight 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s both;
    }

    .badge-glass {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(249, 240, 255, 0.85));
        backdrop-filter: blur(30px);
        border: 2px solid rgba(168, 85, 247, 0.3);
        box-shadow: 0 10px 40px rgba(168, 85, 247, 0.2), inset 0 1px 0 rgba(255,255,255,0.4);
    }

    .dark .badge-glass {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(24, 33, 51, 0.8));
        border-color: rgba(168, 139, 250, 0.3);
        box-shadow: 0 10px 40px rgba(99, 102, 241, 0.15), inset 0 1px 0 rgba(168,139,250,0.1);
    }

    .badge-icon {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1rem;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.15));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        box-shadow: 0 5px 20px rgba(16, 185, 129, 0.2);
    }

    .badge-text {
        font-size: 0.85rem;
        font-weight: 900;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .dark .badge-text {
        color: #cbd5e1;
    }

    .badge-number {
        font-size: 2rem;
        font-weight: 950;
        background: linear-gradient(135deg, #10b981, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* === CARD CONTENT === */
    .card-content {
        padding: 2rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        position: relative;
        z-index: 2;
    }

    .card-marque {
        font-size: 0.85rem;
        font-weight: 900;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        background: linear-gradient(135deg, #a855f7, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .dark .card-marque {
        background: linear-gradient(135deg, #d8b4fe, #f472b6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card-modele {
        font-size: 1.875rem;
        font-weight: 900;
        color: #111827;
        letter-spacing: -0.5px;
        margin-bottom: 1rem;
    }

    .dark .card-modele {
        color: #f1f5f9;
    }

    .card-annee {
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(99, 102, 241, 0.08));
        border: 1.5px solid rgba(168, 85, 247, 0.2);
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.875rem;
        color: #6366f1;
    }

    .dark .card-annee {
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1), rgba(99, 102, 241, 0.05));
        border-color: rgba(168, 139, 250, 0.25);
        color: #a78bfa;
    }

    /* === SPECS SECTION === */
    .specs-section {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        padding: 1.5rem 0;
        border-top: 2px solid rgba(168, 85, 247, 0.1);
        border-bottom: 2px solid rgba(168, 85, 247, 0.1);
        margin: 1.5rem 0;
    }

    .spec-item {
        text-align: center;
    }

    .spec-label {
        font-size: 0.75rem;
        font-weight: 900;
        color: #a855f7;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 0.5rem;
    }

    .dark .spec-label {
        color: #d8b4fe;
    }

    .spec-value {
        font-size: 1rem;
        font-weight: 850;
        color: #1f2937;
        text-transform: capitalize;
    }

    .dark .spec-value {
        color: #f1f5f9;
    }

    /* === ACTIONS SECTION === */
    .actions-section {
        display: flex;
        gap: 1rem;
        margin-top: auto;
    }

    .btn-details {
        flex: 1;
        padding: 1.125rem 1.5rem;
        border-radius: 1.25rem;
        font-weight: 900;
        font-size: 1rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background: linear-gradient(135deg, #6366f1, #a855f7);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
        text-decoration: none;
    }

    .btn-details::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-details:hover::before {
        width: 400px;
        height: 400px;
    }

    .btn-details:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 20px 50px rgba(99, 102, 241, 0.5);
    }

    .btn-details span {
        position: relative;
        z-index: 1;
    }

    .btn-favorite {
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 1.25rem;
        font-size: 1.5rem;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15), rgba(168, 85, 247, 0.1));
        border: 2px solid rgba(168, 85, 247, 0.3);
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 5px 20px rgba(168, 85, 247, 0.1);
    }

    .btn-favorite:hover {
        transform: scale(1.12) rotate(10deg);
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.3), rgba(168, 85, 247, 0.2));
        box-shadow: 0 10px 30px rgba(168, 85, 247, 0.3);
    }

    .dark .btn-favorite {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(168, 85, 247, 0.08));
        border-color: rgba(168, 139, 250, 0.25);
    }

    .dark .btn-favorite:hover {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(168, 85, 247, 0.15));
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25);
    }

    /* === BACK BUTTON === */
    .back-link {
        animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.8s both;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 900;
        font-size: 1.125rem;
        color: #6366f1;
        transition: all 0.4s ease;
        position: relative;
    }

    .dark .back-link {
        color: #a78bfa;
    }

    .back-link:hover {
        color: #a855f7;
        transform: translateX(-4px);
    }

    .dark .back-link:hover {
        color: #d8b4fe;
    }

    .back-link svg {
        width: 1.5rem;
        height: 1.5rem;
        transition: transform 0.4s ease;
    }

    .back-link:hover svg {
        transform: translateX(-4px);
    }

    /* === BACKGROUND === */
    body {
        background: linear-gradient(135deg, #f9fafb 0%, #f0f4f8 100%);
    }

    body.dark {
        background: linear-gradient(135deg, #0f172a 0%, #1a1f3a 100%);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .header-title {
            font-size: 2.5rem;
        }

        .specs-section {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .fleet-card {
            margin: 0 auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="relative min-h-screen py-16 lg:py-24 px-4 sm:px-6 lg:px-8 overflow-x-hidden
            bg-gradient-to-br from-slate-50 via-white to-indigo-50/40
            dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950/30">

    {{-- BACKGROUND GLOWS --}}
    <div class="fixed inset-0 -z-50 pointer-events-none overflow-hidden">
        <div class="absolute -top-60 -right-60 w-[600px] h-[600px] 
                    bg-purple-500/25 blur-[150px] rounded-full 
                    dark:bg-purple-600/15 animate-float"></div>
        <div class="absolute -bottom-60 -left-60 w-[550px] h-[550px] 
                    bg-indigo-500/20 blur-[140px] rounded-full 
                    dark:bg-indigo-600/10 animate-pulse"></div>
        <div class="absolute top-1/2 left-1/3 w-[450px] h-[450px] 
                    bg-pink-500/15 blur-[130px] rounded-full 
                    dark:bg-pink-600/8 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="header-section mb-20">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-10">
                <div>
                    <h1 class="header-title mb-3">
                        {{ __('fleet.header') }}
                        <span class="header-title-highlight">{{ __('fleet.premium') }}</span>
                    </h1>
                    <p class="header-subtitle">
                        {{ __('fleet.subtitle') }}
                    </p>
                </div>

                {{-- AVAILABLE BADGE --}}
                @php
                    $voitures_disponibles = $voitures->filter(
                        fn ($voiture) => $voiture->statutReel() === 'disponible'
                    )->count();
                @endphp

                <div class="available-badge">
                    <div class="badge-glass rounded-[2rem] p-7 flex items-center gap-6 w-full md:w-auto">
                        <div class="badge-icon">✔️</div>
                        <div>
                            <p class="badge-text">{{ __('fleet.available') }}</p>
                            <p class="badge-number">{{ $voitures_disponibles }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mb-20">
            @foreach($voitures as $voiture)
            <div class="fleet-card glass-ultra rounded-[2.5rem] overflow-hidden shadow-xl flex flex-col">

                {{-- IMAGE --}}
                <div class="card-image">
                    @if($voiture->image)
                        <img src="{{ asset('storage/' . $voiture->image) }}" 
                             alt="{{ $voiture->modele }}"
                             onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1000'">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center text-4xl">
                            🚗
                        </div>
                    @endif

                    {{-- PRICE BADGE --}}
                    <div class="price-badge">
                        <div class="price-badge-value">
                            {{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}
                        </div>
                        <div class="price-badge-unit">{{ __('fleet.price_unit') }}</div>
                    </div>
                </div>

                {{-- CONTENT --}}
                <div class="card-content">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex-1">
                            <p class="card-marque">{{ $voiture->marque }}</p>
                            <h3 class="card-modele">{{ $voiture->modele }}</h3>
                        </div>
                        <span class="card-annee">{{ $voiture->annee }}</span>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="actions-section">
                        <a href="{{ route('previsions.show', $voiture->id) }}"
                           class="btn-details">
                            <span>{{ __('fleet.view_details') }} →</span>
                        </a>
                        <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" class="contents">
                            @csrf
                            <button type="submit" class="btn-favorite">
                                ❤️
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- BACK BUTTON --}}
        <div class="text-center border-t-2 border-purple-200 dark:border-purple-900/30 pt-12">
            <a href="{{ route('previsions.index') }}" class="back-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>{{ __('fleet.back') }}</span>
            </a>
        </div>

    </div>
</div>

@endsection 
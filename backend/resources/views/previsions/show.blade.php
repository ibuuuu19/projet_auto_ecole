@extends('layouts.app')

@section('title', $voiture->marque . ' ' . $voiture->modele . ' - ' . __('fleet.vehicle_title_suffix'))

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
        0%, 100% { box-shadow: 0 0 30px rgba(212, 170, 85, 0.45); }
        50% { box-shadow: 0 0 60px rgba(212, 170, 85, 0.8); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.75; }
    }

    @keyframes borderGlow {
        0%, 100% { border-color: rgba(212, 170, 85, 0.28); box-shadow: 0 0 20px rgba(212, 170, 85, 0.16); }
        50% { border-color: rgba(212, 170, 85, 0.72); box-shadow: 0 0 40px rgba(212, 170, 85, 0.36); }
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

    /* === GLASS MORPHISM ULTRA === */
    .glass-ultra {
        backdrop-filter: blur(50px) saturate(220%) brightness(1.2);
        -webkit-backdrop-filter: blur(50px) saturate(220%) brightness(1.2);
        background: linear-gradient(135deg, rgba(255, 251, 243, 0.98), rgba(249, 242, 224, 0.88));
        border: 2px solid rgba(212, 170, 85, 0.18);
        box-shadow: 0 10px 40px rgba(143, 102, 33, 0.18), inset 0 1px 0 rgba(255,255,255,0.45);
    }

    .dark .glass-ultra {
        backdrop-filter: blur(50px) saturate(220%) brightness(1.15);
        -webkit-backdrop-filter: blur(50px) saturate(220%) brightness(1.15);
        background: linear-gradient(135deg, rgba(20, 24, 33, 0.95), rgba(11, 15, 22, 0.9));
        border: 2px solid rgba(212, 170, 85, 0.2);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(212,170,85,0.12);
    }

    /* === HEADER SECTION === */
    .header-section {
        animation: fadeInDown 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .header-container {
        position: relative;
        overflow: hidden;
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

    .header-gradient {
        background: linear-gradient(135deg, #d4aa55, #f0cf86, #8f2331);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% 200%;
        animation: shimmerGradient 4s ease infinite;
    }

    .header-subtitle {
        font-size: 1.125rem;
        font-weight: 700;
        color: #6b7280;
        margin-top: 0.75rem;
    }

    .dark .header-subtitle {
        color: #cbd5e1;
    }

    .header-glow {
        position: absolute;
        top: -30px;
        left: -30px;
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, rgba(212, 170, 85, 0.22), rgba(143, 35, 49, 0.14));
        border-radius: 50%;
        filter: blur(80px);
        animation: float 5s ease-in-out infinite;
    }

    /* === IMAGE SECTION === */
    .image-container {
        position: relative;
        overflow: hidden;
        border-radius: 2rem;
        animation: slideInLeft 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .image-wrapper {
        position: relative;
        overflow: hidden;
        height: 28rem;
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
    }

    .image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .image-container:hover .image-wrapper img {
        transform: scale(1.15) rotate(1deg);
        filter: brightness(1.1) contrast(1.1) saturate(1.2);
    }

    .image-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(212, 170, 85, 0.24) 0%, rgba(143, 35, 49, 0.14) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 2;
    }

    .image-container:hover .image-overlay {
        opacity: 1;
    }

    .image-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #e5e7eb, #f3f4f6);
        dark:background: linear-gradient(135deg, #374151, #4b5563);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }

    /* === PRICE BADGE === */
    .price-badge {
        position: absolute;
        bottom: 2rem;
        right: 2rem;
        z-index: 10;
        animation: slideInRight 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s both;
    }

    .price-badge-content {
        background: linear-gradient(135deg, #d4aa55, #b8873b, #8f2331);
        backdrop-filter: blur(20px);
        padding: 1.25rem 2rem;
        border-radius: 1.5rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 15px 40px rgba(143, 35, 49, 0.28);
    }

    .price-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 900;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.95);
        margin-bottom: 0.5rem;
    }

    .price-value {
        font-size: 1.875rem;
        font-weight: 950;
        color: white;
        letter-spacing: -0.5px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    /* === INFO SECTION === */
    .info-section {
        animation: slideInRight 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s both;
    }

    .info-card {
        animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        opacity: 0;
    }

    .info-card:nth-child(1) { animation-delay: 200ms; }
    .info-card:nth-child(2) { animation-delay: 250ms; }
    .info-card:nth-child(3) { animation-delay: 300ms; }
    .info-card:nth-child(4) { animation-delay: 350ms; }

    .info-card-glass {
        background: linear-gradient(135deg, rgba(255, 251, 243, 0.96), rgba(249, 243, 229, 0.9));
        backdrop-filter: blur(30px);
        border: 2px solid rgba(212, 170, 85, 0.18);
        box-shadow: 0 10px 35px rgba(143, 102, 33, 0.12), inset 0 1px 0 rgba(255,255,255,0.4);
        padding: 1.75rem;
        border-radius: 1.5rem;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dark .info-card-glass {
        background: linear-gradient(135deg, rgba(24, 29, 39, 0.92), rgba(17, 21, 30, 0.84));
        border-color: rgba(212, 170, 85, 0.2);
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(212,170,85,0.08);
    }

    .info-card-glass:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(212, 170, 85, 0.42);
    }

    .dark .info-card-glass:hover {
        border-color: rgba(212, 170, 85, 0.38);
    }

    .info-label {
        font-size: 0.85rem;
        font-weight: 900;
        letter-spacing: 1px;
        text-transform: uppercase;
        background: linear-gradient(135deg, #b8873b, #8f2331);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dark .info-label {
        background: linear-gradient(135deg, #f0cf86, #d4aa55);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .info-value {
        font-size: 1.5rem;
        font-weight: 950;
        color: #111827;
        margin-top: 0.5rem;
        letter-spacing: -0.5px;
    }

    .dark .info-value {
        color: #f1f5f9;
    }

    .status-badge {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 1rem;
        font-weight: 900;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .status-disponible {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .status-louée {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .status-maintenance {
        background: linear-gradient(135deg, #f97316, #ea580c);
        color: white;
    }

    .status-indisponible {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    /* === SPECS GRID === */
    .specs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.4s both;
    }

    .spec-item {
        text-align: center;
        padding: 1.5rem;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, rgba(212, 170, 85, 0.1), rgba(143, 35, 49, 0.05));
        border: 1.5px solid rgba(212, 170, 85, 0.18);
        transition: all 0.4s ease;
    }

    .dark .spec-item {
        background: linear-gradient(135deg, rgba(212, 170, 85, 0.08), rgba(143, 35, 49, 0.04));
        border-color: rgba(212, 170, 85, 0.18);
    }

    .spec-item:hover {
        transform: translateY(-6px) scale(1.02);
        background: linear-gradient(135deg, rgba(212, 170, 85, 0.16), rgba(143, 35, 49, 0.08));
        border-color: rgba(212, 170, 85, 0.34);
    }

    .spec-label {
        font-size: 0.8rem;
        font-weight: 900;
        color: #b8873b;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.75rem;
    }

    .dark .spec-label {
        color: #f0cf86;
    }

    .spec-value {
        font-size: 1.5rem;
        font-weight: 950;
        color: #1f2937;
    }

    .dark .spec-value {
        color: #f1f5f9;
    }

    /* === ACTIONS === */
    .actions-section {
        display: flex;
        gap: 1.5rem;
        animation: slideInUp 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s both;
    }

    .btn-action {
        position: relative;
        padding: 1.25rem 2rem;
        border-radius: 1.25rem;
        font-weight: 900;
        font-size: 1rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        overflow: hidden;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 1;
    }

    .btn-action::before {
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
        z-index: 0;
    }

    .btn-action:hover::before {
        width: 500px;
        height: 500px;
    }

    .btn-action span {
        position: relative;
        z-index: 1;
    }

    .btn-back {
        background: linear-gradient(135deg, rgba(255, 251, 243, 0.95), rgba(249, 243, 229, 0.84));
        color: #8f2331;
        border: 2.5px solid rgba(212, 170, 85, 0.34);
        box-shadow: 0 10px 35px rgba(143, 102, 33, 0.12);
    }

    .dark .btn-back {
        background: linear-gradient(135deg, rgba(24, 29, 39, 0.92), rgba(17, 21, 30, 0.84));
        color: #f0cf86;
        border-color: rgba(212, 170, 85, 0.22);
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.16);
    }

    .btn-back:hover {
        transform: translateY(-4px) scale(1.03);
        background: linear-gradient(135deg, rgba(255, 251, 243, 1), rgba(251, 246, 236, 0.98));
        color: #8f2331;
        border-color: rgba(212, 170, 85, 0.5);
    }

    .dark .btn-back:hover {
        background: linear-gradient(135deg, rgba(28, 34, 45, 0.96), rgba(18, 22, 31, 0.9));
        color: #f5d78f;
        border-color: rgba(212, 170, 85, 0.4);
    }

    .btn-view {
        background: linear-gradient(135deg, #d4aa55, #b8873b, #8f2331);
        background-size: 200% 200%;
        animation: shimmerGradient 5s ease infinite;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 15px 40px rgba(143, 35, 49, 0.24);
    }

    .btn-view:hover {
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 25px 60px rgba(143, 35, 49, 0.34);
    }

    /* === BACKGROUND === */
    body {
        background: linear-gradient(135deg, #fbf8f1 0%, #f1e9d8 100%);
    }

    body.dark {
        background: linear-gradient(135deg, #0f141b 0%, #171c24 100%);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .header-title {
            font-size: 2.5rem;
        }

        .specs-grid {
            grid-template-columns: 1fr;
        }

        .actions-section {
            flex-direction: column;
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
            bg-gradient-to-br from-amber-50 via-white to-stone-100
            dark:from-slate-950 dark:via-stone-950 dark:to-slate-900">

    {{-- BACKGROUND GLOWS --}}
    <div class="fixed inset-0 -z-50 pointer-events-none overflow-hidden">
        <div class="absolute -top-60 -right-60 w-[600px] h-[600px] 
                    bg-amber-300/30 blur-[150px] rounded-full 
                    dark:bg-amber-500/12 animate-float"></div>
        <div class="absolute -bottom-60 -left-60 w-[550px] h-[550px] 
                    bg-rose-400/18 blur-[140px] rounded-full 
                    dark:bg-rose-700/10 animate-pulse"></div>
        <div class="absolute top-1/2 left-1/3 w-[450px] h-[450px] 
                    bg-yellow-300/18 blur-[130px] rounded-full 
                    dark:bg-yellow-500/8 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto">

        {{-- HEADER --}}
        <header class="header-section mb-20">
            <div class="glass-ultra rounded-[2.5rem] p-10 md:p-16 overflow-hidden relative">
                <div class="header-glow"></div>
                
                <div class="relative z-10">
                    <h1 class="header-title">
                        <span class="header-gradient">{{ $voiture->marque }}</span>
                        <br/>
                        {{ $voiture->modele }}
                    </h1>
                    <p class="header-subtitle">
                        {{ __('fleet.vehicle_subtitle') }}
                    </p>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">

            {{-- IMAGE SECTION --}}
            <div class="image-container glass-ultra rounded-[2.5rem] overflow-hidden shadow-2xl">
                <div class="image-wrapper">
                    @if($voiture->image)
                        <img src="{{ asset('storage/' . $voiture->image) }}"
                             alt="{{ $voiture->modele }}"
                             onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1000'">
                    @else
                        <div class="image-placeholder">🚗</div>
                    @endif
                    <div class="image-overlay"></div>
                </div>

                {{-- PRICE BADGE --}}
                <div class="price-badge">
                    <div class="price-badge-content">
                        <span class="price-label">{{ __('fleet.daily_rate') }}</span>
                        <span class="price-value">
                            {{ number_format($voiture->tarif_journalier ?? 75000, 0, ',', ' ') }}
                        </span>
                        <span class="price-label" style="margin-top: 0.25rem;">FCFA</span>
                    </div>
                </div>
            </div>

            {{-- INFO SECTION --}}
            <div class="info-section space-y-6">

                {{-- IMMATRICULATION --}}
                <div class="info-card">
                    <div class="info-card-glass">
                        <p class="info-label">{{ __('fleet.plate') }}</p>
                        <p class="info-value">{{ $voiture->immatriculation ?? 'XXX-000-XX' }}</p>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="info-card">
                    <div class="info-card-glass">
                        <p class="info-label">{{ __('fleet.status') }}</p>
                        @php
                            $statut = $voiture->statutReel() ?? 'indisponible';
                            $statusLabels = [
                                'disponible'   => __('fleet.status_available'),
                                'louée'        => __('fleet.status_rented'),
                                'maintenance'  => __('fleet.status_maintenance'),
                                'indisponible' => __('fleet.status_unavailable'),
                            ];
                            $statusLabel = $statusLabels[$statut] ?? ucfirst($statut);
                        @endphp
                        <span class="status-badge status-{{ $statut }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                {{-- SPECS --}}
                <div class="specs-grid">
                    <div class="spec-item">
                        <p class="spec-label">{{ __('fleet.year') }}</p>
                        <p class="spec-value">{{ $voiture->annee ?? 'N/A' }}</p>
                    </div>

                    <div class="spec-item">
                        <p class="spec-label">{{ __('fleet.fuel') }}</p>
                        <p class="spec-value">{{ ucfirst($voiture->carburant ?? 'N/A') }}</p>
                    </div>

                    <div class="spec-item">
                        <p class="spec-label">{{ __('fleet.transmission') }}</p>
                        <p class="spec-value">{{ ucfirst($voiture->transmission ?? 'N/A') }}</p>
                    </div>

                    <div class="spec-item">
                        <p class="spec-label">{{ __('fleet.seats') }}</p>
                        <p class="spec-value">{{ $voiture->places ?? 'N/A' }}</p>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="actions-section">
                    <a href="{{ route('voitures.disponibles') }}" class="btn-action btn-back">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>{{ __('fleet.back') }}</span>
                    </a>
                    <a href="{{ route('previsions.index', $voiture->id) }}" class="btn-action btn-view">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" 
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ __('fleet.view_available') }}</span>
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection

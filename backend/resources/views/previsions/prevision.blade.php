@extends('layouts.app')

@section('title', __('forecast.title'))

@section('content')

@once
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
@endonce

@php
    $contractsCount = $contrats->count();
    $vehiclesCount = $voitures->count();
    $locationsCount = $locations->count();
    $averageTicket = $contractsCount > 0 ? (int) round($revenuPrevisionnel / max(1, $contractsCount)) : 0;
    $graphPeak = collect($graph)->max('previsionnel') ?? 0;
    $safePeak = max(1, (int) $graphPeak);
@endphp

<style>
    :root {
        --fp-gold: #c8a44a;
        --fp-gold-2: #efd89b;
        --fp-gold-3: #8d6a1d;
        --fp-ink: #06070b;
        --fp-surface: rgba(15, 17, 23, 0.92);
        --fp-surface-2: rgba(20, 24, 31, 0.86);
        --fp-panel: rgba(255, 255, 255, 0.05);
        --fp-border: rgba(255, 255, 255, 0.08);
        --fp-border-strong: rgba(200, 164, 74, 0.34);
        --fp-text: #f5f1e8;
        --fp-text-soft: #c6c1b0;
        --fp-text-muted: #8b8574;
        --fp-emerald: #3fbc86;
        --fp-emerald-dim: rgba(63, 188, 134, 0.16);
        --fp-danger: #ff786a;
        --fp-shadow: 0 30px 90px rgba(0, 0, 0, 0.32);
        --fp-font-ui: 'DM Sans', sans-serif;
        --fp-font-display: 'Cormorant Garamond', serif;
        --fp-font-mono: 'DM Mono', monospace;
    }

    html:not(.dark) {
        --fp-ink: #f6f1e6;
        --fp-surface: rgba(255, 251, 244, 0.92);
        --fp-surface-2: rgba(255, 247, 235, 0.88);
        --fp-panel: rgba(255, 255, 255, 0.72);
        --fp-border: rgba(95, 71, 19, 0.10);
        --fp-border-strong: rgba(164, 120, 30, 0.34);
        --fp-text: #16130c;
        --fp-text-soft: #5b5344;
        --fp-text-muted: #8f8166;
        --fp-emerald: #15744a;
        --fp-emerald-dim: rgba(21, 116, 74, 0.10);
        --fp-danger: #c44f3b;
        --fp-shadow: 0 22px 60px rgba(94, 72, 24, 0.10);
    }

    @keyframes fpFadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fpGlowShift {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); opacity: .52; }
        50% { transform: translate3d(16px, -10px, 0) scale(1.06); opacity: .75; }
    }

    .fp-page {
        position: relative;
        overflow: hidden;
        min-height: 100vh;
        padding: 3rem 1rem 4rem;
        background:
            radial-gradient(circle at top right, rgba(200, 164, 74, 0.14), transparent 25%),
            radial-gradient(circle at bottom left, rgba(200, 164, 74, 0.10), transparent 24%),
            linear-gradient(180deg, color-mix(in srgb, var(--fp-ink) 88%, #000 12%) 0%, var(--fp-ink) 100%);
    }

    html:not(.dark) .fp-page {
        background:
            radial-gradient(circle at top right, rgba(200, 164, 74, 0.18), transparent 25%),
            radial-gradient(circle at bottom left, rgba(200, 164, 74, 0.12), transparent 24%),
            linear-gradient(180deg, #f8f3e8 0%, #f2eadc 100%);
    }

    .fp-page::before,
    .fp-page::after {
        content: '';
        position: fixed;
        inset: auto;
        border-radius: 999px;
        pointer-events: none;
        filter: blur(100px);
        animation: fpGlowShift 14s ease-in-out infinite;
        z-index: 0;
    }

    .fp-page::before {
        width: 22rem;
        height: 22rem;
        top: -8rem;
        right: -7rem;
        background: rgba(200, 164, 74, 0.16);
    }

    .fp-page::after {
        width: 24rem;
        height: 24rem;
        bottom: -10rem;
        left: -8rem;
        background: rgba(239, 216, 155, 0.10);
        animation-delay: 4s;
    }

    .fp-shell {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
    }

    .fp-card {
        background: var(--fp-surface);
        border: 1px solid var(--fp-border);
        box-shadow: var(--fp-shadow);
        backdrop-filter: blur(28px);
        -webkit-backdrop-filter: blur(28px);
    }

    .fp-hero {
        border-radius: 34px;
        padding: 2rem;
        overflow: hidden;
        position: relative;
        animation: fpFadeUp .7s ease both;
        background:
            linear-gradient(135deg, rgba(200, 164, 74, 0.12), transparent 36%),
            linear-gradient(180deg, color-mix(in srgb, var(--fp-surface) 90%, #000 10%), var(--fp-surface-2));
    }

    .fp-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            linear-gradient(125deg, rgba(255,255,255,.06), transparent 18%),
            repeating-linear-gradient(90deg, transparent, transparent 80px, rgba(255,255,255,.015) 80px, rgba(255,255,255,.015) 81px);
    }

    .fp-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(280px, .9fr);
        gap: 1.25rem;
        align-items: stretch;
    }

    .fp-badge {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        padding: .42rem .9rem;
        border-radius: 999px;
        font-family: var(--fp-font-mono);
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: var(--fp-gold-2);
        background: rgba(200, 164, 74, 0.12);
        border: 1px solid rgba(200, 164, 74, 0.22);
    }

    .fp-badge::before {
        content: '';
        width: .45rem;
        height: .45rem;
        border-radius: 999px;
        background: var(--fp-gold);
        box-shadow: 0 0 16px rgba(200, 164, 74, 0.52);
    }

    .fp-title {
        margin-top: 1rem;
        font-family: var(--fp-font-display);
        font-size: clamp(2.5rem, 5vw, 4.7rem);
        line-height: .95;
        font-weight: 700;
        letter-spacing: -.03em;
        color: var(--fp-text);
    }

    .fp-title-accent {
        display: block;
        color: var(--fp-gold-2);
    }

    .fp-subtitle {
        max-width: 46rem;
        margin-top: 1rem;
        color: var(--fp-text-soft);
        font-size: 1rem;
        line-height: 1.8;
    }

    .fp-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .85rem;
        margin-top: 1.5rem;
    }

    .fp-strip-item {
        padding: 1rem 1.05rem;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--fp-border);
    }

    .fp-strip-label {
        font-family: var(--fp-font-mono);
        font-size: .62rem;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--fp-text-muted);
    }

    .fp-strip-value {
        margin-top: .55rem;
        color: var(--fp-text);
        font-size: 1.55rem;
        font-weight: 700;
    }

    .fp-strip-note {
        margin-top: .25rem;
        color: var(--fp-text-soft);
        font-size: .76rem;
    }

    .fp-side {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        padding: 1.25rem;
        border-radius: 28px;
        background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.025));
        border: 1px solid var(--fp-border-strong);
    }

    .fp-side-title {
        color: var(--fp-gold-2);
        font-family: var(--fp-font-mono);
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .16em;
    }

    .fp-side-heading {
        margin-top: .45rem;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--fp-text);
    }

    .fp-side-copy {
        margin-top: .5rem;
        color: var(--fp-text-soft);
        line-height: 1.75;
        font-size: .85rem;
    }

    .fp-filter {
        display: grid;
        gap: .9rem;
        padding-top: .3rem;
    }

    .fp-filter-label {
        font-family: var(--fp-font-mono);
        font-size: .65rem;
        color: var(--fp-text-muted);
        text-transform: uppercase;
        letter-spacing: .14em;
    }

    .fp-filter-row {
        display: flex;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .fp-input {
        flex: 1 1 7rem;
        min-width: 0;
        height: 3.2rem;
        border-radius: 16px;
        border: 1px solid var(--fp-border-strong);
        background: rgba(255,255,255,.04);
        color: var(--fp-text);
        padding: 0 1rem;
        font-size: .95rem;
        font-weight: 600;
        outline: none;
    }

    .fp-input:focus {
        border-color: rgba(239, 216, 155, 0.7);
        box-shadow: 0 0 0 4px rgba(200, 164, 74, 0.10);
    }

    .fp-btn {
        height: 3.2rem;
        border: 0;
        border-radius: 16px;
        padding: 0 1.2rem;
        cursor: pointer;
        font-weight: 700;
        letter-spacing: .04em;
        transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
    }

    .fp-btn-primary {
        color: #1f1608;
        background: linear-gradient(135deg, var(--fp-gold-2), var(--fp-gold));
        box-shadow: 0 14px 36px rgba(200, 164, 74, 0.24);
    }

    .fp-btn-primary:hover,
    .fp-btn-ghost:hover,
    .fp-link-back:hover {
        transform: translateY(-2px);
    }

    .fp-btn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--fp-gold-2);
        background: rgba(200, 164, 74, 0.10);
        border: 1px solid rgba(200, 164, 74, 0.24);
    }

    .fp-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .fp-kpi {
        border-radius: 28px;
        padding: 1.5rem;
        animation: fpFadeUp .7s ease both;
    }

    .fp-kpi:nth-child(1) { animation-delay: .08s; }
    .fp-kpi:nth-child(2) { animation-delay: .16s; }
    .fp-kpi:nth-child(3) { animation-delay: .24s; }

    .fp-kpi-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .fp-kpi-label {
        color: var(--fp-text-muted);
        font-family: var(--fp-font-mono);
        font-size: .66rem;
        text-transform: uppercase;
        letter-spacing: .16em;
    }

    .fp-kpi-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: var(--fp-gold-2);
        background: rgba(200, 164, 74, 0.12);
        border: 1px solid rgba(200, 164, 74, 0.24);
    }

    .fp-kpi-value {
        margin-top: 1rem;
        font-size: clamp(2rem, 3.4vw, 3rem);
        line-height: 1;
        font-weight: 800;
        color: var(--fp-text);
    }

    .fp-kpi-sub {
        margin-top: .55rem;
        font-size: .86rem;
        color: var(--fp-text-soft);
        line-height: 1.65;
    }

    .fp-kpi-sub strong {
        color: var(--fp-gold-2);
    }

    .fp-chart {
        margin-top: 1.5rem;
        border-radius: 32px;
        padding: 1.6rem;
        animation: fpFadeUp .7s ease .18s both;
    }

    .fp-chart-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }

    .fp-section-kicker {
        font-family: var(--fp-font-mono);
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: var(--fp-gold-2);
    }

    .fp-section-title {
        margin-top: .45rem;
        font-size: 1.7rem;
        font-weight: 800;
        color: var(--fp-text);
    }

    .fp-section-copy {
        margin-top: .35rem;
        color: var(--fp-text-soft);
        font-size: .92rem;
        line-height: 1.75;
    }

    .fp-chart-meta {
        min-width: 14rem;
        display: grid;
        gap: .6rem;
    }

    .fp-meta-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .8rem .95rem;
        border-radius: 16px;
        background: rgba(255,255,255,.04);
        border: 1px solid var(--fp-border);
        color: var(--fp-text-soft);
        font-size: .82rem;
    }

    .fp-meta-item strong {
        color: var(--fp-gold-2);
        font-family: var(--fp-font-mono);
        font-size: .85rem;
    }

    .fp-chart-canvas {
        position: relative;
        height: 380px;
    }

    .fp-details-head {
        margin-top: 1.7rem;
        animation: fpFadeUp .7s ease .26s both;
    }

    .fp-contracts {
        display: grid;
        gap: 1rem;
        margin-top: 1.1rem;
    }

    .fp-contract {
        position: relative;
        overflow: hidden;
        padding: 1.5rem;
        border-radius: 28px;
        animation: fpFadeUp .7s ease both;
    }

    .fp-contract::before {
        content: '';
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: linear-gradient(180deg, var(--fp-gold-2), var(--fp-gold-3));
    }

    .fp-contract:nth-child(1) { animation-delay: .08s; }
    .fp-contract:nth-child(2) { animation-delay: .14s; }
    .fp-contract:nth-child(3) { animation-delay: .20s; }
    .fp-contract:nth-child(4) { animation-delay: .26s; }
    .fp-contract:nth-child(5) { animation-delay: .32s; }
    .fp-contract:nth-child(n+6) { animation-delay: .38s; }

    .fp-contract-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(220px, .9fr);
        gap: 1.25rem;
        align-items: center;
    }

    .fp-contract-title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .65rem;
        font-size: clamp(1.35rem, 2vw, 1.9rem);
        font-weight: 800;
        color: var(--fp-text);
    }

    .fp-contract-badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .4rem .75rem;
        border-radius: 999px;
        background: rgba(200, 164, 74, 0.10);
        border: 1px solid rgba(200, 164, 74, 0.24);
        color: var(--fp-gold-2);
        font-family: var(--fp-font-mono);
        font-size: .68rem;
        letter-spacing: .10em;
        text-transform: uppercase;
    }

    .fp-contract-meta {
        display: flex;
        flex-wrap: wrap;
        gap: .65rem;
        margin-top: 1rem;
    }

    .fp-pill {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .58rem .85rem;
        border-radius: 999px;
        background: rgba(255,255,255,.04);
        border: 1px solid var(--fp-border);
        color: var(--fp-text-soft);
        font-size: .78rem;
        line-height: 1;
    }

    .fp-pill strong {
        color: var(--fp-text);
    }

    .fp-pill-danger {
        color: #ffd0c8;
        background: rgba(255, 120, 106, 0.10);
        border-color: rgba(255, 120, 106, 0.20);
    }

    html:not(.dark) .fp-pill-danger {
        color: var(--fp-danger);
        background: rgba(196, 79, 59, 0.08);
    }

    .fp-amount {
        text-align: right;
    }

    .fp-amount-label {
        font-family: var(--fp-font-mono);
        font-size: .66rem;
        text-transform: uppercase;
        letter-spacing: .15em;
        color: var(--fp-text-muted);
    }

    .fp-amount-value {
        margin-top: .55rem;
        font-size: clamp(1.8rem, 3vw, 2.7rem);
        font-weight: 800;
        color: var(--fp-gold-2);
    }

    .fp-amount-note {
        margin-top: .45rem;
        color: var(--fp-text-soft);
        font-size: .78rem;
    }

    .fp-empty {
        margin-top: 1rem;
        border-radius: 28px;
        padding: 3rem 1.5rem;
        text-align: center;
        animation: fpFadeUp .7s ease .18s both;
    }

    .fp-empty-icon {
        font-size: 3rem;
    }

    .fp-empty-title {
        margin-top: 1rem;
        font-size: 1.9rem;
        font-weight: 800;
        color: var(--fp-text);
    }

    .fp-empty-copy {
        margin-top: .75rem;
        color: var(--fp-text-soft);
        line-height: 1.8;
    }

    .fp-back {
        margin-top: 2rem;
        text-align: center;
    }

    .fp-link-back {
        display: inline-flex;
        align-items: center;
        gap: .8rem;
        padding: .95rem 1.25rem;
        border-radius: 999px;
        text-decoration: none;
        color: var(--fp-gold-2);
        border: 1px solid rgba(200, 164, 74, 0.26);
        background: rgba(200, 164, 74, 0.09);
        font-weight: 700;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .fp-link-back:hover {
        box-shadow: 0 16px 36px rgba(200, 164, 74, 0.14);
    }

    @media (max-width: 1080px) {
        .fp-hero-grid,
        .fp-contract-grid {
            grid-template-columns: 1fr;
        }

        .fp-side,
        .fp-amount {
            text-align: left;
        }
    }

    @media (max-width: 840px) {
        .fp-strip,
        .fp-grid-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .fp-page {
            padding: 1.35rem .75rem 3rem;
        }

        .fp-hero,
        .fp-chart,
        .fp-kpi,
        .fp-contract,
        .fp-empty {
            border-radius: 24px;
            padding: 1.2rem;
        }

        .fp-strip,
        .fp-grid-3 {
            grid-template-columns: 1fr;
        }

        .fp-chart-canvas {
            height: 320px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="fp-page">
    <div class="fp-shell">

        <section class="fp-card fp-hero">
            <div class="fp-hero-grid">
                <div>
                    <span class="fp-badge">Prévision premium</span>
                    <h1 class="fp-title">
                        {{ __('forecast.heading') }}
                        <span class="fp-title-accent">Vision statistique sur {{ $horizon }} jours</span>
                    </h1>
                    <p class="fp-subtitle">
                        {{ __('forecast.subtitle', ['days' => $horizon]) }}
                        Suivez vos revenus attendus, vos retours de véhicules et la densité du portefeuille actif dans un habillage aligné avec l’univers doré du projet.
                    </p>

                    <div class="fp-strip">
                        <div class="fp-strip-item">
                            <div class="fp-strip-label">Revenu prévu</div>
                            <div class="fp-strip-value">{{ number_format($revenuPrevisionnel, 0, ',', ' ') }} F</div>
                            <div class="fp-strip-note">montant encore à sécuriser</div>
                        </div>
                        <div class="fp-strip-item">
                            <div class="fp-strip-label">Contrats visibles</div>
                            <div class="fp-strip-value">{{ number_format($contractsCount, 0, ',', ' ') }}</div>
                            <div class="fp-strip-note">locations dans l’horizon sélectionné</div>
                        </div>
                        <div class="fp-strip-item">
                            <div class="fp-strip-label">Véhicules concernés</div>
                            <div class="fp-strip-value">{{ number_format($vehiclesCount, 0, ',', ' ') }}</div>
                            <div class="fp-strip-note">parc mobilisé par la projection</div>
                        </div>
                        <div class="fp-strip-item">
                            <div class="fp-strip-label">Ticket moyen</div>
                            <div class="fp-strip-value">{{ number_format($averageTicket, 0, ',', ' ') }} F</div>
                            <div class="fp-strip-note">par contrat projeté</div>
                        </div>
                    </div>
                </div>

                <aside class="fp-side">
                    <div>
                        <div class="fp-side-title">Pilotage</div>
                        <div class="fp-side-heading">Ajustez votre horizon de lecture</div>
                        <p class="fp-side-copy">
                            Affinez votre prévision à court, moyen ou long terme pour mieux arbitrer votre flotte et anticiper les encaissements.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('previsions.prevision') }}" class="fp-filter">
                        <label for="horizon" class="fp-filter-label">Horizon de projection</label>
                        <div class="fp-filter-row">
                            <input
                                id="horizon"
                                name="horizon"
                                type="number"
                                min="1"
                                max="365"
                                value="{{ $horizon }}"
                                class="fp-input"
                            >
                            <button type="submit" class="fp-btn fp-btn-primary">Actualiser</button>
                        </div>
                    </form>

                    <div class="fp-filter">
                        <div class="fp-filter-label">Raccourcis</div>
                        <div class="fp-filter-row">
                            <a href="{{ route('previsions.prevision', ['horizon' => 7]) }}" class="fp-btn fp-btn-ghost">7 jours</a>
                            <a href="{{ route('previsions.prevision', ['horizon' => 30]) }}" class="fp-btn fp-btn-ghost">30 jours</a>
                            <a href="{{ route('previsions.prevision', ['horizon' => 90]) }}" class="fp-btn fp-btn-ghost">90 jours</a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="fp-grid-3">
            <article class="fp-card fp-kpi">
                <div class="fp-kpi-head">
                    <div class="fp-kpi-label">Revenu encaissé</div>
                    <div class="fp-kpi-icon">✓</div>
                </div>
                <div class="fp-kpi-value">{{ number_format($revenuEncaisse, 0, ',', ' ') }}</div>
                <div class="fp-kpi-sub">
                    FCFA déjà réalisés dans la période. <strong>{{ $locationsCount }}</strong> location{{ $locationsCount > 1 ? 's' : '' }} suivie{{ $locationsCount > 1 ? 's' : '' }}.
                </div>
            </article>

            <article class="fp-card fp-kpi">
                <div class="fp-kpi-head">
                    <div class="fp-kpi-label">Revenu prévisionnel</div>
                    <div class="fp-kpi-icon">◎</div>
                </div>
                <div class="fp-kpi-value">{{ number_format($revenuPrevisionnel, 0, ',', ' ') }}</div>
                <div class="fp-kpi-sub">
                    FCFA attendus si les contrats se clôturent comme prévu. Pic journalier estimé : <strong>{{ number_format($graphPeak, 0, ',', ' ') }} F</strong>.
                </div>
            </article>

            <article class="fp-card fp-kpi">
                <div class="fp-kpi-head">
                    <div class="fp-kpi-label">Couverture flotte</div>
                    <div class="fp-kpi-icon">◆</div>
                </div>
                <div class="fp-kpi-value">{{ $vehiclesCount }}</div>
                <div class="fp-kpi-sub">
                    véhicule{{ $vehiclesCount > 1 ? 's' : '' }} impliqué{{ $vehiclesCount > 1 ? 's' : '' }} dans la projection sur <strong>{{ $horizon }} jours</strong>.
                </div>
            </article>
        </section>

        <section class="fp-card fp-chart">
            <div class="fp-chart-head">
                <div>
                    <div class="fp-section-kicker">Lecture financière</div>
                    <h2 class="fp-section-title">{{ __('forecast.chart_title') }}</h2>
                    <p class="fp-section-copy">
                        Comparez le revenu déjà sécurisé avec le prévisionnel à venir, dans une lecture plus sobre, plus claire et plus cohérente avec l’identité dorée du projet.
                    </p>
                </div>

                <div class="fp-chart-meta">
                    <div class="fp-meta-item">
                        <span>Horizon actif</span>
                        <strong>{{ $horizon }} jours</strong>
                    </div>
                    <div class="fp-meta-item">
                        <span>Pic prévisionnel</span>
                        <strong>{{ number_format($safePeak, 0, ',', ' ') }} F</strong>
                    </div>
                </div>
            </div>

            <div class="fp-chart-canvas">
                <canvas id="forecastChart"></canvas>
            </div>
        </section>

        <section class="fp-details-head">
            <div class="fp-section-kicker">Détails opérationnels</div>
            <h2 class="fp-section-title">{{ __('forecast.details_title') }}</h2>
            <p class="fp-section-copy">
                Contrats suivis dans la fenêtre sélectionnée, avec lecture rapide du véhicule, de la date de retour et du montant associé.
            </p>
        </section>

        @if($contrats->isEmpty())
            <div class="fp-card fp-empty">
                <div class="fp-empty-icon">⚠️</div>
                <div class="fp-empty-title">{{ __('forecast.empty', ['days' => $horizon]) }}</div>
                <div class="fp-empty-copy">
                    Aucune location prévue pour les prochains {{ $horizon }} jours. Essayez un horizon plus large pour élargir la lecture statistique.
                </div>
            </div>
        @else
            <section class="fp-contracts">
                @foreach($contrats as $contrat)
                    <article class="fp-card fp-contract">
                        <div class="fp-contract-grid">
                            <div>
                                <div class="fp-contract-title">
                                    {{ $contrat->voiture->marque }}
                                    <span style="color: var(--fp-text-soft);">{{ $contrat->voiture->modele }}</span>
                                    <span class="fp-contract-badge">{{ $contrat->voiture->immatriculation }}</span>
                                </div>

                                <div class="fp-contract-meta">
                                    <span class="fp-pill">
                                        <strong>{{ __('forecast.duration') }}:</strong>
                                        {{ $contrat->jours }} jour{{ $contrat->jours > 1 ? 's' : '' }}
                                    </span>
                                    <span class="fp-pill fp-pill-danger">
                                        <strong>{{ __('forecast.return_date') }}:</strong>
                                        {{ $contrat->date_fin ? $contrat->date_fin->format('d/m/Y') : __('forecast.unknown_date') }}
                                    </span>
                                    <span class="fp-pill">
                                        <strong>Référence:</strong>
                                        {{ $contrat->reference ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            <div class="fp-amount">
                                <div class="fp-amount-label">Montant projeté</div>
                                <div class="fp-amount-value">{{ number_format($contrat->montant_total, 0, ',', ' ') }} FCFA</div>
                                <div class="fp-amount-note">
                                    Dernier jour observé dans l’horizon de prévision actuel.
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        <div class="fp-back">
            <a href="{{ route('previsions.index') }}" class="fp-link-back">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 18l-6-6 6-6"></path>
                </svg>
                {{ __('forecast.back') }}
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartCanvas = document.getElementById('forecastChart');
const chartCtx = chartCanvas.getContext('2d');
const forecastData = @json($graph);

function forecastPalette() {
    const dark = document.documentElement.classList.contains('dark');

    return {
        earned: dark ? '#3fbc86' : '#15744a',
        forecast: dark ? '#c8a44a' : '#a8781e',
        earnedFillStart: dark ? 'rgba(63, 188, 134, 0.26)' : 'rgba(21, 116, 74, 0.16)',
        earnedFillEnd: dark ? 'rgba(63, 188, 134, 0.00)' : 'rgba(21, 116, 74, 0.00)',
        forecastFillStart: dark ? 'rgba(200, 164, 74, 0.28)' : 'rgba(168, 120, 30, 0.20)',
        forecastFillEnd: dark ? 'rgba(200, 164, 74, 0.00)' : 'rgba(168, 120, 30, 0.00)',
        tick: dark ? '#b7ad96' : '#7b6b4c',
        grid: dark ? 'rgba(255,255,255,0.06)' : 'rgba(117, 91, 33, 0.08)',
        tooltipBg: dark ? '#151821' : '#fffdf8',
        tooltipTitle: dark ? '#f5f1e8' : '#17130b',
        tooltipBody: dark ? '#d8cfbc' : '#5b5344',
        tooltipBorder: dark ? 'rgba(200, 164, 74, 0.22)' : 'rgba(168, 120, 30, 0.16)',
        pointBorder: dark ? '#151821' : '#fffaf0',
    };
}

let forecastChart = null;

function buildForecastChart() {
    const palette = forecastPalette();

    if (forecastChart) {
        forecastChart.destroy();
    }

    const earnedGradient = chartCtx.createLinearGradient(0, 0, 0, 380);
    earnedGradient.addColorStop(0, palette.earnedFillStart);
    earnedGradient.addColorStop(1, palette.earnedFillEnd);

    const forecastGradient = chartCtx.createLinearGradient(0, 0, 0, 380);
    forecastGradient.addColorStop(0, palette.forecastFillStart);
    forecastGradient.addColorStop(1, palette.forecastFillEnd);

    forecastChart = new Chart(chartCtx, {
        type: 'line',
        data: {
            labels: forecastData.map(item => item.date),
            datasets: [
                {
                    label: 'Revenu encaissé',
                    data: forecastData.map(item => item.encaissé),
                    borderColor: palette.earned,
                    backgroundColor: earnedGradient,
                    fill: true,
                    tension: 0.42,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: palette.earned,
                    pointBorderColor: palette.pointBorder,
                    pointBorderWidth: 2,
                },
                {
                    label: 'Revenu prévisionnel',
                    data: forecastData.map(item => item.previsionnel),
                    borderColor: palette.forecast,
                    backgroundColor: forecastGradient,
                    fill: true,
                    tension: 0.42,
                    borderWidth: 3,
                    borderDash: [8, 6],
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: palette.forecast,
                    pointBorderColor: palette.pointBorder,
                    pointBorderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        color: palette.tick,
                        font: {
                            family: "'DM Sans'",
                            size: 13,
                            weight: '700',
                        }
                    }
                },
                tooltip: {
                    backgroundColor: palette.tooltipBg,
                    titleColor: palette.tooltipTitle,
                    bodyColor: palette.tooltipBody,
                    borderColor: palette.tooltipBorder,
                    borderWidth: 1,
                    cornerRadius: 14,
                    padding: 14,
                    displayColors: true,
                    titleFont: {
                        family: "'DM Mono'",
                        size: 11,
                    },
                    bodyFont: {
                        family: "'DM Sans'",
                        size: 13,
                        weight: '600',
                    },
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(context.parsed.y)} FCFA`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: palette.grid,
                        drawBorder: false,
                    },
                    ticks: {
                        color: palette.tick,
                        font: {
                            family: "'DM Mono'",
                            size: 11,
                        },
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(value);
                        }
                    },
                    border: {
                        display: false,
                    }
                },
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        color: palette.tick,
                        font: {
                            family: "'DM Mono'",
                            size: 11,
                        }
                    },
                    border: {
                        color: palette.grid,
                    }
                }
            }
        }
    });
}

buildForecastChart();

new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        if (mutation.attributeName === 'class') {
            buildForecastChart();
        }
    });
}).observe(document.documentElement, { attributes: true });
</script>

@endsection

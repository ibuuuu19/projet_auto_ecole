@extends('layouts.app')

@section('title', 'Véhicule : ' . $voiture->marque . ' ' . $voiture->modele)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
@php
    $statutReel = $voiture->statutReel();
    $statusClass = match($statutReel) {
        'disponible' => 'ft-status--available',
        'louée' => 'ft-status--rented',
        'maintenance' => 'ft-status--maintenance',
        default => 'ft-status--unavailable',
    };
    $statusLabel = match($statutReel) {
        'disponible' => 'Disponible',
        'louée' => 'Louée',
        'maintenance' => 'Maintenance',
        default => 'Indisponible',
    };
    $statusIcon = match($statutReel) {
        'disponible' => 'fa-circle-check',
        'louée' => 'fa-hourglass-half',
        'maintenance' => 'fa-screwdriver-wrench',
        default => 'fa-circle-xmark',
    };
@endphp

<style>
:root {
    --ft-bg:#07070b;
    --ft-surface:#0d0f17;
    --ft-surface-2:#141826;
    --ft-surface-3:#1a2031;
    --ft-border:rgba(255,255,255,.08);
    --ft-border-strong:rgba(201,168,76,.24);
    --ft-text:#f2eee4;
    --ft-muted:#aba8bc;
    --ft-soft:#6f7086;
    --ft-gold:#c9a84c;
    --ft-gold-2:#e7ca7a;
    --ft-gold-3:#f6e6b3;
    --ft-gold-dim:rgba(201,168,76,.10);
    --ft-gold-glow:rgba(201,168,76,.24);
    --ft-amber:#d58a18;
    --ft-green:#2ca572;
    --ft-blue:#368ad1;
    --ft-red:#c53c4f;
    --ft-shadow:0 24px 60px rgba(0,0,0,.34);
    --ft-font-display:'Bebas Neue', sans-serif;
    --ft-font-serif:'Cormorant Garamond', serif;
    --ft-font-body:'DM Sans', sans-serif;
    --ft-font-mono:'DM Mono', monospace;
    --ft-ease:cubic-bezier(.19,1,.22,1);
}

html:not(.dark) {
    --ft-bg:#f5f1e8;
    --ft-surface:#fffdf7;
    --ft-surface-2:#f4efe2;
    --ft-surface-3:#ece5d4;
    --ft-border:rgba(0,0,0,.08);
    --ft-border-strong:rgba(158,124,40,.22);
    --ft-text:#12131c;
    --ft-muted:#4f5267;
    --ft-soft:#7c7e92;
    --ft-gold:#9e7c28;
    --ft-gold-2:#c79b39;
    --ft-gold-3:#ead7a2;
    --ft-gold-dim:rgba(158,124,40,.08);
    --ft-gold-glow:rgba(158,124,40,.16);
    --ft-shadow:0 18px 40px rgba(40,28,10,.08);
}

.ft-page,
.ft-page * {
    box-sizing:border-box;
}

.ft-page {
    position:relative;
    min-height:100vh;
    padding:3.25rem 1.25rem 5rem;
    background:
        radial-gradient(circle at top left, rgba(201,168,76,.14), transparent 34%),
        radial-gradient(circle at bottom right, rgba(213,138,24,.12), transparent 30%),
        linear-gradient(180deg, var(--ft-bg) 0%, #090a10 100%);
    color:var(--ft-text);
    overflow:hidden;
    font-family:var(--ft-font-body);
}

html:not(.dark) .ft-page {
    background:
        radial-gradient(circle at top left, rgba(201,168,76,.16), transparent 34%),
        radial-gradient(circle at bottom right, rgba(213,138,24,.10), transparent 30%),
        linear-gradient(180deg, var(--ft-bg) 0%, #efe9dc 100%);
}

.ft-page::before,
.ft-page::after {
    content:'';
    position:fixed;
    inset:0;
    pointer-events:none;
}

.ft-page::before {
    background-image:
        linear-gradient(rgba(201,168,76,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201,168,76,.03) 1px, transparent 1px);
    background-size:72px 72px;
    mask-image:radial-gradient(circle at center, #000 35%, transparent 90%);
}

.ft-page::after {
    background:linear-gradient(90deg, transparent, rgba(201,168,76,.10), transparent);
    top:0;
    height:2px;
    bottom:auto;
    box-shadow:0 0 18px var(--ft-gold-glow);
}

.ft-shell {
    position:relative;
    z-index:1;
    max-width:1360px;
    margin:0 auto;
}

.ft-toolbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    margin-bottom:2rem;
    flex-wrap:wrap;
}

.ft-back {
    display:inline-flex;
    align-items:center;
    gap:.9rem;
    padding:.85rem 1rem;
    color:var(--ft-text);
    text-decoration:none;
    border:1px solid var(--ft-border);
    background:rgba(255,255,255,.02);
    backdrop-filter:blur(12px);
    border-radius:999px;
    transition:transform .25s var(--ft-ease), border-color .25s, color .25s, background .25s;
}

html:not(.dark) .ft-back {
    background:rgba(255,255,255,.72);
}

.ft-back:hover {
    transform:translateX(-3px);
    border-color:var(--ft-border-strong);
    color:var(--ft-gold-2);
    background:var(--ft-gold-dim);
}

.ft-back__icon {
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    border:1px solid var(--ft-border-strong);
    color:var(--ft-gold);
    background:var(--ft-gold-dim);
    flex-shrink:0;
}

.ft-back__label {
    display:flex;
    flex-direction:column;
    gap:.15rem;
}

.ft-back__eyebrow {
    font-family:var(--ft-font-mono);
    font-size:.58rem;
    letter-spacing:.22em;
    text-transform:uppercase;
    color:var(--ft-gold);
}

.ft-back__title {
    font-size:.95rem;
    font-weight:700;
}

.ft-toolbar__actions {
    display:flex;
    gap:.75rem;
    flex-wrap:wrap;
}

.ft-btn,
.ft-btn-outline {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:.7rem;
    min-height:50px;
    padding:.95rem 1.4rem;
    border-radius:999px;
    text-decoration:none;
    font-family:var(--ft-font-mono);
    font-size:.64rem;
    font-weight:600;
    letter-spacing:.18em;
    text-transform:uppercase;
    transition:transform .25s var(--ft-ease), box-shadow .25s, border-color .25s, color .25s, background .25s;
}

.ft-btn {
    color:#090909;
    border:1px solid transparent;
    background:linear-gradient(135deg, var(--ft-gold-3), var(--ft-gold-2), var(--ft-gold));
    box-shadow:0 14px 30px var(--ft-gold-glow);
}

.ft-btn:hover {
    transform:translateY(-2px);
    box-shadow:0 18px 34px var(--ft-gold-glow);
}

.ft-btn-outline {
    color:var(--ft-text);
    border:1px solid var(--ft-border);
    background:rgba(255,255,255,.02);
}

html:not(.dark) .ft-btn-outline {
    background:rgba(255,255,255,.7);
}

.ft-btn-outline:hover {
    transform:translateY(-2px);
    color:var(--ft-gold);
    border-color:var(--ft-border-strong);
    background:var(--ft-gold-dim);
}

.ft-layout {
    display:grid;
    grid-template-columns:minmax(320px, .94fr) minmax(0, 1.18fr);
    gap:1.6rem;
    align-items:start;
}

.ft-card {
    position:relative;
    overflow:hidden;
    background:linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.015));
    border:1px solid var(--ft-border);
    box-shadow:var(--ft-shadow);
    backdrop-filter:blur(14px);
}

html:not(.dark) .ft-card {
    background:linear-gradient(180deg, rgba(255,255,255,.92), rgba(255,255,255,.78));
}

.ft-card::before {
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:1px;
    background:linear-gradient(90deg, transparent, rgba(201,168,76,.7), transparent);
    opacity:.8;
}

.ft-visual {
    border-radius:28px;
}

.ft-visual__media {
    position:relative;
    aspect-ratio:1 / 1;
    overflow:hidden;
    background:linear-gradient(160deg, #11141f, #090a0f);
}

.ft-visual__media img {
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:transform 1s var(--ft-ease), filter .35s;
}

.ft-visual:hover .ft-visual__media img {
    transform:scale(1.05);
    filter:brightness(1.04);
}

.ft-visual__media::after {
    content:'';
    position:absolute;
    inset:0;
    background:
        linear-gradient(to top, rgba(7,7,11,.88) 0%, rgba(7,7,11,.18) 52%, transparent 100%),
        linear-gradient(135deg, rgba(201,168,76,.18), transparent 45%, rgba(213,138,24,.08) 100%);
}

.ft-ref,
.ft-plate,
.ft-status {
    position:absolute;
    z-index:2;
    display:inline-flex;
    align-items:center;
    gap:.55rem;
    font-family:var(--ft-font-mono);
    font-size:.58rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    border-radius:999px;
    backdrop-filter:blur(14px);
}

.ft-ref,
.ft-plate {
    padding:.72rem 1rem;
    border:1px solid var(--ft-border-strong);
    background:rgba(7,7,11,.58);
    color:var(--ft-gold-2);
}

.ft-ref {
    top:1.35rem;
    left:1.35rem;
}

.ft-plate {
    top:1.35rem;
    right:1.35rem;
}

.ft-status {
    bottom:1.35rem;
    left:1.35rem;
    padding:.8rem 1.1rem;
    font-weight:600;
}

.ft-status__dot {
    width:8px;
    height:8px;
    border-radius:50%;
    background:currentColor;
    box-shadow:0 0 14px currentColor;
}

.ft-status--available {
    color:#6fe2b1;
    background:rgba(44,165,114,.20);
    border:1px solid rgba(44,165,114,.34);
}

.ft-status--rented {
    color:#7ab8eb;
    background:rgba(54,138,209,.18);
    border:1px solid rgba(54,138,209,.34);
}

.ft-status--maintenance {
    color:#f3bd64;
    background:rgba(213,138,24,.20);
    border:1px solid rgba(213,138,24,.34);
}

.ft-status--unavailable {
    color:#ef8a98;
    background:rgba(197,60,79,.20);
    border:1px solid rgba(197,60,79,.34);
}

.ft-side-stack {
    display:grid;
    gap:1.1rem;
    margin-top:1.1rem;
}

.ft-price,
.ft-health,
.ft-footer {
    border-radius:24px;
    padding:1.5rem;
}

.ft-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:.65rem;
    font-family:var(--ft-font-mono);
    font-size:.56rem;
    letter-spacing:.24em;
    text-transform:uppercase;
    color:var(--ft-gold);
}

.ft-eyebrow::before {
    content:'';
    width:24px;
    height:1px;
    background:var(--ft-gold);
    opacity:.7;
}

.ft-price__value {
    margin-top:.85rem;
    font-family:var(--ft-font-display);
    font-size:clamp(3rem, 7vw, 4.4rem);
    line-height:.88;
    letter-spacing:.05em;
    color:var(--ft-gold);
}

.ft-price__unit {
    margin-top:.25rem;
    font-family:var(--ft-font-mono);
    font-size:.68rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--ft-muted);
}

.ft-price__chips {
    display:flex;
    flex-wrap:wrap;
    gap:.6rem;
    margin-top:1.2rem;
}

.ft-chip {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    padding:.65rem .85rem;
    border-radius:999px;
    border:1px solid var(--ft-border);
    background:var(--ft-gold-dim);
    color:var(--ft-text);
    font-size:.82rem;
}

.ft-chip i {
    color:var(--ft-gold);
}

.ft-health__list {
    margin-top:1.15rem;
    display:grid;
    gap:.85rem;
}

.ft-health__item {
    display:flex;
    align-items:flex-start;
    gap:.9rem;
    padding:1rem;
    border-radius:18px;
    background:rgba(255,255,255,.025);
    border:1px solid var(--ft-border);
}

html:not(.dark) .ft-health__item {
    background:rgba(255,255,255,.55);
}

.ft-health__icon {
    width:42px;
    height:42px;
    flex-shrink:0;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
    background:var(--ft-gold-dim);
    border:1px solid var(--ft-border-strong);
    color:var(--ft-gold);
}

.ft-health__label {
    font-family:var(--ft-font-mono);
    font-size:.56rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--ft-soft);
    margin-bottom:.35rem;
}

.ft-health__value {
    font-family:var(--ft-font-serif);
    font-size:1.3rem;
    font-weight:700;
    line-height:1.1;
    color:var(--ft-text);
}

.ft-main {
    display:grid;
    gap:1.1rem;
}

.ft-hero,
.ft-specs,
.ft-story,
.ft-footer {
    border-radius:28px;
}

.ft-hero {
    padding:2rem;
}

.ft-hero__top {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
    margin-bottom:1.5rem;
    flex-wrap:wrap;
}

.ft-hero__meta {
    display:flex;
    flex-wrap:wrap;
    gap:.65rem;
}

.ft-meta-pill {
    display:inline-flex;
    align-items:center;
    gap:.55rem;
    padding:.6rem .9rem;
    border-radius:999px;
    border:1px solid var(--ft-border);
    background:rgba(255,255,255,.03);
    font-family:var(--ft-font-mono);
    font-size:.58rem;
    letter-spacing:.16em;
    text-transform:uppercase;
    color:var(--ft-muted);
}

.ft-meta-pill i {
    color:var(--ft-gold);
}

.ft-title {
    margin-top:1rem;
    font-family:var(--ft-font-display);
    font-size:clamp(3.2rem, 8vw, 5.8rem);
    line-height:.9;
    letter-spacing:.05em;
    text-transform:uppercase;
    color:var(--ft-text);
}

.ft-title__gold {
    display:inline-block;
    background:linear-gradient(90deg, var(--ft-gold), var(--ft-gold-2), var(--ft-gold-3), var(--ft-gold));
    background-size:220% auto;
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}

.ft-hero__desc {
    max-width:760px;
    margin-top:1rem;
    color:var(--ft-muted);
    font-size:1.02rem;
    line-height:1.8;
}

.ft-specs {
    padding:1.8rem;
}

.ft-specs__head {
    display:flex;
    align-items:end;
    justify-content:space-between;
    gap:1rem;
    flex-wrap:wrap;
    margin-bottom:1.3rem;
}

.ft-section-title {
    font-family:var(--ft-font-serif);
    font-size:2rem;
    font-weight:700;
    color:var(--ft-text);
}

.ft-section-note {
    font-family:var(--ft-font-mono);
    font-size:.58rem;
    letter-spacing:.2em;
    text-transform:uppercase;
    color:var(--ft-soft);
}

.ft-spec-grid {
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:.95rem;
}

.ft-spec {
    position:relative;
    overflow:hidden;
    min-height:168px;
    padding:1.15rem;
    border-radius:22px;
    border:1px solid var(--ft-border);
    background:linear-gradient(180deg, rgba(255,255,255,.025), rgba(255,255,255,.012));
    transition:transform .25s var(--ft-ease), border-color .25s, background .25s;
}

html:not(.dark) .ft-spec {
    background:linear-gradient(180deg, rgba(255,255,255,.84), rgba(255,255,255,.64));
}

.ft-spec:hover {
    transform:translateY(-4px);
    border-color:var(--ft-border-strong);
    background:linear-gradient(180deg, rgba(201,168,76,.08), rgba(255,255,255,.015));
}

.ft-spec::after {
    content:'';
    position:absolute;
    left:0;
    top:0;
    bottom:0;
    width:3px;
    background:linear-gradient(180deg, var(--ft-gold), var(--ft-amber));
    opacity:0;
    transition:opacity .25s;
}

.ft-spec:hover::after {
    opacity:1;
}

.ft-spec__icon {
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:1rem;
    border-radius:14px;
    background:var(--ft-gold-dim);
    border:1px solid var(--ft-border-strong);
    color:var(--ft-gold);
    font-size:1rem;
}

.ft-spec__label {
    display:block;
    margin-bottom:.4rem;
    font-family:var(--ft-font-mono);
    font-size:.55rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--ft-soft);
}

.ft-spec__value {
    display:block;
    font-family:var(--ft-font-serif);
    font-size:1.48rem;
    font-weight:700;
    line-height:1.05;
    color:var(--ft-text);
}

.ft-spec__sub {
    display:block;
    margin-top:.45rem;
    color:var(--ft-muted);
    font-size:.84rem;
}

.ft-story {
    padding:1.8rem;
}

.ft-story__body {
    display:grid;
    grid-template-columns:1.2fr .8fr;
    gap:1rem;
    margin-top:1rem;
}

.ft-story__text {
    padding:1.4rem;
    border-radius:22px;
    background:rgba(255,255,255,.025);
    border:1px solid var(--ft-border);
    color:var(--ft-muted);
    line-height:1.85;
    font-size:1rem;
}

html:not(.dark) .ft-story__text {
    background:rgba(255,255,255,.55);
}

.ft-story__note {
    padding:1.4rem;
    border-radius:22px;
    background:linear-gradient(135deg, rgba(201,168,76,.12), rgba(213,138,24,.08));
    border:1px solid var(--ft-border-strong);
}

.ft-story__note h3 {
    font-family:var(--ft-font-serif);
    font-size:1.45rem;
    font-weight:700;
    color:var(--ft-text);
    margin-bottom:.85rem;
}

.ft-story__note p {
    color:var(--ft-muted);
    line-height:1.7;
}

.ft-story__list {
    display:grid;
    gap:.7rem;
    margin-top:1rem;
}

.ft-story__list span {
    display:flex;
    align-items:center;
    gap:.65rem;
    color:var(--ft-text);
    font-size:.92rem;
}

.ft-story__list i {
    color:var(--ft-gold);
}

.ft-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    flex-wrap:wrap;
}

.ft-signature {
    display:flex;
    align-items:center;
    gap:1rem;
}

.ft-signature__badge {
    width:58px;
    height:58px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    background:linear-gradient(135deg, var(--ft-gold-3), var(--ft-gold));
    color:#090909;
    font-family:var(--ft-font-display);
    font-size:1.85rem;
    letter-spacing:.05em;
    box-shadow:0 16px 28px var(--ft-gold-glow);
}

.ft-signature__eyebrow {
    font-family:var(--ft-font-mono);
    font-size:.56rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--ft-soft);
    margin-bottom:.3rem;
}

.ft-signature__title {
    font-family:var(--ft-font-serif);
    font-size:1.35rem;
    font-weight:700;
    color:var(--ft-text);
}

.ft-signature__meta {
    margin-top:.25rem;
    color:var(--ft-muted);
    font-size:.92rem;
}

@media (max-width: 1180px) {
    .ft-layout {
        grid-template-columns:1fr;
    }
}

@media (max-width: 860px) {
    .ft-page {
        padding:2.5rem 1rem 4rem;
    }

    .ft-spec-grid,
    .ft-story__body {
        grid-template-columns:1fr;
    }

    .ft-hero,
    .ft-specs,
    .ft-story,
    .ft-price,
    .ft-health,
    .ft-footer {
        padding:1.35rem;
    }

    .ft-ref,
    .ft-plate,
    .ft-status {
        font-size:.54rem;
        letter-spacing:.14em;
    }
}

@media (max-width: 560px) {
    .ft-toolbar__actions {
        width:100%;
    }

    .ft-btn,
    .ft-btn-outline {
        width:100%;
    }

    .ft-title {
        font-size:3.2rem;
    }

    .ft-price__value {
        font-size:2.8rem;
    }

    .ft-spec-grid {
        grid-template-columns:1fr;
    }

    .ft-hero__meta {
        width:100%;
    }

    .ft-meta-pill {
        width:100%;
        justify-content:flex-start;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ft-page,
    .ft-btn,
    .ft-btn-outline,
    .ft-back,
    .ft-spec,
    .ft-visual__media img {
        transition:none !important;
    }
}
</style>

<div class="ft-page">
    <div class="ft-shell">
        <div class="ft-toolbar">
            <a href="{{ route('previsions.index') }}" class="ft-back">
                <span class="ft-back__icon">
                    <i class="fas fa-arrow-left"></i>
                </span>
                <span class="ft-back__label">
                    <span class="ft-back__eyebrow">Retour rapide</span>
                    <span class="ft-back__title">Catalogue véhicules</span>
                </span>
            </a>

            <div class="ft-toolbar__actions">
                @if(Auth::check() && Auth::user()->is_admin)
                    <a href="{{ route('admin.voitures.edit', $voiture->id) }}" class="ft-btn-outline">
                        <i class="fas fa-pen"></i>
                        Modifier
                    </a>
                @endif

                <a href="{{ route('devis.create', ['voiture_id' => $voiture->id]) }}" class="ft-btn">
                    <i class="fas fa-file-signature"></i>
                    Réserver ce véhicule
                </a>
            </div>
        </div>

        <div class="ft-layout">
            <div>
                <article class="ft-card ft-visual">
                    <div class="ft-visual__media">
                        @if($voiture->image)
                            <img
                                src="{{ asset('storage/' . $voiture->image) }}"
                                alt="{{ $voiture->marque }} {{ $voiture->modele }}"
                                onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1200'"
                            >
                        @else
                            <img
                                src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1200"
                                alt="{{ $voiture->marque }} {{ $voiture->modele }}"
                            >
                        @endif

                        <span class="ft-ref">
                            <i class="fas fa-hashtag"></i>
                            REF {{ str_pad($voiture->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <span class="ft-plate">
                            <i class="fas fa-id-card"></i>
                            {{ $voiture->immatriculation }}
                        </span>

                        <span class="ft-status {{ $statusClass }}">
                            <span class="ft-status__dot"></span>
                            <i class="fas {{ $statusIcon }}"></i>
                            {{ $statusLabel }}
                        </span>
                    </div>
                </article>

                <div class="ft-side-stack">
                    <article class="ft-card ft-price">
                        <span class="ft-eyebrow">Tarif journalier</span>
                        <div class="ft-price__value">{{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}</div>
                        <div class="ft-price__unit">FCFA par jour</div>

                        <div class="ft-price__chips">
                            <span class="ft-chip">
                                <i class="fas fa-shield-halved"></i>
                                Assistance incluse
                            </span>
                            <span class="ft-chip">
                                <i class="fas fa-gauge-high"></i>
                                Entretien suivi
                            </span>
                            <span class="ft-chip">
                                <i class="fas fa-star"></i>
                                Finition premium
                            </span>
                        </div>

                        <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" style="margin-top:1.2rem;">
                            @csrf
                            <button type="submit" class="ft-btn" style="width:100%;">
                                <i class="fas fa-heart"></i>
                                Ajouter aux favoris
                            </button>
                        </form>
                    </article>

                    <article class="ft-card ft-health">
                        <span class="ft-eyebrow">Suivi technique</span>

                        <div class="ft-health__list">
                            <div class="ft-health__item">
                                <div class="ft-health__icon">
                                    <i class="fas fa-shield-halved"></i>
                                </div>
                                <div>
                                    <div class="ft-health__label">État général</div>
                                    <div class="ft-health__value">{{ $voiture->etat_general ?? 'Excellent' }}</div>
                                </div>
                            </div>

                            <div class="ft-health__item">
                                <div class="ft-health__icon">
                                    <i class="fas fa-calendar-days"></i>
                                </div>
                                <div>
                                    <div class="ft-health__label">Dernière révision</div>
                                    <div class="ft-health__value">
                                        {{ $voiture->derniere_revision ? \Carbon\Carbon::parse($voiture->derniere_revision)->format('d/m/Y') : 'À planifier' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <div class="ft-main">
                <article class="ft-card ft-hero">
                    <div class="ft-hero__top">
                        <span class="ft-eyebrow">Fiche technique</span>

                        <div class="ft-hero__meta">
                            <span class="ft-meta-pill">
                                <i class="fas fa-calendar"></i>
                                {{ $voiture->annee ?? 'N/A' }}
                            </span>
                            <span class="ft-meta-pill">
                                <i class="fas fa-car-side"></i>
                                {{ ucfirst($voiture->type ?? 'Berline') }}
                            </span>
                            <span class="ft-meta-pill">
                                <i class="fas fa-location-dot"></i>
                                AE-FAGARU Fleet
                            </span>
                        </div>
                    </div>

                    <h1 class="ft-title">
                        {{ $voiture->marque }}
                        <span class="ft-title__gold">{{ $voiture->modele }}</span>
                    </h1>

                    <p class="ft-hero__desc">
                        {{ $voiture->description ?? "Véhicule premium entretenu avec rigueur, pensé pour offrir un excellent niveau de confort, une conduite sereine et une présentation haut de gamme, en ville comme sur longue distance." }}
                    </p>
                </article>

                <article class="ft-card ft-specs">
                    <div class="ft-specs__head">
                        <div>
                            <div class="ft-section-title">Caractéristiques essentielles</div>
                            <div class="ft-section-note">Lecture claire, rapide et alignée au thème doré</div>
                        </div>
                    </div>

                    <div class="ft-spec-grid">
                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-gears"></i></div>
                            <span class="ft-spec__label">Transmission</span>
                            <span class="ft-spec__value">{{ ucfirst($voiture->transmission ?? 'Automatique') }}</span>
                            <span class="ft-spec__sub">Souplesse et confort de conduite</span>
                        </div>

                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-gas-pump"></i></div>
                            <span class="ft-spec__label">Carburant</span>
                            <span class="ft-spec__value">{{ ucfirst($voiture->carburant ?? 'Essence') }}</span>
                            <span class="ft-spec__sub">Motorisation adaptée au service</span>
                        </div>

                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-bolt"></i></div>
                            <span class="ft-spec__label">Puissance</span>
                            <span class="ft-spec__value">{{ $voiture->puissance ?? '150' }} CV</span>
                            <span class="ft-spec__sub">Réserve de performance équilibrée</span>
                        </div>

                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-users"></i></div>
                            <span class="ft-spec__label">Capacité</span>
                            <span class="ft-spec__value">{{ $voiture->places ?? '5' }} places</span>
                            <span class="ft-spec__sub">Configuration idéale pour le quotidien</span>
                        </div>

                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-palette"></i></div>
                            <span class="ft-spec__label">Couleur</span>
                            <span class="ft-spec__value">{{ ucfirst($voiture->couleur ?? 'Noir') }}</span>
                            <span class="ft-spec__sub">Présentation sobre et premium</span>
                        </div>

                        <div class="ft-spec">
                            <div class="ft-spec__icon"><i class="fas fa-road"></i></div>
                            <span class="ft-spec__label">Kilométrage</span>
                            <span class="ft-spec__value">{{ number_format($voiture->kilometrage ?? 0, 0, ',', ' ') }} km</span>
                            <span class="ft-spec__sub">Historique visible en un regard</span>
                        </div>
                    </div>
                </article>

                <article class="ft-card ft-story">
                    <span class="ft-eyebrow">Expérience premium</span>

                    <div class="ft-story__body">
                        <div class="ft-story__text">
                            Pensé pour les trajets urbains comme pour les déplacements longue distance, ce véhicule combine une présentation soignée, une lecture claire des données techniques et un positionnement premium. L’ensemble met en avant le confort, la fiabilité et la simplicité de réservation.
                        </div>

                        <div class="ft-story__note">
                            <h3>Inclus dans la promesse de service</h3>
                            <p>
                                Un véhicule prêt à louer, entretenu avec attention et accompagné d’une expérience de service plus rassurante, plus lisible et plus haut de gamme.
                            </p>

                            <div class="ft-story__list">
                                <span><i class="fas fa-check"></i> Lecture rapide des informations clés</span>
                                <span><i class="fas fa-check"></i> Palette or, ambre et encre cohérente</span>
                                <span><i class="fas fa-check"></i> Meilleure présence des CTA et du statut</span>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="ft-card ft-footer">
                    <div class="ft-signature">
                        <div class="ft-signature__badge">{{ strtoupper(substr($voiture->marque, 0, 1)) }}</div>
                        <div>
                            <div class="ft-signature__eyebrow">Identité véhicule</div>
                            <div class="ft-signature__title">{{ $voiture->marque }} {{ $voiture->modele }}</div>
                            <div class="ft-signature__meta">Code interne VEH-{{ str_pad($voiture->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>

                    <button type="button" onclick="window.print()" class="ft-btn-outline">
                        <i class="fas fa-print"></i>
                        Imprimer la fiche
                    </button>
                </article>
            </div>
        </div>
    </div>
</div>
@endsection

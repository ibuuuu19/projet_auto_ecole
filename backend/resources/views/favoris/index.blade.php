@extends('layouts.app')

@section('title', __('favoris.title'))

@section('content')
@php
    $stats = $favoriteStats ?? [
        'count' => $favoris->count(),
        'brands' => $favoris->pluck('marque')->filter()->unique()->count(),
        'average_price' => (int) round($favoris->avg('tarif_journalier') ?? 0),
    ];
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap');

:root {
    --fav-bg: #07090f;
    --fav-surface: rgba(255,255,255,.035);
    --fav-surface-strong: rgba(255,255,255,.06);
    --fav-border: rgba(255,255,255,.08);
    --fav-text: #f5f2ea;
    --fav-muted: #9aa4bf;
    --fav-faint: #56607f;
    --fav-gold: #d4aa55;
    --fav-gold-soft: #f2d28e;
    --fav-gold-dim: rgba(212,170,85,.14);
    --fav-wine: #8f2331;
    --fav-wine-dim: rgba(143,35,49,.12);
    --fav-shadow: 0 26px 80px rgba(0,0,0,.36);
    --fav-radius: 28px;
    --fav-head: 'Syne', sans-serif;
    --fav-mono: 'DM Mono', monospace;
}

html:not(.dark) {
    --fav-bg: #f3f0e8;
    --fav-surface: rgba(255,255,255,.88);
    --fav-surface-strong: rgba(255,255,255,.97);
    --fav-border: rgba(20,24,37,.08);
    --fav-text: #111827;
    --fav-muted: #5b657e;
    --fav-faint: #9aa2b8;
    --fav-gold: #b8873b;
    --fav-gold-soft: #d8b06a;
    --fav-gold-dim: rgba(184,135,59,.1);
    --fav-wine: #9f2b3d;
    --fav-wine-dim: rgba(159,43,61,.09);
    --fav-shadow: 0 22px 60px rgba(15,23,42,.12);
}

*,*::before,*::after { box-sizing: border-box; }

.fav-shell {
    min-height: 100vh;
    padding: 0 0 5rem;
    background:
        radial-gradient(circle at top right, rgba(212,170,85,.12), transparent 30%),
        radial-gradient(circle at bottom left, rgba(143,35,49,.14), transparent 26%),
        var(--fav-bg);
    color: var(--fav-text);
    position: relative;
    overflow: hidden;
}

.fav-shell::before {
    content: "";
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(0,0,0,.024) 2px,
        rgba(0,0,0,.024) 4px
    );
}

.fav-glow {
    position: fixed;
    border-radius: 999px;
    filter: blur(120px);
    opacity: .32;
    pointer-events: none;
    z-index: 0;
}

.fav-glow-a {
    width: 560px;
    height: 560px;
    top: -220px;
    right: -140px;
    background: radial-gradient(circle, rgba(212,170,85,.28), transparent 70%);
}

.fav-glow-b {
    width: 420px;
    height: 420px;
    left: -120px;
    bottom: -100px;
    background: radial-gradient(circle, rgba(143,35,49,.2), transparent 70%);
}

.fav-page {
    position: relative;
    z-index: 1;
    max-width: 1380px;
    margin: 0 auto;
    padding: 2.8rem 2rem 0;
}

.fav-hero {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.5rem;
    flex-wrap: wrap;
    padding: 2rem;
    border-radius: 34px;
    border: 1px solid var(--fav-border);
    background:
        radial-gradient(circle at top right, rgba(212,170,85,.12), transparent 34%),
        linear-gradient(135deg, rgba(16,21,31,.94), rgba(8,11,18,.96));
    box-shadow: var(--fav-shadow);
}

html:not(.dark) .fav-hero {
    background:
        radial-gradient(circle at top right, rgba(184,135,59,.13), transparent 34%),
        linear-gradient(135deg, rgba(255,255,255,.98), rgba(249,246,239,.96));
}

.fav-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    margin-bottom: .7rem;
    color: var(--fav-gold-soft);
    font: 500 .67rem/1 var(--fav-mono);
    letter-spacing: .2em;
    text-transform: uppercase;
}

.fav-eyebrow::before {
    content: "";
    width: 24px;
    height: 1px;
    background: currentColor;
}

.fav-title {
    margin: 0;
    font: 800 clamp(2.6rem, 5vw, 4.4rem)/.96 var(--fav-head);
    letter-spacing: -.04em;
}

.fav-title em {
    font-style: normal;
    color: var(--fav-gold-soft);
}

.fav-subtitle {
    max-width: 56ch;
    margin-top: .9rem;
    color: var(--fav-muted);
    font: 500 .82rem/1.8 var(--fav-mono);
    letter-spacing: .04em;
}

.fav-count {
    min-width: 210px;
    padding: 1rem 1.15rem;
    border-radius: 24px;
    border: 1px solid rgba(212,170,85,.18);
    background: linear-gradient(180deg, rgba(212,170,85,.09), rgba(212,170,85,.03));
    text-align: right;
}

.fav-count-num {
    display: block;
    color: var(--fav-gold-soft);
    font: 500 clamp(3rem, 5vw, 4.3rem)/1 var(--fav-mono);
    letter-spacing: -.08em;
}

.fav-count-label {
    display: block;
    margin-top: .4rem;
    color: var(--fav-faint);
    font: 500 .66rem/1.5 var(--fav-mono);
    letter-spacing: .18em;
    text-transform: uppercase;
}

.fav-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
    margin: -1.4rem 0 2.5rem;
    position: relative;
    z-index: 2;
}

.fav-stat {
    padding: 1rem 1.1rem;
    border-radius: 24px;
    border: 1px solid var(--fav-border);
    background:
        linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.015)),
        rgba(11,15,24,.92);
    box-shadow: 0 18px 42px rgba(0,0,0,.18);
}

html:not(.dark) .fav-stat {
    background:
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(249,244,235,.96)),
        #fff;
}

.fav-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: .6rem;
}

.fav-stat-label {
    color: var(--fav-faint);
    font: 500 .64rem/1 var(--fav-mono);
    letter-spacing: .18em;
    text-transform: uppercase;
}

.fav-stat-icon {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    border: 1px solid rgba(212,170,85,.18);
    background: var(--fav-gold-dim);
    color: var(--fav-gold-soft);
}

.fav-stat-value {
    color: var(--fav-text);
    font: 800 clamp(1.4rem, 2vw, 1.95rem)/1 var(--fav-head);
    letter-spacing: -.05em;
}

.fav-stat-note {
    margin-top: .45rem;
    color: var(--fav-muted);
    font: 500 .74rem/1.6 var(--fav-mono);
}

.fav-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
    gap: 1.5rem;
}

.fav-card {
    position: relative;
    overflow: hidden;
    border-radius: var(--fav-radius);
    border: 1px solid var(--fav-border);
    background:
        linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.01)),
        rgba(9,13,21,.94);
    transition: transform .35s ease, border-color .35s ease, box-shadow .35s ease;
}

html:not(.dark) .fav-card {
    background:
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(249,244,235,.96)),
        #fff;
    box-shadow: 0 8px 24px rgba(15,23,42,.06);
}

.fav-card:hover {
    transform: translateY(-8px);
    border-color: rgba(212,170,85,.28);
    box-shadow: 0 22px 60px rgba(0,0,0,.25);
}

.fav-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--fav-gold-soft), transparent);
    opacity: 0;
    transition: opacity .3s ease;
    z-index: 2;
}

.fav-card:hover::before { opacity: 1; }

.fav-media {
    position: relative;
    height: 220px;
    overflow: hidden;
    background: #0a0d13;
}

html:not(.dark) .fav-media { background: #e8e3d7; }

.fav-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .55s ease;
}

.fav-card:hover .fav-media img { transform: scale(1.06); }

.fav-media::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(7,9,15,0) 42%, rgba(7,9,15,.88) 100%);
}

html:not(.dark) .fav-media::after {
    background: linear-gradient(180deg, rgba(243,240,232,0) 42%, rgba(243,240,232,.75) 100%);
}

.fav-badge,
.fav-year {
    position: absolute;
    z-index: 1;
    border-radius: 999px;
    backdrop-filter: blur(10px);
}

.fav-badge {
    top: 14px;
    left: 14px;
    padding: 6px 12px;
    color: var(--fav-gold-soft);
    border: 1px solid rgba(212,170,85,.25);
    background: rgba(212,170,85,.12);
    font: 500 .62rem/1 var(--fav-mono);
    letter-spacing: .14em;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: .45rem;
}

.fav-year {
    right: 14px;
    bottom: 14px;
    padding: 4px 10px;
    color: rgba(255,255,255,.68);
    border: 1px solid rgba(255,255,255,.1);
    background: rgba(0,0,0,.26);
    font: 500 .66rem/1 var(--fav-mono);
    letter-spacing: .14em;
}

html:not(.dark) .fav-year {
    color: rgba(17,24,39,.55);
    border-color: rgba(17,24,39,.08);
    background: rgba(255,255,255,.6);
}

.fav-content {
    padding: 1.45rem;
}

.fav-brand {
    color: var(--fav-gold-soft);
    font: 500 .66rem/1 var(--fav-mono);
    letter-spacing: .18em;
    text-transform: uppercase;
}

.fav-model {
    margin-top: .45rem;
    color: var(--fav-text);
    font: 800 1.5rem/1.08 var(--fav-head);
    letter-spacing: -.03em;
}

.fav-meta {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    margin-top: 1rem;
    padding: .36rem .75rem;
    border-radius: 999px;
    border: 1px solid var(--fav-border);
    background: var(--fav-surface-strong);
    color: var(--fav-muted);
    font: 500 .68rem/1 var(--fav-mono);
    letter-spacing: .1em;
}

.fav-price {
    display: flex;
    align-items: center;
    gap: .8rem;
    margin-top: 1.15rem;
    padding: .95rem 1rem;
    border-radius: 20px;
    border: 1px solid rgba(212,170,85,.18);
    background: linear-gradient(180deg, rgba(212,170,85,.08), rgba(212,170,85,.03));
}

.fav-price-icon {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    color: var(--fav-gold-soft);
    border: 1px solid rgba(212,170,85,.18);
    background: rgba(212,170,85,.12);
}

.fav-price-main {
    color: var(--fav-gold-soft);
    font: 800 1.55rem/1 var(--fav-head);
    letter-spacing: -.05em;
}

.fav-price-main span {
    font-size: .9rem;
    opacity: .74;
    font-weight: 700;
}

.fav-price-sub {
    margin-top: .28rem;
    color: var(--fav-faint);
    font: 500 .62rem/1.4 var(--fav-mono);
    letter-spacing: .14em;
    text-transform: uppercase;
}

.fav-actions {
    display: flex;
    gap: .7rem;
    padding-top: 1.2rem;
    margin-top: 1.2rem;
    border-top: 1px solid var(--fav-border);
}

.fav-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .45rem;
    min-height: 46px;
    padding: 0 1rem;
    border-radius: 14px;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s ease, color .25s ease;
    white-space: nowrap;
    font: 700 .84rem/1 var(--fav-head);
}

.fav-btn:hover { transform: translateY(-2px); }

.fav-btn-primary {
    flex: 1;
    color: #fff;
    background: linear-gradient(135deg, #d4aa55, #8f6b2c);
    box-shadow: 0 10px 24px rgba(212,170,85,.22);
}

.fav-btn-primary:hover { box-shadow: 0 16px 32px rgba(212,170,85,.28); }

.fav-btn-danger {
    color: var(--fav-muted);
    border-color: var(--fav-border);
    background: var(--fav-surface);
}

.fav-btn-danger:hover {
    color: var(--fav-wine);
    border-color: rgba(143,35,49,.24);
    background: var(--fav-wine-dim);
}

.fav-btn-danger.confirming {
    color: var(--fav-wine);
    border-color: rgba(143,35,49,.42);
    background: var(--fav-wine-dim);
}

.fav-card.removing {
    animation: favOut .42s ease forwards;
}

@keyframes favOut {
    to {
        opacity: 0;
        transform: scale(.94) translateY(-10px);
    }
}

.fav-empty {
    display: grid;
    place-items: center;
    text-align: center;
    padding: 5.5rem 2rem;
    border-radius: 32px;
    border: 1px solid var(--fav-border);
    background:
        radial-gradient(circle at top right, rgba(212,170,85,.1), transparent 35%),
        linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.015));
    box-shadow: var(--fav-shadow);
}

.fav-empty-icon {
    width: 88px;
    height: 88px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 24px;
    margin: 0 auto 1.3rem;
    color: var(--fav-gold-soft);
    font-size: 2.2rem;
    border: 1px solid rgba(212,170,85,.2);
    background: var(--fav-gold-dim);
}

.fav-empty-title {
    font: 800 1.8rem/1.1 var(--fav-head);
    letter-spacing: -.03em;
}

.fav-empty-text {
    max-width: 38ch;
    margin: .8rem auto 1.5rem;
    color: var(--fav-muted);
    font: 500 .82rem/1.7 var(--fav-mono);
}

.fav-empty-link,
.fav-back {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    text-decoration: none;
}

.fav-empty-link {
    min-height: 48px;
    padding: 0 1.3rem;
    border-radius: 14px;
    color: #fff;
    background: linear-gradient(135deg, #d4aa55, #8f6b2c);
    font: 700 .88rem/1 var(--fav-head);
}

.fav-footer {
    margin-top: 2.6rem;
    text-align: center;
}

.fav-back {
    min-height: 44px;
    padding: 0 .95rem;
    border-radius: 999px;
    border: 1px solid var(--fav-border);
    color: var(--fav-faint);
    font: 500 .74rem/1 var(--fav-mono);
    letter-spacing: .14em;
    text-transform: uppercase;
}

.fav-back:hover {
    color: var(--fav-gold-soft);
    border-color: rgba(212,170,85,.24);
    background: rgba(212,170,85,.05);
}

@media (max-width: 920px) {
    .fav-stats { grid-template-columns: 1fr; margin-top: 1rem; }
}

@media (max-width: 640px) {
    .fav-page { padding: 2rem 1rem 0; }
    .fav-hero { padding: 1.35rem; border-radius: 26px; }
    .fav-count { width: 100%; text-align: left; }
    .fav-grid { grid-template-columns: 1fr; }
    .fav-actions { flex-direction: column; }
    .fav-btn { width: 100%; }
}
</style>

<div class="fav-shell">
    <div class="fav-glow fav-glow-a"></div>
    <div class="fav-glow fav-glow-b"></div>

    <div class="fav-page">
        <section class="fav-hero">
            <div>
                <div class="fav-eyebrow">Collection personnelle</div>
                <h1 class="fav-title"><em>{{ __('favoris.title') }}</em></h1>
                <p class="fav-subtitle">{{ __('favoris.subheading') }}</p>
            </div>

            @if(!$favoris->isEmpty())
                <aside class="fav-count">
                    <span class="fav-count-num">{{ $stats['count'] }}</span>
                    <span class="fav-count-label">{{ __('favoris.vehicle') }} {{ $stats['count'] > 1 ? 's' : '' }} {{ __('favoris.registered') }}</span>
                </aside>
            @endif
        </section>

        <section class="fav-stats">
            <article class="fav-stat">
                <div class="fav-stat-top">
                    <div class="fav-stat-label">Vehicules suivis</div>
                    <span class="fav-stat-icon"><i class="fas fa-heart"></i></span>
                </div>
                <div class="fav-stat-value">{{ $stats['count'] }}</div>
                <div class="fav-stat-note">Votre selection favorite reste accessible et prete a comparer avec les disponibilites.</div>
            </article>

            <article class="fav-stat">
                <div class="fav-stat-top">
                    <div class="fav-stat-label">Marques memorisees</div>
                    <span class="fav-stat-icon"><i class="fas fa-layer-group"></i></span>
                </div>
                <div class="fav-stat-value">{{ $stats['brands'] }}</div>
                <div class="fav-stat-note">Un repere rapide pour voir l'etendue de vos preferences dans la flotte.</div>
            </article>

            <article class="fav-stat">
                <div class="fav-stat-top">
                    <div class="fav-stat-label">Tarif moyen</div>
                    <span class="fav-stat-icon"><i class="fas fa-coins"></i></span>
                </div>
                <div class="fav-stat-value">{{ number_format($stats['average_price'] ?? 0, 0, ',', ' ') }} FCFA</div>
                <div class="fav-stat-note">Une lecture plus immediate de votre panier favoris dans le ton or du dashboard.</div>
            </article>
        </section>

        @if($favoris->isEmpty())
            <section class="fav-empty">
                <div>
                    <div class="fav-empty-icon"><i class="fas fa-heart-crack"></i></div>
                    <h2 class="fav-empty-title">{{ __('favoris.empty_title') }}</h2>
                    <p class="fav-empty-text">{{ __('favoris.empty_text') }}</p>
                    <a href="{{ route('voitures.index') }}" class="fav-empty-link">
                        <i class="fas fa-car-side"></i>
                        Explorer la flotte
                    </a>
                </div>
            </section>
        @else
            <section class="fav-grid" id="favGrid">
                @foreach($favoris as $voiture)
                    <article class="fav-card" id="fav-card-{{ $voiture->id }}">
                        <div class="fav-media">
                            <img
                                src="{{ $voiture->image ? asset('storage/'.$voiture->image) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=800' }}"
                                alt="{{ $voiture->marque }} {{ $voiture->modele }}"
                                loading="lazy"
                            >
                            <div class="fav-badge">
                                <i class="fas fa-heart"></i>
                                Favori
                            </div>
                            <div class="fav-year">{{ $voiture->annee ?? '—' }}</div>
                        </div>

                        <div class="fav-content">
                            <div class="fav-brand">{{ $voiture->marque }}</div>
                            <div class="fav-model">{{ $voiture->modele }}</div>

                            @if($voiture->immatriculation)
                                <div class="fav-meta">
                                    <i class="fas fa-id-card"></i>
                                    {{ $voiture->immatriculation }}
                                </div>
                            @endif

                            <div class="fav-price">
                                <div class="fav-price-icon"><i class="fas fa-coins"></i></div>
                                <div>
                                    <div class="fav-price-main">
                                        {{ number_format($voiture->tarif_journalier ?? 0, 0, ',', ' ') }}
                                        <span>FCFA</span>
                                    </div>
                                    <div class="fav-price-sub">/ {{ __('favoris.per_day') }}</div>
                                </div>
                            </div>

                            <div class="fav-actions">
                                <a href="{{ route('previsions.show', $voiture->id) }}" class="fav-btn fav-btn-primary">
                                    <i class="fas fa-eye"></i>
                                    {{ __('favoris.view') }}
                                </a>

                                <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" id="fav-form-{{ $voiture->id }}" style="margin:0">
                                    @csrf
                                    <button type="button" class="fav-btn fav-btn-danger" onclick="confirmRemove({{ $voiture->id }}, this)">
                                        <i class="fas fa-heart-crack"></i>
                                        Retirer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        <div class="fav-footer">
            <a href="{{ route('user.dashboard') }}" class="fav-back">
                <i class="fas fa-arrow-left"></i>
                {{ __('favoris.back_dashboard') }}
            </a>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.fav-card').forEach((card) => {
    const img = card.querySelector('.fav-media img');
    if (!img) return;

    card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const offsetX = ((event.clientX - rect.left) / rect.width) - 0.5;
        const offsetY = ((event.clientY - rect.top) / rect.height) - 0.5;
        img.style.transform = `scale(1.08) translate(${offsetX * 10}px, ${offsetY * 8}px)`;
    });

    card.addEventListener('mouseleave', () => {
        img.style.transform = '';
    });
});

function confirmRemove(id, button) {
    if (!button.dataset.confirm) {
        button.dataset.confirm = '1';
        button.classList.add('confirming');
        button.innerHTML = '<i class="fas fa-triangle-exclamation"></i> Confirmer ?';

        setTimeout(() => {
            if (!button.dataset.confirm) return;
            delete button.dataset.confirm;
            button.classList.remove('confirming');
            button.innerHTML = '<i class="fas fa-heart-crack"></i> Retirer';
        }, 3000);

        return;
    }

    const card = document.getElementById(`fav-card-${id}`);
    if (card) {
        card.classList.add('removing');
        setTimeout(() => document.getElementById(`fav-form-${id}`).submit(), 380);
        return;
    }

    document.getElementById(`fav-form-${id}`).submit();
}
</script>
@endsection

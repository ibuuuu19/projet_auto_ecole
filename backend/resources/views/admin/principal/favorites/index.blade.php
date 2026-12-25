@extends('layouts.app')

@section('title', 'Favoris clients')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap');

:root {
    --af-bg: #07090f;
    --af-surface: rgba(255,255,255,.04);
    --af-surface-strong: rgba(255,255,255,.07);
    --af-border: rgba(255,255,255,.08);
    --af-text: #f5f2ea;
    --af-muted: #95a0bb;
    --af-faint: #56607f;
    --af-gold: #d4aa55;
    --af-gold-soft: #f2d28e;
    --af-gold-dim: rgba(212,170,85,.14);
    --af-wine: #8f2331;
    --af-head: 'Syne', sans-serif;
    --af-mono: 'DM Mono', monospace;
}

html:not(.dark) {
    --af-bg: #f3f0e8;
    --af-surface: rgba(255,255,255,.9);
    --af-surface-strong: rgba(255,255,255,.98);
    --af-border: rgba(15,23,42,.08);
    --af-text: #111827;
    --af-muted: #566176;
    --af-faint: #9aa2b8;
    --af-gold: #b8873b;
    --af-gold-soft: #d8b06a;
    --af-gold-dim: rgba(184,135,59,.1);
    --af-wine: #9f2b3d;
}

.af-shell {
    min-height: 100vh;
    padding: 0 0 5rem;
    color: var(--af-text);
    background:
        radial-gradient(circle at top right, rgba(212,170,85,.12), transparent 32%),
        radial-gradient(circle at bottom left, rgba(143,35,49,.14), transparent 26%),
        var(--af-bg);
}

.af-page {
    max-width: 1420px;
    margin: 0 auto;
    padding: 2.8rem 2rem 0;
}

.af-hero {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.5rem;
    flex-wrap: wrap;
    padding: 2rem 2rem 5rem;
    border-radius: 34px;
    border: 1px solid var(--af-border);
    background:
        radial-gradient(circle at top right, rgba(212,170,85,.12), transparent 34%),
        linear-gradient(135deg, rgba(16,21,31,.94), rgba(8,11,18,.96));
    box-shadow: 0 26px 80px rgba(0,0,0,.32);
    position: relative;
    z-index: 1;
}

html:not(.dark) .af-hero {
    background:
        radial-gradient(circle at top right, rgba(184,135,59,.13), transparent 34%),
        linear-gradient(135deg, rgba(255,255,255,.98), rgba(249,246,239,.96));
}

.af-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    margin-bottom: .7rem;
    color: var(--af-gold-soft);
    font: 500 .67rem/1 var(--af-mono);
    letter-spacing: .2em;
    text-transform: uppercase;
}

.af-eyebrow::before {
    content: "";
    width: 24px;
    height: 1px;
    background: currentColor;
}

.af-title {
    margin: 0;
    font: 800 clamp(2.5rem, 4.6vw, 4.2rem)/.96 var(--af-head);
    letter-spacing: -.04em;
}

.af-title em {
    font-style: normal;
    color: var(--af-gold-soft);
}

.af-subtitle {
    max-width: 62ch;
    margin-top: .9rem;
    color: var(--af-muted);
    font: 500 .82rem/1.75 var(--af-mono);
}

.af-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
    margin: -3.2rem 0 3rem;
    padding: 0 1.1rem;
    position: relative;
    z-index: 3;
}

.af-stat {
    padding: 1.05rem 1.15rem 1.15rem;
    border-radius: 24px;
    border: 1px solid var(--af-border);
    background:
        linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.015)),
        rgba(11,15,24,.92);
    box-shadow: 0 18px 42px rgba(0,0,0,.18);
    min-height: 180px;
    position: relative;
}

html:not(.dark) .af-stat {
    background:
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(249,244,235,.96)),
        #fff;
}

.af-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: .6rem;
}

.af-stat-label {
    color: var(--af-faint);
    font: 500 .64rem/1 var(--af-mono);
    letter-spacing: .18em;
    text-transform: uppercase;
}

.af-stat-icon {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    border: 1px solid rgba(212,170,85,.18);
    background: var(--af-gold-dim);
    color: var(--af-gold-soft);
}

.af-stat-value {
    font: 800 clamp(1.4rem, 2vw, 1.95rem)/1 var(--af-head);
    letter-spacing: -.05em;
}

.af-stat-note {
    margin-top: .45rem;
    color: var(--af-muted);
    font: 500 .74rem/1.6 var(--af-mono);
}

.af-list {
    display: grid;
    gap: 1.3rem;
    position: relative;
    z-index: 1;
}

.af-client {
    border-radius: 30px;
    border: 1px solid var(--af-border);
    background:
        linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.015)),
        rgba(9,13,21,.94);
    overflow: hidden;
    box-shadow: 0 18px 48px rgba(0,0,0,.2);
}

html:not(.dark) .af-client {
    background:
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(249,244,235,.96)),
        #fff;
}

.af-client-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.2rem;
    flex-wrap: wrap;
    padding: 1.35rem 1.4rem;
    border-bottom: 1px solid var(--af-border);
    background: linear-gradient(180deg, rgba(212,170,85,.08), rgba(212,170,85,.02));
}

.af-client-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.af-avatar {
    width: 56px;
    height: 56px;
    border-radius: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--af-gold-soft);
    background: var(--af-gold-dim);
    border: 1px solid rgba(212,170,85,.2);
    font: 700 1rem/1 var(--af-head);
    letter-spacing: .04em;
}

.af-client-name {
    font: 800 1.2rem/1.1 var(--af-head);
    letter-spacing: -.02em;
}

.af-client-sub {
    margin-top: .35rem;
    color: var(--af-muted);
    font: 500 .76rem/1.6 var(--af-mono);
}

.af-client-count {
    padding: .8rem 1rem;
    border-radius: 18px;
    border: 1px solid rgba(212,170,85,.18);
    background: rgba(212,170,85,.08);
    text-align: right;
}

.af-client-count strong {
    display: block;
    color: var(--af-gold-soft);
    font: 800 1.8rem/1 var(--af-head);
    letter-spacing: -.05em;
}

.af-client-count span {
    display: block;
    margin-top: .28rem;
    color: var(--af-faint);
    font: 500 .62rem/1.5 var(--af-mono);
    letter-spacing: .16em;
    text-transform: uppercase;
}

.af-cars {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1rem;
    padding: 1.3rem;
}

.af-car {
    border-radius: 22px;
    border: 1px solid var(--af-border);
    background: var(--af-surface);
    overflow: hidden;
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
}

.af-car:hover {
    transform: translateY(-4px);
    border-color: rgba(212,170,85,.24);
    box-shadow: 0 16px 32px rgba(0,0,0,.16);
}

.af-car-media {
    height: 160px;
    background: #0a0d13;
}

.af-car-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.af-car-body {
    padding: 1rem;
}

.af-car-brand {
    color: var(--af-gold-soft);
    font: 500 .62rem/1 var(--af-mono);
    letter-spacing: .16em;
    text-transform: uppercase;
}

.af-car-model {
    margin-top: .4rem;
    font: 800 1.05rem/1.18 var(--af-head);
    letter-spacing: -.02em;
}

.af-car-meta,
.af-car-price {
    margin-top: .75rem;
    color: var(--af-muted);
    font: 500 .72rem/1.5 var(--af-mono);
}

.af-car-price strong {
    color: var(--af-gold-soft);
    font-size: .98rem;
    letter-spacing: -.02em;
}

.af-car-link {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    margin-top: .95rem;
    color: #fff;
    min-height: 40px;
    padding: 0 .9rem;
    border-radius: 12px;
    background: linear-gradient(135deg, #d4aa55, #8f6b2c);
    text-decoration: none;
    font: 700 .77rem/1 var(--af-head);
}

.af-empty {
    padding: 4rem 2rem;
    text-align: center;
    border-radius: 30px;
    border: 1px solid var(--af-border);
    background: var(--af-surface);
}

.af-footer {
    margin-top: 2.5rem;
    text-align: center;
}

.af-back {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    min-height: 44px;
    padding: 0 1rem;
    border-radius: 999px;
    border: 1px solid var(--af-border);
    color: var(--af-faint);
    text-decoration: none;
    font: 500 .74rem/1 var(--af-mono);
    letter-spacing: .14em;
    text-transform: uppercase;
}

.af-back:hover {
    color: var(--af-gold-soft);
    border-color: rgba(212,170,85,.24);
    background: rgba(212,170,85,.05);
}

@media (max-width: 920px) {
    .af-hero { padding-bottom: 2rem; }
    .af-summary {
        grid-template-columns: 1fr;
        margin: 1.15rem 0 2.2rem;
        padding: 0;
    }
    .af-stat { min-height: auto; }
}

@media (max-width: 640px) {
    .af-page { padding: 2rem 1rem 0; }
    .af-hero { padding: 1.35rem; border-radius: 26px; }
    .af-client-head { padding: 1.1rem; }
    .af-cars { grid-template-columns: 1fr; padding: 1rem; }
}
</style>

<div class="af-shell">
    <div class="af-page">
        <section class="af-hero">
            <div>
                <div class="af-eyebrow">Supervision premium</div>
                <h1 class="af-title"><em>Favoris</em> des clients</h1>
                <p class="af-subtitle">Une vue centralisee des vehicules suivis par vos clients, dans la meme ambiance doree que le dashboard principal.</p>
            </div>
        </section>

        <section class="af-summary">
            <article class="af-stat">
                <div class="af-stat-top">
                    <div class="af-stat-label">Clients actifs</div>
                    <span class="af-stat-icon"><i class="fas fa-users"></i></span>
                </div>
                <div class="af-stat-value">{{ $favoriteStats['clients'] ?? 0 }}</div>
                <div class="af-stat-note">Clients ayant au moins un vehicule memorise dans leurs favoris.</div>
            </article>

            <article class="af-stat">
                <div class="af-stat-top">
                    <div class="af-stat-label">Favoris totaux</div>
                    <span class="af-stat-icon"><i class="fas fa-heart"></i></span>
                </div>
                <div class="af-stat-value">{{ $favoriteStats['favorites'] ?? 0 }}</div>
                <div class="af-stat-note">Somme de toutes les voitures enregistrees par vos clients.</div>
            </article>

            <article class="af-stat">
                <div class="af-stat-top">
                    <div class="af-stat-label">Vehicules distincts</div>
                    <span class="af-stat-icon"><i class="fas fa-car-side"></i></span>
                </div>
                <div class="af-stat-value">{{ $favoriteStats['vehicles'] ?? 0 }}</div>
                <div class="af-stat-note">Vehicules differents qui reviennent dans les selections clients.</div>
            </article>
        </section>

        @if($clients->isEmpty())
            <section class="af-empty">
                <h2 style="font:800 1.6rem/1.1 var(--af-head);letter-spacing:-.03em;">Aucun favori client pour le moment</h2>
                <p style="margin-top:.8rem;color:var(--af-muted);font:500 .8rem/1.7 var(--af-mono);">Les favoris apparaitront ici des qu'un client enregistrera un vehicule.</p>
            </section>
        @else
            <section class="af-list">
                @foreach($clients as $client)
                    <article class="af-client">
                        <header class="af-client-head">
                            <div class="af-client-meta">
                                <div class="af-avatar">{{ strtoupper(mb_substr($client->nom ?? 'C', 0, 2)) }}</div>
                                <div>
                                    <div class="af-client-name">{{ $client->nom ?? 'Client sans nom' }}</div>
                                    <div class="af-client-sub">
                                        {{ $client->email ?? 'Email non renseigne' }}
                                        @if($client->telephone)
                                            <span style="margin:0 .45rem;">•</span>{{ $client->telephone }}
                                        @endif
                                        @if($client->user?->name)
                                            <span style="margin:0 .45rem;">•</span>Compte: {{ $client->user->name }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="af-client-count">
                                <strong>{{ $client->favoris_count }}</strong>
                                <span>Favoris enregistres</span>
                            </div>
                        </header>

                        <div class="af-cars">
                            @foreach($client->favoris as $voiture)
                                <article class="af-car">
                                    <div class="af-car-media">
                                        <img
                                            src="{{ $voiture->image ? asset('storage/'.$voiture->image) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=800' }}"
                                            alt="{{ $voiture->marque }} {{ $voiture->modele }}"
                                            loading="lazy"
                                        >
                                    </div>
                                    <div class="af-car-body">
                                        <div class="af-car-brand">{{ $voiture->marque }}</div>
                                        <div class="af-car-model">{{ $voiture->modele }}</div>
                                        <div class="af-car-meta">
                                            @if($voiture->immatriculation){{ $voiture->immatriculation }}@else Immatriculation non renseignee @endif
                                            @if($voiture->annee)
                                                <span style="margin:0 .35rem;">•</span>{{ $voiture->annee }}
                                            @endif
                                        </div>
                                        <div class="af-car-price">
                                            <strong>{{ number_format($voiture->tarif_journalier ?? 0, 0, ',', ' ') }} FCFA</strong>
                                            <span> / jour</span>
                                        </div>
                                        <a href="{{ route('previsions.show', $voiture->id) }}" class="af-car-link">
                                            <i class="fas fa-eye"></i>
                                            Voir le vehicule
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        <div class="af-footer">
            <a href="{{ route('principal.dashboard') }}" class="af-back">
                <i class="fas fa-arrow-left"></i>
                Retour dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', __('alerts.title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    $status = request('status', '');
    $user = auth()->user();
@endphp

@section('content')
<style>
:root {
    --al-bg-0:#050508;
    --al-bg-1:#0a0b10;
    --al-bg-2:#11131c;
    --al-card:rgba(17,18,28,.88);
    --al-card-2:rgba(20,22,34,.94);
    --al-text:#f1efe8;
    --al-text-2:#bbb8cc;
    --al-text-3:#76788b;
    --al-border:rgba(255,255,255,.08);
    --al-border-2:rgba(255,255,255,.14);
    --al-gold:#c8a44a;
    --al-gold-2:#e5c978;
    --al-gold-3:#f2dfab;
    --al-gold-dim:rgba(200,164,74,.10);
    --al-gold-glow:rgba(200,164,74,.24);
    --al-red:#b73a45;
    --al-red-dim:rgba(183,58,69,.13);
    --al-green:#1f8c61;
    --al-green-dim:rgba(31,140,97,.13);
    --al-blue:#3a77cf;
    --al-blue-dim:rgba(58,119,207,.13);
    --al-slate-dim:rgba(148,163,184,.12);
    --al-shadow:0 24px 80px rgba(0,0,0,.38);
    --al-display:'Bebas Neue', sans-serif;
    --al-serif:'Cormorant Garamond', serif;
    --al-body:'DM Sans', sans-serif;
    --al-mono:'DM Mono', monospace;
    --al-ease:cubic-bezier(.19,1,.22,1);
}

html:not(.dark) {
    --al-bg-0:#f6f3ec;
    --al-bg-1:#eee8dc;
    --al-bg-2:#e5dfd2;
    --al-card:rgba(255,252,246,.90);
    --al-card-2:rgba(255,251,244,.96);
    --al-text:#10121b;
    --al-text-2:#42465a;
    --al-text-3:#83879d;
    --al-border:rgba(0,0,0,.08);
    --al-border-2:rgba(0,0,0,.13);
    --al-gold:#a87a1f;
    --al-gold-2:#c89934;
    --al-gold-3:#e1bf77;
    --al-gold-dim:rgba(168,122,31,.09);
    --al-gold-glow:rgba(168,122,31,.16);
    --al-red:#c34744;
    --al-red-dim:rgba(195,71,68,.10);
    --al-green:#16704d;
    --al-green-dim:rgba(22,112,77,.10);
    --al-blue:#245dd7;
    --al-blue-dim:rgba(36,93,215,.09);
    --al-slate-dim:rgba(71,85,105,.08);
    --al-shadow:0 20px 60px rgba(18,18,18,.12);
}

.al, .al * { box-sizing:border-box; }
.al {
    position:relative;
    min-height:100vh;
    overflow:hidden;
    color:var(--al-text);
    background:
        radial-gradient(circle at top left, rgba(200,164,74,.08), transparent 30%),
        radial-gradient(circle at bottom right, rgba(58,119,207,.06), transparent 22%),
        linear-gradient(135deg, var(--al-bg-0), var(--al-bg-1) 45%, var(--al-bg-2));
    font-family:var(--al-body);
}

.al-noise {
    position:fixed;
    inset:0;
    pointer-events:none;
    opacity:.03;
    z-index:0;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.95' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:210px;
}

.al-progress {
    position:fixed;
    top:0;
    left:0;
    right:0;
    height:2px;
    z-index:30;
    transform-origin:left;
    transform:scaleX(0);
    background:linear-gradient(90deg, var(--al-gold), var(--al-gold-2), var(--al-gold-3), var(--al-gold));
    box-shadow:0 0 18px var(--al-gold-glow);
}

.al-orb {
    position:fixed;
    z-index:0;
    pointer-events:none;
    border-radius:999px;
    filter:blur(90px);
    opacity:.72;
}
.al-orb--a {
    width:34rem;
    height:34rem;
    top:-7rem;
    right:-10rem;
    background:radial-gradient(circle, rgba(200,164,74,.16), transparent 68%);
}
.al-orb--b {
    width:28rem;
    height:28rem;
    bottom:-9rem;
    left:-8rem;
    background:radial-gradient(circle, rgba(58,119,207,.12), transparent 70%);
}

.al-wrap {
    position:relative;
    z-index:2;
    max-width:1340px;
    margin:0 auto;
    padding:4.8rem 1.8rem 6rem;
}

.al-reveal {
    opacity:0;
    transform:translateY(36px);
    filter:blur(4px);
    transition:opacity .9s var(--al-ease), transform .9s var(--al-ease), filter .7s var(--al-ease);
}
.al-reveal.on { opacity:1; transform:none; filter:none; }
.al-d1 { transition-delay:.04s; }
.al-d2 { transition-delay:.10s; }
.al-d3 { transition-delay:.16s; }
.al-d4 { transition-delay:.22s; }
.al-d5 { transition-delay:.28s; }

.al-shell {
    position:relative;
    border:1px solid var(--al-border);
    background:linear-gradient(180deg, rgba(255,255,255,.03), transparent), var(--al-card);
    backdrop-filter:blur(20px);
    box-shadow:var(--al-shadow);
}

.al-hero {
    border-radius:2rem;
    padding:2rem;
    overflow:hidden;
}
.al-hero::before {
    content:"";
    position:absolute;
    inset:0;
    background:
        linear-gradient(115deg, rgba(200,164,74,.12), transparent 28%),
        linear-gradient(90deg, transparent, rgba(200,164,74,.06), transparent);
    pointer-events:none;
}

.al-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:.8rem;
    margin-bottom:1.15rem;
    color:var(--al-gold);
    font-family:var(--al-mono);
    font-size:.62rem;
    letter-spacing:.28em;
    text-transform:uppercase;
}
.al-eyebrow::before {
    content:"";
    width:2rem;
    height:1px;
    background:currentColor;
    opacity:.7;
}

.al-hero__grid {
    display:grid;
    grid-template-columns:minmax(0, 1.5fr) minmax(290px, .85fr);
    gap:2rem;
    align-items:end;
}

.al-title {
    margin:0;
    font-family:var(--al-display);
    font-size:clamp(3.2rem, 7vw, 6rem);
    line-height:.9;
    letter-spacing:.04em;
    color:var(--al-text);
}
.al-title .gold {
    background:linear-gradient(90deg, var(--al-gold), var(--al-gold-2), var(--al-gold-3));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}
.al-subtitle {
    margin-top:.8rem;
    max-width:50rem;
    color:var(--al-text-2);
    font-size:1rem;
    line-height:1.8;
}

.al-actions {
    display:flex;
    align-items:center;
    gap:.8rem;
    flex-wrap:wrap;
    margin-top:1.2rem;
}
.al-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:.65rem;
    min-height:3.2rem;
    padding:0 1.2rem;
    border-radius:1rem;
    border:1px solid rgba(200,164,74,.24);
    font:700 .92rem var(--al-body);
    text-decoration:none;
    cursor:pointer;
    transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s ease;
}
.al-btn:hover { transform:translateY(-2px); }
.al-btn--gold {
    background:linear-gradient(135deg, var(--al-gold-3), var(--al-gold-2), var(--al-gold));
    color:#111;
    box-shadow:0 14px 28px var(--al-gold-glow);
}
.al-btn--ghost {
    background:rgba(255,255,255,.03);
    color:var(--al-text);
}
.al-btn--danger {
    background:linear-gradient(135deg, #c64f49, #9f2d39);
    border-color:rgba(198,79,73,.30);
    color:#fff;
}

.al-meta {
    display:grid;
    gap:1rem;
}
.al-meta__card {
    border-radius:1.3rem;
    padding:1.15rem 1.2rem;
    background:linear-gradient(180deg, rgba(200,164,74,.08), rgba(255,255,255,.01));
    border:1px solid rgba(200,164,74,.18);
}
.al-meta__label {
    color:var(--al-text-3);
    font-family:var(--al-mono);
    font-size:.62rem;
    letter-spacing:.18em;
    text-transform:uppercase;
}
.al-meta__value {
    margin-top:.38rem;
    color:var(--al-text);
    font-size:1rem;
    font-weight:700;
}

.al-flash {
    margin-top:1rem;
    padding:1rem 1.1rem;
    border-radius:1rem;
    border:1px solid rgba(31,140,97,.28);
    background:var(--al-green-dim);
    color:var(--al-text);
}

.al-stats {
    display:grid;
    grid-template-columns:repeat(4, minmax(0,1fr));
    gap:1rem;
    margin-top:1.2rem;
}
.al-stat {
    border-radius:1.5rem;
    padding:1.3rem;
}
.al-stat__top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    margin-bottom:.8rem;
}
.al-stat__label {
    color:var(--al-text-3);
    font-family:var(--al-mono);
    font-size:.6rem;
    letter-spacing:.17em;
    text-transform:uppercase;
}
.al-stat__icon {
    width:2.7rem;
    height:2.7rem;
    border-radius:999px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--al-gold);
    background:var(--al-gold-dim);
    border:1px solid var(--al-border-2);
}
.al-stat__value {
    font-family:var(--al-display);
    font-size:2.4rem;
    line-height:.9;
    letter-spacing:.04em;
}
.al-stat__hint {
    margin-top:.4rem;
    color:var(--al-text-2);
    font-size:.88rem;
}

.al-toolbar {
    margin-top:1.2rem;
    border-radius:1.7rem;
    padding:1.25rem;
}
.al-toolbar__row {
    display:flex;
    align-items:end;
    justify-content:space-between;
    gap:1rem;
    flex-wrap:wrap;
}
.al-filterform {
    display:flex;
    align-items:end;
    gap:.8rem;
    flex-wrap:wrap;
}
.al-field {
    display:flex;
    flex-direction:column;
    gap:.45rem;
}
.al-field__label {
    color:var(--al-text-3);
    font-family:var(--al-mono);
    font-size:.6rem;
    letter-spacing:.16em;
    text-transform:uppercase;
}
.al-control {
    min-height:3.2rem;
    min-width:230px;
    border-radius:1rem;
    border:1px solid var(--al-border);
    background:rgba(255,255,255,.025);
    color:var(--al-text);
    padding:0 1rem;
    font:600 .95rem var(--al-body);
    outline:none;
    transition:border-color .25s ease, box-shadow .25s ease, transform .25s ease;
    appearance:none;
    background-image:
        linear-gradient(45deg, transparent 50%, var(--al-gold) 50%),
        linear-gradient(135deg, var(--al-gold) 50%, transparent 50%);
    background-position:
        calc(100% - 22px) calc(50% - 2px),
        calc(100% - 16px) calc(50% - 2px);
    background-size:6px 6px, 6px 6px;
    background-repeat:no-repeat;
    padding-right:2.9rem;
}
.al-control:focus {
    border-color:rgba(200,164,74,.45);
    box-shadow:0 0 0 4px rgba(200,164,74,.10);
}

.al-toolbar__summary {
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    gap:.3rem;
}
.al-toolbar__summary strong {
    font-family:var(--al-display);
    font-size:2rem;
    letter-spacing:.05em;
    line-height:.9;
    color:var(--al-gold-2);
}
.al-toolbar__summary span {
    color:var(--al-text-2);
    font-size:.92rem;
}

.al-panel {
    margin-top:1.2rem;
    border-radius:1.8rem;
    overflow:hidden;
}
.al-panel__head {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    padding:1.2rem 1.35rem;
    border-bottom:1px solid var(--al-border);
    background:linear-gradient(180deg, rgba(200,164,74,.08), transparent);
}
.al-panel__title {
    font-family:var(--al-serif);
    font-size:2rem;
    font-weight:700;
}
.al-panel__sub {
    color:var(--al-text-2);
    font-size:.92rem;
}

.al-tablewrap {
    overflow:auto;
}
.al-table {
    width:100%;
    border-collapse:collapse;
    min-width:1120px;
}
.al-table th,
.al-table td {
    padding:1.1rem 1.15rem;
    vertical-align:top;
}
.al-table th {
    position:sticky;
    top:0;
    z-index:1;
    text-align:left;
    background:rgba(255,255,255,.02);
    border-bottom:1px solid var(--al-border);
    color:var(--al-gold-2);
    font-family:var(--al-mono);
    font-size:.62rem;
    letter-spacing:.18em;
    text-transform:uppercase;
}
.al-table tbody tr {
    border-bottom:1px solid var(--al-border);
    transition:background .25s ease;
}
.al-table tbody tr:hover {
    background:rgba(200,164,74,.05);
}
.al-row--pending {
    background:linear-gradient(90deg, rgba(183,58,69,.07), transparent 48%);
}

.al-contract {
    display:flex;
    flex-direction:column;
    gap:.45rem;
}
.al-contract__id {
    color:var(--al-text);
    text-decoration:none;
    font-weight:800;
    font-size:1rem;
}
.al-contract__id:hover {
    color:var(--al-gold-2);
}
.al-contract__client {
    color:var(--al-text-2);
    font-size:.88rem;
}

.al-message {
    display:flex;
    align-items:flex-start;
    gap:.75rem;
    color:var(--al-text);
    line-height:1.75;
}
.al-message__icon {
    margin-top:.15rem;
    color:var(--al-gold);
}

.al-date {
    display:flex;
    flex-direction:column;
    gap:.25rem;
}
.al-date__main {
    color:var(--al-text);
    font-weight:700;
}
.al-date__sub {
    color:var(--al-text-3);
    font-size:.84rem;
}

.al-badge {
    display:inline-flex;
    align-items:center;
    gap:.5rem;
    padding:.58rem .86rem;
    border-radius:999px;
    font-size:.78rem;
    font-weight:800;
    border:1px solid transparent;
    white-space:nowrap;
}
.al-badge--pending {
    color:#f7d1cb;
    background:var(--al-red-dim);
    border-color:rgba(183,58,69,.25);
}
html:not(.dark) .al-badge--pending { color:#9a282e; }
.al-badge--resolved {
    color:#bde9d4;
    background:var(--al-green-dim);
    border-color:rgba(31,140,97,.25);
}
html:not(.dark) .al-badge--resolved { color:#116847; }

.al-actions__row {
    display:flex;
    align-items:center;
    gap:.7rem;
    flex-wrap:wrap;
}
.al-inline {
    display:inline;
    margin:0;
}

.al-empty {
    padding:4rem 1.3rem;
    text-align:center;
}
.al-empty__icon {
    width:5rem;
    height:5rem;
    margin:0 auto 1.2rem;
    border-radius:999px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:var(--al-gold-dim);
    border:1px solid rgba(200,164,74,.18);
    color:var(--al-gold);
    font-size:2rem;
}
.al-empty__title {
    font-family:var(--al-serif);
    font-size:2.15rem;
    font-weight:700;
}
.al-empty__text {
    margin-top:.5rem;
    color:var(--al-text-2);
}

@media (max-width: 1180px) {
    .al-hero__grid,
    .al-stats {
        grid-template-columns:1fr;
    }
    .al-toolbar__summary {
        align-items:flex-start;
    }
}

@media (max-width: 860px) {
    .al-wrap {
        padding:4rem 1rem 5rem;
    }
    .al-hero,
    .al-toolbar,
    .al-panel {
        border-radius:1.45rem;
    }
    .al-title {
        font-size:3rem;
    }
    .al-table,
    .al-table thead,
    .al-table tbody,
    .al-table tr,
    .al-table td {
        display:block;
        width:100%;
        min-width:0;
    }
    .al-table thead {
        display:none;
    }
    .al-table tbody {
        display:grid;
        gap:1rem;
        padding:1rem;
    }
    .al-table tbody tr {
        border:1px solid var(--al-border);
        border-radius:1.1rem;
        padding:.2rem 0;
        background:rgba(255,255,255,.025);
    }
    .al-table td {
        padding:.75rem 1rem;
        border:none;
    }
    .al-table td::before {
        content:attr(data-label);
        display:block;
        margin-bottom:.35rem;
        color:var(--al-gold-2);
        font-family:var(--al-mono);
        font-size:.6rem;
        letter-spacing:.16em;
        text-transform:uppercase;
    }
    .al-table td[data-label="Contrat"]::before {
        display:none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .al-reveal {
        opacity:1;
        transform:none;
        filter:none;
        transition:none;
    }
}
</style>

<div class="al">
    <div class="al-noise"></div>
    <div class="al-progress" id="al-progress"></div>
    <div class="al-orb al-orb--a"></div>
    <div class="al-orb al-orb--b"></div>

    <div class="al-wrap">
        <section class="al-shell al-hero al-reveal al-d1">
            <div class="al-hero__grid">
                <div>
                    <div class="al-eyebrow">Suivi des échéances</div>
                    <h1 class="al-title"><span class="gold">Alertes</span> Contrats</h1>
                    <p class="al-subtitle">
                        Surveillez les contrats proches de leur échéance, marquez les alertes comme traitées
                        et gardez une vue claire des actions à mener.
                    </p>

                    <div class="al-actions">
                        <form action="{{ route('alertes.check') }}" method="POST" class="al-inline">
                            @csrf
                            <button type="submit" class="al-btn al-btn--gold">
                                <i class="fas fa-rotate"></i>
                                <span>{{ __('alerts.refresh') }}</span>
                            </button>
                        </form>

                        <a href="{{ route('dashboard') }}" class="al-btn al-btn--ghost">
                            <i class="fas fa-grid-2"></i>
                            <span>{{ __('alerts.dashboard') }}</span>
                        </a>
                    </div>

                    @if(session('success'))
                    <div class="al-flash">
                        {{ session('success') }}
                    </div>
                    @endif
                </div>

                <div class="al-meta">
                    <div class="al-meta__card">
                        <div class="al-meta__label">Vue active</div>
                        <div class="al-meta__value">{{ __('alerts.title') }}</div>
                    </div>
                    <div class="al-meta__card">
                        <div class="al-meta__label">Rôle connecté</div>
                        <div class="al-meta__value">
                            @if($user?->is_super_admin)
                                Super Admin
                            @elseif($user?->is_admin_principal)
                                Admin Principal
                            @elseif($user?->is_admin)
                                Admin
                            @else
                                Client
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="al-stats al-reveal al-d2">
            <article class="al-shell al-stat">
                <div class="al-stat__top">
                    <div class="al-stat__label">Total</div>
                    <div class="al-stat__icon"><i class="fas fa-bell"></i></div>
                </div>
                <div class="al-stat__value">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</div>
                <div class="al-stat__hint">Toutes les alertes accessibles</div>
            </article>

            <article class="al-shell al-stat">
                <div class="al-stat__top">
                    <div class="al-stat__label">En attente</div>
                    <div class="al-stat__icon"><i class="fas fa-hourglass-half"></i></div>
                </div>
                <div class="al-stat__value">{{ number_format($stats['pending'] ?? 0, 0, ',', ' ') }}</div>
                <div class="al-stat__hint">Nécessitent une action</div>
            </article>

            <article class="al-shell al-stat">
                <div class="al-stat__top">
                    <div class="al-stat__label">Résolues</div>
                    <div class="al-stat__icon"><i class="fas fa-check-double"></i></div>
                </div>
                <div class="al-stat__value">{{ number_format($stats['resolved'] ?? 0, 0, ',', ' ') }}</div>
                <div class="al-stat__hint">Déjà consultées</div>
            </article>

            <article class="al-shell al-stat">
                <div class="al-stat__top">
                    <div class="al-stat__label">Contrats liés</div>
                    <div class="al-stat__icon"><i class="fas fa-file-contract"></i></div>
                </div>
                <div class="al-stat__value">{{ number_format($stats['contracts'] ?? 0, 0, ',', ' ') }}</div>
                <div class="al-stat__hint">Contrats concernés</div>
            </article>
        </section>

        <section class="al-shell al-toolbar al-reveal al-d3">
            <div class="al-toolbar__row">
                <form method="GET" action="{{ route('alertes.index') }}" class="al-filterform">
                    <div class="al-field">
                        <label class="al-field__label" for="status">Filtrer par statut</label>
                        <select id="status" name="status" class="al-control">
                            <option value="">{{ __('alerts.all') }}</option>
                            <option value="pending" @selected($status === 'pending')>{{ __('alerts.pending') }}</option>
                            <option value="resolved" @selected($status === 'resolved')>{{ __('alerts.resolved') }}</option>
                        </select>
                    </div>

                    <button type="submit" class="al-btn al-btn--gold">
                        <i class="fas fa-filter"></i>
                        <span>Filtrer</span>
                    </button>

                    @if($status !== '')
                    <a href="{{ route('alertes.index') }}" class="al-btn al-btn--ghost">
                        <i class="fas fa-rotate-left"></i>
                        <span>Réinitialiser</span>
                    </a>
                    @endif
                </form>

                <div class="al-toolbar__summary">
                    <strong>{{ number_format($alertes->count(), 0, ',', ' ') }}</strong>
                    <span>alerte{{ $alertes->count() > 1 ? 's' : '' }} affichée{{ $alertes->count() > 1 ? 's' : '' }}</span>
                </div>
            </div>
        </section>

        <section class="al-shell al-panel al-reveal al-d4">
            <div class="al-panel__head">
                <div>
                    <div class="al-panel__title">{{ __('alerts.title') }}</div>
                    <div class="al-panel__sub">Consultez rapidement le contrat lié, le message et l’état de traitement.</div>
                </div>
            </div>

            @if($alertes->count())
            <div class="al-tablewrap">
                <table class="al-table">
                    <thead>
                        <tr>
                            <th>{{ __('alerts.contract_id') }}</th>
                            <th>{{ __('alerts.message') }}</th>
                            <th>{{ __('alerts.date') }}</th>
                            <th>{{ __('alerts.status') }}</th>
                            <th>{{ __('alerts.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alertes as $alerte)
                        <tr class="{{ $alerte->status === 'pending' ? 'al-row--pending' : '' }}">
                            <td data-label="Contrat">
                                <div class="al-contract">
                                    <a href="{{ route('contrats.show', $alerte->contrat_id) }}" class="al-contract__id">
                                        #{{ str_pad($alerte->contrat_id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                    <div class="al-contract__client">
                                        {{ $alerte->contrat?->client?->nom ?? 'Client indisponible' }}
                                    </div>
                                </div>
                            </td>

                            <td data-label="Message">
                                <div class="al-message">
                                    <i class="fas fa-triangle-exclamation al-message__icon"></i>
                                    <span>{{ $alerte->message }}</span>
                                </div>
                            </td>

                            <td data-label="Date">
                                <div class="al-date">
                                    <div class="al-date__main">{{ $alerte->created_at->format('d/m/Y') }}</div>
                                    <div class="al-date__sub">{{ $alerte->created_at->format('H:i') }}</div>
                                    <div class="al-date__sub">{{ $alerte->created_at->diffForHumans() }}</div>
                                </div>
                            </td>

                            <td data-label="Statut">
                                <span class="al-badge {{ $alerte->status === 'resolved' ? 'al-badge--resolved' : 'al-badge--pending' }}">
                                    @if($alerte->status === 'resolved')
                                        <i class="fas fa-check-circle"></i>
                                        <span>{{ __('alerts.resolved') }}</span>
                                    @else
                                        <i class="fas fa-hourglass-half"></i>
                                        <span>{{ __('alerts.pending') }}</span>
                                    @endif
                                </span>
                            </td>

                            <td data-label="Actions">
                                <div class="al-actions__row">
                                    @if($alerte->status !== 'resolved')
                                    <form method="POST" action="{{ route('alertes.markAsRead', $alerte) }}" class="al-inline">
                                        @csrf
                                        <button type="submit" class="al-btn al-btn--ghost">
                                            <i class="fas fa-check"></i>
                                            <span>{{ __('alerts.mark_read') }}</span>
                                        </button>
                                    </form>
                                    @endif

                                    @if($user?->is_super_admin)
                                    <form action="{{ route('alertes.destroy', $alerte) }}" method="POST" class="al-inline" onsubmit="return confirm('{{ __('alerts.confirm_delete') ?? 'Êtes-vous sûr ?' }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="al-btn al-btn--danger">
                                            <i class="fas fa-trash"></i>
                                            <span>{{ __('alerts.delete') }}</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="al-empty">
                <div class="al-empty__icon">
                    <i class="fas fa-bell-slash"></i>
                </div>
                <div class="al-empty__title">{{ __('alerts.empty') }}</div>
                <div class="al-empty__text">Aucune alerte ne correspond à la vue actuelle.</div>
            </div>
            @endif
        </section>
    </div>
</div>

<script>
const alProgress = document.getElementById('al-progress');
window.addEventListener('scroll', () => {
    const doc = document.documentElement;
    const ratio = doc.scrollTop / (doc.scrollHeight - doc.clientHeight || 1);
    alProgress.style.transform = `scaleX(${ratio || 0})`;
}, { passive: true });

document.querySelectorAll('.al-reveal').forEach((el) => {
    new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('on');
        }
    }, { threshold: 0.08 }).observe(el);
});
</script>

@endsection

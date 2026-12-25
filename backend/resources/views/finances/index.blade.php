@extends('layouts.app')

@section('title', __('Finances'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    $user = auth()->user();
    $scopeLabel = match (true) {
        $user?->is_super_admin => 'Vision groupe',
        $user?->is_principal_admin => 'Vision direction',
        $user?->is_admin => 'Vision agence',
        default => 'Vue sécurisée',
    };
    $growthLabel = is_null($monthlyGrowth)
        ? 'Aucun historique exploitable'
        : (($monthlyGrowth >= 0 ? '+' : '') . number_format($monthlyGrowth, 1, ',', ' ') . '%');
    $growthTone = is_null($monthlyGrowth) ? 'neutral' : ($monthlyGrowth >= 0 ? 'up' : 'down');
@endphp

@section('content')
<style>
:root {
    --fi-bg-0:#050608;
    --fi-bg-1:#0b0d12;
    --fi-bg-2:#12151e;
    --fi-card:rgba(16,18,26,.88);
    --fi-card-2:rgba(21,24,34,.95);
    --fi-text:#f4efe6;
    --fi-text-2:#c2bdcf;
    --fi-text-3:#7d8192;
    --fi-border:rgba(255,255,255,.08);
    --fi-border-2:rgba(255,255,255,.14);
    --fi-gold:#c79d42;
    --fi-gold-2:#dfbf72;
    --fi-gold-3:#f3dfae;
    --fi-gold-dim:rgba(199,157,66,.12);
    --fi-gold-glow:rgba(199,157,66,.26);
    --fi-green:#2b9b6f;
    --fi-green-dim:rgba(43,155,111,.14);
    --fi-red:#c14f53;
    --fi-red-dim:rgba(193,79,83,.14);
    --fi-blue:#3d78d4;
    --fi-blue-dim:rgba(61,120,212,.14);
    --fi-amber:#d88c37;
    --fi-amber-dim:rgba(216,140,55,.14);
    --fi-shadow:0 28px 80px rgba(0,0,0,.38);
    --fi-display:'Bebas Neue', sans-serif;
    --fi-serif:'Cormorant Garamond', serif;
    --fi-body:'DM Sans', sans-serif;
    --fi-mono:'DM Mono', monospace;
    --fi-ease:cubic-bezier(.19,1,.22,1);
}

html:not(.dark) {
    --fi-bg-0:#f5f0e6;
    --fi-bg-1:#efe7d8;
    --fi-bg-2:#e6ddcd;
    --fi-card:rgba(255,251,244,.92);
    --fi-card-2:rgba(255,252,247,.97);
    --fi-text:#13151c;
    --fi-text-2:#4d5263;
    --fi-text-3:#8b90a0;
    --fi-border:rgba(0,0,0,.08);
    --fi-border-2:rgba(0,0,0,.14);
    --fi-gold:#a97c24;
    --fi-gold-2:#ca9b38;
    --fi-gold-3:#e7c784;
    --fi-gold-dim:rgba(169,124,36,.10);
    --fi-gold-glow:rgba(169,124,36,.18);
    --fi-green:#167451;
    --fi-green-dim:rgba(22,116,81,.11);
    --fi-red:#bc4f4f;
    --fi-red-dim:rgba(188,79,79,.10);
    --fi-blue:#2f64cf;
    --fi-blue-dim:rgba(47,100,207,.10);
    --fi-amber:#c78329;
    --fi-amber-dim:rgba(199,131,41,.10);
    --fi-shadow:0 20px 60px rgba(17,17,17,.12);
}

.fi, .fi * { box-sizing:border-box; }
.fi {
    position:relative;
    min-height:100vh;
    overflow:hidden;
    color:var(--fi-text);
    background:
        radial-gradient(circle at top left, rgba(199,157,66,.10), transparent 28%),
        radial-gradient(circle at bottom right, rgba(61,120,212,.06), transparent 22%),
        linear-gradient(135deg, var(--fi-bg-0), var(--fi-bg-1) 44%, var(--fi-bg-2));
    font-family:var(--fi-body);
}

.fi-noise {
    position:fixed;
    inset:0;
    pointer-events:none;
    opacity:.03;
    z-index:0;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.95' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:220px;
}

.fi-orb {
    position:fixed;
    z-index:0;
    pointer-events:none;
    border-radius:999px;
    filter:blur(90px);
}

.fi-orb--a {
    width:34rem;
    height:34rem;
    top:-9rem;
    right:-11rem;
    background:radial-gradient(circle, rgba(199,157,66,.18), transparent 68%);
}

.fi-orb--b {
    width:26rem;
    height:26rem;
    bottom:-8rem;
    left:-8rem;
    background:radial-gradient(circle, rgba(61,120,212,.14), transparent 72%);
}

.fi-wrap {
    position:relative;
    z-index:2;
    max-width:1380px;
    margin:0 auto;
    padding:4.7rem 1.35rem 6rem;
}

.fi-reveal {
    opacity:0;
    transform:translateY(34px);
    filter:blur(4px);
    transition:opacity .85s var(--fi-ease), transform .85s var(--fi-ease), filter .65s var(--fi-ease);
}

.fi-reveal.on {
    opacity:1;
    transform:none;
    filter:none;
}

.fi-d1 { transition-delay:.05s; }
.fi-d2 { transition-delay:.11s; }
.fi-d3 { transition-delay:.17s; }
.fi-d4 { transition-delay:.23s; }
.fi-d5 { transition-delay:.29s; }

.fi-shell {
    position:relative;
    border:1px solid var(--fi-border);
    background:linear-gradient(180deg, rgba(255,255,255,.03), transparent), var(--fi-card);
    backdrop-filter:blur(22px);
    box-shadow:var(--fi-shadow);
}

.fi-back {
    display:inline-flex;
    align-items:center;
    gap:.7rem;
    margin-bottom:1.4rem;
    color:var(--fi-text-2);
    text-decoration:none;
    font-weight:700;
    transition:transform .25s ease, color .25s ease;
}

.fi-back:hover {
    transform:translateX(-3px);
    color:var(--fi-gold-2);
}

.fi-hero {
    overflow:hidden;
    border-radius:2rem;
    padding:2rem;
}

.fi-hero::before {
    content:"";
    position:absolute;
    inset:0;
    background:
        linear-gradient(115deg, rgba(199,157,66,.15), transparent 34%),
        radial-gradient(circle at right center, rgba(199,157,66,.10), transparent 28%);
    pointer-events:none;
}

.fi-hero__grid {
    position:relative;
    z-index:1;
    display:grid;
    grid-template-columns:minmax(0, 1.55fr) minmax(280px, .95fr);
    gap:1.6rem;
    align-items:end;
}

.fi-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:.8rem;
    margin-bottom:1rem;
    color:var(--fi-gold);
    font-family:var(--fi-mono);
    font-size:.62rem;
    letter-spacing:.28em;
    text-transform:uppercase;
}

.fi-eyebrow::before {
    content:"";
    width:2rem;
    height:1px;
    background:currentColor;
    opacity:.72;
}

.fi-title {
    margin:0;
    font-family:var(--fi-display);
    font-size:clamp(3.4rem, 7vw, 6.25rem);
    line-height:.9;
    letter-spacing:.04em;
}

.fi-title .gold {
    background:linear-gradient(90deg, var(--fi-gold), var(--fi-gold-2), var(--fi-gold-3));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}

.fi-subtitle {
    margin:.85rem 0 0;
    max-width:50rem;
    color:var(--fi-text-2);
    font-size:1rem;
    line-height:1.8;
}

.fi-tags,
.fi-actions {
    display:flex;
    flex-wrap:wrap;
    gap:.8rem;
    margin-top:1.3rem;
}

.fi-tag {
    display:inline-flex;
    align-items:center;
    gap:.55rem;
    min-height:2.6rem;
    padding:0 .9rem;
    border-radius:999px;
    border:1px solid rgba(199,157,66,.18);
    background:rgba(255,255,255,.03);
    color:var(--fi-text-2);
    font-size:.84rem;
    font-weight:700;
}

.fi-tag strong {
    color:var(--fi-text);
    font-weight:700;
}

.fi-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:.65rem;
    min-height:3.2rem;
    padding:0 1.15rem;
    border-radius:1rem;
    border:1px solid rgba(199,157,66,.22);
    text-decoration:none;
    font:700 .92rem var(--fi-body);
    transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.fi-btn:hover { transform:translateY(-2px); }

.fi-btn--gold {
    color:#111;
    background:linear-gradient(135deg, var(--fi-gold-3), var(--fi-gold-2), var(--fi-gold));
    box-shadow:0 14px 28px var(--fi-gold-glow);
}

.fi-btn--ghost {
    color:var(--fi-text);
    background:rgba(255,255,255,.03);
}

.fi-pulse-card {
    position:relative;
    z-index:1;
    padding:1.5rem;
    border-radius:1.45rem;
    border:1px solid rgba(199,157,66,.18);
    background:linear-gradient(180deg, rgba(255,255,255,.04), transparent), var(--fi-card-2);
}

.fi-pulse-card::after {
    content:"";
    position:absolute;
    inset:auto 1.3rem 1.1rem 1.3rem;
    height:1px;
    background:linear-gradient(90deg, transparent, rgba(199,157,66,.55), transparent);
}

.fi-pulse-title {
    margin:0;
    color:var(--fi-text-3);
    font-family:var(--fi-mono);
    font-size:.65rem;
    letter-spacing:.24em;
    text-transform:uppercase;
}

.fi-pulse-value {
    margin:.8rem 0 .2rem;
    font:700 2.35rem/1 var(--fi-serif);
    color:var(--fi-text);
}

.fi-pulse-copy {
    margin:0;
    color:var(--fi-text-2);
    line-height:1.7;
    font-size:.95rem;
}

.fi-pulse-list {
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:.8rem;
    margin-top:1.15rem;
}

.fi-pulse-list .item {
    padding:.9rem 1rem;
    border-radius:1rem;
    background:rgba(255,255,255,.03);
    border:1px solid var(--fi-border);
}

.fi-pulse-list .label {
    display:block;
    color:var(--fi-text-3);
    font-size:.74rem;
    text-transform:uppercase;
    letter-spacing:.16em;
}

.fi-pulse-list .metric {
    display:block;
    margin-top:.35rem;
    color:var(--fi-text);
    font-weight:700;
}

.fi-kpis {
    display:grid;
    grid-template-columns:repeat(4, minmax(0, 1fr));
    gap:1rem;
    margin-top:1rem;
}

.fi-card {
    position:relative;
    overflow:hidden;
    padding:1.35rem;
    border-radius:1.5rem;
}

.fi-card::before {
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(140deg, rgba(255,255,255,.05), transparent 46%);
    pointer-events:none;
}

.fi-card__line {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
}

.fi-card__eyebrow {
    margin:0;
    color:var(--fi-text-3);
    font-family:var(--fi-mono);
    font-size:.65rem;
    letter-spacing:.22em;
    text-transform:uppercase;
}

.fi-card__value {
    margin:.75rem 0 .35rem;
    font:700 clamp(2.1rem, 4vw, 3rem)/.92 var(--fi-serif);
    color:var(--fi-text);
}

.fi-card__suffix {
    color:var(--fi-text-2);
    font-size:.95rem;
    font-weight:700;
}

.fi-card__icon {
    flex:0 0 auto;
    display:grid;
    place-items:center;
    width:3rem;
    height:3rem;
    border-radius:1rem;
    color:#fff;
    box-shadow:0 16px 34px rgba(0,0,0,.18);
}

.fi-card__meta {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    margin-top:1.1rem;
    padding-top:1rem;
    border-top:1px solid var(--fi-border);
    color:var(--fi-text-2);
    font-size:.88rem;
}

.fi-card__badge {
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    padding:.35rem .65rem;
    border-radius:999px;
    font-size:.74rem;
    font-weight:700;
}

.fi-card--gold .fi-card__icon,
.fi-card--gold .fi-mini__icon { background:linear-gradient(135deg, #c99032, #9e6e22); }
.fi-card--green .fi-card__icon,
.fi-card--green .fi-mini__icon { background:linear-gradient(135deg, #2d9f73, #177251); }
.fi-card--blue .fi-card__icon,
.fi-card--blue .fi-mini__icon { background:linear-gradient(135deg, #4b85e0, #2b63bd); }
.fi-card--amber .fi-card__icon,
.fi-card--amber .fi-mini__icon { background:linear-gradient(135deg, #e0a24d, #b9741f); }

.fi-card--gold .fi-card__badge { background:var(--fi-gold-dim); color:var(--fi-gold-2); }
.fi-card--green .fi-card__badge { background:var(--fi-green-dim); color:#6fd6ad; }
.fi-card--blue .fi-card__badge { background:var(--fi-blue-dim); color:#8cb8ff; }
.fi-card--amber .fi-card__badge { background:var(--fi-amber-dim); color:#f3be77; }

.fi-minis {
    display:grid;
    grid-template-columns:repeat(6, minmax(0, 1fr));
    gap:1rem;
    margin-top:1rem;
}

.fi-mini {
    padding:1.1rem 1rem;
    border-radius:1.3rem;
}

.fi-mini__top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:.8rem;
}

.fi-mini__icon {
    display:grid;
    place-items:center;
    width:2.4rem;
    height:2.4rem;
    border-radius:.85rem;
    color:#fff;
    font-size:.92rem;
}

.fi-mini__label {
    margin:0;
    color:var(--fi-text-3);
    font-family:var(--fi-mono);
    font-size:.62rem;
    letter-spacing:.2em;
    text-transform:uppercase;
}

.fi-mini__value {
    display:block;
    margin-top:.85rem;
    color:var(--fi-text);
    font:700 1.8rem/1 var(--fi-serif);
}

.fi-mini__copy {
    display:block;
    margin-top:.28rem;
    color:var(--fi-text-2);
    font-size:.84rem;
    line-height:1.5;
}

.fi-panels {
    display:grid;
    grid-template-columns:minmax(0, 1.45fr) minmax(300px, .9fr);
    gap:1rem;
    margin-top:1rem;
}

.fi-panel {
    padding:1.5rem;
    border-radius:1.7rem;
}

.fi-panel__head {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
    margin-bottom:1.2rem;
}

.fi-panel__eyebrow {
    margin:0;
    color:var(--fi-text-3);
    font-family:var(--fi-mono);
    font-size:.65rem;
    letter-spacing:.2em;
    text-transform:uppercase;
}

.fi-panel__title {
    margin:.45rem 0 0;
    font:700 2rem/1 var(--fi-serif);
    color:var(--fi-text);
}

.fi-panel__subtitle {
    margin:.25rem 0 0;
    color:var(--fi-text-2);
    line-height:1.7;
    font-size:.94rem;
}

.fi-panel__meta {
    text-align:right;
    color:var(--fi-text-2);
    font-size:.87rem;
}

.fi-chart-wrap {
    position:relative;
    min-height:360px;
}

.fi-side-stack {
    display:grid;
    grid-template-rows:auto auto;
    gap:1rem;
}

.fi-donut-wrap {
    position:relative;
    min-height:240px;
}

.fi-keylines {
    display:grid;
    gap:.75rem;
}

.fi-keyline {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
    padding:.9rem 0;
    border-bottom:1px solid var(--fi-border);
}

.fi-keyline:last-child { border-bottom:none; padding-bottom:0; }

.fi-keyline__label {
    color:var(--fi-text-2);
    font-size:.9rem;
    line-height:1.6;
}

.fi-keyline__value {
    text-align:right;
    color:var(--fi-text);
    font-weight:700;
}

.fi-keyline__value small {
    display:block;
    margin-top:.15rem;
    color:var(--fi-text-3);
    font-size:.76rem;
    font-weight:500;
}

.fi-tone {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    padding:.4rem .7rem;
    border-radius:999px;
    font-size:.74rem;
    font-weight:700;
}

.fi-tone--up {
    color:#69d6ab;
    background:var(--fi-green-dim);
}

.fi-tone--down {
    color:#ff9da0;
    background:var(--fi-red-dim);
}

.fi-tone--neutral {
    color:var(--fi-gold-2);
    background:var(--fi-gold-dim);
}

.fi-activity {
    display:grid;
    grid-template-columns:minmax(0, 1.35fr) minmax(300px, .85fr);
    gap:1rem;
    margin-top:1rem;
}

.fi-table-wrap {
    overflow:auto;
    border-radius:1.2rem;
    border:1px solid var(--fi-border);
}

.fi-table {
    width:100%;
    border-collapse:collapse;
    min-width:720px;
}

.fi-table th,
.fi-table td {
    padding:1rem 1.05rem;
    border-bottom:1px solid var(--fi-border);
    text-align:left;
}

.fi-table th {
    color:var(--fi-text-3);
    font-family:var(--fi-mono);
    font-size:.68rem;
    letter-spacing:.18em;
    text-transform:uppercase;
    font-weight:500;
}

.fi-table td {
    color:var(--fi-text-2);
    font-size:.93rem;
}

.fi-table tr:last-child td { border-bottom:none; }

.fi-strong {
    display:block;
    color:var(--fi-text);
    font-weight:700;
}

.fi-soft {
    display:block;
    margin-top:.2rem;
    color:var(--fi-text-3);
    font-size:.8rem;
}

.fi-status {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    padding:.42rem .74rem;
    border-radius:999px;
    font-size:.76rem;
    font-weight:700;
}

.fi-status--active {
    color:#6fd6ad;
    background:var(--fi-green-dim);
}

.fi-status--done {
    color:#91b6ff;
    background:var(--fi-blue-dim);
}

.fi-status--idle {
    color:#f2c67a;
    background:var(--fi-amber-dim);
}

.fi-insight-list {
    display:grid;
    gap:.85rem;
    margin-top:1rem;
}

.fi-insight {
    padding:1rem 1rem 1rem 1.1rem;
    border-radius:1.1rem;
    border:1px solid var(--fi-border);
    background:rgba(255,255,255,.03);
}

.fi-insight__title {
    margin:0;
    color:var(--fi-text);
    font-weight:700;
}

.fi-insight__copy {
    margin:.38rem 0 0;
    color:var(--fi-text-2);
    line-height:1.7;
    font-size:.91rem;
}

.fi-empty {
    padding:1.4rem;
    border-radius:1.2rem;
    border:1px dashed rgba(199,157,66,.28);
    background:rgba(199,157,66,.06);
    color:var(--fi-text-2);
    line-height:1.7;
}

@media (max-width: 1200px) {
    .fi-kpis,
    .fi-minis {
        grid-template-columns:repeat(2, minmax(0, 1fr));
    }

    .fi-activity,
    .fi-panels,
    .fi-hero__grid {
        grid-template-columns:1fr;
    }
}

@media (max-width: 720px) {
    .fi-wrap { padding:4.1rem 1rem 5rem; }
    .fi-hero,
    .fi-panel,
    .fi-card { padding:1.2rem; }
    .fi-kpis,
    .fi-minis,
    .fi-pulse-list {
        grid-template-columns:1fr;
    }
    .fi-title { font-size:clamp(2.7rem, 16vw, 4.3rem); }
    .fi-panel__title { font-size:1.7rem; }
    .fi-chart-wrap { min-height:300px; }
}

@media (prefers-reduced-motion: reduce) {
    .fi-reveal { opacity:1; transform:none; filter:none; transition:none; }
}
</style>

<div class="fi">
    <div class="fi-noise"></div>
    <div class="fi-orb fi-orb--a"></div>
    <div class="fi-orb fi-orb--b"></div>

    <div class="fi-wrap">
        <a href="{{ route('dashboard') }}" class="fi-back fi-reveal fi-d1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>{{ __('super_dashboard.back_to_dashboard') }}</span>
        </a>

        <section class="fi-shell fi-hero fi-reveal fi-d1">
            <div class="fi-hero__grid">
                <div>
                    <span class="fi-eyebrow">Finance intelligence</span>
                    <h1 class="fi-title">Cockpit <span class="gold">Financier</span></h1>
                    <p class="fi-subtitle">
                        Vue consolidée des revenus encaissés, du pipeline en cours et des contrats qui demandent une action rapide.
                        La page reprend maintenant le langage doré du back-office avec une lecture plus claire et plus opérationnelle.
                    </p>

                    <div class="fi-tags">
                        <span class="fi-tag"><i class="fa-solid fa-shield-halved"></i> <strong>{{ $scopeLabel }}</strong></span>
                        <span class="fi-tag"><i class="fa-regular fa-calendar"></i> Mois suivi: <strong>{{ now()->translatedFormat('F Y') }}</strong></span>
                        <span class="fi-tag"><i class="fa-solid fa-chart-line"></i> Croissance: <strong>{{ $growthLabel }}</strong></span>
                    </div>

                    <div class="fi-actions">
                        <a href="#finance-panels" class="fi-btn fi-btn--gold">
                            <i class="fa-solid fa-chart-column"></i>
                            <span>Voir l'analyse</span>
                        </a>
                        <a href="#finance-activity" class="fi-btn fi-btn--ghost">
                            <i class="fa-solid fa-list-check"></i>
                            <span>Suivre les contrats</span>
                        </a>
                    </div>
                </div>

                <aside class="fi-pulse-card">
                    <p class="fi-pulse-title">Lecture rapide</p>
                    <p class="fi-pulse-value">{{ number_format($currentMonthPotential ?? 0, 0, ',', ' ') }} FCFA</p>
                    <p class="fi-pulse-copy">
                        Potentiel sur le mois en cours, entre encaissements clôturés et contrats actifs qui arrivent à échéance.
                    </p>

                    <div class="fi-pulse-list">
                        <div class="item">
                            <span class="label">Taux encaissé</span>
                            <span class="metric">{{ number_format($collectionRate ?? 0, 1, ',', ' ') }}%</span>
                        </div>
                        <div class="item">
                            <span class="label">Projection 30 j</span>
                            <span class="metric">{{ number_format($projectionNext30Days ?? 0, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="item">
                            <span class="label">Contrats actifs</span>
                            <span class="metric">{{ number_format($activeContractsCount ?? 0, 0, ',', ' ') }}</span>
                        </div>
                        <div class="item">
                            <span class="label">Clôtures sous 7 j</span>
                            <span class="metric">{{ number_format($endingSoonCount ?? 0, 0, ',', ' ') }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="fi-kpis">
            <article class="fi-shell fi-card fi-card--green fi-reveal fi-d2">
                <div class="fi-card__line">
                    <div>
                        <p class="fi-card__eyebrow">Encaissements clos</p>
                        <p class="fi-card__value">{{ number_format($encaisses ?? 0, 0, ',', ' ') }}</p>
                        <span class="fi-card__suffix">FCFA</span>
                    </div>
                    <div class="fi-card__icon"><i class="fa-solid fa-sack-dollar"></i></div>
                </div>
                <div class="fi-card__meta">
                    <span>Réalisé depuis les contrats terminés</span>
                    <span class="fi-card__badge"><i class="fa-solid fa-check"></i> {{ number_format($collectionRate ?? 0, 1, ',', ' ') }}%</span>
                </div>
            </article>

            <article class="fi-shell fi-card fi-card--blue fi-reveal fi-d2">
                <div class="fi-card__line">
                    <div>
                        <p class="fi-card__eyebrow">Pipeline actif</p>
                        <p class="fi-card__value">{{ number_format($previsionnels ?? 0, 0, ',', ' ') }}</p>
                        <span class="fi-card__suffix">FCFA</span>
                    </div>
                    <div class="fi-card__icon"><i class="fa-solid fa-wave-square"></i></div>
                </div>
                <div class="fi-card__meta">
                    <span>Valeur encore en portefeuille</span>
                    <span class="fi-card__badge"><i class="fa-solid fa-bolt"></i> {{ number_format($forecastRate ?? 0, 1, ',', ' ') }}%</span>
                </div>
            </article>

            <article class="fi-shell fi-card fi-card--gold fi-reveal fi-d3">
                <div class="fi-card__line">
                    <div>
                        <p class="fi-card__eyebrow">Portefeuille total</p>
                        <p class="fi-card__value">{{ number_format($revenuTotal ?? 0, 0, ',', ' ') }}</p>
                        <span class="fi-card__suffix">FCFA</span>
                    </div>
                    <div class="fi-card__icon"><i class="fa-solid fa-coins"></i></div>
                </div>
                <div class="fi-card__meta">
                    <span>Réalisé + prévisionnel</span>
                    <span class="fi-card__badge"><i class="fa-solid fa-layer-group"></i> Vue consolidée</span>
                </div>
            </article>

            <article class="fi-shell fi-card fi-card--amber fi-reveal fi-d3">
                <div class="fi-card__line">
                    <div>
                        <p class="fi-card__eyebrow">Cadence du mois</p>
                        <p class="fi-card__value">{{ number_format($currentMonthPotential ?? 0, 0, ',', ' ') }}</p>
                        <span class="fi-card__suffix">FCFA</span>
                    </div>
                    <div class="fi-card__icon"><i class="fa-solid fa-gauge-high"></i></div>
                </div>
                <div class="fi-card__meta">
                    <span>Poids dans le portefeuille global</span>
                    <span class="fi-card__badge"><i class="fa-solid fa-calendar-day"></i> {{ number_format($currentMonthShare ?? 0, 1, ',', ' ') }}%</span>
                </div>
            </article>
        </section>

        <section class="fi-minis">
            <article class="fi-shell fi-mini fi-card--green fi-reveal fi-d3">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Actifs</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-play"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($activeContractsCount ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">Contrats en cours à piloter</span>
            </article>

            <article class="fi-shell fi-mini fi-card--blue fi-reveal fi-d3">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Terminés</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-flag-checkered"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($completedContractsCount ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">Contrats déjà encaissés</span>
            </article>

            <article class="fi-shell fi-mini fi-card--gold fi-reveal fi-d4">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Clients</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-users"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($uniqueClientsCount ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">Clients présents dans le portefeuille</span>
            </article>

            <article class="fi-shell fi-mini fi-card--amber fi-reveal fi-d4">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Flotte engagée</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-car-side"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($engagedVehiclesCount ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">Véhicules actuellement mobilisés</span>
            </article>

            <article class="fi-shell fi-mini fi-card--green fi-reveal fi-d5">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Panier moyen</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-receipt"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($averageTicket ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">FCFA par contrat terminé</span>
            </article>

            <article class="fi-shell fi-mini fi-card--blue fi-reveal fi-d5">
                <div class="fi-mini__top">
                    <p class="fi-mini__label">Sous 7 jours</p>
                    <div class="fi-mini__icon"><i class="fa-solid fa-hourglass-half"></i></div>
                </div>
                <span class="fi-mini__value">{{ number_format($endingSoonCount ?? 0, 0, ',', ' ') }}</span>
                <span class="fi-mini__copy">Échéances à surveiller rapidement</span>
            </article>
        </section>

        <section id="finance-panels" class="fi-panels">
            <article class="fi-shell fi-panel fi-reveal fi-d3">
                <div class="fi-panel__head">
                    <div>
                        <p class="fi-panel__eyebrow">Évolution consolidée</p>
                        <h2 class="fi-panel__title">Encaissements vs pipeline</h2>
                        <p class="fi-panel__subtitle">
                            Lecture sur 12 mois glissants avec le réalisé d'un côté et le prévisionnel des contrats actifs de l'autre.
                        </p>
                    </div>
                    <div class="fi-panel__meta">
                        <span class="fi-tone fi-tone--{{ $growthTone }}">
                            <i class="fa-solid {{ $growthTone === 'down' ? 'fa-arrow-trend-down' : ($growthTone === 'up' ? 'fa-arrow-trend-up' : 'fa-minus') }}"></i>
                            {{ $growthLabel }}
                        </span>
                    </div>
                </div>

                <div class="fi-chart-wrap">
                    <canvas id="financeLineChart"></canvas>
                </div>
            </article>

            <div class="fi-side-stack">
                <article class="fi-shell fi-panel fi-reveal fi-d4">
                    <div class="fi-panel__head">
                        <div>
                            <p class="fi-panel__eyebrow">Répartition</p>
                            <h2 class="fi-panel__title">Mix du portefeuille</h2>
                            <p class="fi-panel__subtitle">Part du réalisé et de la valeur encore active.</p>
                        </div>
                    </div>
                    <div class="fi-donut-wrap">
                        <canvas id="financeDonutChart"></canvas>
                    </div>
                </article>

                <article class="fi-shell fi-panel fi-reveal fi-d5">
                    <div class="fi-panel__head">
                        <div>
                            <p class="fi-panel__eyebrow">Signaux</p>
                            <h2 class="fi-panel__title">Points d'attention</h2>
                            <p class="fi-panel__subtitle">Les repères qui aident à arbitrer vite.</p>
                        </div>
                    </div>

                    <div class="fi-keylines">
                        <div class="fi-keyline">
                            <div class="fi-keyline__label">Meilleur mois encaissé</div>
                            <div class="fi-keyline__value">
                                {{ $peakEncaisseLabel ?: 'Aucun pic disponible' }}
                                <small>{{ number_format($peakEncaisseValue ?? 0, 0, ',', ' ') }} FCFA</small>
                            </div>
                        </div>
                        <div class="fi-keyline">
                            <div class="fi-keyline__label">Pic prévisionnel</div>
                            <div class="fi-keyline__value">
                                {{ $peakPrevisionLabel ?: 'Aucune tension détectée' }}
                                <small>{{ number_format($peakPrevisionValue ?? 0, 0, ',', ' ') }} FCFA</small>
                            </div>
                        </div>
                        <div class="fi-keyline">
                            <div class="fi-keyline__label">Encaissements du mois</div>
                            <div class="fi-keyline__value">
                                {{ number_format($encaisseCurrentMonth ?? 0, 0, ',', ' ') }} FCFA
                                <small>Mois précédent: {{ number_format($encaissePreviousMonth ?? 0, 0, ',', ' ') }} FCFA</small>
                            </div>
                        </div>
                        <div class="fi-keyline">
                            <div class="fi-keyline__label">Projection sous 30 jours</div>
                            <div class="fi-keyline__value">
                                {{ number_format($projectionNext30Days ?? 0, 0, ',', ' ') }} FCFA
                                <small>{{ number_format($endingSoonCount ?? 0, 0, ',', ' ') }} contrat(s) à l'approche</small>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section id="finance-activity" class="fi-activity">
            <article class="fi-shell fi-panel fi-reveal fi-d4">
                <div class="fi-panel__head">
                    <div>
                        <p class="fi-panel__eyebrow">Activité récente</p>
                        <h2 class="fi-panel__title">Contrats à suivre</h2>
                        <p class="fi-panel__subtitle">
                            Derniers contrats remontés dans le périmètre actuel, avec leur statut financier et leur échéance.
                        </p>
                    </div>
                </div>

                @if(($recentContracts ?? collect())->isEmpty())
                    <div class="fi-empty">
                        Aucun contrat n'est encore disponible dans ce périmètre. Dès qu'une activité remonte, elle apparaîtra ici avec son montant et son état réel.
                    </div>
                @else
                    <div class="fi-table-wrap">
                        <table class="fi-table">
                            <thead>
                                <tr>
                                    <th>Contrat</th>
                                    <th>Client</th>
                                    <th>Véhicule</th>
                                    <th>Montant</th>
                                    <th>Échéance</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentContracts as $contrat)
                                    @php
                                        $status = $contrat->statutReel();
                                        $statusClass = match ($status) {
                                            'actif' => 'active',
                                            'terminé' => 'done',
                                            default => 'idle',
                                        };
                                        $amount = ($contrat->montant_encaisse ?? 0) > 0 ? $contrat->montant_encaisse : $contrat->montant_total;
                                        $vehicle = trim(($contrat->voiture->marque ?? '') . ' ' . ($contrat->voiture->modele ?? ''));
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="fi-strong">{{ $contrat->reference ?: 'Contrat #' . $contrat->id }}</span>
                                            <span class="fi-soft">Créneau: {{ $contrat->date_debut?->translatedFormat('d M Y') ?? 'N/A' }} - {{ $contrat->date_fin?->translatedFormat('d M Y') ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="fi-strong">{{ $contrat->client->nom ?? 'Client non relié' }}</span>
                                            <span class="fi-soft">{{ $contrat->client->telephone ?? 'Téléphone indisponible' }}</span>
                                        </td>
                                        <td>
                                            <span class="fi-strong">{{ $vehicle !== '' ? $vehicle : 'Véhicule non relié' }}</span>
                                            <span class="fi-soft">{{ $contrat->voiture->immatriculation ?? 'Immatriculation indisponible' }}</span>
                                        </td>
                                        <td>
                                            <span class="fi-strong">{{ number_format($amount ?? 0, 0, ',', ' ') }} FCFA</span>
                                            <span class="fi-soft">{{ $status === 'terminé' ? 'Montant encaissé' : 'Montant en portefeuille' }}</span>
                                        </td>
                                        <td>
                                            <span class="fi-strong">{{ $contrat->date_fin?->translatedFormat('d M Y') ?? 'N/A' }}</span>
                                            <span class="fi-soft">{{ $contrat->location?->etat ?? 'État inconnu' }}</span>
                                        </td>
                                        <td>
                                            <span class="fi-status fi-status--{{ $statusClass }}">
                                                <i class="fa-solid {{ $statusClass === 'active' ? 'fa-circle-play' : ($statusClass === 'done' ? 'fa-circle-check' : 'fa-circle-pause') }}"></i>
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <aside class="fi-shell fi-panel fi-reveal fi-d5">
                <div class="fi-panel__head">
                    <div>
                        <p class="fi-panel__eyebrow">Lecture métier</p>
                        <h2 class="fi-panel__title">Focus opérationnel</h2>
                        <p class="fi-panel__subtitle">Quelques repères concrets pour la journée.</p>
                    </div>
                </div>

                <div class="fi-insight-list">
                    <div class="fi-insight">
                        <p class="fi-insight__title">Pipeline du mois</p>
                        <p class="fi-insight__copy">
                            {{ number_format($previsionCurrentMonth ?? 0, 0, ',', ' ') }} FCFA doivent théoriquement se convertir d'ici la fin du mois si les contrats actifs se clôturent comme prévu.
                        </p>
                    </div>

                    <div class="fi-insight">
                        <p class="fi-insight__title">Marge de manœuvre immédiate</p>
                        <p class="fi-insight__copy">
                            {{ number_format($projectionNext30Days ?? 0, 0, ',', ' ') }} FCFA sont attendus sous 30 jours. Ce bloc mérite une attention forte sur les relances et les sorties de véhicules.
                        </p>
                    </div>

                    <div class="fi-insight">
                        <p class="fi-insight__title">Base clients couverte</p>
                        <p class="fi-insight__copy">
                            {{ number_format($uniqueClientsCount ?? 0, 0, ',', ' ') }} client(s) alimentent le portefeuille actuel, avec {{ number_format($engagedVehiclesCount ?? 0, 0, ',', ' ') }} véhicule(s) déjà mobilisés.
                        </p>
                    </div>

                    <div class="fi-insight">
                        <p class="fi-insight__title">Rythme des encaissements</p>
                        <p class="fi-insight__copy">
                            Le panier moyen des contrats terminés est de {{ number_format($averageTicket ?? 0, 0, ',', ' ') }} FCFA. Cette donnée aide à calibrer les prochains objectifs commerciaux.
                        </p>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const revealEls = document.querySelectorAll('.fi-reveal');
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('on'));
    } else {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('on');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14 });

        revealEls.forEach((el) => observer.observe(el));
    }

    if (typeof Chart === 'undefined') {
        return;
    }

    const isDark = document.documentElement.classList.contains('dark');
    const lineCanvas = document.getElementById('financeLineChart');
    const donutCanvas = document.getElementById('financeDonutChart');
    const gridColor = isDark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.08)';
    const tickColor = isDark ? '#b8b4c7' : '#596073';
    const gold = '#c79d42';
    const goldSoft = 'rgba(199,157,66,.16)';
    const blue = '#4b85e0';
    const blueSoft = 'rgba(75,133,224,.12)';
    const green = '#2d9f73';
    const greenSoft = 'rgba(45,159,115,.18)';

    if (lineCanvas) {
        const lineCtx = lineCanvas.getContext('2d');
        const gradientEncaisse = lineCtx.createLinearGradient(0, 0, 0, 360);
        gradientEncaisse.addColorStop(0, 'rgba(45,159,115,.30)');
        gradientEncaisse.addColorStop(1, 'rgba(45,159,115,0)');

        const gradientPrevision = lineCtx.createLinearGradient(0, 0, 0, 360);
        gradientPrevision.addColorStop(0, 'rgba(199,157,66,.24)');
        gradientPrevision.addColorStop(1, 'rgba(199,157,66,0)');

        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: @json($mois ?? []),
                datasets: [
                    {
                        label: 'Encaissé',
                        data: @json($serieEncaisse ?? []),
                        borderColor: green,
                        backgroundColor: gradientEncaisse,
                        fill: true,
                        tension: .35,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: green,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5
                    },
                    {
                        label: 'Prévisionnel',
                        data: @json($seriePrevisionnel ?? []),
                        borderColor: gold,
                        backgroundColor: gradientPrevision,
                        fill: true,
                        tension: .35,
                        borderWidth: 3,
                        borderDash: [8, 6],
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: gold,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: tickColor,
                            usePointStyle: true,
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 22,
                            font: {
                                family: 'DM Sans',
                                size: 12,
                                weight: '700'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: isDark ? 'rgba(15,17,24,.94)' : 'rgba(255,255,255,.96)',
                        titleColor: isDark ? '#f4efe6' : '#13151c',
                        bodyColor: isDark ? '#f4efe6' : '#13151c',
                        borderColor: isDark ? 'rgba(199,157,66,.28)' : 'rgba(169,124,36,.22)',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: (context) => `${context.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(context.raw)} FCFA`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: tickColor,
                            font: {
                                family: 'DM Sans',
                                size: 11,
                                weight: '700'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        },
                        ticks: {
                            color: tickColor,
                            font: {
                                family: 'DM Sans',
                                size: 11,
                                weight: '700'
                            },
                            callback: (value) => `${new Intl.NumberFormat('fr-FR').format(value)} FCFA`
                        }
                    }
                }
            }
        });
    }

    if (donutCanvas) {
        new Chart(donutCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Encaissé', 'Prévisionnel'],
                datasets: [{
                    data: [{{ (float) ($encaisses ?? 0) }}, {{ (float) ($previsionnels ?? 0) }}],
                    backgroundColor: [greenSoft, goldSoft],
                    borderColor: [green, gold],
                    borderWidth: 2.5,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: tickColor,
                            usePointStyle: true,
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 18,
                            font: {
                                family: 'DM Sans',
                                size: 12,
                                weight: '700'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: isDark ? 'rgba(15,17,24,.94)' : 'rgba(255,255,255,.96)',
                        titleColor: isDark ? '#f4efe6' : '#13151c',
                        bodyColor: isDark ? '#f4efe6' : '#13151c',
                        borderColor: isDark ? 'rgba(199,157,66,.28)' : 'rgba(169,124,36,.22)',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: (context) => `${context.label}: ${new Intl.NumberFormat('fr-FR').format(context.raw)} FCFA`
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection

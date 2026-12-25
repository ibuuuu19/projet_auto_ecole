@extends('layouts.app')

@section('title', 'Historique des contacts')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    $search = request('search', '');
    $status = request('status', '');
    $resultCount = $contacts->total();
@endphp

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CONTACTS HISTORY v2 — AE-FAGARU GOLD EDITORIAL
   ✔ Dropdown d'actions (⋯) · style affiné
═══════════════════════════════════════════════════════════════ */
:root {
    --cth-bg-0:#050508;
    --cth-bg-1:#0a0b10;
    --cth-bg-2:#11131c;
    --cth-bg-3:rgba(18,20,30,.94);
    --cth-card:rgba(17,18,28,.86);
    --cth-text:#f1efe8;
    --cth-text-2:#bbb8cc;
    --cth-text-3:#76788b;
    --cth-border:rgba(255,255,255,.08);
    --cth-border-2:rgba(255,255,255,.14);
    --cth-gold:#c8a44a;
    --cth-gold-2:#e5c978;
    --cth-gold-3:#f2dfab;
    --cth-gold-dim:rgba(200,164,74,.10);
    --cth-gold-glow:rgba(200,164,74,.26);
    --cth-red:#b73a45;
    --cth-red-dim:rgba(183,58,69,.13);
    --cth-green:#1f8c61;
    --cth-green-dim:rgba(31,140,97,.13);
    --cth-blue:#3a77cf;
    --cth-blue-dim:rgba(58,119,207,.13);
    --cth-slate-dim:rgba(148,163,184,.12);
    --cth-shadow:0 24px 80px rgba(0,0,0,.38);
    --cth-display:'Bebas Neue', sans-serif;
    --cth-serif:'Cormorant Garamond', serif;
    --cth-body:'DM Sans', sans-serif;
    --cth-mono:'DM Mono', monospace;
    --cth-ease:cubic-bezier(.19,1,.22,1);
}

html:not(.dark) {
    --cth-bg-0:#f6f3ec;
    --cth-bg-1:#eee8dc;
    --cth-bg-2:#e5dfd2;
    --cth-bg-3:rgba(255,252,246,.94);
    --cth-card:rgba(255,252,246,.88);
    --cth-text:#10121b;
    --cth-text-2:#42465a;
    --cth-text-3:#83879d;
    --cth-border:rgba(0,0,0,.08);
    --cth-border-2:rgba(0,0,0,.13);
    --cth-gold:#a87a1f;
    --cth-gold-2:#c89934;
    --cth-gold-3:#e1bf77;
    --cth-gold-dim:rgba(168,122,31,.09);
    --cth-gold-glow:rgba(168,122,31,.18);
    --cth-red:#c34744;
    --cth-red-dim:rgba(195,71,68,.10);
    --cth-green:#16704d;
    --cth-green-dim:rgba(22,112,77,.10);
    --cth-blue:#245dd7;
    --cth-blue-dim:rgba(36,93,215,.09);
    --cth-slate-dim:rgba(71,85,105,.08);
    --cth-shadow:0 20px 60px rgba(18,18,18,.12);
}

.cth, .cth * { box-sizing:border-box; }
.cth {
    position:relative;
    min-height:100vh;
    padding:0;
    overflow:hidden;
    color:var(--cth-text);
    background:
        radial-gradient(circle at top left, rgba(200,164,74,.08), transparent 32%),
        radial-gradient(circle at bottom right, rgba(59,125,216,.05), transparent 24%),
        linear-gradient(135deg, var(--cth-bg-0), var(--cth-bg-1) 45%, var(--cth-bg-2));
    font-family:var(--cth-body);
}

.cth-noise {
    position:fixed; inset:0; pointer-events:none; opacity:.03; z-index:0;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.95' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:210px;
}

.cth-progress {
    position:fixed; top:0; left:0; right:0; height:2px; z-index:30;
    transform-origin:left; transform:scaleX(0);
    background:linear-gradient(90deg, var(--cth-gold), var(--cth-gold-2), var(--cth-gold-3), var(--cth-gold));
    box-shadow:0 0 18px var(--cth-gold-glow);
}

.cth-wrap {
    position:relative; z-index:2;
    max-width:1380px; margin:0 auto;
    padding:5rem 2rem 6rem;
}

.cth-bg-orb { position:fixed; z-index:0; pointer-events:none; border-radius:999px; filter:blur(90px); opacity:.7; }
.cth-bg-orb--a { width:34rem; height:34rem; top:-7rem; right:-10rem; background:radial-gradient(circle, rgba(200,164,74,.16), transparent 68%); }
.cth-bg-orb--b { width:28rem; height:28rem; bottom:-9rem; left:-8rem; background:radial-gradient(circle, rgba(58,119,207,.12), transparent 70%); }

.cth-reveal {
    opacity:0; transform:translateY(36px); filter:blur(4px);
    transition:opacity .9s var(--cth-ease), transform .9s var(--cth-ease), filter .7s var(--cth-ease);
}
.cth-reveal.on { opacity:1; transform:none; filter:none; }
.cth-d1 { transition-delay:.04s; } .cth-d2 { transition-delay:.10s; }
.cth-d3 { transition-delay:.16s; } .cth-d4 { transition-delay:.22s; } .cth-d5 { transition-delay:.28s; }

.cth-shell {
    position:relative;
    border:1px solid var(--cth-border);
    background:linear-gradient(180deg, rgba(255,255,255,.03), transparent), var(--cth-bg-3);
    backdrop-filter:blur(20px);
    box-shadow:var(--cth-shadow);
}

.cth-hero { border-radius:2rem; padding:2rem; overflow:hidden; }
.cth-hero::before {
    content:""; position:absolute; inset:0;
    background:linear-gradient(115deg, rgba(200,164,74,.12), transparent 28%), linear-gradient(90deg, transparent, rgba(200,164,74,.06), transparent);
    pointer-events:none;
}

.cth-eyebrow {
    display:inline-flex; align-items:center; gap:.8rem; margin-bottom:1.15rem;
    color:var(--cth-gold); font-family:var(--cth-mono);
    font-size:.62rem; letter-spacing:.28em; text-transform:uppercase;
}
.cth-eyebrow::before { content:""; width:2rem; height:1px; background:currentColor; opacity:.7; }

.cth-hero__grid {
    display:grid; grid-template-columns:minmax(0, 1.6fr) minmax(320px, .9fr);
    gap:2rem; align-items:end;
}

.cth-title {
    margin:0; font-family:var(--cth-display);
    font-size:clamp(3.5rem, 8vw, 6.8rem); line-height:.88; letter-spacing:.04em;
    color:var(--cth-text);
}
.cth-title .gold {
    background:linear-gradient(90deg, var(--cth-gold), var(--cth-gold-2), var(--cth-gold-3));
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
}

.cth-subtitle { max-width:52rem; margin-top:1rem; color:var(--cth-text-2); font-size:1.02rem; line-height:1.8; }

.cth-meta { display:grid; gap:1rem; }
.cth-meta__card {
    border-radius:1.4rem; padding:1.2rem 1.25rem;
    background:linear-gradient(180deg, rgba(200,164,74,.08), rgba(255,255,255,.01));
    border:1px solid rgba(200,164,74,.17);
}
.cth-meta__label { color:var(--cth-text-3); font-family:var(--cth-mono); font-size:.63rem; letter-spacing:.18em; text-transform:uppercase; }
.cth-meta__value { margin-top:.4rem; color:var(--cth-text); font-size:1rem; font-weight:700; }

.cth-flash {
    margin-top:1.2rem; padding:1rem 1.1rem; border-radius:1rem;
    border:1px solid rgba(31,140,97,.28); background:var(--cth-green-dim); color:var(--cth-text);
}

.cth-stats { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:1rem; margin-top:1.25rem; }
.cth-stat {
    border-radius:1.5rem; padding:1.35rem;
    background:linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,.01));
    transition:transform .35s var(--cth-ease), border-color .3s;
}
.cth-stat:hover { transform:translateY(-4px); border-color:rgba(200,164,74,.25); }
.cth-stat__top { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:.9rem; }
.cth-stat__label { color:var(--cth-text-3); font-family:var(--cth-mono); font-size:.62rem; letter-spacing:.17em; text-transform:uppercase; }
.cth-stat__icon {
    width:2.7rem; height:2.7rem; border-radius:999px;
    display:flex; align-items:center; justify-content:center;
    border:1px solid var(--cth-border-2); color:var(--cth-gold); background:var(--cth-gold-dim);
    transition:transform .35s var(--cth-ease);
}
.cth-stat:hover .cth-stat__icon { transform:scale(1.1) rotate(-6deg); }
.cth-stat__value { font-family:var(--cth-display); font-size:2.5rem; line-height:.9; letter-spacing:.04em; color:var(--cth-text); }
.cth-stat__hint { margin-top:.45rem; color:var(--cth-text-2); font-size:.88rem; }

/* ── Toolbar ── */
.cth-toolbar { margin-top:1.2rem; border-radius:1.7rem; padding:1.35rem; }
.cth-toolbar__row { display:flex; align-items:end; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.cth-toolbar__form { display:grid; grid-template-columns:minmax(0, 1.8fr) minmax(230px, .8fr) auto auto; gap:.85rem; width:min(100%, 900px); }
.cth-field { display:flex; flex-direction:column; gap:.45rem; }
.cth-field__label { color:var(--cth-text-3); font-family:var(--cth-mono); font-size:.6rem; letter-spacing:.16em; text-transform:uppercase; }
.cth-control {
    min-height:3.3rem; width:100%; border-radius:1rem;
    border:1px solid var(--cth-border); background:rgba(255,255,255,.025);
    color:var(--cth-text); padding:0 1rem;
    font:600 .96rem var(--cth-body); outline:none;
    transition:border-color .25s ease, box-shadow .25s ease, transform .25s ease;
}
.cth-control:focus { border-color:rgba(200,164,74,.45); box-shadow:0 0 0 4px rgba(200,164,74,.10); transform:translateY(-1px); }
.cth-control::placeholder { color:var(--cth-text-3); }
select.cth-control {
    appearance:none;
    background-image:linear-gradient(45deg, transparent 50%, var(--cth-gold) 50%), linear-gradient(135deg, var(--cth-gold) 50%, transparent 50%);
    background-position:calc(100% - 22px) calc(50% - 2px), calc(100% - 16px) calc(50% - 2px);
    background-size:6px 6px, 6px 6px; background-repeat:no-repeat; padding-right:2.9rem;
}
.cth-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:.65rem;
    min-height:3.3rem; padding:0 1.25rem; border-radius:1rem;
    border:1px solid rgba(200,164,74,.26);
    font:700 .92rem var(--cth-body); text-decoration:none; cursor:pointer;
    transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s ease;
}
.cth-btn:hover { transform:translateY(-2px); }
.cth-btn--primary { color:#111; background:linear-gradient(135deg, var(--cth-gold-3), var(--cth-gold-2), var(--cth-gold)); box-shadow:0 14px 28px var(--cth-gold-glow); }
.cth-btn--ghost { color:var(--cth-text); background:rgba(255,255,255,.03); }
.cth-btn--danger { color:#fff; background:linear-gradient(135deg, #c64f49, #9f2d39); border-color:rgba(198,79,73,.30); }

.cth-toolbar__summary { display:flex; flex-direction:column; align-items:flex-end; gap:.35rem; }
.cth-toolbar__summary strong { font-family:var(--cth-display); font-size:2rem; line-height:.9; letter-spacing:.05em; color:var(--cth-gold-2); }
.cth-toolbar__summary span { color:var(--cth-text-2); font-size:.92rem; }

/* ── Panel + Table ── */
.cth-panel { margin-top:1.2rem; border-radius:1.8rem; overflow:hidden; }
.cth-panel__head {
    display:flex; align-items:center; justify-content:space-between; gap:1rem;
    padding:1.2rem 1.4rem; border-bottom:1px solid var(--cth-border);
    background:linear-gradient(180deg, rgba(200,164,74,.09), transparent);
}
.cth-panel__title { font-family:var(--cth-serif); font-size:2rem; font-weight:700; color:var(--cth-text); }
.cth-panel__sub { color:var(--cth-text-2); font-size:.92rem; }

.cth-tablewrap { overflow:auto; }
.cth-table { width:100%; border-collapse:collapse; min-width:1040px; }
.cth-table th, .cth-table td { padding:1.15rem 1.2rem; vertical-align:middle; }
.cth-table th {
    position:sticky; top:0; z-index:1;
    background:rgba(255,255,255,.02); border-bottom:1px solid var(--cth-border);
    color:var(--cth-gold-2); font-family:var(--cth-mono);
    font-size:.63rem; letter-spacing:.18em; text-transform:uppercase; text-align:left;
}
.cth-table tbody tr { border-bottom:1px solid var(--cth-border); transition:background .25s ease; }
.cth-table tbody tr:hover { background:rgba(200,164,74,.05); }
.cth-row--unread { background:linear-gradient(90deg, rgba(200,164,74,.08), transparent 55%); }

.cth-user { display:flex; align-items:center; gap:.95rem; }
.cth-user__avatar {
    width:2.95rem; height:2.95rem; border-radius:999px;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
    color:#111; font-weight:800;
    background:linear-gradient(135deg, var(--cth-gold-3), var(--cth-gold));
    box-shadow:0 8px 18px var(--cth-gold-glow);
}
.cth-user__name { color:var(--cth-text); font-weight:700; }
.cth-user__email { margin-top:.28rem; color:var(--cth-text-2); font-size:.9rem; }
.cth-unread { display:inline-flex; align-items:center; gap:.4rem; margin-top:.5rem; color:var(--cth-gold-2); font-family:var(--cth-mono); font-size:.65rem; letter-spacing:.08em; text-transform:uppercase; }
.cth-unread__dot { width:.48rem; height:.48rem; border-radius:999px; background:var(--cth-gold); box-shadow:0 0 0 .35rem rgba(200,164,74,.10); }

.cth-chip {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.55rem .8rem; border-radius:999px;
    border:1px solid var(--cth-border); background:rgba(255,255,255,.03);
    color:var(--cth-text); font-size:.83rem; font-weight:700; white-space:nowrap;
}

.cth-message { max-width:26rem; }
.cth-message__subject { color:var(--cth-text); font-weight:700; }
.cth-message__preview { margin-top:.45rem; color:var(--cth-text-2); font-size:.92rem; line-height:1.7; }

.cth-badge {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.55rem .85rem; border-radius:999px;
    font-size:.78rem; font-weight:800; border:1px solid transparent; white-space:nowrap;
}
.cth-badge--new { color:#f7d1cb; background:var(--cth-red-dim); border-color:rgba(183,58,69,.25); }
html:not(.dark) .cth-badge--new { color:#9a282e; }
.cth-badge--answered { color:#bde9d4; background:var(--cth-green-dim); border-color:rgba(31,140,97,.25); }
html:not(.dark) .cth-badge--answered { color:#116847; }
.cth-badge--ai { color:#d2ddff; background:var(--cth-blue-dim); border-color:rgba(58,119,207,.25); }
html:not(.dark) .cth-badge--ai { color:#245dd7; }
.cth-badge--closed { color:var(--cth-text-2); background:var(--cth-slate-dim); border-color:var(--cth-border); }

.cth-date { display:flex; flex-direction:column; gap:.25rem; }
.cth-date__main { color:var(--cth-text); font-weight:700; }
.cth-date__sub { color:var(--cth-text-3); font-size:.84rem; }

/* ══════════════════════════════════════
   DROPDOWN D'ACTIONS (bouton ⋯)
══════════════════════════════════════ */
.cth-actions { position:relative; display:inline-block; }

.cth-dd-btn {
    width:2.6rem; height:2.6rem; border-radius:999px;
    border:1px solid var(--cth-border-2);
    background:rgba(255,255,255,.03);
    color:var(--cth-text-2);
    display:flex; align-items:center; justify-content:center;
    font-size:.95rem; cursor:pointer;
    transition:all .25s var(--cth-ease);
}
.cth-dd-btn:hover, .cth-dd-btn[aria-expanded="true"] {
    color:var(--cth-gold); border-color:rgba(200,164,74,.4);
    background:var(--cth-gold-dim); transform:rotate(90deg);
}

.cth-dd-menu {
    position:absolute; right:0; top:calc(100% + 8px);
    min-width:230px; z-index:40;
    background:var(--cth-bg-3);
    backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px);
    border:1px solid var(--cth-border-2);
    border-radius:1rem; overflow:hidden;
    box-shadow:0 24px 60px rgba(0,0,0,.5);
    display:none;
    animation:cthDropIn .22s var(--cth-ease) both;
}
html:not(.dark) .cth-dd-menu { background:rgba(255,252,246,.98); box-shadow:0 20px 50px rgba(18,18,18,.16); }
.cth-dd-menu.open { display:block; }
@keyframes cthDropIn { from{opacity:0;transform:translateY(-8px) scale(.96)} to{opacity:1;transform:none} }

.cth-dd-head {
    padding:.7rem 1rem; border-bottom:1px solid var(--cth-border);
    font-family:var(--cth-mono); font-size:.58rem; letter-spacing:.18em;
    text-transform:uppercase; color:var(--cth-text-3);
}
.cth-dd-item {
    display:flex; align-items:center; gap:.85rem;
    padding:.85rem 1rem; width:100%;
    font:600 .9rem var(--cth-body);
    color:var(--cth-text); text-decoration:none;
    background:none; border:none; border-left:3px solid transparent;
    cursor:pointer; text-align:left;
    transition:all .2s var(--cth-ease);
}
.cth-dd-item:not(:last-child) { border-bottom:1px solid var(--cth-border); }
.cth-dd-item:hover { background:rgba(200,164,74,.07); border-left-color:var(--cth-gold); padding-left:1.2rem; }
.cth-dd-item i { width:18px; text-align:center; font-size:.85rem; flex-shrink:0; }
.cth-dd-item .ic-eye { color:var(--cth-blue); }
.cth-dd-item .ic-reply { color:var(--cth-green); }
.cth-dd-item .ic-del { color:var(--cth-red); }
.cth-dd-item--danger:hover { background:var(--cth-red-dim); border-left-color:var(--cth-red); }

.cth-empty { padding:4rem 1.4rem; text-align:center; }
.cth-empty__icon {
    width:5rem; height:5rem; margin:0 auto 1.2rem; border-radius:999px;
    display:flex; align-items:center; justify-content:center;
    background:var(--cth-gold-dim); border:1px solid rgba(200,164,74,.18);
    color:var(--cth-gold); font-size:2rem;
}
.cth-empty__title { font-family:var(--cth-serif); font-size:2.2rem; font-weight:700; }
.cth-empty__text { margin-top:.5rem; color:var(--cth-text-2); }

.cth-pagination { margin-top:1.2rem; border-radius:1.4rem; padding:1rem 1.2rem; }

/* ── Responsive ─ */
@media (max-width: 1180px) {
    .cth-hero__grid, .cth-stats, .cth-toolbar__row, .cth-toolbar__form { grid-template-columns:1fr; }
    .cth-toolbar__summary { align-items:flex-start; }
}
@media (max-width: 820px) {
    .cth-wrap { padding:4rem 1rem 5rem; }
    .cth-title { font-size:3.2rem; }
    .cth-hero, .cth-toolbar, .cth-panel, .cth-pagination { border-radius:1.45rem; }
    .cth-table, .cth-table thead, .cth-table tbody, .cth-table tr, .cth-table td { display:block; width:100%; min-width:0; }
    .cth-table thead { display:none; }
    .cth-table tbody { display:grid; gap:1rem; padding:1rem; }
    .cth-table tbody tr { border:1px solid var(--cth-border); border-radius:1.1rem; padding:.2rem 0; background:rgba(255,255,255,.025); }
    .cth-table td { padding:.75rem 1rem; border:none; }
    .cth-table td::before {
        content:attr(data-label); display:block; margin-bottom:.35rem;
        color:var(--cth-gold-2); font-family:var(--cth-mono);
        font-size:.6rem; letter-spacing:.16em; text-transform:uppercase;
    }
    .cth-table td[data-label="Contact"]::before { display:none; }
    .cth-message { max-width:none; }
    .cth-actions { display:block; }
    .cth-dd-menu { left:0; right:auto; }
}

@media (prefers-reduced-motion: reduce) {
    .cth-reveal { opacity:1; transform:none; filter:none; transition:none; }
}
</style>

<div class="cth">
    <div class="cth-noise"></div>
    <div class="cth-progress" id="cth-progress"></div>
    <div class="cth-bg-orb cth-bg-orb--a"></div>
    <div class="cth-bg-orb cth-bg-orb--b"></div>

    <div class="cth-wrap">
        {{-- HERO --}}
        <section class="cth-shell cth-hero cth-reveal cth-d1">
            <div class="cth-hero__grid">
                <div>
                    <div class="cth-eyebrow">Historique des échanges</div>
                    <h1 class="cth-title">Contacts <span class="gold">Archivés</span></h1>
                    <p class="cth-subtitle">
                        Consultez l'ensemble des messages reçus depuis le formulaire de contact,
                        repérez les demandes non lues et accédez rapidement au détail de chaque échange.
                    </p>
                    @if(session('success'))
                    <div class="cth-flash">{{ session('success') }}</div>
                    @endif
                </div>
                <div class="cth-meta">
                    <div class="cth-meta__card">
                        <div class="cth-meta__label">Vue active</div>
                        <div class="cth-meta__value">Historique des messages de contact</div>
                    </div>
                    <div class="cth-meta__card">
                        <div class="cth-meta__label">Résultats affichés</div>
                        <div class="cth-meta__value">{{ number_format($resultCount, 0, ',', ' ') }} message{{ $resultCount > 1 ? 's' : '' }}</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATS --}}
        <section class="cth-stats cth-reveal cth-d2">
            <article class="cth-shell cth-stat">
                <div class="cth-stat__top"><div class="cth-stat__label">Total</div><div class="cth-stat__icon"><i class="fas fa-inbox"></i></div></div>
                <div class="cth-stat__value">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</div>
                <div class="cth-stat__hint">Tous les messages reçus</div>
            </article>
            <article class="cth-shell cth-stat">
                <div class="cth-stat__top"><div class="cth-stat__label">Non lus</div><div class="cth-stat__icon"><i class="fas fa-envelope-open-text"></i></div></div>
                <div class="cth-stat__value">{{ number_format($stats['unread'] ?? 0, 0, ',', ' ') }}</div>
                <div class="cth-stat__hint">Demandes à consulter</div>
            </article>
            <article class="cth-shell cth-stat">
                <div class="cth-stat__top"><div class="cth-stat__label">Nouveaux</div><div class="cth-stat__icon"><i class="fas fa-bell"></i></div></div>
                <div class="cth-stat__value">{{ number_format($stats['new'] ?? 0, 0, ',', ' ') }}</div>
                <div class="cth-stat__hint">En attente d'un traitement</div>
            </article>
            <article class="cth-shell cth-stat">
                <div class="cth-stat__top"><div class="cth-stat__label">Réponses</div><div class="cth-stat__icon"><i class="fas fa-reply"></i></div></div>
                <div class="cth-stat__value">{{ number_format($stats['answered'] ?? 0, 0, ',', ' ') }}</div>
                <div class="cth-stat__hint">Réponses manuelles ou IA</div>
            </article>
        </section>

        {{-- TOOLBAR --}}
        <section class="cth-shell cth-toolbar cth-reveal cth-d3">
            <div class="cth-toolbar__row">
                <form method="GET" action="{{ route('admin.contacts.index') }}" class="cth-toolbar__form">
                    <div class="cth-field">
                        <label class="cth-field__label" for="search">Recherche</label>
                        <input id="search" type="text" name="search" value="{{ $search }}" class="cth-control" placeholder="Nom, email, sujet ou extrait du message">
                    </div>
                    <div class="cth-field">
                        <label class="cth-field__label" for="status">Statut</label>
                        <select id="status" name="status" class="cth-control">
                            <option value="">Tous les statuts</option>
                            <option value="new" {{ $status === 'new' ? 'selected' : '' }}>Nouveau</option>
                            <option value="answered" {{ $status === 'answered' ? 'selected' : '' }}>Répondu</option>
                            <option value="ai_replied" {{ $status === 'ai_replied' ? 'selected' : '' }}>Réponse IA</option>
                            <option value="closed" {{ $status === 'closed' ? 'selected' : '' }}>Fermé</option>
                        </select>
                    </div>
                    <button type="submit" class="cth-btn cth-btn--primary"><i class="fas fa-sliders"></i><span>Filtrer</span></button>
                    @if($search !== '' || $status !== '')
                    <a href="{{ route('admin.contacts.index') }}" class="cth-btn cth-btn--ghost"><i class="fas fa-rotate-left"></i><span>Réinitialiser</span></a>
                    @endif
                </form>
                <div class="cth-toolbar__summary">
                    <strong>{{ number_format($resultCount, 0, ',', ' ') }}</strong>
                    <span>résultat{{ $resultCount > 1 ? 's' : '' }} pour la vue courante</span>
                </div>
            </div>
        </section>

        {{-- TABLE --}}
        <section class="cth-shell cth-panel cth-reveal cth-d4">
            <div class="cth-panel__head">
                <div>
                    <div class="cth-panel__title">Messages reçus</div>
                    <div class="cth-panel__sub">Lecture rapide, statut visible et accès direct au détail.</div>
                </div>
            </div>

            @if($contacts->count())
            <div class="cth-tablewrap">
                <table class="cth-table">
                    <thead>
                        <tr>
                            <th>Contact</th>
                            <th>Sujet</th>
                            <th>Message</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th style="text-align:center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            @php
                                $subjectMap = [
                                    'registration' => ['label' => 'Inscription', 'icon' => 'fa-file-signature'],
                                    'pricing' => ['label' => 'Tarification', 'icon' => 'fa-coins'],
                                    'schedule' => ['label' => 'Planning', 'icon' => 'fa-clock'],
                                    'license' => ['label' => 'Permis', 'icon' => 'fa-id-card'],
                                    'other' => ['label' => 'Autre', 'icon' => 'fa-comments'],
                                ];
                                $subjectInfo = $subjectMap[$contact->subject] ?? ['label' => ucfirst((string) $contact->subject), 'icon' => 'fa-envelope'];
                                $statusInfo = match ($contact->status) {
                                    'new' => ['label' => 'Nouveau', 'class' => 'cth-badge--new', 'icon' => 'fa-sparkles'],
                                    'answered' => ['label' => 'Répondu', 'class' => 'cth-badge--answered', 'icon' => 'fa-check'],
                                    'ai_replied' => ['label' => 'Réponse IA', 'class' => 'cth-badge--ai', 'icon' => 'fa-robot'],
                                    'closed' => ['label' => 'Fermé', 'class' => 'cth-badge--closed', 'icon' => 'fa-lock'],
                                    default => ['label' => ucfirst((string) $contact->status), 'class' => 'cth-badge--closed', 'icon' => 'fa-circle'],
                                };
                            @endphp
                            <tr class="{{ $contact->is_read ? '' : 'cth-row--unread' }}">
                                <td data-label="Contact">
                                    <div class="cth-user">
                                        <div class="cth-user__avatar">{{ strtoupper(mb_substr($contact->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="cth-user__name">{{ $contact->name }}</div>
                                            <div class="cth-user__email">{{ $contact->email }}</div>
                                            @unless($contact->is_read)
                                            <div class="cth-unread"><span class="cth-unread__dot"></span><span>Non lu</span></div>
                                            @endunless
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Sujet">
                                    <span class="cth-chip"><i class="fas {{ $subjectInfo['icon'] }}"></i><span>{{ $subjectInfo['label'] }}</span></span>
                                </td>
                                <td data-label="Message">
                                    <div class="cth-message">
                                        <div class="cth-message__subject">{{ $subjectInfo['label'] }}</div>
                                        <div class="cth-message__preview">{{ \Illuminate\Support\Str::limit($contact->message, 140) }}</div>
                                    </div>
                                </td>
                                <td data-label="Statut">
                                    <span class="cth-badge {{ $statusInfo['class'] }}"><i class="fas {{ $statusInfo['icon'] }}"></i><span>{{ $statusInfo['label'] }}</span></span>
                                </td>
                                <td data-label="Date">
                                    <div class="cth-date">
                                        <div class="cth-date__main">{{ $contact->created_at->format('d/m/Y') }}</div>
                                        <div class="cth-date__sub">{{ $contact->created_at->format('H:i') }}</div>
                                        <div class="cth-date__sub">{{ $contact->created_at->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td data-label="Actions" style="text-align:center">
                                        <div class="cth-actions">
                                            <button class="cth-dd-btn" type="button" aria-label="Actions" aria-expanded="false" onclick="cthToggleDD(this)">
                                                <i class="fas fa-ellipsis-vertical"></i>
                                            </button>
                                            <div class="cth-dd-menu">
                                                <div class="cth-dd-head">Actions</div>

                                                {{-- Voir (GET → OK) --}}
                                                <a href="{{ route('admin.contacts.show', $contact) }}" class="cth-dd-item">
                                                    <i class="fas fa-eye ic-eye"></i><span>Voir le détail</span>
                                                </a>

                                                {{-- Répondre (POST → formulaire) --}}
                                                <form action="{{ route('admin.contacts.reply', $contact) }}" method="POST" style="margin:0">
                                                    @csrf
                                                    <button type="submit" class="cth-dd-item" style="width:100%">
                                                        <i class="fas fa-reply ic-reply"></i><span>Répondre</span>
                                                    </button>
                                                </form>

                                                {{-- Supprimer (DELETE) --}}
                                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="margin:0" onsubmit="return confirm('Supprimer ce message ?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="cth-dd-item cth-dd-item--danger" style="width:100%">
                                                        <i class="fas fa-trash-alt ic-del"></i><span>Supprimer</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="cth-empty">
                <div class="cth-empty__icon"><i class="fas fa-envelope-open"></i></div>
                <div class="cth-empty__title">Aucun message trouvé</div>
                <div class="cth-empty__text">Aucun contact ne correspond aux filtres actuels.</div>
            </div>
            @endif
        </section>

        @if($contacts->hasPages())
        <section class="cth-shell cth-pagination cth-reveal cth-d5">
            {{ $contacts->links('pagination::tailwind') }}
        </section>
        @endif
    </div>
</div>

<script>
/* Progress bar */
const cthProgress = document.getElementById('cth-progress');
window.addEventListener('scroll', () => {
    const doc = document.documentElement;
    const ratio = doc.scrollTop / (doc.scrollHeight - doc.clientHeight || 1);
    cthProgress.style.transform = `scaleX(${ratio || 0})`;
}, { passive: true });

/* Reveal au scroll */
document.querySelectorAll('.cth-reveal').forEach((el) => {
    new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) entry.target.classList.add('on');
    }, { threshold: 0.08 }).observe(el);
});

/* ── Dropdown d'actions (⋯) ── */
function cthToggleDD(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    // Fermer tous les autres menus ouverts
    document.querySelectorAll('.cth-dd-menu.open').forEach(m => {
        m.classList.remove('open');
        m.previousElementSibling.setAttribute('aria-expanded', 'false');
    });
    if (!isOpen) {
        menu.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
    }
}
/* Fermer au clic ailleurs */
document.addEventListener('click', (e) => {
    if (!e.target.closest('.cth-actions')) {
        document.querySelectorAll('.cth-dd-menu.open').forEach(m => {
            m.classList.remove('open');
            m.previousElementSibling.setAttribute('aria-expanded', 'false');
        });
    }
});
/* Fermer avec Échap */
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.cth-dd-menu.open').forEach(m => {
            m.classList.remove('open');
            m.previousElementSibling.setAttribute('aria-expanded', 'false');
        });
    }
});
</script>
@endsection
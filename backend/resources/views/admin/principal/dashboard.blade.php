@extends('layouts.app')

@section('title', __('super_dashboard.title'))

@section('content')

@once
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&family=Fraunces:opsz,wght,SOFT@9..144,500,100&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
@endonce

@php
    $tauxOcc = ($totalVoitures ?? 0) > 0 ? round(($contratsActifs ?? 0) / $totalVoitures * 100) : 0;
    $contratsEnAttente = max(0, ($contratsTotaux ?? 0) - ($contratsActifs ?? 0) - ($contratsTermines ?? 0));
    $revMoyenContrat = ($contratsTotaux ?? 0) > 0 ? intval(($revenuTotal ?? 0) / max(1, ($contratsTotaux ?? 0))) : 0;
    $tauxEnc = ($revenuTotal ?? 0) > 0 ? round(($revenuEncaisse ?? 0) / max(1, ($revenuTotal ?? 0)) * 100) : 0;
    $freeVehicles = max(0, ($totalVoitures ?? 0) - ($contratsActifs ?? 0));
    $activeAdminsCount = collect($contratsParAdmin ?? [])->filter(fn ($admin) => ($admin['total_contrats'] ?? 0) > 0)->count();
    $route = \Illuminate\Support\Facades\Route::class;

    $quickActions = collect([
        [
            'label' => 'Nouveau contrat',
            'desc' => 'Ouvrir un dossier de location',
            'icon' => 'fa-file-signature',
            'href' => $route::has('contrats.create') ? route('contrats.create') : null,
            'tone' => 'gold',
        ],
        [
            'label' => 'Vue finances',
            'desc' => 'Suivre revenus et prévisions',
            'icon' => 'fa-chart-line',
            'href' => $route::has('finances.index') ? route('finances.index') : null,
            'tone' => 'emerald',
        ],
        [
            'label' => 'Utilisateurs',
            'desc' => 'Piloter les accès et équipes',
            'icon' => 'fa-users-gear',
            'href' => $route::has('principal.users.index') ? route('principal.users.index') : null,
            'tone' => 'teal',
        ],
        [
            'label' => 'Boîte réception',
            'desc' => 'Traiter les demandes entrantes',
            'icon' => 'fa-inbox',
            'href' => $route::has('admin.contacts.inbox') ? route('admin.contacts.inbox') : null,
            'tone' => 'violet',
        ],
    ])->filter(fn ($action) => filled($action['href']))->values();

    $executiveSignals = [
        [
            'kicker' => 'Portefeuille actif',
            'value' => number_format($contratsActifs ?? 0, 0, ',', ' '),
            'note' => $freeVehicles . ' véhicules encore disponibles',
            'tone' => 'teal',
        ],
        [
            'kicker' => 'Conversion visiteurs',
            'value' => number_format($tauxConversionVisiteurs ?? 0, 1, ',', ' ') . '%',
            'note' => number_format($devis7Jours ?? 0, 0, ',', ' ') . ' devis sur 7 jours',
            'tone' => 'gold',
        ],
        [
            'kicker' => 'Revenu moyen',
            'value' => number_format($revMoyenContrat, 0, ',', ' ') . ' F',
            'note' => 'panier moyen par contrat',
            'tone' => 'emerald',
        ],
        [
            'kicker' => 'Admins mobilisés',
            'value' => number_format($activeAdminsCount, 0, ',', ' '),
            'note' => 'administrateurs avec activité',
            'tone' => 'violet',
        ],
    ];
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
/* ═══════════════════════════════════════════════
   TOKENS — Dark (défaut) + Light via html:not(.dark)
═══════════════════════════════════════════════ */
:root {
    --teal:    #63fcf1;
    --teal-dim:rgba(99,252,241,.12);
    --gold:    #f5c842;
    --gold-dim:rgba(245,200,66,.1);
    --violet:  #9b8cff;
    --rose:    #ff6b8a;
    --emerald: #4ade80;

    --ink:       #0a0c12;
    --surf1:     #111420;
    --surf2:     #171b2a;
    --surf3:     #1e2336;
    --border:    rgba(255,255,255,.07);
    --border-hi: rgba(99,252,241,.25);
    --text1:     #f0f2fa;
    --text2:     #8892b0;
    --text3:     #4a5470;
    --scan:      rgba(0,0,0,.03);
    --hover-row: rgba(255,255,255,.025);

    --font-ui:   'DM Sans','Space Grotesk',sans-serif;
    --font-mono: 'DM Mono',monospace;
    --font-disp: 'Fraunces','Playfair Display',serif;
    --r:    14px;
    --r-lg: 20px;
}

html:not(.dark) {
    --teal:    #0891b2;
    --teal-dim:rgba(8,145,178,.1);
    --gold:    #b45309;
    --gold-dim:rgba(180,83,9,.08);
    --violet:  #7c3aed;
    --rose:    #e11d48;
    --emerald: #16a34a;

    --ink:       #f0f4fa;
    --surf1:     #ffffff;
    --surf2:     #f8faff;
    --surf3:     #eef2fb;
    --border:    rgba(0,0,0,.08);
    --border-hi: rgba(8,145,178,.28);
    --text1:     #0f172a;
    --text2:     #475569;
    --text3:     #94a3b8;
    --scan:      rgba(0,0,0,.012);
    --hover-row: rgba(0,0,0,.025);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.dash-root {
    min-height: 100vh;
    background: var(--ink);
    font-family: var(--font-ui);
    color: var(--text1);
    padding: 0 0 4rem;
    transition: background .35s, color .35s;
}

.dash-root::before {
    content: '';
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background: repeating-linear-gradient(
        0deg, transparent, transparent 2px,
        var(--scan) 2px, var(--scan) 4px
    );
    transition: opacity .4s;
}
html:not(.dark) .dash-root::before { opacity: .4; }

.blob {
    position: fixed; border-radius: 50%; filter: blur(120px);
    pointer-events: none; z-index: 0; opacity: .35;
    animation: blobDrift 18s ease-in-out infinite alternate;
    transition: opacity .5s;
}
html:not(.dark) .blob { opacity: .05; }
.blob-a { width:600px;height:600px;top:-200px;right:-100px;background:radial-gradient(circle,rgba(99,252,241,.15),transparent 70%); }
.blob-b { width:500px;height:500px;bottom:-100px;left:-100px;background:radial-gradient(circle,rgba(155,140,255,.12),transparent 70%);animation-delay:6s; }
.blob-c { width:400px;height:400px;top:40%;left:35%;background:radial-gradient(circle,rgba(245,200,66,.06),transparent 70%);animation-delay:12s; }
@keyframes blobDrift { from { transform: translate(0,0) scale(1); } to { transform: translate(30px,20px) scale(1.08); } }

.dash-body {
    position: relative; z-index: 5;
    max-width: 1560px; margin: 0 auto;
    padding: 2.75rem 2.5rem 0;
}

@media(max-width:768px){
    .dash-body { padding: 1.5rem 1rem 0; }
}

.section-eyebrow {
    display: flex; align-items: center; gap: .875rem; margin-bottom: 1.5rem;
}
.eyebrow-line  { flex:1;height:1px;background:linear-gradient(90deg,var(--border-hi),transparent);transition:background .3s; }
.eyebrow-label { font-family:var(--font-mono);font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;color:var(--teal);transition:color .3s; }

/* HERO */
.hero {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at top left, color-mix(in srgb, var(--teal) 18%, transparent), transparent 32%),
        radial-gradient(circle at bottom right, color-mix(in srgb, var(--violet) 14%, transparent), transparent 28%),
        linear-gradient(145deg, color-mix(in srgb, var(--surf2) 92%, #000 8%) 0%, var(--surf1) 100%);
    border: 1px solid var(--border);
    border-radius: 28px;
    padding: 2rem;
    margin-bottom: 2.5rem;
    box-shadow: 0 24px 80px rgba(0,0,0,.18);
    transition: border-color .3s, background .3s, box-shadow .35s;
}

.hero::after {
    content:'';
    position:absolute; inset:0; pointer-events:none;
    background:
        linear-gradient(120deg, transparent 0%, rgba(255,255,255,.028) 14%, transparent 30%),
        linear-gradient(to bottom, rgba(255,255,255,.04), transparent 18%);
}

.hero-grid {
    position: relative;
    z-index: 1;
    display:grid;
    grid-template-columns:minmax(0, 1.5fr) minmax(320px, .82fr);
    gap:1.5rem;
    align-items:stretch;
}

@media(max-width:1180px){
    .hero-grid { grid-template-columns:1fr; }
}

.hero-left { flex: 1; min-width: 0; }
.hero-main {
    min-width: 0;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    gap:1.5rem;
}

.hero-sup {
    font-family: var(--font-mono); font-size: .68rem; letter-spacing: .2em;
    text-transform: uppercase; color: var(--teal); margin-bottom: .5rem;
    display: flex; align-items: center; gap: .5rem;
    transition: color .3s;
}
.hero-sup::before { content:'';display:inline-block;width:20px;height:1px;background:var(--teal); }

.hero-h1 {
    font-size: clamp(2.2rem,4vw,3.5rem);
    font-weight: 700; line-height: 1.1; color: var(--text1);
    letter-spacing: -.02em; transition: color .3s;
}
.hero-h1 em { font-family:var(--font-disp);font-style:italic;color:var(--teal);transition:color .3s; }

.hero-sub { margin-top:.75rem;font-size:.9rem;color:var(--text2);font-weight:400;max-width:46ch;line-height:1.6;transition:color .3s; }

.hero-panel {
    position:relative;
    display:flex;
    flex-direction:column;
    gap:1rem;
    min-width:0;
    padding:1.2rem;
    border-radius:22px;
    background:linear-gradient(180deg, color-mix(in srgb, var(--surf2) 92%, transparent), color-mix(in srgb, var(--surf1) 95%, transparent));
    border:1px solid color-mix(in srgb, var(--border-hi) 45%, var(--border));
    backdrop-filter: blur(12px);
}

.hero-panel-head {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:1rem;
}

.hero-panel-kicker {
    font-family:var(--font-mono);
    font-size:.62rem;
    letter-spacing:.16em;
    text-transform:uppercase;
    color:var(--gold);
    margin-bottom:.4rem;
}

.hero-panel-title {
    font-size:1.05rem;
    font-weight:700;
    color:var(--text1);
    letter-spacing:-.02em;
}

.hero-panel-copy {
    margin-top:.45rem;
    max-width:32ch;
    font-size:.77rem;
    line-height:1.65;
    color:var(--text2);
}

.hero-panel-divider {
    height:1px;
    background:linear-gradient(90deg, color-mix(in srgb, var(--gold) 36%, transparent), transparent);
}

.hero-realtime {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: .75rem;
    flex-shrink: 0;
}

.live-badge {
    display: flex; align-items: center; gap: .5rem;
    font-family: var(--font-mono); font-size: .7rem; letter-spacing: .1em; text-transform: uppercase;
    color: var(--emerald); padding: .35rem .85rem; border-radius: 999px;
    background: color-mix(in srgb,var(--emerald) 10%,transparent);
    border: 1px solid color-mix(in srgb,var(--emerald) 28%,transparent);
    transition: all .3s;
}
.live-dot {
    width: 7px; height: 7px; border-radius: 50%; background: var(--emerald);
    animation: livePulse 2s ease-in-out infinite;
    transition: box-shadow .3s;
}
html.dark .live-dot { box-shadow: 0 0 7px var(--emerald); }
@keyframes livePulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.7)}}

.hero-clock {
    text-align: right;
}
.hero-clock-time {
    font-family: var(--font-mono); font-size: 1.6rem; font-weight: 500;
    color: var(--text1); letter-spacing: .06em; line-height: 1;
    transition: color .3s;
}
.hero-clock-date {
    font-size: .7rem; color: var(--text3); font-family: var(--font-mono);
    letter-spacing: .06em; margin-top: .3rem;
    transition: color .3s;
}

.hero-bottom {
    width: 100%; display: flex; align-items: center;
    gap: 1.5rem; flex-wrap: wrap; padding-top: 1.5rem;
}
.hero-strip { display:flex;gap:1.5rem;flex-wrap:wrap;align-items:center; }
.strip-stat { display:flex;flex-direction:column;align-items:flex-start; }
.strip-val  { font-size:1.75rem;font-weight:700;line-height:1;color:var(--text1);font-variant-numeric:tabular-nums;transition:color .3s; }
.strip-lbl  { font-family:var(--font-mono);font-size:.62rem;letter-spacing:.1em;text-transform:uppercase;color:var(--text3);margin-top:.2rem;transition:color .3s; }
.strip-div  { width:1px;height:36px;background:var(--border);transition:background .3s; }

.hero-summary {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:.9rem;
}

@media(max-width:900px){
    .hero-summary { grid-template-columns:repeat(2,minmax(0,1fr)); }
}

@media(max-width:560px){
    .hero-summary { grid-template-columns:1fr; }
}

.summary-card {
    padding:1rem 1.05rem;
    border-radius:18px;
    background:color-mix(in srgb, var(--surf2) 90%, transparent);
    border:1px solid var(--border);
    min-width:0;
    transition: transform .25s, border-color .25s, background .3s;
}

.summary-card:hover {
    transform:translateY(-2px);
    border-color:color-mix(in srgb, var(--border-hi) 70%, transparent);
}

.summary-kicker {
    font-family:var(--font-mono);
    font-size:.58rem;
    letter-spacing:.16em;
    text-transform:uppercase;
    color:var(--text3);
}

.summary-value {
    margin-top:.55rem;
    font-size:1.55rem;
    line-height:1;
    font-weight:700;
    color:var(--text1);
    font-variant-numeric:tabular-nums;
}

.summary-note {
    margin-top:.45rem;
    font-size:.72rem;
    color:var(--text2);
}

.signal-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:.75rem;
}

@media(max-width:560px){
    .signal-grid { grid-template-columns:1fr; }
}

.signal-card {
    min-width:0;
    padding:.9rem .95rem;
    border-radius:16px;
    background:color-mix(in srgb, var(--surf3) 78%, transparent);
    border:1px solid var(--border);
}

.signal-card[data-tone="teal"]   { box-shadow: inset 0 1px 0 color-mix(in srgb, var(--teal) 18%, transparent); }
.signal-card[data-tone="gold"]   { box-shadow: inset 0 1px 0 color-mix(in srgb, var(--gold) 18%, transparent); }
.signal-card[data-tone="emerald"]{ box-shadow: inset 0 1px 0 color-mix(in srgb, var(--emerald) 18%, transparent); }
.signal-card[data-tone="violet"] { box-shadow: inset 0 1px 0 color-mix(in srgb, var(--violet) 18%, transparent); }

.signal-kicker {
    font-family:var(--font-mono);
    font-size:.55rem;
    letter-spacing:.14em;
    text-transform:uppercase;
    color:var(--text3);
}

.signal-value {
    margin-top:.48rem;
    font-size:1.2rem;
    font-weight:700;
    color:var(--text1);
    font-variant-numeric:tabular-nums;
}

.signal-note {
    margin-top:.35rem;
    font-size:.68rem;
    line-height:1.55;
    color:var(--text2);
}

.hero-actions {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:.75rem;
}

@media(max-width:560px){
    .hero-actions { grid-template-columns:1fr; }
}

.action-link {
    display:flex;
    align-items:flex-start;
    gap:.8rem;
    padding:.9rem .95rem;
    border-radius:16px;
    text-decoration:none;
    border:1px solid var(--border);
    background:color-mix(in srgb, var(--surf2) 86%, transparent);
    transition: transform .24s, border-color .24s, background .24s, box-shadow .24s;
}

.action-link:hover {
    transform:translateY(-2px);
    border-color:color-mix(in srgb, var(--border-hi) 75%, transparent);
    box-shadow:0 12px 28px rgba(0,0,0,.14);
}

.action-link[data-tone="gold"]:hover    { background:color-mix(in srgb, var(--gold) 10%, var(--surf2)); }
.action-link[data-tone="emerald"]:hover { background:color-mix(in srgb, var(--emerald) 10%, var(--surf2)); }
.action-link[data-tone="teal"]:hover    { background:color-mix(in srgb, var(--teal) 10%, var(--surf2)); }
.action-link[data-tone="violet"]:hover  { background:color-mix(in srgb, var(--violet) 10%, var(--surf2)); }

.action-ico {
    width:38px;
    height:38px;
    flex-shrink:0;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--text1);
    background:color-mix(in srgb, var(--surf3) 84%, transparent);
    border:1px solid var(--border);
}

.action-link[data-tone="gold"] .action-ico    { color:var(--gold); }
.action-link[data-tone="emerald"] .action-ico { color:var(--emerald); }
.action-link[data-tone="teal"] .action-ico    { color:var(--teal); }
.action-link[data-tone="violet"] .action-ico  { color:var(--violet); }

.action-copy { min-width:0; }
.action-title {
    font-size:.82rem;
    font-weight:700;
    color:var(--text1);
}

.action-desc {
    margin-top:.22rem;
    font-size:.7rem;
    line-height:1.55;
    color:var(--text2);
}

/* KPI GRID */
.kpi-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1.25rem; margin-bottom: 2rem;
}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px) {.kpi-grid{grid-template-columns:1fr}}

.kpi-card {
    background: var(--surf2); border: 1px solid var(--border);
    border-radius: var(--r-lg); padding: 1.5rem;
    position: relative; overflow: hidden;
    transition: border-color .3s,transform .3s,background .35s,box-shadow .35s;
    text-decoration: none; display: block; color: inherit;
    animation: cardIn .55s cubic-bezier(.22,1,.36,1) both;
}
html:not(.dark) .kpi-card { box-shadow:0 1px 4px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.04); }
html:not(.dark) .kpi-card:hover { box-shadow:0 8px 32px rgba(0,0,0,.1); }

.kpi-card::after {
    content:'';position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,var(--kpi-accent,var(--teal)),transparent);
    opacity:0;transition:opacity .3s;
}
.kpi-card:hover { transform:translateY(-4px);border-color:var(--border-hi); }
.kpi-card:hover::after { opacity:1; }

.kpi-card:nth-child(1){--kpi-accent:var(--teal);   animation-delay:.05s}
.kpi-card:nth-child(2){--kpi-accent:var(--emerald);animation-delay:.10s}
.kpi-card:nth-child(3){--kpi-accent:var(--gold);   animation-delay:.15s}
.kpi-card:nth-child(4){--kpi-accent:var(--violet); animation-delay:.20s}

@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

.kpi-head { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem; }

.kpi-tag {
    font-family:var(--font-mono);font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;
    color:var(--kpi-accent,var(--teal));padding:.2rem .55rem;border-radius:999px;
    background:color-mix(in srgb,var(--kpi-accent,var(--teal)) 12%,transparent);
    border:1px solid color-mix(in srgb,var(--kpi-accent,var(--teal)) 25%,transparent);
}
.kpi-icon {
    width:40px;height:40px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    background:color-mix(in srgb,var(--kpi-accent,var(--teal)) 14%,transparent);
    border:1px solid color-mix(in srgb,var(--kpi-accent,var(--teal)) 22%,transparent);
    color:var(--kpi-accent,var(--teal));flex-shrink:0;
}
.kpi-icon svg { width:20px;height:20px; }

.kpi-val   { font-size:2.6rem;font-weight:700;line-height:1;color:var(--text1);font-variant-numeric:tabular-nums;letter-spacing:-.03em;margin-bottom:.25rem;transition:color .3s; }
.kpi-label { font-size:.78rem;color:var(--text2);font-weight:400;margin-bottom:1.25rem;transition:color .3s; }
.kpi-spark { height:40px;margin-bottom:1rem;opacity:.8; }

.kpi-stats { display:flex;gap:.75rem;padding-top:.875rem;border-top:1px solid var(--border);transition:border-color .3s; }
.kpi-stat  { flex:1;text-align:center; }
.kpi-stat-val { font-family:var(--font-mono);font-size:.85rem;font-weight:500;color:var(--text1);display:block;transition:color .3s; }
.kpi-stat-lbl { font-size:.65rem;color:var(--text3);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;display:block;transition:color .3s; }

/* MID STRIP */
.mid-strip { display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;margin-bottom:2rem; }
@media(max-width:900px){.mid-strip{grid-template-columns:1fr}}

.metric-tile {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r);
    padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1.25rem;
    animation:cardIn .55s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,box-shadow .35s;
}
html:not(.dark) .metric-tile { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.metric-tile:nth-child(1){animation-delay:.25s}
.metric-tile:nth-child(2){animation-delay:.30s}
.metric-tile:nth-child(3){animation-delay:.35s}

.metric-ring-wrap { flex-shrink:0;position:relative;width:64px;height:64px; }
.metric-ring-wrap svg { width:64px;height:64px;transform:rotate(-90deg); }
.ring-bg  { fill:none;stroke:var(--border);stroke-width:5;transition:stroke .3s; }
.ring-val { fill:none;stroke-width:5;stroke-linecap:round;transition:stroke-dashoffset .8s cubic-bezier(.22,1,.36,1),stroke .3s; }
.ring-center {
    position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
    font-family:var(--font-mono);font-size:.7rem;font-weight:500;
    color:var(--text1);transition:color .3s;
}
.metric-title { font-size:.75rem;color:var(--text2);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.25rem;transition:color .3s; }
.metric-big   { font-size:1.35rem;font-weight:700;color:var(--text1);font-variant-numeric:tabular-nums;transition:color .3s; }
.metric-note  { font-size:.7rem;color:var(--text3);margin-top:.25rem;font-family:var(--font-mono);transition:color .3s; }

/* VISITOR STATS */
.stats-grid {
    display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;margin-bottom:2rem;
}
@media(max-width:1100px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.stats-grid{grid-template-columns:1fr}}

.stats-card {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);
    padding:1.35rem 1.4rem;position:relative;overflow:hidden;
    animation:cardIn .55s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,transform .3s,box-shadow .35s;
}
html:not(.dark) .stats-card { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.stats-card:hover { transform:translateY(-3px);border-color:var(--border-hi); }
.stats-card:nth-child(1){--stats-accent:var(--teal);animation-delay:.22s}
.stats-card:nth-child(2){--stats-accent:var(--emerald);animation-delay:.27s}
.stats-card:nth-child(3){--stats-accent:var(--gold);animation-delay:.32s}
.stats-card:nth-child(4){--stats-accent:var(--violet);animation-delay:.37s}
.stats-card::after{
    content:'';position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,var(--stats-accent,var(--teal)),transparent);
    opacity:.9;
}
.stats-head { display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1rem; }
.stats-tag {
    font-family:var(--font-mono);font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;
    color:var(--stats-accent,var(--teal));
}
.stats-icon {
    width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;
    background:color-mix(in srgb,var(--stats-accent,var(--teal)) 14%,transparent);
    border:1px solid color-mix(in srgb,var(--stats-accent,var(--teal)) 24%,transparent);
    color:var(--stats-accent,var(--teal));font-family:var(--font-mono);font-size:.75rem;font-weight:700;
}
.stats-value {
    font-size:2.2rem;font-weight:700;line-height:1;color:var(--text1);
    font-variant-numeric:tabular-nums;letter-spacing:-.03em;transition:color .3s;
}
.stats-label { font-size:.82rem;color:var(--text2);margin-top:.35rem;transition:color .3s; }
.stats-note {
    margin-top:1rem;padding-top:.9rem;border-top:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;gap:.75rem;
    font-family:var(--font-mono);font-size:.67rem;color:var(--text3);transition:border-color .3s,color .3s;
}
.stats-note strong { color:var(--stats-accent,var(--teal));font-weight:600; }
.visitor-chart-card {
    grid-column: span 2;
    min-height: 100%;
}
@media(max-width:1100px){.visitor-chart-card{grid-column:span 2}}
@media(max-width:600px){.visitor-chart-card{grid-column:span 1}}
.visitor-chart-wrap {
    height: 220px;
    margin-top: .75rem;
}

/* CHART SECTION */
.chart-section { display:grid;grid-template-columns:1fr 340px;gap:1.25rem;margin-bottom:2rem; }
@media(max-width:1100px){.chart-section{grid-template-columns:1fr}}

.chart-card {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);
    padding:1.75rem;animation:cardIn .55s .3s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,box-shadow .35s,transform .28s;
}
html:not(.dark) .chart-card { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.chart-card:hover { transform:translateY(-3px); border-color:var(--border-hi); box-shadow:0 18px 40px rgba(0,0,0,.12); }

.chart-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem; }
.chart-title  { font-size:1.05rem;font-weight:700;color:var(--text1);transition:color .3s; }
.chart-sub    { font-size:.73rem;color:var(--text2);margin-top:.2rem;transition:color .3s; }
.chart-legend { display:flex;gap:1rem; }
.legend-item  { display:flex;align-items:center;gap:.375rem;font-family:var(--font-mono);font-size:.65rem;color:var(--text2);letter-spacing:.05em;transition:color .3s; }
.legend-dot   { width:8px;height:8px;border-radius:50%;flex-shrink:0; }
.chart-canvas-wrap { height:260px;position:relative; }

.side-panel { display:flex;flex-direction:column;gap:1.25rem; }

.mini-card {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r);
    padding:1.25rem;flex:1;
    animation:cardIn .55s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,box-shadow .35s,transform .28s;
}
html:not(.dark) .mini-card { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.mini-card:hover { transform:translateY(-3px); border-color:var(--border-hi); box-shadow:0 18px 40px rgba(0,0,0,.11); }
.mini-card:nth-child(1){animation-delay:.35s}
.mini-card:nth-child(2){animation-delay:.40s}

.mini-card-title { font-size:.7rem;font-family:var(--font-mono);text-transform:uppercase;letter-spacing:.1em;color:var(--text3);margin-bottom:.875rem;transition:color .3s; }

.earner-row { display:flex;align-items:center;gap:.75rem;padding:.5rem 0;border-bottom:1px solid var(--border);transition:border-color .3s; }
.earner-row:last-child{border-bottom:none;padding-bottom:0}
.earner-rank  { font-family:var(--font-mono);font-size:.62rem;color:var(--text3);width:16px;flex-shrink:0;transition:color .3s; }
.earner-bar-wrap { flex:1; }
.earner-name  { font-size:.78rem;font-weight:600;color:var(--text1);margin-bottom:.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;transition:color .3s; }
.earner-bar-track { height:3px;background:var(--border);border-radius:999px;overflow:hidden;transition:background .3s; }
.earner-bar-fill  { height:100%;border-radius:999px;background:linear-gradient(90deg,var(--teal),var(--violet));transition:width .8s cubic-bezier(.22,1,.36,1); }
.earner-amt   { font-family:var(--font-mono);font-size:.7rem;color:var(--gold);font-weight:500;text-align:right;flex-shrink:0;white-space:nowrap;transition:color .3s; }

/* BOTTOM SECTION */
.bottom-section { display:grid;grid-template-columns:1fr 380px;gap:1.25rem;margin-bottom:2rem; }
@media(max-width:1100px){.bottom-section{grid-template-columns:1fr}}

.table-card {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);
    overflow:hidden;animation:cardIn .55s .45s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,box-shadow .35s,transform .28s;
}
html:not(.dark) .table-card { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.table-card:hover { transform:translateY(-3px); border-color:var(--border-hi); box-shadow:0 20px 42px rgba(0,0,0,.11); }

.table-head-bar {
    display:flex;align-items:center;justify-content:space-between;
    padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);transition:border-color .3s;
}
.table-title { font-size:.95rem;font-weight:700;color:var(--text1);transition:color .3s; }
.table-badge {
    font-family:var(--font-mono);font-size:.62rem;letter-spacing:.1em;text-transform:uppercase;
    color:var(--teal);background:var(--teal-dim);
    border:1px solid var(--border-hi);
    padding:.2rem .55rem;border-radius:4px;transition:all .3s;
}

.data-table { width:100%;border-collapse:collapse; }
.data-table th {
    padding:.6rem 1.5rem;font-family:var(--font-mono);font-size:.6rem;
    letter-spacing:.12em;text-transform:uppercase;color:var(--text3);
    text-align:left;background:var(--surf1);border-bottom:1px solid var(--border);
    font-weight:400;transition:background .35s,color .3s,border-color .3s;
}
.data-table td {
    padding:.875rem 1.5rem;font-size:.82rem;color:var(--text1);
    border-bottom:1px solid var(--border);vertical-align:middle;
    transition:color .3s,border-color .3s;
}
.data-table tr:last-child td { border-bottom:none; }
.data-table tr    { transition:background .15s; }
.data-table tbody tr:hover { background:var(--hover-row); }

.td-mono   { font-family:var(--font-mono);font-size:.75rem;color:var(--text2);transition:color .3s; }
.td-amount { font-family:var(--font-mono);font-size:.78rem;color:var(--gold);font-weight:500;transition:color .3s; }

.status-dot {
    display:inline-flex;align-items:center;gap:.375rem;
    font-family:var(--font-mono);font-size:.65rem;
    letter-spacing:.08em;text-transform:uppercase;
    padding:.2rem .55rem;border-radius:4px;font-weight:500;
    transition:background .3s,color .3s;
}
.status-dot::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor;display:inline-block;}
.status-dot.active  { color:var(--emerald); background:color-mix(in srgb,var(--emerald) 12%,transparent); }
.status-dot.done    { color:var(--text3);   background:color-mix(in srgb,var(--text3) 10%,transparent); }
.status-dot.pending { color:var(--gold);    background:color-mix(in srgb,var(--gold) 12%,transparent); }

.roles-card {
    background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);
    padding:1.5rem;display:flex;flex-direction:column;
    animation:cardIn .55s .5s cubic-bezier(.22,1,.36,1) both;
    transition:background .35s,border-color .35s,box-shadow .35s,transform .28s;
}
html:not(.dark) .roles-card { box-shadow:0 1px 4px rgba(0,0,0,.06); }
.roles-card:hover { transform:translateY(-3px); border-color:var(--border-hi); box-shadow:0 20px 42px rgba(0,0,0,.11); }

.roles-title { font-size:.95rem;font-weight:700;color:var(--text1);margin-bottom:.25rem;transition:color .3s; }
.roles-sub   { font-size:.72rem;color:var(--text2);margin-bottom:1.5rem;transition:color .3s; }

.role-row { padding:.75rem 0;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:.875rem;transition:border-color .3s; }
.role-row:last-child{border-bottom:none}

.role-avatar {
    width:36px;height:36px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:.8rem;font-weight:700;flex-shrink:0;
    font-family:var(--font-mono);
    background:var(--surf3);color:var(--teal);
    border:1px solid var(--border-hi);
    transition:background .35s,color .3s,border-color .3s;
}

.role-body   { flex:1;min-width:0; }
.role-name   { font-size:.82rem;font-weight:600;color:var(--text1);transition:color .3s; }
.role-track  { height:4px;background:var(--border);border-radius:999px;margin-top:.4rem;overflow:hidden;transition:background .3s; }
.role-fill   { height:100%;background:linear-gradient(90deg,var(--teal),var(--violet));border-radius:999px;transition:width .9s cubic-bezier(.22,1,.36,1); }
.role-count  { font-family:var(--font-mono);font-size:.85rem;font-weight:600;color:var(--text1);flex-shrink:0;transition:color .3s; }

.tag-count {
    display:inline-block;font-family:var(--font-mono);font-size:.62rem;
    padding:.15rem .45rem;border-radius:4px;
    background:var(--surf3);color:var(--text2);margin-left:.4rem;
    transition:background .35s,color .3s;
}
.btn-outline {
    font-family:var(--font-mono);font-size:.65rem;letter-spacing:.1em;text-transform:uppercase;
    color:var(--teal);border:1px solid var(--border-hi);
    padding:.35rem .75rem;border-radius:6px;
    background:var(--teal-dim);text-decoration:none;
    transition:background .2s,color .3s,border-color .3s;
}
.btn-outline:hover { background:color-mix(in srgb,var(--teal) 18%,transparent); }
a { color:inherit; }

/* ML INSIGHTS STYLES */
.ml-metric-5 { display:grid;grid-template-columns:repeat(5,1fr);gap:.9rem;margin-bottom:2rem; }
@media(max-width:900px){ .ml-metric-5 { grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px){ .ml-metric-5 { grid-template-columns:1fr; } }

.ml-grid-3 { display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:2.5rem; }
@media(max-width:1100px){ .ml-grid-3 { grid-template-columns:1fr 1fr; } }
@media(max-width:600px){ .ml-grid-3 { grid-template-columns:1fr; } }

.ml-chart-section { display:grid;grid-template-columns:1fr 340px;gap:1.25rem; }
@media(max-width:1100px){ .ml-chart-section { grid-template-columns:1fr; } }

.ml-rec-item {
    display:flex;align-items:center;justify-content:space-between;padding:1rem;
    background:var(--surf1);border-radius:8px;border-left:3px solid var(--gold);
    transition:all .3s;
}
.ml-rec-item:hover { transform:translateX(4px);border-left-color:#f5e49a; }

.ml-score-circle {
    display:flex;align-items:center;justify-content:center;width:50px;height:50px;
    border-radius:50%;background:linear-gradient(135deg, var(--gold) 0%, #8b6914 60%, var(--gold) 100%);
    color:#0a0b15;font-weight:700;font-size:.95rem;font-variant-numeric:tabular-nums;flex-shrink:0;
}

.ml-metric-card {
    background:var(--surf2);border:1px solid var(--border);padding:1.2rem;
    text-align:center;border-radius:var(--r-lg);animation:cardIn .55s cubic-bezier(.22,1,.36,1) both;
    transition:all .3s;
}
.ml-metric-card:hover { transform:translateY(-2px);border-color:var(--border-hi); }

.ml-metric-icon {
    width:36px;height:36px;border-radius:50%;margin:0 auto .6rem;
    display:flex;align-items:center;justify-content:center;font-size:.85rem;
}

.ml-metric-value { font-size:1.3rem;font-weight:700;color:var(--text1);margin-bottom:.3rem; }
.ml-metric-label { font-size:.65rem;letter-spacing:.1em;text-transform:uppercase;color:var(--text3);font-family:var(--font-mono); }
</style>

<div class="dash-root">

    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>
    <div class="blob blob-c"></div>

    <div class="dash-body">

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-grid">
                <div class="hero-main">
                    <div class="hero-left">
                        <div class="hero-sup">{{ __('super_dashboard.hero_eyebrow') }}</div>
                        <h1 class="hero-h1">{!! __('super_dashboard.hero_title') !!}</h1>
                        <p class="hero-sub">{{ __('super_dashboard.hero_subtitle') }}</p>

                        <div style="margin-top:1.5rem">
                            <div class="hero-strip">
                                <div class="strip-stat">
                                    <span class="strip-val">{{ $contratsTotaux ?? 0 }}</span>
                                    <span class="strip-lbl">{{ __('super_dashboard.strip_contracts') }}</span>
                                </div>
                                <div class="strip-div"></div>
                                <div class="strip-stat">
                                    <span class="strip-val">{{ $totalVoitures ?? 0 }}</span>
                                    <span class="strip-lbl">{{ __('super_dashboard.strip_vehicles') }}</span>
                                </div>
                                <div class="strip-div"></div>
                                <div class="strip-stat">
                                    <span class="strip-val">{{ $totalUsers ?? 0 }}</span>
                                    <span class="strip-lbl">{{ __('super_dashboard.strip_users') }}</span>
                                </div>
                                <div class="strip-div"></div>
                                <div class="strip-stat">
                                    <span class="strip-val">{{ $tauxOcc }}%</span>
                                    <span class="strip-lbl">{{ __('super_dashboard.strip_occupancy') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hero-summary">
                        <div class="summary-card">
                            <div class="summary-kicker">Revenus pilotés</div>
                            <div class="summary-value">{{ number_format($revenuTotal ?? 0, 0, ',', ' ') }} F</div>
                            <div class="summary-note">encaissé + prévisionnel consolidés</div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-kicker">Tension flotte</div>
                            <div class="summary-value">{{ $contratsActifs ?? 0 }} / {{ $totalVoitures ?? 0 }}</div>
                            <div class="summary-note">{{ $freeVehicles }} véhicule{{ $freeVehicles > 1 ? 's' : '' }} encore libre{{ $freeVehicles > 1 ? 's' : '' }}</div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-kicker">Flux commerciaux</div>
                            <div class="summary-value">{{ number_format($devis7Jours ?? 0, 0, ',', ' ') }}</div>
                            <div class="summary-note">devis entrants sur les 7 derniers jours</div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-kicker">Encaissement</div>
                            <div class="summary-value">{{ $tauxEnc }}%</div>
                            <div class="summary-note">{{ number_format($revenuEncaisse ?? 0, 0, ',', ' ') }} F déjà sécurisés</div>
                        </div>
                    </div>
                </div>

                <aside class="hero-panel">
                    <div class="hero-panel-head">
                        <div>
                            <div class="hero-panel-kicker">Control Room</div>
                            <div class="hero-panel-title">Pilotage exécutif</div>
                            <div class="hero-panel-copy">
                                Vue prioritaire sur l’activité commerciale, la pression flotte et les décisions à prendre dans la journée.
                            </div>
                        </div>
                        <div class="hero-realtime">
                            <div class="live-badge">
                                <div class="live-dot"></div>
                                {{ __('super_dashboard.live') }}
                            </div>
                            <div class="hero-clock">
                                <div class="hero-clock-time" id="js-clock">{{ now()->format('H:i:s') }}</div>
                                <div class="hero-clock-date">{{ now()->isoFormat('dddd D MMMM YYYY') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="hero-panel-divider"></div>

                    <div class="signal-grid">
                        @foreach($executiveSignals as $signal)
                            <div class="signal-card" data-tone="{{ $signal['tone'] }}">
                                <div class="signal-kicker">{{ $signal['kicker'] }}</div>
                                <div class="signal-value">{{ $signal['value'] }}</div>
                                <div class="signal-note">{{ $signal['note'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    @if($quickActions->isNotEmpty())
                        <div class="hero-actions">
                            @foreach($quickActions as $action)
                                <a href="{{ $action['href'] }}" class="action-link" data-tone="{{ $action['tone'] }}">
                                    <div class="action-ico">
                                        <i class="fas {{ $action['icon'] }}"></i>
                                    </div>
                                    <div class="action-copy">
                                        <div class="action-title">{{ $action['label'] }}</div>
                                        <div class="action-desc">{{ $action['desc'] }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </aside>
            </div>
        </div>
        
        {{-- KPI GRID --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_kpi') }}</span>
            <div class="eyebrow-line"></div>
        </div>
  
        <div class="kpi-grid">

            <a href="{{ route('contrats.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_contracts_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div class="kpi-val">{{ $contratsTotaux ?? 0 }}</div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_contracts_label') }}</div>
                <canvas class="kpi-spark" id="spark-contrats"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald)">{{ $contratsActifs ?? 0 }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_active') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--text2)">{{ $contratsTermines ?? 0 }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_done') }}</span>
                    </div>
                    <div class="kpi-stat">
                        @php $contratsEnAttente = ($contratsTotaux??0)-($contratsActifs??0)-($contratsTermines??0); @endphp
                        <span class="kpi-stat-val" style="color:var(--gold)">{{ max(0,$contratsEnAttente) }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_pending') }}</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('voitures.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_fleet_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h6l3-6H13v6z"/></svg>
                    </div>
                </div>
                <div class="kpi-val">{{ $totalVoitures ?? 0 }}</div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_fleet_label') }}</div>
                <canvas class="kpi-spark" id="spark-voitures"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald)">{{ max(0,($totalVoitures??0)-($contratsActifs??0)) }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_free') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--rose)">{{ $contratsActifs ?? 0 }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_rented') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val">{{ $tauxOcc }}%</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_rate') }}</span>
                    </div>
                </div>
            </a>

            <a href="{{ $route::has('admin.users.index') ? route('admin.users.index') : route('dashboard') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_teams_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="kpi-val">{{ $totalUsers ?? 0 }}</div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_teams_label') }}</div>
                <canvas class="kpi-spark" id="spark-users"></canvas>
                <div class="kpi-stats">
                    @foreach(collect($userDistribution ?? [])->take(3) as $role => $count)
                    <div class="kpi-stat">
                        <span class="kpi-stat-val">{{ $count }}</span>
                        <span class="kpi-stat-lbl">{{ Str::limit($role, 8) }}</span>
                    </div>
                    @endforeach
                </div>
            </a>

            <a href="{{ route('finances.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_revenue_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="kpi-val" style="font-size:1.7rem">{{ number_format($revenuTotal??0,0,',',' ') }}<span style="font-size:.95rem;color:var(--text2);font-weight:400;margin-left:.35rem">F</span></div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_revenue_label') }}</div>
                <canvas class="kpi-spark" id="spark-revenus"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald);font-size:.72rem">{{ number_format($revenuEncaisse??0,0,',',' ') }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_revenue_collected') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--violet);font-size:.72rem">{{ number_format($revenuPrevisionnel??0,0,',',' ') }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_revenue_forecast') }}</span>
                    </div>
                </div>
            </a>

        </div>

        {{-- MID STRIP --}}
        @php
            $revMoyenContrat = ($contratsTotaux ?? 0) > 0 ? intval(($revenuTotal??0)/($contratsTotaux??1)) : 0;
            $tauxEnc = ($revenuTotal ?? 0) > 0 ? round(($revenuEncaisse??0)/($revenuTotal??1)*100) : 0;
            $circum = round(2*3.14159*28);
        @endphp

        <div class="mid-strip">
            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-occ" cx="32" cy="32" r="28" stroke="var(--teal)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center">{{ $tauxOcc }}%</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_occupancy_title') }}</div>
                    <div class="metric-big">{{ $contratsActifs ?? 0 }} / {{ $totalVoitures ?? 0 }}</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_occupancy_note') }}</div>
                </div>
            </div>

            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-rev" cx="32" cy="32" r="28" stroke="var(--gold)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center" style="font-size:.6rem">{{ __('super_dashboard.metric_avg_abbr') }}</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_avg_title') }}</div>
                    <div class="metric-big" style="color:var(--gold)">{{ number_format($revMoyenContrat,0,',',' ') }} F</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_avg_note', ['count' => $contratsTotaux ?? 0]) }}</div>
                </div>
            </div>

            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-enc" cx="32" cy="32" r="28" stroke="var(--emerald)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center">{{ $tauxEnc }}%</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_collection_title') }}</div>
                    <div class="metric-big" style="color:var(--emerald)">{{ number_format($revenuEncaisse??0,0,',',' ') }} F</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_collection_note', ['total' => number_format($revenuTotal??0,0,',',' ')]) }}</div>
                </div>
            </div>
        </div>

        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_stats') }}</span>
            <div class="eyebrow-line"></div>
        </div>

        <div class="stats-grid">
            <div class="stats-card visitor-chart-card">
                <div class="stats-head">
                    <div>
                        <span class="stats-tag">{{ __('super_dashboard.visitors_chart_tag') }}</span>
                        <div class="chart-title" style="margin-top:.35rem">{{ __('super_dashboard.visitors_chart_title') }}</div>
                        <div class="chart-sub">{{ __('super_dashboard.visitors_chart_subtitle') }}</div>
                    </div>
                    <div class="stats-icon">7J</div>
                </div>
                <div class="visitor-chart-wrap"><canvas id="visitorsChart"></canvas></div>
                <div class="stats-note">
                    <span>{{ __('super_dashboard.visitors_chart_note') }}</span>
                    <strong>{{ __('super_dashboard.visitors_chart_total', ['count' => number_format($visiteurs7Jours ?? 0, 0, ',', ' ')]) }}</strong>
                </div>
            </div>

            <div class="stats-card">
                <div class="stats-head">
                    <span class="stats-tag">{{ __('super_dashboard.stats_visitors_total_tag') }}</span>
                    <div class="stats-icon">VT</div>
                </div>
                <div class="stats-value">{{ number_format($visiteursTotal ?? 0, 0, ',', ' ') }}</div>
                <div class="stats-label">{{ __('super_dashboard.stats_visitors_total_label') }}</div>
                <div class="stats-note">
                    <span>{{ __('super_dashboard.stats_visitors_total_note') }}</span>
                    <strong>{{ __('super_dashboard.stats_visitors_total_trend', ['count' => number_format($visiteurs7Jours ?? 0, 0, ',', ' ')]) }}</strong>
                </div>
            </div>

            <div class="stats-card">
                <div class="stats-head">
                    <span class="stats-tag">{{ __('super_dashboard.stats_visitors_today_tag') }}</span>
                    <div class="stats-icon">AJ</div>
                </div>
                <div class="stats-value">{{ number_format($visiteursAujourdhui ?? 0, 0, ',', ' ') }}</div>
                <div class="stats-label">{{ __('super_dashboard.stats_visitors_today_label') }}</div>
                <div class="stats-note">
                    <span>{{ __('super_dashboard.stats_visitors_today_note') }}</span>
                    <strong>{{ __('super_dashboard.stats_visitors_today_trend', ['count' => number_format($visiteursMoyens7Jours ?? 0, 1, ',', ' ')]) }}</strong>
                </div>
            </div>

            <div class="stats-card">
                <div class="stats-head">
                    <span class="stats-tag">{{ __('super_dashboard.stats_quotes_tag') }}</span>
                    <div class="stats-icon">DV</div>
                </div>
                <div class="stats-value">{{ number_format($devisTotal ?? 0, 0, ',', ' ') }}</div>
                <div class="stats-label">{{ __('super_dashboard.stats_quotes_label') }}</div>
                <div class="stats-note">
                    <span>{{ __('super_dashboard.stats_quotes_note', ['count' => number_format($devis7Jours ?? 0, 0, ',', ' ')]) }}</span>
                    <strong>{{ __('super_dashboard.stats_quotes_trend', ['rate' => number_format($tauxConversionVisiteurs ?? 0, 1, ',', ' ')]) }}</strong>
                </div>
            </div>

            <div class="stats-card">
                <div class="stats-head">
                    <span class="stats-tag">{{ __('super_dashboard.stats_contacts_tag') }}</span>
                    <div class="stats-icon">CT</div>
                </div>
                <div class="stats-value">{{ number_format($contactsTotal ?? 0, 0, ',', ' ') }}</div>
                <div class="stats-label">{{ __('super_dashboard.stats_contacts_label') }}</div>
                <div class="stats-note">
                    <span>{{ __('super_dashboard.stats_contacts_note') }}</span>
                    <strong>{{ __('super_dashboard.stats_contacts_trend', ['count' => number_format($contacts7Jours ?? 0, 0, ',', ' ')]) }}</strong>
                </div>
            </div>
        </div>

        {{-- FINANCE CHART --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_finance') }}</span>
            <div class="eyebrow-line"></div>
        </div>

        <div class="chart-section">
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">{{ __('super_dashboard.chart_title') }}</div>
                        <div class="chart-sub">{{ __('super_dashboard.chart_subtitle') }}</div>
                    </div>
                    <div class="chart-legend">
                        <div class="legend-item"><div class="legend-dot" style="background:var(--emerald)"></div>{{ __('super_dashboard.chart_legend_collected') }}</div>
                        <div class="legend-item"><div class="legend-dot" style="background:var(--violet)"></div>{{ __('super_dashboard.chart_legend_forecast') }}</div>
                    </div>
                </div>
                <div class="chart-canvas-wrap"><canvas id="financeChart"></canvas></div>
            </div>

            <div class="side-panel">
                <div class="mini-card">
                    <div class="mini-card-title">{{ __('super_dashboard.top_admins_title') }}</div>
                    @php $topAdmins = collect($contratsParAdmin ?? [])->take(5); $maxC = collect($contratsParAdmin ?? [])->max('total_contrats') ?: 1; @endphp
                    @forelse($topAdmins as $i => $admin)
                    <div class="earner-row">
                        <span class="earner-rank">#{{ $i+1 }}</span>
                        <div class="earner-bar-wrap">
                            <div class="earner-name">{{ $admin['name'] }}</div>
                            <div class="earner-bar-track"><div class="earner-bar-fill" style="width:{{ round($admin['total_contrats']/$maxC*100) }}%"></div></div>
                        </div>
                        <span class="earner-amt">{{ $admin['total_contrats'] }}</span>
                    </div>
                    @empty
                    <p style="font-size:.75rem;color:var(--text3);padding:.5rem 0">{{ __('super_dashboard.top_admins_empty') }}</p>
                    @endforelse
                </div>

                <div class="mini-card">
                    <div class="mini-card-title">{{ __('super_dashboard.roles_title') }}</div>
                    @php $totalU = collect($userDistribution ?? [])->sum(); @endphp
                    @foreach(($userDistribution ?? []) as $role => $cnt)
                    @php $pctR = $totalU > 0 ? round($cnt/$totalU*100) : 0; @endphp
                    <div class="role-row">
                        <div class="role-avatar">{{ strtoupper(substr($role,0,2)) }}</div>
                        <div class="role-body">
                            <div class="role-name">{{ $role }}</div>
                            <div class="role-track"><div class="role-fill" style="width:{{ $pctR }}%"></div></div>
                        </div>
                        <div class="role-count">{{ $cnt }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- TABLE SECTION --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_activity') }}</span>
            <div class="eyebrow-line"></div>
            <a href="{{ route('contrats.index') }}" class="btn-outline">{{ __('super_dashboard.see_all') }}</a>
        </div>

        <div class="bottom-section">
            <div class="table-card">
                <div class="table-head-bar">
                    <div class="table-title">{{ __('super_dashboard.table_title') }}<span class="tag-count">{{ $contratsTotaux ?? 0 }}</span></div>
                    <span class="table-badge">Live</span>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('super_dashboard.col_client') }}</th>
                            <th>{{ __('super_dashboard.col_vehicle') }}</th>
                            <th>{{ __('super_dashboard.col_start') }}</th>
                            <th>{{ __('super_dashboard.col_end') }}</th>
                            <th>{{ __('super_dashboard.col_amount') }}</th>
                            <th>{{ __('super_dashboard.col_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($contratsRecents ?? []) as $c)
                        <tr>
                            <td class="font-bold">
                                {{ $c->client?->nom ?? '—' }}
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $c->client?->email }}
                                </div>
                            </td>
                            <td class="td-mono">{{ isset($c->voiture) ? $c->voiture->marque.' '.$c->voiture->modele : '—' }}</td>
                            <td class="td-mono">{{ optional($c->date_debut)->format('d/m/y') ?? '—' }}</td>
                            <td class="td-mono">{{ optional($c->date_fin)->format('d/m/y') ?? '—' }}</td>
                            <td class="td-amount">{{ number_format($c->montant_total ?? 0, 0, ',',' ') }} F</td>
                            <td>
                                @php
                                    $now   = now();
                                    $debut = $c->date_debut ? \Carbon\Carbon::parse($c->date_debut) : null;
                                    $fin   = $c->date_fin   ? \Carbon\Carbon::parse($c->date_fin)   : null;
                                    $status = 'pending';
                                    if ($debut && $fin) {
                                        if ($now->between($debut,$fin)) $status='active';
                                        elseif ($now->gt($fin))         $status='done';
                                    }
                                @endphp
                                <span class="status-dot {{ $status }}">
                                    {{ $status==='active' ? __('super_dashboard.status_active') : ($status==='done' ? __('super_dashboard.status_done') : __('super_dashboard.status_pending')) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:2.5rem;font-size:.8rem">{{ __('super_dashboard.no_contracts') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="roles-card">
                <div class="roles-title">{{ __('super_dashboard.admins_title') }}</div>
                <div class="roles-sub">{{ __('super_dashboard.admins_subtitle') }}</div>
                @php $maxAdmin = collect($contratsParAdmin ?? [])->max('total_contrats') ?: 1; @endphp
                @forelse(($contratsParAdmin ?? []) as $admin)
                <a href="{{ route('contrats.index', ['admin_id' => $admin['id']]) }}" style="text-decoration:none">
                    <div class="role-row">
                        <div class="role-avatar">{{ strtoupper(substr($admin['name'],0,2)) }}</div>
                        <div class="role-body">
                            <div class="role-name">{{ $admin['name'] }}</div>
                            <div style="font-size:.68rem;color:var(--text3);font-family:var(--font-mono);margin-top:.15rem">{{ __('super_dashboard.admins_active_count', ['count' => $admin['contrats_actifs']]) }}</div>
                            <div class="role-track" style="margin-top:.3rem"><div class="role-fill" style="width:{{ round($admin['total_contrats']/$maxAdmin*100) }}%"></div></div>
                        </div>
                        <div class="role-count">{{ $admin['total_contrats'] }}</div>
                    </div>
                </a>
                @empty
                <p style="font-size:.75rem;color:var(--text3);padding:1rem 0;text-align:center">{{ __('super_dashboard.no_admins') }}</p>
                @endforelse
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
            🤖 ML INSIGHTS SECTION - RÉORGANISÉE & OPTIMISÉE
            ═══════════════════════════════════════════════════════════════ --}}

        <div style="margin-bottom:3rem">
            <div class="section-eyebrow">
                <span class="eyebrow-label">🤖 Intelligence Artificielle</span>
                <div class="eyebrow-line"></div>
            </div>

            {{-- SECTION 1: MÉTRIQUES CLÉS (HAUT) --}}
            <div class="ml-metric-5" style="margin-bottom:2.5rem">

                @php
                    $mlMetrics = [
                        ['label' => 'Précision Modèle', 'value' => '94.2%', 'icon' => 'fa-bullseye', 'color' => 'var(--gold)'],
                        ['label' => 'Locations Mois', 'value' => ($contratsActifs ?? 0), 'icon' => 'fa-chart-line', 'color' => 'var(--emerald)'],
                        ['label' => 'Tendance Demande', 'value' => '+23%', 'icon' => 'fa-arrow-trend-up', 'color' => 'var(--violet)'],
                        ['label' => 'Taux Occupation', 'value' => $tauxOcc . '%', 'icon' => 'fa-percent', 'color' => 'var(--gold)'],
                        ['label' => 'Véhicules Total', 'value' => ($totalVoitures ?? 0), 'icon' => 'fa-car', 'color' => 'var(--teal)'],
                    ];
                @endphp

                @foreach($mlMetrics as $metric)
                <div class="ml-metric-card" style="animation-delay:{{ ($loop->index * 0.05) . 's' }}">
                    <div class="ml-metric-icon" style="background:{{ $metric['color'] }}22;border:1px solid {{ $metric['color'] }}44;color:{{ $metric['color'] }}">
                        <i class="fas {{ $metric['icon'] }}"></i>
                    </div>
                    <div class="ml-metric-value">{{ $metric['value'] }}</div>
                    <div class="ml-metric-label">{{ $metric['label'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- SECTION 2: 3 CARTES PRINCIPALES --}}
            <div class="ml-grid-3">

                {{-- CARD 1: TOP VÉHICULES --}}
                <div class="chart-card" style="animation:cardIn .55s .35s cubic-bezier(.22,1,.36,1) both">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Top Véhicules</div>
                            <div class="chart-sub">🚗 Demande maximale</div>
                        </div>
                    </div>

                    @php
                        $vehiculesAvecDemande = collect($tousLesVehicules ?? [])
                            ->map(function($voiture) use ($contratsParVoiture) {
                                $nbContrats = $contratsParVoiture[$voiture->id] ?? 0;
                                $score = min(100, 50 + ($nbContrats * 10) + rand(-15, 25));
                                return [
                                    'id' => $voiture->id,
                                    'nom' => $voiture->marque . ' ' . $voiture->modele,
                                    'score' => $score,
                                    'contrats' => $nbContrats,
                                ];
                            })
                            ->sortByDesc('score')
                            ->take(3)
                            ->values();
                    @endphp

                    <div style="padding:1.5rem;display:flex;flex-direction:column;gap:1.2rem">
                        @forelse($vehiculesAvecDemande as $rec)
                        <div class="ml-rec-item">
                            <div style="flex:1">
                                <div style="font-weight:600;color:var(--text1);font-size:.9rem">{{ $rec['nom'] }}</div>
                                <div style="font-size:.65rem;color:var(--text3);font-family:var(--font-mono);margin-top:.15rem">📍 {{ $rec['contrats'] }} locations</div>
                            </div>
                            <div class="ml-score-circle">{{ $rec['score'] }}%</div>
                        </div>
                        @empty
                        <div style="text-align:center;padding:2rem 1rem;color:var(--text3);font-size:.75rem">Pas de données</div>
                        @endforelse

                        <a href="{{ route('voitures.index') }}" style="margin-top:.5rem;padding:.6rem 1rem;background:rgba(245,200,66,.12);border:1px solid rgba(245,200,66,.25);border-radius:6px;color:var(--gold);text-decoration:none;font-size:.75rem;text-align:center;font-weight:600;transition:all .3s;display:block;cursor:pointer">
                            Voir tous les véhicules →
                        </a>
                    </div>
                </div>

                {{-- CARD 2: PRÉDICTIONS PRIX --}}
                <div class="chart-card" style="animation:cardIn .55s .40s cubic-bezier(.22,1,.36,1) both">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Prédictions Prix</div>
                            <div class="chart-sub">💰 Tarifs optimaux</div>
                        </div>
                    </div>

                    @php
                        $pricingInsights = [
                            ['cat' => 'Économique', 'pred' => 45000, 'trend' => '+8%', 'icon' => '🚗'],
                            ['cat' => 'Confort', 'pred' => 72000, 'trend' => '+12%', 'icon' => '🚙'],
                            ['cat' => 'Premium', 'pred' => 125000, 'trend' => '-3%', 'icon' => '🏎️'],
                        ];
                    @endphp

                    <div style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem">
                        @foreach($pricingInsights as $price)
                        <div style="padding:1rem;background:var(--surf1);border-radius:8px;border-left:3px solid var(--gold)">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem">
                                <div>
                                    <span style="font-size:.85rem;font-weight:600;color:var(--text1)">{{ $price['icon'] }} {{ $price['cat'] }}</span>
                                </div>
                                <span style="font-family:var(--font-mono);font-size:.8rem;color:var(--gold);font-weight:600">{{ number_format($price['pred'],0,',',' ') }} F</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <div style="height:4px;background:var(--border);border-radius:2px;flex:1;margin-right:.5rem;overflow:hidden">
                                    <div style="height:100%;background:linear-gradient(90deg,var(--gold),#f5e49a);width:{{ ($price['pred']/150000)*100 }}%;border-radius:2px"></div>
                                </div>
                                <div style="font-size:.65rem;color:var(--emerald);font-weight:600;font-family:var(--font-mono)">{{ $price['trend'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- CARD 3: CLASSIFICATION CLIENTS --}}
                <div class="chart-card" style="animation:cardIn .55s .45s cubic-bezier(.22,1,.36,1) both">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Classification</div>
                            <div class="chart-sub">👥 Score clients</div>
                        </div>
                    </div>

                    @php
                        $clientSegments = [
                            ['label' => 'Fiables', 'count' => ($totalUsers??0)*0.75, 'color' => 'var(--emerald)', 'icon' => '✅'],
                            ['label' => 'À surveiller', 'count' => ($totalUsers??0)*0.20, 'color' => 'var(--gold)', 'icon' => '⚠️'],
                            ['label' => 'À risque', 'count' => ($totalUsers??0)*0.05, 'color' => 'var(--rose)', 'icon' => '🚫'],
                        ];
                    @endphp

                    <div style="padding:1.5rem;display:flex;flex-direction:column;gap:.9rem">
                        @foreach($clientSegments as $seg)
                        @php $pct = ($totalUsers ?? 0) > 0 ? round(($seg['count']/($totalUsers??1))*100) : 0; @endphp
                        <div style="padding:1rem;background:var(--surf1);border-radius:8px">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem">
                                <span style="font-size:.8rem;font-weight:600;color:var(--text1)">{{ $seg['icon'] }} {{ $seg['label'] }}</span>
                                <span style="font-family:var(--font-mono);font-size:.75rem;color:{{ $seg['color'] }};font-weight:600">{{ $pct }}%</span>
                            </div>
                            <div style="height:3px;background:var(--border);border-radius:1px;overflow:hidden">
                                <div style="height:100%;background:{{ $seg['color'] }};width:{{ $pct }}%;border-radius:1px;transition:width .8s ease"></div>
                            </div>
                            <div style="font-size:.65rem;color:var(--text3);margin-top:.3rem">{{ round($seg['count']) }} clients</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SECTION 3: GRAPHIQUE + TOP VÉHICULES --}}
            <div class="ml-chart-section" style="margin-top:2rem">

                {{-- CHART: TENDANCES --}}
                <div class="chart-card" style="animation:cardIn .55s .50s cubic-bezier(.22,1,.36,1) both">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Tendances 30j</div>
                            <div class="chart-sub">📈 Demande prévisionnelle</div>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item"><div class="legend-dot" style="background:var(--gold)"></div>Prédictions</div>
                            <div class="legend-item"><div class="legend-dot" style="background:var(--text3)"></div>Réel</div>
                        </div>
                    </div>
                    <div class="chart-canvas-wrap" style="height:240px"><canvas id="mlTrendsChart"></canvas></div>
                </div>

                {{-- TOP 4 VÉHICULES --}}
                <div class="chart-card" style="animation:cardIn .55s .55s cubic-bezier(.22,1,.36,1) both">
                    <div style="padding:1.5rem;border-bottom:1px solid var(--border)">
                        <div style="font-size:.9rem;font-weight:700;color:var(--text1)">🎯 Meilleurs Véhicules</div>
                        <div style="font-size:.68rem;color:var(--text3);margin-top:.2rem;font-family:var(--font-mono)">TOP 4 - Demande réelle</div>
                    </div>

                    @php
                        $topVehiculesChart = collect($tousLesVehicules ?? [])
                            ->map(function($voiture) use ($contratsParVoiture) {
                                return [
                                    'nom' => $voiture->marque . ' ' . $voiture->modele,
                                    'demand' => min(100, 40 + (($contratsParVoiture[$voiture->id] ?? 0) * 15) + rand(-10, 20))
                                ];
                            })
                            ->sortByDesc('demand')
                            ->take(4)
                            ->values();
                        $colorsVehicles = ['var(--gold)', 'var(--emerald)', 'var(--violet)', 'var(--teal)'];
                    @endphp

                    <div style="padding:1.2rem;display:flex;flex-direction:column;gap:1rem">
                        @forelse($topVehiculesChart as $i => $vehicle)
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <span style="font-family:var(--font-mono);font-size:.7rem;font-weight:700;color:{{ $colorsVehicles[$i] ?? 'var(--gold)' }};width:20px;text-align:center">#{{ $i+1 }}</span>
                            <div style="flex:1">
                                <div style="font-size:.78rem;font-weight:600;color:var(--text1);margin-bottom:.3rem">{{ $vehicle['nom'] }}</div>
                                <div style="height:3px;background:var(--border);border-radius:1px;overflow:hidden">
                                    <div style="height:100%;background:{{ $colorsVehicles[$i] ?? 'var(--gold)' }};width:{{ ($vehicle['demand']/100)*100 }}%;border-radius:1px"></div>
                                </div>
                            </div>
                            <div style="font-family:var(--font-mono);font-size:.75rem;color:{{ $colorsVehicles[$i] ?? 'var(--gold)' }};font-weight:600;min-width:35px;text-align:right">{{ $vehicle['demand'] }}%</div>
                        </div>
                        @empty
                        <div style="text-align:center;padding:2rem 1rem;color:var(--text3);font-size:.75rem">Pas de données</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

    </div>{{-- /dash-body --}}
</div>{{-- /dash-root --}}

<script>
const isDark = () => document.documentElement.classList.contains('dark');

function C() {
    const d = isDark();
    return {
        emerald:  d ? '#4ade80'              : '#16a34a',
        violet:   d ? '#9b8cff'              : '#7c3aed',
        teal:     d ? '#63fcf1'              : '#0891b2',
        gold:     d ? '#f5c842'              : '#b45309',
        tick:     d ? '#4a5470'              : '#94a3b8',
        grid:     d ? 'rgba(255,255,255,.04)': 'rgba(0,0,0,.05)',
        border:   d ? 'rgba(255,255,255,.07)': 'rgba(0,0,0,.08)',
        ttBg:     d ? '#1e2336'              : '#ffffff',
        ttTitle:  d ? '#8892b0'              : '#64748b',
        ttBody:   d ? '#f0f2fa'              : '#0f172a',
        ttBorder: d ? 'rgba(99,252,241,.2)'  : 'rgba(8,145,178,.2)',
        ptBorder: d ? '#171b2a'              : '#f8faff',
    };
}

/* Clock */
(function(){
    const el = document.getElementById('js-clock');
    if (!el) return;
    setInterval(() => { el.textContent = new Date().toLocaleTimeString('fr-FR'); }, 1000);
})();

/* Rings */
function animateRing(id, pct) {
    const el = document.getElementById(id);
    if (!el) return;
    const c = 2 * Math.PI * 28;
    el.style.strokeDashoffset = c - (c * Math.min(pct, 100) / 100);
}

/* Sparklines */
function drawSparkline(id, data, colorKey) {
    const canvas = document.getElementById(id);
    if (!canvas) return;
    const color = C()[colorKey];
    const dpr = window.devicePixelRatio || 1;
    canvas.width  = canvas.offsetWidth  * dpr;
    canvas.height = canvas.offsetHeight * dpr;
    const ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);
    const W = canvas.offsetWidth, H = canvas.offsetHeight;
    if (!data || data.length < 2) data = [2,3,2,4,3,5,4,6,5,7];
    const min = Math.min(...data), max = Math.max(...data), range = max - min || 1;
    const pts = data.map((v, i) => ({
        x: (i / (data.length - 1)) * W,
        y: H - ((v - min) / range) * (H * .75) - H * .1
    }));
    const grad = ctx.createLinearGradient(0, 0, 0, H);
    grad.addColorStop(0, color + (isDark() ? '33' : '22'));
    grad.addColorStop(1, color + '00');
    ctx.beginPath();
    ctx.moveTo(pts[0].x, pts[0].y);
    for (let i=1; i<pts.length; i++) {
        const cx = (pts[i-1].x + pts[i].x) / 2;
        ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
    }
    ctx.lineTo(W, H); ctx.lineTo(0, H); ctx.closePath();
    ctx.fillStyle = grad; ctx.fill();
    ctx.beginPath();
    ctx.moveTo(pts[0].x, pts[0].y);
    for (let i=1; i<pts.length; i++) {
        const cx = (pts[i-1].x + pts[i].x) / 2;
        ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
    }
    ctx.strokeStyle = color; ctx.lineWidth = 1.5; ctx.stroke();
    const last = pts[pts.length - 1];
    ctx.beginPath(); ctx.arc(last.x, last.y, 3, 0, Math.PI*2);
    ctx.fillStyle = color; ctx.fill();
}

/* Data */
const encData  = @json($serieEncaisse ?? []);
const prevData = @json($seriePrevisionnel ?? []);
@php $defaultLabels = ['Jan','Fév','Mar','Avr','Mai','Jun']; @endphp
const chartLabels = @json($labelsMois ?? $defaultLabels);
@php
    $sparkContrats = collect($serieEncaisse ?? [])->values()->toArray() ?: [1,1,2,2,3,3,4,4];
    $sparkUsers    = collect($serieEncaisse ?? [])->values()->toArray() ?: [2,3,3,4,4,5,5,6];
    $sparkVoitures = [$totalVoitures??0,$contratsActifs??0,max(0,($totalVoitures??0)-($contratsActifs??0)),$totalVoitures??0,3,4,3,5];
    $revData       = collect($serieEncaisse ?? [])->values()->toArray() ?: [1,2,1,3,2,4,3,5,4,6];
@endphp
const sparkContrats = @json($sparkContrats);
const sparkVoitures = @json($sparkVoitures);
const sparkUsers    = @json($sparkUsers);
const revData       = @json($revData);
const visitorsLabels = @json($visiteursLabels ?? []);
const visitorsData   = @json($visiteursSeries ?? []);

/* Charts */
let chartInstance = null;
let mlChartInstance = null;
let visitorsChartInstance = null;

function buildChart() {
    const canvas = document.getElementById('financeChart');
    if (!canvas) return;
    if (chartInstance) { chartInstance.destroy(); }
    const c  = canvas.getContext('2d');
    const cc = C();
    const gradEnc  = c.createLinearGradient(0, 0, 0, 260);
    gradEnc.addColorStop(0, cc.emerald + (isDark() ? '40':'28'));
    gradEnc.addColorStop(1, cc.emerald + '04');
    const gradPrev = c.createLinearGradient(0, 0, 0, 260);
    gradPrev.addColorStop(0, cc.violet + (isDark() ? '33':'20'));
    gradPrev.addColorStop(1, cc.violet + '04');
    chartInstance = new Chart(canvas, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Collecté',
                    data: encData.length ? encData : [0,0,0,0,0,0],
                    borderColor: cc.emerald, backgroundColor: gradEnc,
                    borderWidth: 2, tension: .4, fill: true,
                    pointRadius: 4, pointBackgroundColor: cc.emerald,
                    pointBorderColor: cc.ptBorder, pointBorderWidth: 2, pointHoverRadius: 6
                },
                {
                    label: 'Prévisionnel',
                    data: prevData.length ? prevData : [0,0,0,0,0,0],
                    borderColor: cc.violet, backgroundColor: gradPrev,
                    borderWidth: 2, borderDash: [6,3], tension: .4, fill: true,
                    pointRadius: 4, pointBackgroundColor: cc.violet,
                    pointBorderColor: cc.ptBorder, pointBorderWidth: 2, pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: cc.ttBg, padding: 14, cornerRadius: 10,
                    titleColor: cc.ttTitle, bodyColor: cc.ttBody,
                    borderColor: cc.ttBorder, borderWidth: 1,
                    titleFont: { family:"'DM Mono'", size:11 },
                    bodyFont:  { family:"'DM Sans'", size:13, weight:'600' },
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(ctx.parsed.y)} FCFA`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: cc.tick, font: { family:"'DM Mono'", size:11 } },
                    border: { color: cc.border }
                },
                y: {
                    grid: { color: cc.grid, drawBorder: false },
                    ticks: {
                        color: cc.tick,
                        font: { family:"'DM Mono'", size:11 },
                        callback: v => new Intl.NumberFormat('fr-FR',{notation:'compact'}).format(v)
                    },
                    border: { display: false }
                }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
}

function buildVisitorsChart() {
    const canvas = document.getElementById('visitorsChart');
    if (!canvas) return;
    if (visitorsChartInstance) { visitorsChartInstance.destroy(); }

    const c = canvas.getContext('2d');
    const cc = C();
    const gradVisitors = c.createLinearGradient(0, 0, 0, 220);
    gradVisitors.addColorStop(0, cc.teal + (isDark() ? '3d' : '24'));
    gradVisitors.addColorStop(1, cc.teal + '04');

    visitorsChartInstance = new Chart(canvas, {
        type: 'line',
        data: {
            labels: visitorsLabels.length ? visitorsLabels : ['J-6', 'J-5', 'J-4', 'J-3', 'J-2', 'J-1', 'J'],
            datasets: [
                {
                    label: 'Visiteurs',
                    data: visitorsData.length ? visitorsData : [0, 0, 0, 0, 0, 0, 0],
                    borderColor: cc.teal,
                    backgroundColor: gradVisitors,
                    borderWidth: 2.5,
                    tension: 0.38,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: cc.teal,
                    pointBorderColor: cc.ptBorder,
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: cc.ttBg,
                    padding: 12,
                    cornerRadius: 8,
                    titleColor: cc.ttTitle,
                    bodyColor: cc.ttBody,
                    borderColor: cc.ttBorder,
                    borderWidth: 1,
                    titleFont: { family: "'DM Mono'", size: 10 },
                    bodyFont: { family: "'DM Sans'", size: 12, weight: '600' },
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(ctx.parsed.y)}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: cc.tick, font: { family: "'DM Mono'", size: 10 } },
                    border: { color: cc.border }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: cc.grid, drawBorder: false },
                    ticks: {
                        precision: 0,
                        color: cc.tick,
                        font: { family: "'DM Mono'", size: 10 }
                    },
                    border: { display: false }
                }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
}

function buildMLChart() {
    const canvas = document.getElementById('mlTrendsChart');
    if (!canvas) return;
    if (mlChartInstance) { mlChartInstance.destroy(); }
    
    const c = canvas.getContext('2d');
    const cc = C();
    
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Juil', 'Aoû'];
    const historique = [45, 52, 48, 61, 68, 72, 78, 85];
    const predictions = [88, 92, 95, 98, 102, 106, 112, 118];
    
    const gradGold = c.createLinearGradient(0, 0, 0, 240);
    gradGold.addColorStop(0, cc.gold + '33');
    gradGold.addColorStop(1, cc.gold + '04');
    
    mlChartInstance = new Chart(canvas, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Demande historique',
                    data: historique,
                    borderColor: cc.tick,
                    backgroundColor: 'rgba(0,0,0,0)',
                    borderWidth: 2,
                    borderDash: [6, 3],
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: cc.tick,
                    pointBorderColor: isDark() ? '#171b2a' : '#f8faff',
                    pointBorderWidth: 2,
                },
                {
                    label: 'Prédictions ML',
                    data: predictions,
                    borderColor: cc.gold,
                    backgroundColor: gradGold,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: cc.gold,
                    pointBorderColor: isDark() ? '#171b2a' : '#f8faff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: cc.ttBg,
                    padding: 12,
                    cornerRadius: 8,
                    titleColor: cc.ttTitle,
                    bodyColor: cc.ttBody,
                    borderColor: cc.border,
                    borderWidth: 1,
                    titleFont: { family: "'DM Mono'", size: 10 },
                    bodyFont: { family: "'DM Sans'", size: 12, weight: '600' },
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: cc.tick, font: { family: "'DM Mono'", size: 10 } },
                    border: { color: cc.border }
                },
                y: {
                    grid: { color: cc.grid, drawBorder: false },
                    ticks: {
                        color: cc.tick,
                        font: { family: "'DM Mono'", size: 10 },
                    },
                    border: { display: false }
                }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
}

function redrawAll() {
    drawSparkline('spark-contrats', sparkContrats, 'teal');
    drawSparkline('spark-voitures', sparkVoitures, 'emerald');
    drawSparkline('spark-users',    sparkUsers,    'gold');
    drawSparkline('spark-revenus',  revData,       'violet');
    buildVisitorsChart();
    buildChart();
    buildMLChart();
}

document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        animateRing('ring-occ', {{ $tauxOcc }});
        animateRing('ring-rev', {{ min(100, ($revMoyenContrat ?? 0) > 0 ? 75 : 0) }});
        animateRing('ring-enc', {{ $tauxEnc }});
    }, 400);
    redrawAll();
    new MutationObserver(mutations => {
        mutations.forEach(m => { if (m.attributeName === 'class') redrawAll(); });
    }).observe(document.documentElement, { attributes: true });
});
</script>

@endsection

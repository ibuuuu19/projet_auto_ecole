@extends('layouts.app')

@section('title', __('devis.quotes_list'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    $highlightId  = request('highlight');
    $stats = [
        'total'       => $devis->count(),
        'pending'     => $devis->where('statut','en_attente')->count(),
        'accepted'    => $devis->where('statut','accepté')->count(),
        'rejected'    => $devis->where('statut','refusé')->count(),
        'converted'   => $devis->filter(fn($d) => $d->contrat)->count(),
        'totalAmount' => $devis->sum('montant_total'),
    ];
@endphp

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   DEVIS INDEX — AE-FAGARU PRESTIGE EDITORIAL v2
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
   Gold Vermeil · Encre · Dark & Light
═══════════════════════════════════════════════════════════════ */

/* ── TOKENS DARK ── */
:root {
    --bg-void:    #050508;
    --bg-deep:    #0a0b10;
    --bg-surface: #0f1018;
    --bg-raised:  #16182a;
    --bg-card:    rgba(16,17,26,.96);

    --text:       #f0efe8;
    --text-sub:   #b0b3c6;
    --text-muted: #60637a;
    --text-faint: #33354a;

    --border:     rgba(255,255,255,.045);
    --border-2:   rgba(255,255,255,.09);
    --border-hi:  rgba(255,255,255,.18);

    --gold:       #c8a44a;
    --gold-2:     #e6c97a;
    --gold-3:     #f5dfa0;
    --gold-pale:  rgba(200,164,74,.07);
    --gold-glow:  rgba(200,164,74,.28);
    --amber:      #d4820a;
    --amber-2:    #e9970a;
    --red:        #b82238;
    --red-dim:    rgba(184,34,56,.14);
    --red-glow:   rgba(184,34,56,.35);
    --green:      #1a8c5e;
    --green-2:    #3dba8e;
    --blue:       #3b7dd8;
    --blue-dim:   rgba(59,125,216,.14);

    --f-display: 'Bebas Neue', sans-serif;
    --f-serif:   'Cormorant Garamond', serif;
    --f-body:    'DM Sans', sans-serif;
    --f-mono:    'DM Mono', monospace;

    --ease-lux:    cubic-bezier(0.19,1,0.22,1);
    --ease-spring: cubic-bezier(0.34,1.56,0.64,1);
    --ease-cin:    cubic-bezier(0.77,0,0.175,1);
}

/* ── TOKENS LIGHT ── */
html:not(.dark) {
    --bg-void:    #f6f5f0;
    --bg-deep:    #efede6;
    --bg-surface: #e8e5dc;
    --bg-raised:  #e0dcd1;
    --bg-card:    rgba(255,255,252,.98);

    --text:       #0d0e14;
    --text-sub:   #2e3148;
    --text-muted: #7a7e98;
    --text-faint: #b5b8cc;

    --border:     rgba(0,0,0,.055);
    --border-2:   rgba(0,0,0,.10);
    --border-hi:  rgba(0,0,0,.20);

    --gold:       #a8781e;
    --gold-2:     #c9972e;
    --gold-3:     #e6bc68;
    --gold-pale:  rgba(168,120,30,.08);
    --gold-glow:  rgba(168,120,30,.22);
    --amber:      #b56d08;
    --amber-2:    #c97c09;
    --red:        #c0392b;
    --red-dim:    rgba(192,57,43,.10);
    --red-glow:   rgba(192,57,43,.28);
    --green:      #15714c;
    --green-2:    #2a9d75;
    --blue:       #2563eb;
    --blue-dim:   rgba(37,99,235,.10);
}

/* ── RESET ── */
.dv *, .dv *::before, .dv *::after { box-sizing:border-box; margin:0; padding:0; }

.dv {
    background: var(--bg-void);
    color: var(--text);
    font-family: var(--f-body);
    overflow-x: hidden;
    transition: background .4s, color .4s;
    min-height: 100vh;
}

/* ════════════════════════════════════════
   KEYFRAMES
════════════════════════════════════════ */
@keyframes goldShimmer  { 0%{background-position:-300% center} 100%{background-position:300% center} }
@keyframes pulseDot     { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(2.2);opacity:.28} }
@keyframes aurora1      { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(2%,5%) scale(1.07)} }
@keyframes aurora2      { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(-5%,-4%) scale(1.10)} }
@keyframes grain        { 0%,100%{transform:translate(0,0)} 20%{transform:translate(-2%,-3%)} 40%{transform:translate(3%,-1%)} 60%{transform:translate(-1%,4%)} 80%{transform:translate(2%,-2%)} }
@keyframes slideDown    { from{opacity:0;transform:translateY(-10px) scale(.97)} to{opacity:1;transform:none} }
@keyframes revealUp     { from{opacity:0;transform:translateY(44px);filter:blur(5px)} to{opacity:1;transform:none;filter:none} }
@keyframes countIn      { from{transform:scale(1.5);filter:blur(10px);opacity:0} to{transform:none;filter:none;opacity:1} }
@keyframes toastIn      { from{opacity:0;transform:translateX(48px)} to{opacity:1;transform:none} }
@keyframes scanline     { 0%{top:-40%} 100%{top:140%} }
@keyframes borderPulse  { 0%,100%{opacity:.55} 50%{opacity:1} }
@keyframes rowFlash     { 0%,100%{background:transparent} 50%{background:rgba(200,164,74,.06)} }
@keyframes shimmerSlide { 0%{left:-60%} 40%{left:130%} 100%{left:130%} }
@keyframes scaleIn      { from{opacity:0;transform:scale(.92)} to{opacity:1;transform:none} }

/* ════════════════════════════════════════
   BACKGROUND SYSTEM
════════════════════════════════════════ */
.dv-noise {
    position:fixed; inset:0; z-index:9997; pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px; animation:grain .45s steps(1) infinite;
}
html.dark       .dv-noise { opacity:.022; }
html:not(.dark) .dv-noise { opacity:.007; }

.dv-aurora { position:fixed; inset:0; z-index:0; pointer-events:none; overflow:hidden; }
.dv-orb    { position:absolute; border-radius:50%; filter:blur(90px); }
.dv-orb-1  {
    width:62vw; height:62vw; top:-20%; left:-14%;
    background:radial-gradient(circle, rgba(200,164,74,.08) 0%, transparent 65%);
    animation:aurora1 28s ease-in-out infinite;
}
.dv-orb-2  {
    width:50vw; height:50vw; bottom:-24%; right:-14%;
    background:radial-gradient(circle, rgba(212,130,10,.06) 0%, transparent 65%);
    animation:aurora2 22s ease-in-out infinite;
}
.dv-orb-3  {
    width:35vw; height:35vw; top:40%; left:55%;
    background:radial-gradient(circle, rgba(59,125,216,.04) 0%, transparent 65%);
    animation:aurora1 34s ease-in-out infinite reverse;
}

/* Grille géométrique subtile */
.dv-grid {
    position:fixed; inset:0; z-index:0; pointer-events:none;
    background-image:
        linear-gradient(rgba(200,164,74,.028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(200,164,74,.028) 1px, transparent 1px);
    background-size:80px 80px;
    -webkit-mask-image:radial-gradient(ellipse 90% 65% at 50% 20%, #000 20%, transparent 100%);
            mask-image:radial-gradient(ellipse 90% 65% at 50% 20%, #000 20%, transparent 100%);
}

/* Progress bar */
.dv-progress {
    position:fixed; top:0; left:0; right:0; height:2px; z-index:9999;
    background:linear-gradient(90deg, var(--red), var(--gold-2), var(--amber), var(--red));
    background-size:300% auto;
    transform-origin:left; transform:scaleX(0);
    box-shadow:0 0 12px var(--gold-glow);
    animation:goldShimmer 4s linear infinite;
}

/* ════════════════════════════════════════
   LAYOUT
════════════════════════════════════════ */
.dv-wrap {
    max-width:1320px; margin:0 auto;
    padding:5.5rem 3rem 8rem;
    position:relative; z-index:10;
}
@media(max-width:1024px){ .dv-wrap{padding:4.5rem 2rem 6rem;} }
@media(max-width:640px) { .dv-wrap{padding:4rem 1.25rem 5rem;} }

/* ════════════════════════════════════════
   REVEAL
════════════════════════════════════════ */
.rv {
    opacity:0; transform:translateY(42px); filter:blur(5px);
    transition:opacity .92s var(--ease-lux), transform .92s var(--ease-lux), filter .8s;
}
.rv.on { opacity:1; transform:none; filter:none; }
.d1{transition-delay:.05s} .d2{transition-delay:.12s}
.d3{transition-delay:.19s} .d4{transition-delay:.26s} .d5{transition-delay:.33s}

/* ════════════════════════════════════════
   UTILITAIRES TYPOGRAPHIQUES
════════════════════════════════════════ */
.gold-txt {
    background:linear-gradient(90deg, var(--amber) 0%, var(--gold-2) 35%, var(--gold-3) 55%, var(--gold-2) 70%, var(--amber) 100%);
    background-size:300% auto;
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    animation:goldShimmer 5s linear infinite;
}

.dv-rule {
    height:1px;
    background:linear-gradient(to right, transparent, rgba(200,164,74,.35), transparent);
}
.dv-rule--heavy {
    height:1px;
    background:linear-gradient(to right, transparent, rgba(200,164,74,.6) 30%, rgba(200,164,74,.6) 70%, transparent);
}

.dv-eyebrow {
    font-family:var(--f-mono); font-size:.59rem; letter-spacing:.3em; text-transform:uppercase;
    color:var(--gold); display:inline-flex; align-items:center; gap:14px;
}
.dv-eyebrow::before { content:''; width:30px; height:1px; background:var(--gold); flex-shrink:0; opacity:.7; }
html:not(.dark) .dv-eyebrow { color:var(--gold); }

/* ════════════════════════════════════════
   HERO SECTION
════════════════════════════════════════ */
.dv-hero {
    margin-bottom:4rem;
    position:relative;
}

.dv-hero__inner {
    display:flex; align-items:flex-end; justify-content:space-between;
    gap:2rem; flex-wrap:wrap; margin-bottom:3rem;
}

.dv-hero__title-wrap { position:relative; }

/* Grande règle verticale décorative */
.dv-hero__vline {
    position:absolute; left:-2rem; top:.4rem; bottom:.3rem;
    width:1px;
    background:linear-gradient(to bottom, var(--gold), transparent);
    opacity:.4;
}

.dv-hero__title {
    font-family:var(--f-display);
    font-size:clamp(4rem,9.5vw,8.5rem);
    letter-spacing:.03em; line-height:.86;
    color:var(--text); transition:color .35s;
    position:relative;
}

/* Numéro d'article en surimpression */
.dv-hero__art-num {
    position:absolute; top:-.8rem; right:-1rem;
    font-family:var(--f-mono); font-size:.5rem; letter-spacing:.3em;
    color:var(--gold); opacity:.5; text-transform:uppercase;
    writing-mode:vertical-lr; transform:rotate(180deg);
}

.dv-hero__sub {
    font-size:.94rem; color:var(--text-muted); margin-top:1rem;
    font-weight:300; max-width:520px; line-height:1.88;
    font-style:italic;
}

/* CTA button */
.dv-cta {
    display:inline-flex; align-items:center; gap:12px;
    padding:1rem 2.4rem;
    background:linear-gradient(135deg, var(--gold) 0%, #8b6914 60%, var(--gold) 100%);
    background-size:200% auto;
    color:var(--bg-void); border:none; border-radius:2px; cursor:pointer;
    font-family:var(--f-body); font-size:.78rem; font-weight:700;
    letter-spacing:.18em; text-transform:uppercase;
    position:relative; overflow:hidden; text-decoration:none;
    transition:background-position .5s, transform .35s var(--ease-lux), box-shadow .35s;
    box-shadow:0 10px 40px var(--gold-glow);
    white-space:nowrap;
}
.dv-cta::before {
    content:''; position:absolute; top:0; left:-60%; width:40%; height:100%;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.26), transparent);
    transform:skewX(-20deg); animation:shimmerSlide 3.5s ease-in-out infinite;
}
.dv-cta:hover { background-position:right center; transform:translateY(-3px); box-shadow:0 18px 52px var(--gold-glow); }
.dv-cta > * { position:relative; z-index:1; }
.dv-cta-arrow { transition:transform .3s; }
.dv-cta:hover .dv-cta-arrow { transform:translateX(6px); }

/* ════════════════════════════════════════
   STAT CARDS — ÉDITION LUXE
════════════════════════════════════════ */
.dv-stats {
    display:grid; grid-template-columns:repeat(4,1fr); gap:1.2rem;
}
@media(max-width:900px){ .dv-stats{grid-template-columns:repeat(2,1fr);} }
@media(max-width:480px){ .dv-stats{grid-template-columns:1fr 1fr;} }

.dv-stat {
    padding:1.75rem 1.6rem;
    border:1px solid var(--border-2); border-radius:2px;
    background:var(--bg-card);
    position:relative; overflow:hidden;
    transition:transform .42s var(--ease-lux), box-shadow .42s, border-color .3s;
    backdrop-filter:blur(12px);
    cursor:default;
}
html:not(.dark) .dv-stat { box-shadow:0 2px 14px rgba(0,0,0,.06); }
html.dark .dv-stat { box-shadow:0 2px 20px rgba(0,0,0,.4); }

/* Scanline decorative */
.dv-stat::before {
    content:''; position:absolute; left:0; right:0; height:2px;
    background:linear-gradient(90deg, transparent, currentColor, transparent);
    opacity:.25; animation:scanline 4s linear infinite; pointer-events:none;
}
/* Bottom accent */
.dv-stat::after {
    content:''; position:absolute; bottom:0; left:0; right:0; height:2px;
    transform:scaleX(0); transform-origin:left; transition:transform .45s var(--ease-lux);
}
.dv-stat:hover { transform:translateY(-6px); }
html.dark .dv-stat:hover   { box-shadow:0 20px 60px rgba(0,0,0,.6), 0 0 0 1px rgba(200,164,74,.15) inset; }
html:not(.dark) .dv-stat:hover { box-shadow:0 16px 44px rgba(0,0,0,.12); }
.dv-stat:hover::after { transform:scaleX(1); }
.dv-stat:hover::before { opacity:.4; }

.dv-stat[data-a="gold"]  { --sc:var(--gold); }
.dv-stat[data-a="amber"] { --sc:var(--amber-2); }
.dv-stat[data-a="green"] { --sc:var(--green-2); }
.dv-stat[data-a="red"]   { --sc:var(--red); }
.dv-stat[data-a="blue"]  { --sc:var(--blue); }
.dv-stat::before { color:var(--sc, var(--gold)); }
.dv-stat::after  { background:linear-gradient(90deg, transparent, var(--sc, var(--gold)), transparent); }

/* Corner accent */
.dv-stat__corner {
    position:absolute; top:0; right:0;
    width:0; height:0;
    border-style:solid;
    border-width:0 28px 28px 0;
    border-color:transparent var(--sc, var(--gold)) transparent transparent;
    opacity:.18; transition:opacity .35s;
}
.dv-stat:hover .dv-stat__corner { opacity:.35; }

.dv-stat-label {
    font-family:var(--f-mono); font-size:.54rem; letter-spacing:.2em;
    text-transform:uppercase; color:var(--text-muted); margin-bottom:.7rem;
    display:flex; align-items:center; gap:8px;
}
.dv-stat-label::before {
    content:''; width:16px; height:1px; background:var(--sc, var(--gold)); opacity:.5; flex-shrink:0;
}

.dv-stat-value {
    font-family:var(--f-display); font-size:2.6rem; letter-spacing:.04em;
    line-height:1; margin-bottom:.45rem; color:var(--sc, var(--text));
    animation:countIn .7s var(--ease-lux) both;
}
html:not(.dark) .dv-stat-value { color:var(--sc, var(--text)); }

.dv-stat-caption {
    font-size:.72rem; color:var(--text-muted); font-weight:300; line-height:1.4;
}

/* Amount stat — serif + bigger */
.dv-stat--amount .dv-stat-value {
    font-family:var(--f-serif); font-size:2rem; font-weight:700; letter-spacing:-.01em;
}

/* ════════════════════════════════════════
   PANEL CARD
════════════════════════════════════════ */
.dv-panel {
    background:var(--bg-card);
    border:1px solid var(--border-2); border-radius:2px;
    position:relative; overflow:hidden;
    backdrop-filter:blur(12px);
    transition:border-color .4s, background .35s, box-shadow .4s;
}
html:not(.dark) .dv-panel { box-shadow:0 2px 20px rgba(0,0,0,.06), 0 1px 4px rgba(0,0,0,.04); }
html.dark .dv-panel { box-shadow:0 4px 24px rgba(0,0,0,.45); }

/* Top shimmer line */
.dv-panel::before {
    content:''; position:absolute; top:0; left:0; right:0; height:1px;
    background:linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity:0; transition:opacity .45s;
}
.dv-panel.lit::before,
.dv-panel:focus-within::before { opacity:1; }

/* ── PANEL HEAD ── */
.dv-head {
    display:flex; align-items:center; gap:1.4rem;
    padding:1.35rem 2rem;
    border-bottom:1px solid var(--border);
    background:rgba(200,164,74,.02);
    transition:background .3s;
}
html:not(.dark) .dv-head { background:rgba(249,248,244,.9); border-bottom-color:rgba(0,0,0,.07); }

.dv-art {
    font-family:var(--f-mono); font-size:.51rem; letter-spacing:.25em;
    color:var(--gold); text-transform:uppercase; white-space:nowrap;
    display:flex; align-items:center; gap:8px;
}
.dv-art::after { content:''; width:20px; height:1px; background:rgba(200,164,74,.35); }

.dv-icon {
    width:42px; height:42px; flex-shrink:0; border-radius:2px;
    border:1px solid rgba(200,164,74,.22); background:rgba(200,164,74,.05);
    display:flex; align-items:center; justify-content:center;
    color:var(--gold); font-size:.92rem;
    transition:all .42s var(--ease-spring);
}
.dv-head:hover .dv-icon {
    background:var(--gold); color:var(--bg-void); border-color:var(--gold);
    transform:rotate(-7deg) scale(1.14); box-shadow:0 10px 30px var(--gold-glow);
}
html:not(.dark) .dv-icon { border-color:rgba(168,120,30,.3); background:rgba(168,120,30,.06); }

.dv-htitle {
    font-family:var(--f-serif); font-size:1.08rem; font-weight:600;
    color:var(--text); line-height:1.25; transition:color .3s;
}
.dv-hsub {
    font-family:var(--f-mono); font-size:.52rem; letter-spacing:.16em;
    text-transform:uppercase; color:var(--text-muted); margin-top:.22rem;
}

/* ════════════════════════════════════════
   FILTER PILLS — REDESIGNED
════════════════════════════════════════ */
.dv-pills {
    display:flex; gap:.55rem; flex-wrap:wrap;
}
.dv-pill {
    display:inline-flex; align-items:center; gap:7px;
    padding:.52rem 1.15rem; border-radius:999px;
    font-family:var(--f-mono); font-size:.59rem; letter-spacing:.13em; text-transform:uppercase;
    border:1px solid var(--border-2); background:transparent; cursor:pointer;
    color:var(--text-muted);
    position:relative; overflow:hidden;
    transition:all .32s var(--ease-spring);
}
.dv-pill::after {
    content:''; position:absolute; inset:0; border-radius:999px;
    background:var(--gold-pale); opacity:0; transition:opacity .3s;
}
.dv-pill:hover { border-color:rgba(200,164,74,.42); color:var(--gold); }
.dv-pill:hover::after { opacity:1; }
.dv-pill.on {
    background:var(--gold); color:var(--bg-void); border-color:var(--gold);
    font-weight:700; box-shadow:0 4px 20px var(--gold-glow);
}
.dv-pill.on::after { display:none; }
html:not(.dark) .dv-pill { border-color:rgba(0,0,0,.12); }

.dv-pill-dot {
    width:5px; height:5px; border-radius:50%; background:currentColor;
    flex-shrink:0; transition:all .3s;
}
.dv-pill:not(.on) .dv-pill-dot { animation:pulseDot 2.2s ease infinite; }

/* ════════════════════════════════════════
   INPUTS
════════════════════════════════════════ */
.dv-input, .dv-select {
    padding:.88rem 1.2rem;
    background:var(--bg-surface); border:1px solid var(--border-2); border-radius:2px;
    color:var(--text); font-family:var(--f-body); font-size:.9rem;
    outline:none; appearance:none; -webkit-appearance:none;
    transition:all .32s var(--ease-lux);
    width:100%;
}
.dv-input::placeholder { color:var(--text-muted); font-weight:300; }
html:not(.dark) .dv-input,
html:not(.dark) .dv-select {
    background:#fff; border-color:rgba(0,0,0,.14); color:#0d0e14;
    box-shadow:0 1px 4px rgba(0,0,0,.05);
}
.dv-input:focus, .dv-select:focus {
    border-color:rgba(200,164,74,.7); background:rgba(200,164,74,.03);
    box-shadow:0 0 0 3px rgba(200,164,74,.10); transform:translateY(-1px);
}
html:not(.dark) .dv-input:focus { background:#fffef8; box-shadow:0 0 0 3px rgba(168,120,30,.12); border-color:var(--gold); }

/* Search wrapper with icon */
.dv-search-wrap {
    position:relative; flex:1;
}
.dv-search-ico {
    position:absolute; left:1rem; top:50%; transform:translateY(-50%);
    color:var(--text-muted); font-size:.78rem; pointer-events:none;
    transition:color .3s;
}
.dv-search-wrap:focus-within .dv-search-ico { color:var(--gold); }
.dv-search-wrap .dv-input { padding-left:2.85rem; }

/* Select wrapper */
.dv-select-w { position:relative; }
.dv-select-w::after {
    content:''; position:absolute; right:1.05rem; top:50%;
    width:6px; height:6px;
    border-right:1.5px solid var(--gold); border-bottom:1.5px solid var(--gold);
    transform:translateY(-72%) rotate(45deg); pointer-events:none;
}
html:not(.dark) .dv-select-w::after { border-color:var(--gold); }
.dv-select { padding-right:2.8rem; cursor:pointer; }
html.dark  .dv-select option { background:#0a0b10; color:#f0efe8; }
html:not(.dark) .dv-select option { background:#fff; color:#0d0e14; }

/* Search button */
.dv-search-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:8px;
    padding:.88rem 1.5rem; background:var(--gold); color:var(--bg-void);
    border:none; border-radius:2px; cursor:pointer;
    font-family:var(--f-mono); font-size:.62rem; letter-spacing:.16em; text-transform:uppercase;
    font-weight:500; white-space:nowrap;
    position:relative; overflow:hidden;
    transition:transform .35s var(--ease-lux), box-shadow .35s;
    box-shadow:0 6px 24px var(--gold-glow);
}
.dv-search-btn::before {
    content:''; position:absolute; top:0; left:-60%; width:40%; height:100%;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.24), transparent);
    transform:skewX(-20deg); animation:shimmerSlide 3.5s ease-in-out infinite;
}
.dv-search-btn > * { position:relative; z-index:1; }
.dv-search-btn:hover { transform:translateY(-2px); box-shadow:0 12px 36px var(--gold-glow); }

/* ════════════════════════════════════════
   TABLE — VERSION ÉLABORÉE
════════════════════════════════════════ */
.dv-tscroll {
    overflow-x:auto; -webkit-overflow-scrolling:touch;
}
.dv-tscroll::-webkit-scrollbar { height:3px; }
.dv-tscroll::-webkit-scrollbar-track { background:rgba(200,164,74,.04); }
.dv-tscroll::-webkit-scrollbar-thumb { background:linear-gradient(90deg, var(--gold), var(--amber)); border-radius:2px; }

.dv-tbl { width:100%; border-collapse:collapse; min-width:960px; }

.dv-tbl thead { position:relative; }
.dv-tbl thead tr {
    border-bottom:1px solid rgba(200,164,74,.14);
}
html:not(.dark) .dv-tbl thead tr { border-bottom-color:rgba(0,0,0,.08); background:rgba(249,248,244,.9); }

.dv-tbl th {
    padding:1.1rem 1.5rem; text-align:left;
    font-family:var(--f-mono); font-size:.56rem; letter-spacing:.2em; text-transform:uppercase;
    color:var(--gold); font-weight:500; white-space:nowrap;
    user-select:none;
}
html:not(.dark) .dv-tbl th { color:var(--gold); }

/* Numéro de ligne en marqueur latéral */
.dv-tbl tbody { counter-reset:row; }
.dv-tbl tbody tr {
    border-bottom:1px solid var(--border);
    transition:background .22s;
    position:relative;
    counter-increment:row;
}
.dv-tbl tbody tr:last-child { border-bottom:none; }
.dv-tbl tbody tr:hover { background:rgba(200,164,74,.025); }
html:not(.dark) .dv-tbl tbody tr { border-bottom-color:rgba(0,0,0,.055); }
html:not(.dark) .dv-tbl tbody tr:hover { background:rgba(200,164,74,.035); }

/* Highlight row */
.dv-tbl tbody tr.hl {
    background:rgba(200,164,74,.055) !important;
    border-left:2px solid var(--gold);
    animation:rowFlash 2s var(--ease-lux) both;
}
.dv-tbl tbody tr.hl:hover { background:rgba(200,164,74,.07) !important; }

.dv-tbl td {
    padding:1.05rem 1.5rem; vertical-align:middle;
    color:var(--text-sub); font-size:.88rem; transition:color .3s;
}
html:not(.dark) .dv-tbl td { color:#333750; }

/* ── CELLULE CLIENT ── */
.dv-client { display:flex; align-items:center; gap:.88rem; }

.dv-avatar {
    width:38px; height:38px; flex-shrink:0; border-radius:2px;
    border:1px solid rgba(200,164,74,.22); background:rgba(200,164,74,.07);
    display:flex; align-items:center; justify-content:center;
    font-family:var(--f-display); font-size:1.15rem; letter-spacing:.04em;
    color:var(--gold); transition:all .38s var(--ease-spring);
    position:relative; overflow:hidden;
}
.dv-avatar::after {
    content:''; position:absolute; inset:0;
    background:var(--gold); opacity:0; transition:opacity .3s;
}
html:not(.dark) .dv-avatar { background:rgba(168,120,30,.08); border-color:rgba(168,120,30,.25); }
.dv-tbl tbody tr:hover .dv-avatar { color:var(--bg-void); }
.dv-tbl tbody tr:hover .dv-avatar::after { opacity:1; }
.dv-avatar > * { position:relative; z-index:1; }

.dv-cname {
    font-family:var(--f-serif); font-size:1rem; font-weight:600;
    color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    max-width:148px; display:block; transition:color .3s;
}
html:not(.dark) .dv-cname { color:#0d0e14; }
.dv-tbl tbody tr:hover .dv-cname { color:var(--gold); }

.dv-cemail {
    font-family:var(--f-mono); font-size:.6rem; letter-spacing:.05em;
    color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    max-width:148px; display:block; margin-top:.08rem;
}

/* ── CELLULE VÉHICULE ── */
.dv-vehicle {
    display:inline-flex; align-items:center; gap:.7rem;
    padding:.42rem .9rem;
    border:1px solid rgba(200,164,74,.16); border-radius:2px;
    background:rgba(200,164,74,.035);
    transition:border-color .3s, background .3s;
    position:relative; overflow:hidden;
}
.dv-vehicle::before {
    content:''; position:absolute; top:0; left:0; bottom:0; width:2px;
    background:linear-gradient(to bottom, var(--gold), transparent);
    opacity:0; transition:opacity .3s;
}
html:not(.dark) .dv-vehicle { border-color:rgba(168,120,30,.2); background:rgba(168,120,30,.05); }
.dv-tbl tbody tr:hover .dv-vehicle { border-color:rgba(200,164,74,.42); background:rgba(200,164,74,.06); }
.dv-tbl tbody tr:hover .dv-vehicle::before { opacity:1; }

.dv-vbrand {
    font-family:var(--f-serif); font-size:.94rem; font-weight:600;
    color:var(--text); white-space:nowrap; transition:color .3s;
}
html:not(.dark) .dv-vbrand { color:#0d0e14; }
.dv-vmodel {
    font-family:var(--f-mono); font-size:.59rem; letter-spacing:.07em; color:var(--text-muted);
}

/* ── CELLULE PÉRIODE ── */
.dv-period {
    font-family:var(--f-mono); font-size:.72rem; letter-spacing:.06em; line-height:1.75;
}
.dv-pdate { color:var(--text); font-weight:500; }
html:not(.dark) .dv-pdate { color:#0d0e14; }
.dv-parrow { color:var(--text-muted); font-size:.58rem; margin:0 3px; }
.dv-pdur {
    color:var(--text-muted); font-size:.6rem;
    display:inline-flex; align-items:center; gap:5px;
}
.dv-pdur::before { content:''; width:8px; height:1px; background:rgba(200,164,74,.4); }

/* ── CELLULE MONTANT ── */
.dv-amount { text-align:right; }
.dv-aval {
    font-family:var(--f-display); font-size:1.45rem; letter-spacing:.04em;
    color:var(--gold); line-height:1; display:block;
    transition:color .3s;
}
html:not(.dark) .dv-aval { color:var(--gold); }
.dv-tbl tbody tr:hover .dv-aval { color:var(--gold-2); }
.dv-acur {
    font-family:var(--f-mono); font-size:.54rem; letter-spacing:.1em;
    color:var(--text-muted); display:block; margin-top:.18rem;
}

/* ════════════════════════════════════════
   BADGES DE STATUT
════════════════════════════════════════ */
.dv-badge {
    display:inline-flex; align-items:center; gap:7px;
    padding:5px 13px; border-radius:999px;
    font-family:var(--f-mono); font-size:.59rem; letter-spacing:.1em; text-transform:uppercase;
    border:1px solid; white-space:nowrap;
    position:relative; overflow:hidden;
    transition:transform .3s;
}
.dv-badge:hover { transform:scale(1.04); }

.dv-bdot {
    width:5px; height:5px; border-radius:50%; background:currentColor;
    animation:pulseDot 2.4s ease infinite; flex-shrink:0;
}

.dv-badge.pending  { color:var(--amber-2); background:rgba(233,151,10,.09); border-color:rgba(233,151,10,.32); }
.dv-badge.accepted { color:var(--green-2); background:rgba(61,186,142,.09); border-color:rgba(61,186,142,.32); }
.dv-badge.rejected { color:var(--red);    background:var(--red-dim);        border-color:rgba(184,34,56,.28); }
.dv-badge.converted{ color:var(--blue);   background:var(--blue-dim);       border-color:rgba(59,125,216,.28); }
.dv-badge.rejected .dv-bdot,
.dv-badge.converted .dv-bdot { animation:none; }

html:not(.dark) .dv-badge.pending  { color:#c97c09; background:rgba(201,124,9,.08); border-color:rgba(201,124,9,.28); }
html:not(.dark) .dv-badge.accepted { color:#2a9d75; background:rgba(42,157,117,.08); border-color:rgba(42,157,117,.28); }
html:not(.dark) .dv-badge.rejected { color:#c0392b; background:rgba(192,57,43,.08); border-color:rgba(192,57,43,.25); }
html:not(.dark) .dv-badge.converted{ color:#2563eb; background:rgba(37,99,235,.08); border-color:rgba(37,99,235,.25); }

/* ════════════════════════════════════════
   DROPDOWN ACTIONS — LUXE
════════════════════════════════════════ */
.dv-dw { position:relative; display:inline-block; }

.dv-dbtn {
    width:34px; height:34px; border-radius:2px;
    border:1px solid rgba(200,164,74,.2); background:rgba(200,164,74,.05);
    display:flex; align-items:center; justify-content:center;
    color:var(--gold); font-size:.8rem; cursor:pointer;
    transition:all .35s var(--ease-spring);
}
html:not(.dark) .dv-dbtn { border-color:rgba(168,120,30,.28); background:rgba(168,120,30,.06); }
.dv-dbtn:hover {
    background:var(--gold); color:var(--bg-void); border-color:var(--gold);
    transform:rotate(90deg) scale(1.1);
    box-shadow:0 6px 20px var(--gold-glow);
}

.dv-dmenu {
    position:absolute; right:0; top:calc(100% + 8px);
    min-width:220px; z-index:50;
    background:var(--bg-deep); border:1px solid var(--border-2);
    border-radius:2px; overflow:hidden;
    box-shadow:0 28px 80px rgba(0,0,0,.65), 0 0 0 1px rgba(200,164,74,.06) inset;
    display:none;
}
html:not(.dark) .dv-dmenu {
    background:#fff; border-color:rgba(0,0,0,.12);
    box-shadow:0 16px 48px rgba(0,0,0,.16);
}
.dv-dmenu.open { display:block; animation:scaleIn .2s var(--ease-spring) both; }

/* Gold top rule */
.dv-dmenu::before {
    content:''; display:block; height:1px;
    background:linear-gradient(90deg, transparent, var(--gold), transparent);
}
/* Subtle gradient bg */
.dv-dmenu::after {
    content:''; position:absolute; top:0; right:0; bottom:0; left:0;
    background:radial-gradient(ellipse 80% 50% at 50% 0%, rgba(200,164,74,.04), transparent);
    pointer-events:none; z-index:-1;
}

.dv-dmhead {
    padding:.75rem 1.1rem;
    display:flex; align-items:center; justify-content:space-between;
    border-bottom:1px solid var(--border);
}
.dv-dmhead-title {
    font-family:var(--f-mono); font-size:.57rem; letter-spacing:.2em;
    text-transform:uppercase; color:var(--text-muted);
}
.dv-dmhead-close {
    width:22px; height:22px; display:flex; align-items:center; justify-content:center;
    color:var(--text-muted); cursor:pointer; border:none; background:none; border-radius:2px;
    transition:all .2s;
}
.dv-dmhead-close:hover { color:var(--text); background:rgba(200,164,74,.08); }

.dv-ditem {
    display:flex; align-items:center; gap:.85rem;
    padding:.8rem 1.1rem;
    font-size:.8rem; color:var(--text-sub);
    text-decoration:none; background:none; border:none;
    cursor:pointer; width:100%; text-align:left;
    border-left:2px solid transparent;
    transition:all .22s var(--ease-lux);
    position:relative; overflow:hidden;
}
html:not(.dark) .dv-ditem { color:#3a3f52; }
.dv-ditem::before {
    content:''; position:absolute; left:0; top:0; bottom:0; width:0;
    background:rgba(200,164,74,.06); transition:width .3s;
}
.dv-ditem:hover { border-left-color:var(--gold); color:var(--text); padding-left:1.4rem; }
.dv-ditem:hover::before { width:100%; }
html:not(.dark) .dv-ditem:hover { color:#0d0e14; }
.dv-ditem i { width:15px; text-align:center; flex-shrink:0; position:relative; z-index:1; }
.dv-ditem span { position:relative; z-index:1; }
.dv-ditem.del { color:var(--red); }
.dv-ditem.del:hover { background:rgba(184,34,56,.06); border-left-color:var(--red); }
.dv-dsep { height:1px; background:var(--border); margin:4px 0; }

/* ════════════════════════════════════════
   TOAST — NOTIFICATION
════════════════════════════════════════ */
.dv-toast {
    position:fixed; top:2rem; right:2rem; z-index:9998;
    min-width:310px; max-width:440px;
    background:var(--bg-deep); border:1px solid rgba(200,164,74,.3);
    border-radius:2px; overflow:hidden;
    box-shadow:0 28px 80px rgba(0,0,0,.55);
    animation:toastIn .42s var(--ease-spring) both;
}
html:not(.dark) .dv-toast { background:#fff; border-color:rgba(168,120,30,.32); box-shadow:0 12px 44px rgba(0,0,0,.16); }

/* Progress bar dans le toast */
.dv-toast::before {
    content:''; display:block; height:2px;
    background:linear-gradient(90deg, var(--green-2), var(--gold), var(--amber));
    background-size:300% auto; animation:goldShimmer 3s linear infinite;
}
.dv-toast-body {
    display:flex; align-items:flex-start; gap:.95rem;
    padding:1.1rem 1.4rem;
}
.dv-toast-ic {
    width:32px; height:32px; flex-shrink:0; border-radius:2px;
    background:rgba(61,186,142,.11); border:1px solid rgba(61,186,142,.28);
    display:flex; align-items:center; justify-content:center;
    color:var(--green-2); font-size:.88rem;
}
.dv-toast-txt { flex:1; min-width:0; }
.dv-toast-txt p { font-size:.82rem; color:var(--text); line-height:1.55; }
.dv-toast-txt p + p { font-size:.75rem; color:var(--text-muted); margin-top:.28rem; }
html:not(.dark) .dv-toast-txt p { color:#0d0e14; }
.dv-toast-x {
    color:var(--text-muted); cursor:pointer; border:none; background:none;
    font-size:.78rem; padding:3px; transition:all .2s; flex-shrink:0; border-radius:2px;
}
.dv-toast-x:hover { color:var(--text); background:rgba(200,164,74,.08); }

/* Toast countdown bar */
.dv-toast-countdown {
    height:2px; background:rgba(200,164,74,.2); position:relative; overflow:hidden;
}
.dv-toast-countdown::after {
    content:''; position:absolute; left:0; top:0; bottom:0;
    background:rgba(200,164,74,.4);
    animation:dvCountdown 6s linear forwards;
}
@keyframes dvCountdown { from{width:100%} to{width:0} }

/* ════════════════════════════════════════
   ÉTAT VIDE
════════════════════════════════════════ */
.dv-empty {
    display:flex; flex-direction:column; align-items:center;
    padding:5rem 2rem; gap:1.25rem; text-align:center;
}
.dv-empty-ic {
    width:68px; height:68px; border-radius:2px;
    border:1px solid var(--border-2); background:rgba(200,164,74,.04);
    display:flex; align-items:center; justify-content:center;
    font-size:1.8rem; color:var(--gold); opacity:.38;
}
.dv-empty-txt {
    font-family:var(--f-mono); font-size:.78rem; letter-spacing:.1em; color:var(--text-muted);
}

/* ════════════════════════════════════════
   RESPONSIVE
════════════════════════════════════════ */
@media(max-width:640px){
    .dv-stats { grid-template-columns:1fr 1fr; gap:.9rem; }
    .dv-stat-value { font-size:2rem; }
    .dv-hero__title { font-size:clamp(3.2rem,13vw,5rem); }
    .dv-progress { display:none; }
    .dv-controls-grid { grid-template-columns:1fr !important; }
    .dv-select-w { grid-column:1/-1 !important; }
}
</style>

<!-- Overlays fixes -->
<div class="dv-noise" aria-hidden="true"></div>
<div class="dv-progress" id="dv-prog"></div>

<div class="dv">
    <!-- Atmosphère -->
    <div class="dv-aurora" aria-hidden="true">
        <div class="dv-orb dv-orb-1"></div>
        <div class="dv-orb dv-orb-2"></div>
        <div class="dv-orb dv-orb-3"></div>
    </div>
    <div class="dv-grid" aria-hidden="true"></div>

<div class="dv-wrap">

    {{-- ══════════════ TOAST ══════════════ --}}
    @if(session('success') || session('info'))
    <div class="dv-toast" id="dv-toast">
        <div class="dv-toast-body">
            <div class="dv-toast-ic"><i class="fas fa-check"></i></div>
            <div class="dv-toast-txt">
                <p>{{ session('success') ?? __('devis.quote_created') }}</p>
                @if(session('info'))<p>{!! session('info') !!}</p>@endif
            </div>
            <button class="dv-toast-x" onclick="document.getElementById('dv-toast').remove()" aria-label="Fermer">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="dv-toast-countdown"></div>
    </div>
    @endif

    {{-- ══════════════ HERO ══════════════ --}}
    <header class="dv-hero rv">

        <div class="dv-hero__inner">
            <div class="dv-hero__title-wrap">
                <div class="dv-hero__vline"></div>

                <div style="margin-bottom:1.4rem">
                    <span class="dv-eyebrow">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--gold);animation:pulseDot 2.2s ease infinite;display:inline-block;flex-shrink:0;margin-right:-4px"></span>
                        AE-Fagaru &nbsp;·&nbsp; Devis &amp; Propositions
                    </span>
                </div>

                <h1 class="dv-hero__title">
                    <span class="gold-txt">{{ __('devis.page_title') }}</span>
                </h1>
                <div class="dv-hero__art-num">Art. I — Catalogue</div>

                <p class="dv-hero__sub">
                    Gérez, suivez et convertissez vos devis en contrats de location
                </p>
            </div>

            <a href="{{ route('devis.create') }}" class="dv-cta rv d2">
                <i class="fas fa-plus"></i>
                <span>{{ __('devis.new_quote') }}</span>
                <i class="fas fa-arrow-right dv-cta-arrow"></i>
            </a>
        </div>

        {{-- Stats ──────────────────── --}}
        <div class="dv-stats rv d1">

            <div class="dv-stat" data-a="gold">
                <div class="dv-stat__corner"></div>
                <div class="dv-stat-label">Total</div>
                <div class="dv-stat-value gold-txt">{{ $stats['total'] }}</div>
                <div class="dv-stat-caption">Devis créés</div>
            </div>

            <div class="dv-stat" data-a="amber">
                <div class="dv-stat__corner"></div>
                <div class="dv-stat-label">En attente</div>
                <div class="dv-stat-value">{{ $stats['pending'] }}</div>
                <div class="dv-stat-caption">À valider</div>
            </div>

            <div class="dv-stat" data-a="green">
                <div class="dv-stat__corner"></div>
                <div class="dv-stat-label">Acceptés</div>
                <div class="dv-stat-value">{{ $stats['accepted'] }}</div>
                <div class="dv-stat-caption">Validés &amp; confirmés</div>
            </div>

            <div class="dv-stat dv-stat--amount" data-a="gold">
                <div class="dv-stat__corner"></div>
                <div class="dv-stat-label">Montant total</div>
                <div class="dv-stat-value">{{ number_format($stats['totalAmount']/1000,0) }}<span style="font-family:var(--f-mono);font-size:1rem;opacity:.55">k</span></div>
                <div class="dv-stat-caption">FCFA engagés</div>
            </div>

        </div>

        <div style="margin-top:2.75rem" class="dv-rule--heavy"></div>
    </header>

    {{-- ══════════════ CONTROLS ══════════════ --}}
    <div class="dv-panel lit rv d2" style="margin-bottom:1.5rem">
        <div class="dv-head">
            <span class="dv-art">Contrôle</span>
            <div class="dv-icon"><i class="fas fa-sliders"></i></div>
            <div>
                <div class="dv-htitle">Filtres &amp; Recherche</div>
                <div class="dv-hsub">Statut · Tri · Mot-clé</div>
            </div>
        </div>

        <div style="padding:1.5rem 2rem">

            {{-- Pills --}}
            <div class="dv-pills" style="margin-bottom:1.4rem">
                <button class="dv-pill on" onclick="dvFilter('all',this)" type="button">
                    <i class="fas fa-table-list" style="font-size:.6rem"></i>
                    Tous ({{ $stats['total'] }})
                </button>
                <button class="dv-pill" onclick="dvFilter('pending',this)" type="button">
                    <span class="dv-pill-dot" style="color:var(--amber-2)"></span>
                    En attente ({{ $stats['pending'] }})
                </button>
                <button class="dv-pill" onclick="dvFilter('accepted',this)" type="button">
                    <span class="dv-pill-dot" style="color:var(--green-2)"></span>
                    Acceptés ({{ $stats['accepted'] }})
                </button>
                <button class="dv-pill" onclick="dvFilter('rejected',this)" type="button">
                    <span class="dv-pill-dot" style="color:var(--red)"></span>
                    Refusés ({{ $stats['rejected'] }})
                </button>
                <button class="dv-pill" onclick="dvFilter('converted',this)" type="button">
                    <span class="dv-pill-dot" style="color:var(--blue)"></span>
                    Convertis ({{ $stats['converted'] }})
                </button>
            </div>

            {{-- Search + Sort --}}
            <div class="dv-controls-grid" style="display:grid;grid-template-columns:1fr auto auto;gap:.8rem;align-items:center">
                <form method="GET" action="" style="display:contents">
                    <div class="dv-search-wrap">
                        <i class="fas fa-search dv-search-ico"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ __('devis.search_placeholder') ?? 'Chercher client, véhicule…' }}"
                               class="dv-input">
                    </div>
                    <button type="submit" class="dv-search-btn">
                        <i class="fas fa-search"></i>
                        <span>Chercher</span>
                    </button>
                </form>

                <div class="dv-select-w" style="min-width:190px">
                    <select name="sort" class="dv-select"
                            onchange="window.location.href=this.value || window.location.pathname">
                        <option value="">— Trier —</option>
                        <option value="?sort=recent"      {{ request('sort')==='recent'      ?'selected':'' }}>Plus récent</option>
                        <option value="?sort=oldest"      {{ request('sort')==='oldest'      ?'selected':'' }}>Plus ancien</option>
                        <option value="?sort=amount_high" {{ request('sort')==='amount_high' ?'selected':'' }}>Montant ↓</option>
                        <option value="?sort=amount_low"  {{ request('sort')==='amount_low'  ?'selected':'' }}>Montant ↑</option>
                    </select>
                </div>
            </div>

        </div>
    </div>

    {{-- ══════════════ TABLE ══════════════ --}}
    <div class="dv-panel rv d3">
        <div class="dv-head">
            <span class="dv-art">Art. I</span>
            <div class="dv-icon"><i class="fas fa-file-invoice"></i></div>
            <div style="flex:1">
                <div class="dv-htitle">{{ __('devis.quotes_list') }}</div>
                <div class="dv-hsub">{{ $stats['total'] }} enregistrement{{ $stats['total']>1?'s':'' }}</div>
            </div>
            {{-- Petit compteur live --}}
            <span id="dv-count" style="font-family:var(--f-mono);font-size:.58rem;letter-spacing:.16em;color:var(--text-muted);padding:.35rem .8rem;border:1px solid var(--border-2);border-radius:999px">
                <i class="fas fa-circle-dot" style="color:var(--green-2);font-size:.5rem;margin-right:5px;animation:pulseDot 2s ease infinite"></i>
                Live
            </span>
        </div>

        <div class="dv-tscroll">
            <table class="dv-tbl">
                <thead>
                    <tr>
                        <th style="min-width:195px">{{ __('devis.client') }}</th>
                        <th style="min-width:155px">{{ __('devis.vehicle') }}</th>
                        <th style="min-width:140px">{{ __('devis.period') }}</th>
                        <th style="min-width:130px;text-align:right">{{ __('devis.amount') }}</th>
                        <th style="min-width:126px">{{ __('devis.status') }}</th>
                        <th style="min-width:70px;text-align:center">{{ __('devis.actions') }}</th>
                    </tr>
                </thead>
                <tbody id="dv-tbody">

                @forelse($devis as $d)
                @php
                    $rowStatus = $d->contrat ? 'converted'
                        : ($d->statut==='accepté' ? 'accepted'
                        : ($d->statut==='refusé'  ? 'rejected' : 'pending'));

                    if($d->contrat)                 { $bc='converted'; $blabel=__('devis.converted')??'Converti'; }
                    elseif($d->statut==='accepté')  { $bc='accepted';  $blabel=__('devis.accepted')??'Accepté'; }
                    elseif($d->statut==='refusé')   { $bc='rejected';  $blabel=__('devis.rejected')??'Refusé'; }
                    else                            { $bc='pending';   $blabel=__('devis.pending')??'En attente'; }

                    $user          = auth()->user();
                    $isAdmin       = $user && ($user->is_admin || $user->is_super_admin || $user->is_admin_principal);
                    $isClientOwner = $user && $user->client && $user->client->id === $d->client_id;
                    $days = \Carbon\Carbon::parse($d->date_debut)->diffInDays(\Carbon\Carbon::parse($d->date_fin)) + 1;
                  
                @endphp
                <tr id="devis-{{ $d->id }}"
                    data-status="{{ $rowStatus }}"
                    class="{{ $highlightId == $d->id ? 'hl' : '' }}">

                    {{-- CLIENT --}}
                    <td>
                        <div class="dv-client">
                            <div class="dv-avatar">
                                <span>{{ strtoupper(substr($d->client->nom ?? '?', 0, 1)) }}</span>
                            </div>
                            <div>
                                <span class="dv-cname">{{ $d->client->nom ?? '—' }}</span>
                                <span class="dv-cemail">{{ $d->client->email ?? '' }}</span>
                            </div>
                        </div>
                    </td>

                    {{-- VEHICLE --}}
                    <td>
                        <div class="dv-vehicle">
                            <div>
                                <div class="dv-vbrand">{{ $d->voiture->marque ?? '—' }}</div>
                                <div class="dv-vmodel">{{ Str::limit($d->voiture->modele ?? '', 16) }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- PERIOD --}}
                    <td>
                        <div class="dv-period">
                            <div class="dv-pdate">
                                {{ \Carbon\Carbon::parse($d->date_debut)->format('d/m/Y') }}
                                <span class="dv-parrow">→</span>
                                {{ \Carbon\Carbon::parse($d->date_fin)->format('d/m/Y') }}
                            </div>
                            <div class="dv-pdur">{{ $days }} jour{{ $days > 1 ? 's' : '' }}</div>
                        </div>
                    </td>

                    {{-- AMOUNT --}}
                    <td>
                        <div class="dv-amount">
                            <span class="dv-aval">{{ number_format($d->montant_total,0,',',' ') }}</span>
                            <span class="dv-acur">FCFA</span>
                        </div>
                    </td>

                    {{-- STATUS --}}
                    <td>
                        <span class="dv-badge {{ $bc }}">
                            <span class="dv-bdot"></span>
                            {{ $blabel }}
                        </span>
                    </td>

                    {{-- ACTIONS --}}
                    <td style="text-align:center">
                        <div class="dv-dw">
                            <button class="dv-dbtn" onclick="tDvDrop(this)" type="button" aria-label="Actions">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="dv-dmenu">
                                <div class="dv-dmhead">
                                    <span class="dv-dmhead-title">Actions</span>
                                    <button class="dv-dmhead-close" onclick="this.closest('.dv-dmenu').classList.remove('open')" type="button">
                                        <i class="fas fa-times" style="font-size:.68rem"></i>
                                    </button>
                                </div>

                                <a href="{{ route('devis.show', $d->id) }}" class="dv-ditem">
                                    <i class="fas fa-eye" style="color:var(--blue)"></i>
                                    <span>Voir les détails</span>
                                </a>

                                @if($isAdmin && $d->statut === 'en_attente')
                                <form action="{{ route('devis.accept', $d->id) }}" method="POST" style="margin:0">
                                    @csrf
                                    <button type="submit" class="dv-ditem">
                                        <i class="fas fa-check" style="color:var(--green-2)"></i>
                                        <span>Accepter</span>
                                    </button>
                                </form>
                                <form action="{{ route('devis.reject', $d->id) }}" method="POST" style="margin:0">
                                    @csrf
                                    <button type="submit" class="dv-ditem">
                                        <i class="fas fa-ban" style="color:var(--red)"></i>
                                        <span>Refuser</span>
                                    </button>
                                </form>
                                @endif

                                @if($d->statut === 'accepté' && !$d->contrat && $isClientOwner)
                                <form action="{{ route('devis.convert', $d->id) }}" method="POST" style="margin:0">
                                    @csrf
                                    <button type="submit" class="dv-ditem">
                                        <i class="fas fa-file-signature" style="color:var(--gold)"></i>
                                        <span>Convertir en contrat</span>
                                    </button>
                                </form>
                                @endif

                                @if($d->contrat)
                                <a href="{{ route('contrats.show', $d->contrat->id) }}" class="dv-ditem">
                                    <i class="fas fa-file-contract" style="color:var(--blue)"></i>
                                    <span>Voir le contrat</span>
                                </a>
                                @endif

                                @if($user && ($user->is_super_admin || $user->is_admin_principal))
                                <div class="dv-dsep"></div>
                                <form action="{{ route('devis.destroy', $d->id) }}" method="POST"
                                      onsubmit="return confirm('{{ __('devis.confirm_delete') ?? 'Supprimer ce devis ?' }}')" style="margin:0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dv-ditem del">
                                        <i class="fas fa-trash-alt"></i>
                                        <span>Supprimer</span>
                                    </button>
                                </form>
                                @endif

                            </div>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="dv-empty">
                            <div class="dv-empty-ic"><i class="fas fa-file-invoice"></i></div>
                            <p class="dv-empty-txt">Aucun devis — créez votre premier</p>
                            <a href="{{ route('devis.create') }}" class="dv-cta" style="margin-top:.6rem">
                                <i class="fas fa-plus"></i>
                                <span>Nouveau devis</span>
                                <i class="fas fa-arrow-right dv-cta-arrow"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Signature --}}
    <div style="text-align:center;margin-top:4.5rem" class="rv d4">
        <div class="dv-rule" style="margin-bottom:1.6rem"></div>
        <div style="display:flex;align-items:center;justify-content:center;gap:1.5rem;flex-wrap:wrap">
            <p style="font-family:var(--f-mono);font-size:.52rem;letter-spacing:.25em;text-transform:uppercase;color:var(--text-muted)">
                AE-Fagaru &nbsp;·&nbsp; Devis &amp; Contrats &nbsp;·&nbsp; Dakar, Sénégal &nbsp;·&nbsp; {{ date('Y') }}
            </p>
        </div>
    </div>

</div>
</div>

<script>
/* ── Barre de progression ── */
const dvProg = document.getElementById('dv-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    dvProg.style.transform = `scaleX(${h.scrollTop / (h.scrollHeight - h.clientHeight) || 0})`;
}, { passive: true });

/* ── Reveal observer ── */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if(e.isIntersecting) el.classList.add('on'); }, { threshold:.07 }).observe(el);
});

/* ── Dropdown ── */
function tDvDrop(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.dv-dmenu').forEach(m => m.classList.remove('open'));
    if(!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if(!e.target.closest('.dv-dw'))
        document.querySelectorAll('.dv-dmenu').forEach(m => m.classList.remove('open'));
});
document.addEventListener('keydown', e => {
    if(e.key === 'Escape')
        document.querySelectorAll('.dv-dmenu').forEach(m => m.classList.remove('open'));
});

/* ── Filter pills ── */
function dvFilter(status, btn) {
    document.querySelectorAll('.dv-pill').forEach(p => p.classList.remove('on'));
    btn.classList.add('on');
    let count = 0;
    document.querySelectorAll('#dv-tbody tr').forEach(row => {
        const show = status === 'all' || row.dataset.status === status;
        row.style.display = show ? '' : 'none';
        if(show) count++;
    });
    // Mettre à jour le compteur
    const countEl = document.getElementById('dv-count');
    if(countEl) {
        const num = status === 'all' ? {{ $stats['total'] }} : count;
        countEl.innerHTML = `<i class="fas fa-circle-dot" style="color:var(--green-2);font-size:.5rem;margin-right:5px;animation:pulseDot 2s ease infinite"></i>${num} résultat${num>1?'s':''}`;
    }
}

/* ── Highlight scroll ── */
@if($highlightId)
document.addEventListener('DOMContentLoaded', () => {
    const row = document.getElementById('devis-{{ $highlightId }}');
    if(row) setTimeout(() => row.scrollIntoView({ behavior:'smooth', block:'center' }), 350);
});
@endif

/* ── Toast auto-close ── */
const toast = document.getElementById('dv-toast');
if(toast) setTimeout(() => { toast.style.opacity='0'; toast.style.transform='translateX(20px)'; toast.style.transition='all .4s ease'; setTimeout(() => toast.remove(), 400); }, 6000);

/* ── Noise resync ── */
new MutationObserver(() => {
    const n = document.querySelector('.dv-noise');
    if(n) { n.style.display='none'; requestAnimationFrame(() => n.style.display=''); }
}).observe(document.documentElement, { attributes:true, attributeFilter:['class'] });
</script>
@endsection
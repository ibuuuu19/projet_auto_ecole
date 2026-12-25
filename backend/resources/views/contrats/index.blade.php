@extends('layouts.app')

@section('title', __('contrats.index_title'))

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    use Illuminate\Support\Str;
    $pdfEnCours = $contrats->contains(fn($c) => $c->contenu_ia && !$c->pdf_path);
@endphp

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CONTRATS INDEX v3 — AE-FAGARU PRESTIGE
   Fraunces · Inter · JetBrains Mono · Or Champagne
   ✔ Tableau 7 colonnes compact + mode cartes responsive
═══════════════════════════════════════════════════════════════ */

:root {
    --void:      #0a0a0f;
    --abyss:     #12121a;
    --carbon:    #1a1a24;
    --surface:   #232330;
    --surface2:  #2d2d3d;
    --veil:      rgba(255,255,255,.04);
    --veil2:     rgba(255,255,255,.08);
    --seam:      rgba(255,255,255,.08);

    --text:      #f5f5f7;
    --text-2:    #a8a8b3;
    --text-3:    #6b6b78;
    --text-4:    #4a4a57;

    --gold:      #d4af37;
    --gold-l:    #f4d03f;
    --gold-d:    #b8941f;
    --gold-glow: rgba(212,175,55,.2);
    --gold-dim:  rgba(212,175,55,.08);

    --red:       #c0253b;
    --red-dim:   rgba(192,37,59,.12);
    --green:     #10b981;
    --green-dim: rgba(16,185,129,.12);
    --blue:      #3b82f6;
    --blue-dim:  rgba(59,130,246,.12);
    --purple:    #8b5cf6;
    --purple-dim:rgba(139,92,246,.12);
    --amber:     #f59e0b;
    --amber-dim: rgba(245,158,11,.12);

    --border:    rgba(255,255,255,.08);
    --border-2:  rgba(255,255,255,.12);
    --border-h:  rgba(212,175,55,.35);

    --f-display: 'Fraunces', Georgia, serif;
    --f-body:    'Inter', -apple-system, sans-serif;
    --f-mono:    'JetBrains Mono', monospace;

    --ease-out:   cubic-bezier(.16,1,.3,1);
    --ease-spring:cubic-bezier(.34,1.56,.64,1);
    --ease-smooth:cubic-bezier(.4,0,.2,1);
    --ease-cin:   cubic-bezier(.77,0,.175,1);

    --r-sm: 8px; --r-md: 12px; --r-lg: 16px; --r-xl: 24px;

    --shadow-sm:  0 2px 8px rgba(0,0,0,.3);
    --shadow-md:  0 8px 24px rgba(0,0,0,.4);
    --shadow-lg:  0 16px 48px rgba(0,0,0,.5);
    --shadow-xl:  0 24px 64px rgba(0,0,0,.6);
    --shadow-gold:0 12px 40px rgba(212,175,55,.25);
}

html:not(.dark) {
    --void:     #fafaf9;
    --abyss:    #ffffff;
    --carbon:   #f5f5f7;
    --surface:  rgba(255,255,255,.95);
    --surface2: rgba(255,255,255,.98);
    --veil:     rgba(0,0,0,.04);
    --veil2:    rgba(0,0,0,.07);
    --seam:     rgba(0,0,0,.08);
    --text:     #0a0a0f;
    --text-2:   #3d3d4a;
    --text-3:   #6b6b78;
    --text-4:   #9d9da8;
    --gold:     #b8941f;
    --gold-l:   #d4af37;
    --gold-d:   #8b6f0f;
    --border:   rgba(0,0,0,.08);
    --border-2: rgba(0,0,0,.12);
    --border-h: rgba(184,148,31,.4);
    --shadow-sm: 0 2px 8px rgba(0,0,0,.06);
    --shadow-md: 0 8px 24px rgba(0,0,0,.08);
    --shadow-lg: 0 16px 48px rgba(0,0,0,.12);
}

.ci *, .ci *::before, .ci *::after { box-sizing: border-box; margin: 0; padding: 0; }

.ci {
    background: var(--void);
    color: var(--text);
    font-family: var(--f-body);
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
    transition: background .4s var(--ease-smooth), color .4s var(--ease-smooth);
    -webkit-font-smoothing: antialiased;
}

/* ═══════════════════════════════════
   AMBIENT BACKGROUND
═══════════════════════════════════ */
.ci-aurora { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.ci-orb { position: absolute; border-radius: 50%; filter: blur(120px); opacity: .3; }
.ci-orb-1 {
    width: 800px; height: 800px; top: -300px; right: -200px;
    background: radial-gradient(circle, rgba(212,175,55,.12) 0%, transparent 70%);
    animation: auroraDrift 30s ease-in-out infinite;
}
.ci-orb-2 {
    width: 600px; height: 600px; bottom: -200px; left: -150px;
    background: radial-gradient(circle, rgba(139,92,246,.07) 0%, transparent 70%);
    animation: auroraDrift 24s ease-in-out infinite alternate-reverse;
    animation-delay: -8s;
}
.ci-orb-3 {
    width: 500px; height: 500px; top: 45%; left: 40%;
    background: radial-gradient(circle, rgba(59,130,246,.05) 0%, transparent 70%);
    animation: auroraDrift 32s ease-in-out infinite;
    animation-delay: -12s;
}
@keyframes auroraDrift {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(40px, -40px) scale(1.1); }
    66% { transform: translate(-30px, 30px) scale(.92); }
}

.ci-grid {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: radial-gradient(circle, rgba(212,175,55,.04) 1px, transparent 1px);
    background-size: 40px 40px;
    mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 20%, transparent 100%);
}
html:not(.dark) .ci-grid { background-image: radial-gradient(circle, rgba(0,0,0,.04) 1px, transparent 1px); }
html:not(.dark) .ci-orb { opacity: .2; }

.ci-progress {
    position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 9999;
    background: linear-gradient(90deg, var(--gold), var(--gold-l), var(--gold));
    transform-origin: left; transform: scaleX(0);
    box-shadow: 0 0 20px var(--gold-glow);
}

/* ═══════════════════════════════════
   KEYFRAMES
═══════════════════════════════════ */
@keyframes shimmer {
    0% { background-position: -200% center; }
    100% { background-position: 200% center; }
}
@keyframes pulseDot {
    0%, 100% { transform: scale(1); opacity: 1; box-shadow: 0 0 0 0 currentColor; }
    50% { transform: scale(1.3); opacity: .7; box-shadow: 0 0 0 4px transparent; }
}
@keyframes revealUp {
    from { opacity: 0; transform: translateY(24px); filter: blur(4px); }
    to { opacity: 1; transform: translateY(0); filter: blur(0); }
}
@keyframes shineSweep {
    0% { transform: translateX(-100%) skewX(-20deg); }
    100% { transform: translateX(200%) skewX(-20deg); }
}
@keyframes slideDown {
    from { opacity: 0; transform: scale(.96) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
@keyframes spin { to { transform: rotate(360deg); } }
@keyframes countIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes floatY {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

/* ═══════════════════════════════════
   LAYOUT / REVEAL / UTILS
═══════════════════════════════════ */
.ci-wrap {
    max-width: 1440px; margin: 0 auto;
    padding: clamp(3rem, 6vw, 5rem) clamp(1rem, 3vw, 3rem) 6rem;
    position: relative; z-index: 10;
}

.rv {
    opacity: 0; transform: translateY(24px); filter: blur(4px);
    transition: opacity .7s var(--ease-out), transform .7s var(--ease-out), filter .6s;
}
.rv.on { opacity: 1; transform: none; filter: blur(0); }
.d1 { transition-delay: .06s; }
.d2 { transition-delay: .12s; }
.d3 { transition-delay: .18s; }
.d4 { transition-delay: .24s; }

.ci-gold-shimmer {
    background: linear-gradient(90deg, var(--gold-d) 0%, var(--gold-l) 40%, #fff8dc 50%, var(--gold-l) 60%, var(--gold-d) 100%);
    background-size: 300% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    animation: shimmer 4s linear infinite;
}
.ci-rule { height: 1px; background: linear-gradient(to right, transparent, var(--border-h), transparent); }

.ci-eyebrow {
    font-family: var(--f-mono); font-size: .72rem; font-weight: 600;
    letter-spacing: .2em; text-transform: uppercase;
    color: var(--gold); display: inline-flex; align-items: center; gap: 12px;
    padding: .5rem 1rem;
    background: var(--gold-dim);
    border: 1px solid var(--border-h);
    border-radius: 999px;
}
.ci-eyebrow-pip {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--gold); box-shadow: 0 0 8px var(--gold);
    animation: pulseDot 2s ease-in-out infinite;
}

/* ═══════════════════════════════════
   HERO
═══════════════════════════════════ */
.ci-hero { margin-bottom: 4rem; position: relative; }
.ci-hero__inner {
    display: flex; align-items: flex-end;
    justify-content: space-between; gap: 2rem;
    flex-wrap: wrap; margin-bottom: 2.5rem;
}
.ci-hero__title-wrap { position: relative; flex: 1; min-width: 320px; }
.ci-hero__title {
    font-family: var(--f-display);
    font-size: clamp(3rem, 8vw, 6rem);
    font-weight: 700; letter-spacing: -.03em;
    line-height: .95; margin-top: 1.25rem;
}
.ci-hero__sub {
    font-size: 1.05rem; color: var(--text-2);
    margin-top: 1rem; max-width: 520px; line-height: 1.65;
}
.ci-hero__actions {
    display: flex; flex-direction: column;
    align-items: flex-end; gap: .85rem; flex-shrink: 0;
}

/* ═══════════════════════════════════
   BUTTONS
═══════════════════════════════════ */
.ci-btn {
    display: inline-flex; align-items: center; gap: .6rem;
    padding: .9rem 1.8rem; border-radius: var(--r-md);
    font-family: var(--f-body); font-size: .88rem; font-weight: 700;
    letter-spacing: .02em; text-decoration: none;
    border: none; cursor: pointer;
    white-space: nowrap; position: relative; overflow: hidden;
    transition: all .35s var(--ease-spring);
}
.ci-btn i { font-size: .9rem; flex-shrink: 0; }

.ci-btn-primary {
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--void); box-shadow: var(--shadow-sm);
}
.ci-btn-primary::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100px; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: translateX(-100%) skewX(-20deg);
}
.ci-btn-primary:hover::before { animation: shineSweep .8s ease-out; }
.ci-btn-primary:hover { transform: translateY(-3px); box-shadow: var(--shadow-gold); }
.ci-btn-primary .ci-arrow { transition: transform .3s var(--ease-spring); }
.ci-btn-primary:hover .ci-arrow { transform: translateX(4px); }

.ci-btn-ia {
    background: var(--purple-dim);
    border: 1px solid rgba(139,92,246,.25);
    color: var(--purple);
}
.ci-btn-ia:hover {
    background: rgba(139,92,246,.22);
    border-color: var(--purple);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(139,92,246,.28);
}
.ci-btn-ia:disabled { opacity: .6; cursor: not-allowed; transform: none !important; }

.ci-ml-status {
    font-family: var(--f-mono); font-size: .68rem; letter-spacing: .08em;
    color: var(--text-3); text-align: right; line-height: 1.6;
    padding: .6rem .85rem;
    background: var(--veil); border: 1px solid var(--border);
    border-radius: var(--r-md); min-width: 260px; display: none;
}

/* ═══════════════════════════════════
   STATS
═══════════════════════════════════ */
.ci-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
@media (max-width: 1024px) { .ci-stats { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px) { .ci-stats { grid-template-columns: 1fr; gap: .75rem; } }

.ci-stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 2rem 1.75rem 1.75rem;
    position: relative; overflow: hidden;
    transition: all .5s var(--ease-out);
    cursor: default;
}
.ci-stat::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: var(--accent, var(--gold));
    transform: scaleX(0); transform-origin: left;
    transition: transform .5s var(--ease-out);
}
.ci-stat[data-a="gold"] { --accent: var(--gold); }
.ci-stat[data-a="green"] { --accent: var(--green); }
.ci-stat[data-a="blue"] { --accent: var(--blue); }
.ci-stat[data-a="purple"] { --accent: var(--purple); }
.ci-stat:hover {
    transform: translateY(-8px);
    border-color: var(--border-h);
    box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}
.ci-stat:hover::before { transform: scaleX(1); }

.ci-stat-label {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--text-3); margin-bottom: .75rem;
    display: flex; align-items: center; gap: 8px;
}
.ci-stat-label::before {
    content: ''; width: 18px; height: 2px;
    background: var(--accent, var(--gold)); opacity: .6; flex-shrink: 0;
}
.ci-stat-value {
    font-family: var(--f-display); font-weight: 700;
    font-size: 3rem; line-height: 1; letter-spacing: -.03em;
    color: var(--accent, var(--text));
    margin-bottom: .45rem;
    animation: countIn .6s var(--ease-out) both;
    transition: transform .4s var(--ease-spring);
}
.ci-stat:hover .ci-stat-value { transform: scale(1.06); }
.ci-stat-caption { font-size: .82rem; color: var(--text-3); line-height: 1.5; }

/* ═══════════════════════════════════
   PANEL / HEAD
═══════════════════════════════════ */
.ci-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    position: relative; overflow: hidden;
    transition: border-color .3s, box-shadow .3s;
}
.ci-panel::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.ci-panel:hover { border-color: var(--border-h); box-shadow: var(--shadow-md); }

.ci-head {
    display: flex; align-items: center; gap: 1.2rem;
    padding: 1.4rem 1.8rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(180deg, var(--carbon) 0%, var(--surface) 100%);
}
.ci-art {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .2em; text-transform: uppercase;
    color: var(--gold); display: flex; align-items: center; gap: 10px;
    white-space: nowrap; flex-shrink: 0;
}
.ci-art::after {
    content: ''; width: 22px; height: 1px;
    background: linear-gradient(90deg, var(--gold), transparent);
}
.ci-icon {
    width: 42px; height: 42px; flex-shrink: 0;
    border: 1px solid var(--border-h); border-radius: var(--r-md);
    background: var(--gold-dim);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: .95rem;
    transition: all .35s var(--ease-spring);
}
.ci-head:hover .ci-icon {
    background: var(--gold); color: var(--void); border-color: var(--gold);
    transform: rotate(-6deg) scale(1.1); box-shadow: var(--shadow-gold);
}
.ci-htitle {
    font-family: var(--f-display); font-size: 1.2rem; font-weight: 600;
    color: var(--text); line-height: 1.2; letter-spacing: -.01em;
}
.ci-hsub {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--text-3); margin-top: .25rem;
}
.ci-live {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--green); background: var(--green-dim);
    border: 1px solid rgba(16,185,129,.3);
    padding: .4rem .85rem; border-radius: 999px;
    display: inline-flex; align-items: center; gap: 6px;
}
.ci-live-pip {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--green); animation: pulseDot 2s ease-in-out infinite;
}

/* ═══════════════════════════════════
   SEARCH / FILTERS
═══════════════════════════════════ */
.ci-search-body { padding: 1.6rem 1.8rem; }
.ci-search-grid {
    display: grid;
    grid-template-columns: 1fr auto auto auto;
    gap: .85rem; align-items: flex-end;
}
@media (max-width: 900px) { .ci-search-grid { grid-template-columns: 1fr; } }

.ci-field-lbl {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .15em; text-transform: uppercase;
    color: var(--text-3); display: block; margin-bottom: .5rem;
}
.ci-search-wrap { position: relative; }
.ci-search-wrap i {
    position: absolute; left: 1.15rem; top: 50%; transform: translateY(-50%);
    color: var(--text-3); font-size: .85rem; pointer-events: none;
    transition: color .25s, transform .25s;
}
.ci-search-wrap:focus-within i { color: var(--gold); transform: translateY(-50%) scale(1.1); }

.ci-input, .ci-select {
    width: 100%; padding: .875rem 1.2rem;
    background: var(--carbon);
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    color: var(--text); font-family: var(--f-body); font-size: .9rem;
    outline: none; appearance: none; -webkit-appearance: none;
    transition: all .25s var(--ease-smooth);
}
.ci-input::placeholder { color: var(--text-4); }
.ci-input:focus, .ci-select:focus {
    border-color: var(--gold); background: var(--abyss);
    box-shadow: 0 0 0 3px var(--gold-glow);
}
.ci-search-wrap .ci-input { padding-left: 3rem; }

.ci-select-w { position: relative; min-width: 200px; }
.ci-select-w::after {
    content: ''; position: absolute; right: 1.2rem; top: 50%;
    width: 8px; height: 8px;
    border-right: 2px solid var(--gold); border-bottom: 2px solid var(--gold);
    transform: translateY(-70%) rotate(45deg); pointer-events: none;
    transition: transform .25s;
}
.ci-select-w:focus-within::after { transform: translateY(-30%) rotate(-135deg); }
.ci-select { padding-right: 3rem; cursor: pointer; }
.ci-select option { background: var(--abyss); color: var(--text); }

.ci-btn-filter {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .875rem 1.5rem; border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--void); border: none; cursor: pointer;
    font-family: var(--f-body); font-size: .85rem; font-weight: 700;
    position: relative; overflow: hidden;
    transition: all .3s var(--ease-spring);
    box-shadow: var(--shadow-sm);
}
.ci-btn-filter::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100px; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
    transform: translateX(-100%) skewX(-20deg);
}
.ci-btn-filter:hover::before { animation: shineSweep .7s ease-out; }
.ci-btn-filter:hover { transform: translateY(-2px); box-shadow: var(--shadow-gold); }

.ci-btn-clear {
    display: inline-flex; align-items: center; justify-content: center;
    width: 44px; height: 44px; border-radius: var(--r-md);
    background: var(--veil); border: 1px solid var(--border);
    color: var(--text-2); cursor: pointer;
    transition: all .25s var(--ease-smooth);
}
.ci-btn-clear:hover {
    background: var(--red-dim); border-color: rgba(192,37,59,.3);
    color: var(--red); transform: rotate(90deg);
}

/* ═══════════════════════════════════════════════════════════════
   TABLE — 7 COLONNES COMPACTES (CORRIGÉ)
   ✔ min-width réduit (960px) → tient sur desktop sans coupe
   ✔ paddings resserrés
   ✔ < 1024px : mode CARTES (plus aucune colonne cachée)
═══════════════════════════════════════════════════════════════ */
.ci-tscroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.ci-tscroll::-webkit-scrollbar { height: 5px; }
.ci-tscroll::-webkit-scrollbar-track { background: transparent; }
.ci-tscroll::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 999px; }

.ci-tbl { width: 100%; border-collapse: collapse; min-width: 960px; }

.ci-tbl thead tr { border-bottom: 1px solid var(--border-2); }
.ci-tbl th {
    padding: 1rem 1.1rem; text-align: left;
    font-family: var(--f-mono); font-size: .66rem; font-weight: 600;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--gold); background: var(--carbon);
    white-space: nowrap; user-select: none;
    position: sticky; top: 0; z-index: 5;
}

.ci-tbl tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .2s;
    position: relative;
}
.ci-tbl tbody tr:last-child { border-bottom: none; }
.ci-tbl tbody tr:hover { background: var(--carbon); }
.ci-tbl tbody tr::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: var(--gold); transform: scaleY(0); transform-origin: center;
    transition: transform .3s var(--ease-cin);
}
.ci-tbl tbody tr:hover::before { transform: scaleY(1); }

.ci-tbl td {
    padding: 1rem 1.1rem; vertical-align: middle;
    color: var(--text-2); font-size: .9rem;
}

/* ── Client cell ── */
.ci-client { display: flex; align-items: center; gap: .8rem; min-width: 180px; }
.ci-avatar {
    width: 42px; height: 42px; flex-shrink: 0;
    border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--gold-dim), var(--veil));
    border: 1px solid var(--border-h);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--f-display); font-size: 1.1rem; font-weight: 700;
    color: var(--gold);
    transition: all .35s var(--ease-spring);
}
.ci-tbl tbody tr:hover .ci-avatar {
    background: var(--gold); color: var(--void);
    transform: scale(1.08); box-shadow: var(--shadow-gold);
}
.ci-cname {
    font-family: var(--f-display); font-size: 1rem; font-weight: 600;
    color: var(--text); letter-spacing: -.01em;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    max-width: 150px; display: block; transition: color .2s;
}
.ci-tbl tbody tr:hover .ci-cname { color: var(--gold); }
.ci-cemail {
    font-family: var(--f-mono); font-size: .66rem; font-weight: 500;
    letter-spacing: .04em; color: var(--text-3);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    max-width: 150px; display: block; margin-top: .2rem;
}

/* ── Vehicle cell ── */
.ci-vehicle {
    display: flex; align-items: center; gap: .8rem;
    padding: .5rem .8rem;
    border: 1px solid var(--border); border-radius: var(--r-md);
    background: var(--veil);
    position: relative; overflow: hidden;
    transition: all .3s var(--ease-smooth);
    min-width: 180px;
}
.ci-vehicle::before {
    content: ''; position: absolute; top: 0; left: 0; bottom: 0; width: 2px;
    background: linear-gradient(to bottom, var(--gold), transparent);
    opacity: 0; transition: opacity .3s;
}
.ci-tbl tbody tr:hover .ci-vehicle { border-color: var(--border-h); background: var(--gold-dim); }
.ci-tbl tbody tr:hover .ci-vehicle::before { opacity: 1; }
.ci-vthumb {
    width: 48px; height: 34px; flex-shrink: 0;
    border-radius: var(--r-sm); overflow: hidden;
    border: 1px solid var(--border); background: var(--carbon);
    transition: border-color .3s;
}
.ci-vthumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s var(--ease-out); }
.ci-tbl tbody tr:hover .ci-vthumb { border-color: var(--gold); }
.ci-tbl tbody tr:hover .ci-vthumb img { transform: scale(1.08); }
.ci-vinfo { flex: 1; min-width: 0; }
.ci-vbrand {
    font-family: var(--f-display); font-size: .95rem; font-weight: 600;
    color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    transition: color .2s;
}
.ci-tbl tbody tr:hover .ci-vbrand { color: var(--gold); }
.ci-vmodel {
    font-family: var(--f-mono); font-size: .6rem; font-weight: 500;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--text-3); margin-top: .15rem;
}

/* ── Period cell (durée intégrée) ── */
.ci-period { font-family: var(--f-mono); font-size: .74rem; font-weight: 500; letter-spacing: .04em; line-height: 1.6; min-width: 160px; }
.ci-pdate { color: var(--text); font-weight: 600; display: flex; align-items: center; gap: .5rem; white-space: nowrap; }
.ci-parrow { color: var(--gold); font-size: .7rem; }
.ci-pdur {
    color: var(--text-3); font-size: .66rem;
    display: inline-flex; align-items: center; gap: 6px; margin-top: .2rem;
}
.ci-pdur::before { content: ''; width: 12px; height: 1px; background: var(--gold); opacity: .5; }

/* ── Amount ── */
.ci-amount { text-align: right; min-width: 110px; }
.ci-aval {
    font-family: var(--f-display); font-size: 1.35rem; font-weight: 700;
    letter-spacing: -.02em; line-height: 1; display: block; white-space: nowrap;
}
.ci-tbl tbody tr:hover .ci-aval {
    background: linear-gradient(90deg, var(--gold-d) 0%, var(--gold-l) 40%, #fff8dc 50%, var(--gold-l) 60%, var(--gold-d) 100%);
    background-size: 300% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    animation: shimmer 4s linear infinite;
}
.ci-acur {
    font-family: var(--f-mono); font-size: .56rem; font-weight: 500;
    letter-spacing: .12em; text-transform: uppercase;
    color: var(--text-3); display: block; margin-top: .25rem;
}

/* ── Admin ── */
.ci-admin {
    font-family: var(--f-mono); font-size: .72rem; font-weight: 500;
    letter-spacing: .05em; color: var(--text-3);
    max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* ── Badges ── */
.ci-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: .35rem .8rem; border-radius: 999px;
    font-family: var(--f-mono); font-size: .64rem; font-weight: 600;
    letter-spacing: .08em; text-transform: uppercase;
    border: 1px solid; white-space: nowrap;
    transition: transform .25s var(--ease-spring);
}
.ci-badge:hover { transform: scale(1.06); }
.ci-bdot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.ci-badge.actif { color: var(--green); background: var(--green-dim); border-color: rgba(16,185,129,.3); }
.ci-badge.actif .ci-bdot { animation: pulseDot 2s ease infinite; }
.ci-badge.termine { color: var(--text-3); background: var(--veil); border-color: var(--border); }
.ci-badge.termine .ci-bdot { opacity: .5; }
.ci-badge.inactif { color: var(--text-3); background: var(--veil); border-color: var(--border); }
.ci-badge.ia { color: var(--purple); background: var(--purple-dim); border-color: rgba(139,92,246,.3); }
.ci-badge.ia .ci-bdot { animation: pulseDot 2.2s ease infinite; }

/* ── Dropdown ─ */
.ci-dw { position: relative; display: inline-block; }
.ci-dbtn {
    width: 38px; height: 38px; border-radius: var(--r-md);
    border: 1px solid var(--border); background: var(--veil);
    color: var(--text-3);
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem; cursor: pointer;
    transition: all .25s var(--ease-spring);
}
.ci-dbtn:hover {
    border-color: var(--gold); color: var(--gold);
    background: var(--gold-dim); transform: rotate(90deg);
}
.ci-dmenu {
    position: absolute; right: 0; top: calc(100% + 8px);
    min-width: 240px; z-index: 50;
    background: var(--abyss); backdrop-filter: blur(20px);
    border: 1px solid var(--border-2); border-radius: var(--r-lg);
    overflow: hidden; box-shadow: var(--shadow-xl);
    display: none;
}
html:not(.dark) .ci-dmenu { background: rgba(255,255,255,.98); border-color: rgba(0,0,0,.12); }
.ci-dmenu.open { display: block; animation: slideDown .2s var(--ease-out) both; }
.ci-dmenu::before {
    content: ''; display: block; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.ci-dmhead {
    padding: .85rem 1.1rem;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid var(--border);
}
.ci-dmhead-title {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .18em; text-transform: uppercase; color: var(--text-3);
}
.ci-dmhead-close {
    width: 24px; height: 24px; border-radius: var(--r-sm);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-3); cursor: pointer; border: none; background: none;
    transition: all .2s;
}
.ci-dmhead-close:hover { color: var(--text); background: var(--veil); }
.ci-ditem {
    display: flex; align-items: center; gap: .85rem;
    padding: .85rem 1.1rem;
    font-size: .85rem; font-weight: 500;
    color: var(--text-2); text-decoration: none;
    background: none; border: none; cursor: pointer;
    width: 100%; text-align: left; font-family: var(--f-body);
    border-left: 3px solid transparent;
    border-bottom: 1px solid var(--border);
    transition: all .2s var(--ease-smooth);
}
.ci-ditem:last-child { border-bottom: none; }
.ci-ditem:hover { border-left-color: var(--gold); padding-left: 1.4rem; color: var(--text); background: var(--veil); }
.ci-ditem i { width: 18px; text-align: center; flex-shrink: 0; font-size: .85rem; }
.ci-ditem.del { color: var(--red); }
.ci-ditem.del:hover { background: var(--red-dim); border-left-color: var(--red); color: var(--red); }
.ci-ditem.waiting { opacity: .6; cursor: wait; }
.ci-dsep { height: 1px; background: var(--border); margin: .2rem 0; }

/* ── IA preview row ── */
.ci-ia-row { background: var(--purple-dim) !important; }
.ci-ia-row:hover { background: var(--purple-dim) !important; }
.ci-ia-preview {
    display: flex; align-items: flex-start; gap: 1rem;
    padding: 1.1rem 1.4rem;
    border-left: 3px solid var(--purple);
    border-radius: 0 var(--r-md) var(--r-md) 0;
    background: rgba(139,92,246,.04);
}
.ci-ia-preview-icon {
    width: 38px; height: 38px; flex-shrink: 0;
    border-radius: var(--r-md);
    background: var(--purple-dim); border: 1px solid rgba(139,92,246,.3);
    display: flex; align-items: center; justify-content: center;
    color: var(--purple); font-size: .95rem;
}
.ci-ia-preview-body { flex: 1; min-width: 0; }
.ci-ia-preview-txt { font-size: .85rem; color: var(--text-2); line-height: 1.65; max-height: 3.3em; overflow: hidden; }
.ci-ia-link {
    display: inline-flex; align-items: center; gap: .4rem; margin-top: .6rem;
    font-family: var(--f-mono); font-size: .65rem; font-weight: 600;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--purple); text-decoration: none; transition: all .2s;
}
.ci-ia-link:hover { color: var(--gold); transform: translateX(3px); }
.ci-ia-link i { font-size: .6rem; }

/* ── Empty state ── */
.ci-empty {
    display: flex; flex-direction: column; align-items: center;
    padding: 5rem 2rem; gap: 1.2rem; text-align: center;
}
.ci-empty-ic {
    width: 76px; height: 76px; border-radius: var(--r-lg);
    border: 2px dashed var(--border-2); background: var(--veil);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: var(--text-3);
    animation: floatY 3s ease-in-out infinite;
}
.ci-empty-txt {
    font-family: var(--f-display); font-size: 1.35rem; font-weight: 600;
    color: var(--text-2); letter-spacing: -.01em;
}
.ci-empty-sub { font-size: .92rem; color: var(--text-3); max-width: 36ch; line-height: 1.65; }

/* ── Pagination ── */
.ci-pag { display: flex; justify-content: center; padding-top: 1rem; }
.ci-pag nav { display: flex; align-items: center; gap: .4rem; flex-wrap: wrap; justify-content: center; }
.ci-pag a, .ci-pag span {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 40px; height: 40px; padding: 0 .7rem;
    border-radius: var(--r-md); font-size: .88rem; font-weight: 600;
    transition: all .2s var(--ease-smooth);
    border: 1px solid transparent;
}
.ci-pag a { color: var(--text-2); text-decoration: none; border-color: var(--border); }
.ci-pag a:hover { border-color: var(--border-h); color: var(--gold); background: var(--gold-dim); transform: translateY(-2px); }
.ci-pag .active span {
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--void); font-weight: 700; border-color: transparent;
    box-shadow: var(--shadow-gold);
}
.ci-pag .disabled span { color: var(--text-4); cursor: not-allowed; opacity: .5; }

/* ── Footer signature ── */
.ci-foot-sign { text-align: center; margin-top: 4rem; }
.ci-foot-sig-text {
    font-family: var(--f-mono); font-size: .72rem; font-weight: 500;
    letter-spacing: .25em; text-transform: uppercase; color: var(--text-4);
}
.ci-foot-sig-tagline {
    font-family: var(--f-display); font-size: 1.1rem; font-style: italic;
    font-weight: 400; color: var(--gold); opacity: .5; margin-top: .5rem;
}

/* ═══════════════════════════════════════════════════════════════
   MODE CARTES RESPONSIVE (< 1024px)
   Chaque ligne devient une carte lisible, aucune colonne cachée
═══════════════════════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .ci-tscroll { overflow: visible; }
    .ci-tbl { min-width: 0; }
    .ci-tbl thead { display: none; }

    .ci-tbl tbody { display: grid; gap: 1rem; padding: 1rem; }

    .ci-tbl tbody tr {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        background: var(--carbon);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        padding: 1.25rem;
        border-bottom: 1px solid var(--border);
    }
    .ci-tbl tbody tr::before { display: none; }
    .ci-tbl td { padding: 0; }

    /* Libellés de cellules */
    .ci-tbl td[data-label]::before {
        content: attr(data-label);
        display: block;
        font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
        letter-spacing: .15em; text-transform: uppercase;
        color: var(--text-3); margin-bottom: .4rem;
    }

    /* Cellules pleine largeur */
    .ci-td-client, .ci-td-vehicle, .ci-td-actions { grid-column: 1 / -1; }

    .ci-client, .ci-vehicle { min-width: 0; }
    .ci-cname, .ci-cemail { max-width: none; }
    .ci-amount { text-align: left; }
    .ci-admin { max-width: none; }

    /* IA row pleine largeur */
    .ci-ia-row { display: block !important; }
    .ci-ia-row td { padding: 0 !important; }

    /* Actions en rangée */
    .ci-dw { width: 100%; }
    .ci-dbtn { width: 100%; height: 44px; }
    .ci-dmenu { left: 0; right: 0; min-width: 0; }
}

@media (max-width: 640px) {
    .ci-hero__inner { flex-direction: column; align-items: flex-start; }
    .ci-hero__actions { width: 100%; align-items: flex-start; }
    .ci-hero__actions .ci-btn { width: 100%; justify-content: center; }
    .ci-ml-status { width: 100%; text-align: left; }
    .ci-tbl tbody tr { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}

:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
</style>

<!-- Overlays -->
<div class="ci-aurora" aria-hidden="true">
    <div class="ci-orb ci-orb-1"></div>
    <div class="ci-orb ci-orb-2"></div>
    <div class="ci-orb ci-orb-3"></div>
</div>
<div class="ci-grid" aria-hidden="true"></div>
<div class="ci-progress" id="ci-prog"></div>

<div class="ci">
    <div class="ci-wrap">

        {{-- ══════ HERO ══════ --}}
        <header class="ci-hero rv">
            <div class="ci-hero__inner">
                <div class="ci-hero__title-wrap">
                    <div class="ci-eyebrow">
                        <span class="ci-eyebrow-pip"></span>
                        AE·Fagaru
                        <span style="opacity:.4">·</span>
                        Contrats de Location
                    </div>
                    <h1 class="ci-hero__title ci-gold-shimmer">{{ __('contrats.index_title') }}</h1>
                    <p class="ci-hero__sub">{{ __('contrats.subtitle') }}</p>
                </div>

                <div class="ci-hero__actions">
                    <a href="{{ route('contrats.create') }}" class="ci-btn ci-btn-primary rv d2">
                        <i class="fas fa-plus"></i>
                        <span>Nouveau contrat</span>
                        <i class="fas fa-arrow-right ci-arrow"></i>
                    </a>
                   
                    @if(auth()->user()->is_super_admin || auth()->user()->is_admin_principal)
                    <button id="ci-ml-btn" type="button" onclick="ciExportML()" class="ci-btn ci-btn-ia rv d3">
                        <i class="fas fa-brain"></i>
                        <span id="ci-ml-btn-label">Exporter pour ML</span>
                        <i class="fas fa-arrow-right" id="ci-ml-arrow"></i>
                    </button>
                    
                    <div id="ci-ml-status" class="ci-ml-status"></div>
                    @endif
                </div>
            </div>

            @php
                $totalContrats = $contrats->count();
                $actifsCount   = $contrats->filter(fn($c) => $c->statutReel() === 'actif')->count();
                $terminesCount = $contrats->filter(fn($c) => $c->statutReel() === 'terminé')->count();
                $iaCount       = $contrats->filter(fn($c) => $c->contenu_ia)->count();
            @endphp

            <div class="ci-stats rv d1">
                <div class="ci-stat" data-a="gold">
                    <div class="ci-stat-label">Total</div>
                    <div class="ci-stat-value" data-counter="{{ $totalContrats }}">{{ $totalContrats }}</div>
                    <div class="ci-stat-caption">Contrats créés</div>
                </div>
                <div class="ci-stat" data-a="green">
                    <div class="ci-stat-label">Actifs</div>
                    <div class="ci-stat-value" data-counter="{{ $actifsCount }}">{{ $actifsCount }}</div>
                    <div class="ci-stat-caption">En cours</div>
                </div>
                <div class="ci-stat" data-a="blue">
                    <div class="ci-stat-label">Terminés</div>
                    <div class="ci-stat-value" data-counter="{{ $terminesCount }}">{{ $terminesCount }}</div>
                    <div class="ci-stat-caption">Clôturés</div>
                </div>
                <div class="ci-stat" data-a="purple">
                    <div class="ci-stat-label">Générés IA</div>
                    <div class="ci-stat-value" data-counter="{{ $iaCount }}">{{ $iaCount }}</div>
                    <div class="ci-stat-caption">Contenu IA</div>
                </div>
            </div>

            <div class="ci-rule" style="margin-top:2.75rem"></div>
        </header>

        {{-- ══════ CONTROLS ══════ --}}
        <div class="ci-panel rv d2" style="margin-bottom:1.5rem">
            <div class="ci-head">
                <span class="ci-art">Contrôle</span>
                <div class="ci-icon"><i class="fas fa-sliders"></i></div>
                <div style="flex:1">
                    <div class="ci-htitle">Filtres & Recherche</div>
                    <div class="ci-hsub">Client · Véhicule · Administrateur</div>
                </div>
            </div>

            <div class="ci-search-body">
                <form method="GET" class="ci-search-grid">
                    <div>
                        <label class="ci-field-lbl" for="ci-search-input">Recherche</label>
                        <div class="ci-search-wrap">
                            <i class="fas fa-search"></i>
                            <input type="search" id="ci-search-input" name="search" value="{{ request('search') }}"
                                   placeholder="Chercher un client, véhicule, référence…" class="ci-input">
                        </div>
                    </div>

                    @if(auth()->user()->is_super_admin || auth()->user()->is_admin_principal)
                    <div>
                        <label class="ci-field-lbl">Administrateur</label>
                        <div class="ci-select-w">
                            <select name="admin_id" class="ci-select">
                                <option value="">— Tous les admins —</option>
                                @foreach($admins as $admin)
                                    <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                        {{ $admin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="ci-field-lbl">&nbsp;</label>
                        <button type="submit" class="ci-btn-filter">
                            <i class="fas fa-search"></i>
                            <span>Filtrer</span>
                        </button>
                    </div>

                    @if(request()->query())
                    <div>
                        <label class="ci-field-lbl">&nbsp;</label>
                        <a href="{{ route('contrats.index') }}" class="ci-btn-clear" title="Réinitialiser">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        {{-- ══════ TABLE (7 COLONNES) ══════ --}}
        <div class="ci-panel rv d3">
            <div class="ci-head">
                <span class="ci-art">Art. I</span>
                <div class="ci-icon"><i class="fas fa-file-signature"></i></div>
                <div style="flex:1">
                    <div class="ci-htitle">{{ __('contrats.index_title') }}</div>
                    <div class="ci-hsub">{{ $totalContrats }} enregistrement{{ $totalContrats > 1 ? 's' : '' }}</div>
                </div>
                <span class="ci-live"><span class="ci-live-pip"></span>Live</span>
            </div>

            <div class="ci-tscroll">
                <table class="ci-tbl">
                    <thead>
                        <tr>
                            <th></th>
                            <th>{{ __('contrats.table_client') }}</th>
                            <th>{{ __('contrats.table_vehicle') }}</th>
                            <th>{{ __('contrats.table_period') }}</th>
                            <th style="text-align:right">{{ __('contrats.table_total') }}</th>
                            <th>{{ __('contrats.table_status') }}</th>
                            <th style="text-align:center">IA</th>
                            <th style="text-align:center">{{ __('contrats.table_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>

                    @forelse($contrats as $contrat)
                    @php
                        $duration = max(1, (int) round(
                            $contrat->jours ?? $contrat->date_debut->copy()->startOfDay()->diffInDays($contrat->date_fin->copy()->startOfDay()) + 1
                        ));
                        $statut = $contrat->statutReel();
                        $canReactivate = $statut === 'terminé' && $contrat->voiture?->statutReel() === 'disponible';
                        $vImgPath = $contrat->voiture->image ?? null;
                        $vImgExists = $vImgPath && file_exists(public_path('storage/'.$vImgPath));
                        $vImgSrc = $vImgExists ? asset('storage/'.$vImgPath)
                            : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=200';
                    @endphp

                    <tr>
                        {{-- CLIENT --}}
                        <td data-label="{{ __('contrats.table_client') }}">
                            <div class="ci-client">
                                <div class="ci-avatar">{{ strtoupper(substr($contrat->client?->nom ?? '?', 0, 1)) }}</div>
                                <div style="min-width:0">
                                    <span class="ci-cname">{{ $contrat->client?->nom ?? '—' }}</span>
                                    <span class="ci-cemail">{{ Str::limit($contrat->client?->email ?? '', 28) }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- VÉHICULE --}}
                        <td data-label="{{ __('contrats.table_vehicle') }}">
                            <div class="ci-vehicle">
                                <div class="ci-vthumb"><img src="{{ $vImgSrc }}" alt="{{ $contrat->voiture?->marque ?? 'Véhicule' }}"></div>
                                <div class="ci-vinfo">
                                    <div class="ci-vbrand">{{ $contrat->voiture?->marque }} {{ $contrat->voiture?->modele }}</div>
                                    <div class="ci-vmodel">{{ $contrat->voiture?->immatriculation ?? '—' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- PÉRIODE (+ durée intégrée) --}}
                        <td data-label="{{ __('contrats.table_period') }}">
                            <div class="ci-period">
                                <div class="ci-pdate">
                                    {{ $contrat->date_debut->format('d/m/Y') }}
                                    <span class="ci-parrow">→</span>
                                    {{ $contrat->date_fin->format('d/m/Y') }}
                                </div>
                                <div class="ci-pdur">{{ $duration }} jour{{ $duration > 1 ? 's' : '' }}</div>
                            </div>
                        </td>

                        {{-- TARIF --}}
                        <td data-label="{{ __('contrats.table_total') }}">
                            <div class="ci-amount">
                                <span class="ci-aval">{{ number_format($contrat->montant_total, 0, ',', ' ') }}</span>
                                <span class="ci-acur">FCFA</span>
                            </div>
                        </td>

                        {{-- STATUT --}}
                        <td data-label="{{ __('contrats.table_status') }}">
                            @if($statut === 'actif')
                                <span class="ci-badge actif"><span class="ci-bdot"></span>{{ __('ui.actif') }}</span>
                            @elseif($statut === 'terminé')
                                <span class="ci-badge termine"><span class="ci-bdot"></span>{{ __('ui.terminé') }}</span>
                            @else
                                <span class="ci-badge inactif"><span class="ci-bdot"></span>{{ __('ui.inactif') }}</span>
                            @endif
                        </td>

                        {{-- IA --}}
                        <td data-label="IA" style="text-align:center">
                            @if($contrat->contenu_ia)
                                <span class="ci-badge ia"><span class="ci-bdot"></span>IA</span>
                            @else
                                <span style="color:var(--text-4);font-family:var(--f-mono);font-size:.75rem">—</span>
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td data-label="{{ __('contrats.table_actions') }}" style="text-align:center">
                            <div class="ci-dw">
                                <button class="ci-dbtn" onclick="ciToggleDrop(this)" type="button" aria-label="Actions">
                                    <i class="fas fa-ellipsis-vertical"></i>
                                </button>
                                <div class="ci-dmenu">
                                    <div class="ci-dmhead">
                                        <span class="ci-dmhead-title">Actions</span>
                                        <button class="ci-dmhead-close" onclick="this.closest('.ci-dmenu').classList.remove('open')" type="button">
                                            <i class="fas fa-times" style="font-size:.72rem"></i>
                                        </button>
                                    </div>

                                    <a href="{{ route('contrats.show', $contrat) }}" class="ci-ditem">
                                        <i class="fas fa-eye" style="color:var(--blue)"></i>
                                        <span>Consulter les détails</span>
                                    </a>

                                    @if($contrat->pdf_path)
                                    <a href="{{ asset('storage/'.$contrat->pdf_path) }}" target="_blank" class="ci-ditem">
                                        <i class="fas fa-file-pdf" style="color:var(--red)"></i>
                                        <span>Télécharger PDF</span>
                                    </a>
                                    @elseif($contrat->contenu_ia)
                                    <div class="ci-ditem waiting">
                                        <i class="fas fa-hourglass-end" style="color:var(--amber);animation:spin 2s linear infinite"></i>
                                        <span>PDF en génération…</span>
                                    </div>
                                    @endif

                                    @if(auth()->user()->isAnyAdmin())
                                    <div class="ci-dsep"></div>
                                    <a href="{{ route('contrats.edit', $contrat) }}" class="ci-ditem">
                                        <i class="fas fa-pen" style="color:var(--green)"></i>
                                        <span>Modifier</span>
                                    </a>
                                    @if($canReactivate)
                                        <form method="POST" action="{{ route('contrats.reactiver', $contrat) }}"
                                              onsubmit="return confirm('Réactiver ce contrat ?')" style="margin:0">
                                            @csrf
                                            <button type="submit" class="ci-ditem" style="width:100%">
                                                <i class="fas fa-rotate-right" style="color:var(--blue)"></i>
                                                <span>Réactiver</span>
                                            </button>
                                        </form>
                                    @endif
                                    <div class="ci-dsep"></div>
                                    <form method="POST" action="{{ route('contrats.destroy', $contrat) }}"
                                          onsubmit="return confirm('{{ __('contrats.confirm_delete') }}')" style="margin:0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="ci-ditem del" style="width:100%">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Supprimer</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>

                    @if($contrat->contenu_ia)
                    <tr class="ci-ia-row">
                        <td colspan="7" style="padding:.75rem 1.1rem">
                            <div class="ci-ia-preview">
                                <div class="ci-ia-preview-icon"><i class="fas fa-robot"></i></div>
                                <div class="ci-ia-preview-body">
                                    <p class="ci-ia-preview-txt">{{ Str::limit($contrat->contenu_ia, 500) }}</p>
                                    <a href="{{ route('contrats.show', $contrat) }}" class="ci-ia-link">
                                        Lire le contrat complet <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endif

                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="ci-empty">
                                <div class="ci-empty-ic"><i class="fas fa-file-signature"></i></div>
                                <p class="ci-empty-txt">{{ __('contrats.no_data') }}</p>
                                <p class="ci-empty-sub">Aucun contrat n'est actuellement enregistré dans le registre.</p>
                                <a href="{{ route('contrats.create') }}" class="ci-btn ci-btn-primary" style="margin-top:.6rem">
                                    <i class="fas fa-plus"></i>
                                    <span>Nouveau contrat</span>
                                    <i class="fas fa-arrow-right ci-arrow"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse

                    </tbody>
                </table>
            </div>

            @if($contrats->hasPages())
            <div style="padding:1.25rem 1.5rem;border-top:1px solid var(--border);background:var(--carbon)">
                <div class="ci-pag">
                    {{ $contrats->onEachSide(1)->links('pagination::tailwind') }}
                </div>
            </div>
            @endif
        </div>

        {{-- Signature --}}
        <div class="ci-foot-sign rv d4">
            <div class="ci-rule" style="margin-bottom:1.5rem"></div>
            <p class="ci-foot-sig-text">AE·Fagaru · Contrats de Location · Dakar, Sénégal · {{ date('Y') }}</p>
            <p class="ci-foot-sig-tagline">« Précision, confiance, excellence »</p>
        </div>

    </div>
</div>

<script>
/* ── Progress bar ── */
const ciProg = document.getElementById('ci-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    const p = h.scrollTop / (h.scrollHeight - h.clientHeight) || 0;
    ciProg.style.transform = `scaleX(${p})`;
}, { passive: true });

/* ── Reveal ── */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting) el.classList.add('on');
    }, { threshold: .07 }).observe(el);
});

/* ── Counters ── */
document.addEventListener('DOMContentLoaded', () => {
    const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = +el.dataset.counter;
            if (!target) { io.unobserve(el); return; }
            const dur = 1100, start = performance.now();
            const ease = t => 1 - Math.pow(1 - t, 3);
            const tick = now => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = Math.round(ease(p) * target);
                if (p < 1) requestAnimationFrame(tick);
                else { el.textContent = target; io.unobserve(el); }
            };
            requestAnimationFrame(tick);
        });
    }, { threshold: .3 });
    document.querySelectorAll('[data-counter]').forEach(el => io.observe(el));
});

/* ── Dropdown ── */
function ciToggleDrop(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.ci-dmenu').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.ci-dw'))
        document.querySelectorAll('.ci-dmenu').forEach(m => m.classList.remove('open'));
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape')
        document.querySelectorAll('.ci-dmenu').forEach(m => m.classList.remove('open'));
});

/* ═══════════════════════════════════════
   EXPORT ML
═══════════════════════════════════════ */
async function ciExportML() {
    const btn    = document.getElementById('ci-ml-btn');
    const label  = document.getElementById('ci-ml-btn-label');
    const arrow  = document.getElementById('ci-ml-arrow');
    const status = document.getElementById('ci-ml-status');

    btn.disabled = true;
    label.textContent = 'Export en cours…';
    arrow.className = 'fas fa-spinner';
    arrow.style.animation = 'spin .7s linear infinite';
    status.style.display = 'block';
    status.style.color = 'var(--text-3)';
    status.textContent = 'Préparation du CSV de features…';

    try {
        const res = await fetch('{{ route("contrats.export-ml") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error ?? 'Erreur serveur');

        status.textContent = '⏳ ' + data.message;

        let attempts = 0;
        const maxAttempts = 15;
        const poll = setInterval(async () => {
            attempts++;
            try {
                const sr = await fetch('{{ route("ml.export-status") }}', {
                    headers: { 'Accept': 'application/json' }
                });
                const sm = await sr.json();
                if (sm.status === 'ready' && sm.csv_exists) {
                    clearInterval(poll);
                    label.textContent = 'Exporter pour ML';
                    arrow.className = 'fas fa-check';
                    arrow.style.animation = '';
                    arrow.style.color = 'var(--green)';
                    btn.disabled = false;
                    status.style.color = 'var(--green)';
                    status.innerHTML =
                        `✓ CSV prêt — ${sm.nb_lignes} contrats` +
                        (sm.nb_historiques ? ` (${sm.nb_normaux} normaux + ${sm.nb_historiques} historiques)` : '') +
                        `<br><span style="color:var(--text-3)">${sm.csv_size_kb} Ko · Exporté ${new Date(sm.exported_at).toLocaleTimeString('fr-FR')}</span>`;
                    setTimeout(() => { arrow.className = 'fas fa-arrow-right'; arrow.style.color = ''; }, 4000);
                } else if (attempts >= maxAttempts) {
                    clearInterval(poll);
                    label.textContent = 'Exporter pour ML';
                    arrow.className = 'fas fa-arrow-right';
                    arrow.style.animation = '';
                    btn.disabled = false;
                    status.style.color = 'var(--amber)';
                    status.textContent = '⚠ Export lancé en arrière-plan — rafraîchissez dans quelques instants.';
                }
            } catch {
                if (attempts >= maxAttempts) {
                    clearInterval(poll);
                    btn.disabled = false;
                    label.textContent = 'Exporter pour ML';
                    arrow.className = 'fas fa-arrow-right';
                    arrow.style.animation = '';
                }
            }
        }, 2000);
    } catch (e) {
        btn.disabled = false;
        label.textContent = 'Exporter pour ML';
        arrow.className = 'fas fa-arrow-right';
        arrow.style.animation = '';
        status.style.color = 'var(--red)';
        status.textContent = '✗ ' + e.message;
    }
}

/* Check status on load */
(async () => {
    try {
        const res = await fetch('{{ route("ml.export-status") }}', { headers: { 'Accept': 'application/json' } });
        const sm = await res.json();
        if (sm.status === 'ready' && sm.csv_exists) {
            const status = document.getElementById('ci-ml-status');
            status.style.display = 'block';
            status.style.color = 'var(--text-3)';
            status.innerHTML =
                `Dernier export : ${sm.nb_lignes} contrats · ${sm.csv_size_kb} Ko` +
                (sm.exported_at ? ` · ${new Date(sm.exported_at).toLocaleDateString('fr-FR')}` : '');
        }
    } catch {}
})();
</script>

@if($pdfEnCours)
<script>setTimeout(() => window.location.reload(), 15000);</script>
@endif

@endsection
@extends('layouts.app')

@section('title', 'Message Contact')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@php
    $subjectMap = [
        'registration' => ['label' => 'Inscription', 'icon' => 'fa-file-signature'],
        'pricing'      => ['label' => 'Tarification', 'icon' => 'fa-coins'],
        'schedule'     => ['label' => 'Planning', 'icon' => 'fa-clock'],
        'license'      => ['label' => 'Permis', 'icon' => 'fa-id-card'],
        'other'        => ['label' => 'Autre demande', 'icon' => 'fa-comments'],
    ];
    $subjectInfo = $subjectMap[$contact->subject] ?? ['label' => ucfirst((string) $contact->subject), 'icon' => 'fa-envelope'];

    $statusInfo = match ($contact->status) {
        'new'        => ['label' => 'Nouveau',      'class' => 'cs-badge--new',      'icon' => 'fa-sparkles'],
        'answered'   => ['label' => 'Répondu',      'class' => 'cs-badge--answered', 'icon' => 'fa-check'],
        'ai_replied' => ['label' => 'Réponse IA',   'class' => 'cs-badge--ai',      'icon' => 'fa-robot'],
        'closed'     => ['label' => 'Fermé',        'class' => 'cs-badge--closed',  'icon' => 'fa-lock'],
        default      => ['label' => ucfirst((string) $contact->status), 'class' => 'cs-badge--closed', 'icon' => 'fa-circle'],
    };
@endphp

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CONTACT SHOW v2 — AE-FAGARU PREMIUM MESSAGING
   Fraunces · Inter · JetBrains Mono · Or Champagne
═══════════════════════════════════════════════════════════════ */
:root {
    --void:     #0a0a0f;
    --abyss:    #12121a;
    --carbon:   #1a1a24;
    --surface:  #232330;
    --surface2: #2d2d3d;
    --veil:     rgba(255,255,255,.04);
    --veil2:    rgba(255,255,255,.08);
    --seam:     rgba(255,255,255,.08);

    --text:     #f5f5f7;
    --text-2:   #a8a8b3;
    --text-3:   #6b6b78;
    --text-4:   #4a4a57;

    --gold:     #d4af37;
    --gold-l:   #f4d03f;
    --gold-d:   #b8941f;
    --gold-glow:rgba(212,175,55,.2);
    --gold-dim: rgba(212,175,55,.08);

    --red:      #c0253b;
    --red-dim:  rgba(192,37,59,.12);
    --green:    #10b981;
    --green-dim:rgba(16,185,129,.12);
    --blue:     #3b82f6;
    --blue-dim: rgba(59,130,246,.12);
    --purple:   #8b5cf6;
    --purple-dim:rgba(139,92,246,.12);
    --amber:    #f59e0b;
    --amber-dim:rgba(245,158,11,.12);

    --border:   rgba(255,255,255,.08);
    --border-2: rgba(255,255,255,.12);
    --border-h: rgba(212,175,55,.35);

    --f-display:'Fraunces', Georgia, serif;
    --f-body:   'Inter', -apple-system, sans-serif;
    --f-mono:   'JetBrains Mono', monospace;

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

.cs *, .cs *::before, .cs *::after { box-sizing: border-box; margin: 0; padding: 0; }

.cs {
    background: var(--void);
    color: var(--text);
    font-family: var(--f-body);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
    transition: background .4s var(--ease-smooth), color .4s var(--ease-smooth);
    -webkit-font-smoothing: antialiased;
}

/* ═══════════════════════════════════
   AMBIENT BACKGROUND
═══════════════════════════════════ */
.cs-aurora { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.cs-orb { position: absolute; border-radius: 50%; filter: blur(120px); opacity: .3; }
.cs-orb-1 {
    width: 800px; height: 800px; top: -300px; right: -200px;
    background: radial-gradient(circle, rgba(212,175,55,.12) 0%, transparent 70%);
    animation: auroraDrift 30s ease-in-out infinite;
}
.cs-orb-2 {
    width: 600px; height: 600px; bottom: -200px; left: -150px;
    background: radial-gradient(circle, rgba(59,130,246,.06) 0%, transparent 70%);
    animation: auroraDrift 24s ease-in-out infinite alternate-reverse;
    animation-delay: -8s;
}
.cs-orb-3 {
    width: 500px; height: 500px; top: 45%; left: 40%;
    background: radial-gradient(circle, rgba(139,92,246,.05) 0%, transparent 70%);
    animation: auroraDrift 32s ease-in-out infinite;
    animation-delay: -12s;
}
@keyframes auroraDrift {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(40px, -40px) scale(1.1); }
    66% { transform: translate(-30px, 30px) scale(.92); }
}

.cs-grid-bg {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: radial-gradient(circle, rgba(212,175,55,.04) 1px, transparent 1px);
    background-size: 40px 40px;
    mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 20%, transparent 100%);
}
html:not(.dark) .cs-grid-bg { background-image: radial-gradient(circle, rgba(0,0,0,.04) 1px, transparent 1px); }
html:not(.dark) .cs-orb { opacity: .2; }

.cs-progress {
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
@keyframes shineSweep {
    0% { transform: translateX(-100%) skewX(-20deg); }
    100% { transform: translateX(200%) skewX(-20deg); }
}
@keyframes floatY {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}
@keyframes slideDown {
    from { opacity: 0; transform: scale(.96) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ═══════════════════════════════════
   LAYOUT / REVEAL
═══════════════════════════════════ */
.cs-wrap {
    position: relative; z-index: 3;
    max-width: 1240px; margin: 0 auto;
    padding: clamp(3rem, 5vw, 4.5rem) clamp(1rem, 3vw, 2rem) 6rem;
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

/* ═══════════════════════════════════
   BACK BUTTON + TOOLBAR
═══════════════════════════════════ */
.cs-topbar {
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;
}

.cs-back {
    display: inline-flex; align-items: center; gap: .6rem;
    padding: .65rem 1.1rem; border-radius: var(--r-md);
    color: var(--text-2); text-decoration: none;
    border: 1px solid var(--border);
    background: var(--veil);
    font-family: var(--f-body); font-size: .85rem; font-weight: 600;
    transition: all .25s var(--ease-smooth);
}
.cs-back:hover {
    color: var(--text); border-color: var(--border-h);
    background: var(--gold-dim); transform: translateX(-3px);
}
.cs-back i { transition: transform .25s var(--ease-spring); }
.cs-back:hover i { transform: translateX(-3px); }

.cs-topbar-actions { display: flex; align-items: center; gap: .6rem; }

/* Actions dropdown (⋯) */
.cs-dd-wrap { position: relative; }
.cs-dd-btn {
    width: 42px; height: 42px; border-radius: var(--r-md);
    border: 1px solid var(--border);
    background: var(--veil);
    color: var(--text-2);
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem; cursor: pointer;
    transition: all .25s var(--ease-spring);
}
.cs-dd-btn:hover {
    border-color: var(--gold); color: var(--gold);
    background: var(--gold-dim); transform: rotate(90deg);
}
.cs-dd-menu {
    position: absolute; right: 0; top: calc(100% + 8px);
    min-width: 240px; z-index: 50;
    background: var(--abyss);
    backdrop-filter: blur(20px);
    border: 1px solid var(--border-2);
    border-radius: var(--r-lg);
    overflow: hidden;
    box-shadow: var(--shadow-xl);
    display: none;
}
html:not(.dark) .cs-dd-menu { background: rgba(255,255,255,.98); }
.cs-dd-menu.open { display: block; animation: slideDown .2s var(--ease-out) both; }
.cs-dd-menu::before {
    content: ''; display: block; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.cs-dd-head {
    padding: .85rem 1.1rem; border-bottom: 1px solid var(--border);
    font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
    letter-spacing: .18em; text-transform: uppercase; color: var(--text-3);
}
.cs-dd-item {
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
.cs-dd-item:last-child { border-bottom: none; }
.cs-dd-item:hover {
    border-left-color: var(--gold); padding-left: 1.4rem;
    color: var(--text); background: var(--veil);
}
.cs-dd-item i { width: 18px; text-align: center; flex-shrink: 0; font-size: .85rem; }
.cs-dd-item .ic-eye { color: var(--blue); }
.cs-dd-item .ic-check { color: var(--green); }
.cs-dd-item .ic-del { color: var(--red); }
.cs-dd-item--danger:hover {
    background: var(--red-dim); border-left-color: var(--red); color: var(--red);
}

/* ═══════════════════════════════════
   HERO / PANEL
═══════════════════════════════════ */
.cs-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    position: relative; overflow: hidden;
    transition: border-color .3s, box-shadow .3s;
}
.cs-panel::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.cs-panel:hover {
    border-color: var(--border-h);
    box-shadow: var(--shadow-md);
}

.cs-hero {
    padding: 2rem;
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 1.5rem;
    align-items: center;
}
@media (max-width: 860px) {
    .cs-hero { grid-template-columns: auto 1fr; gap: 1rem; }
    .cs-hero__aside { grid-column: 1 / -1; }
}

.cs-avatar {
    width: 72px; height: 72px; border-radius: var(--r-lg);
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    display: flex; align-items: center; justify-content: center;
    font-family: var(--f-display); font-size: 2rem; font-weight: 700;
    color: var(--void);
    box-shadow: var(--shadow-gold);
    position: relative;
    transition: transform .35s var(--ease-spring);
}
.cs-hero:hover .cs-avatar { transform: scale(1.05) rotate(-3deg); }

.cs-hero__info { min-width: 0; }

.cs-hero__tag {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .2em; text-transform: uppercase;
    color: var(--gold); margin-bottom: .75rem;
    padding: .35rem .85rem;
    background: var(--gold-dim);
    border: 1px solid var(--border-h);
    border-radius: 999px;
}
.cs-hero__tag-pip {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--gold);
    box-shadow: 0 0 8px var(--gold);
    animation: pulseDot 2s ease-in-out infinite;
}

.cs-hero__name {
    font-family: var(--f-display);
    font-size: clamp(1.5rem, 4vw, 2rem);
    font-weight: 700;
    color: var(--text);
    letter-spacing: -.02em;
    line-height: 1.1;
    margin-bottom: .3rem;
}

.cs-hero__email {
    display: inline-flex; align-items: center; gap: .5rem;
    font-family: var(--f-mono); font-size: .78rem; font-weight: 500;
    color: var(--text-3); letter-spacing: .04em;
    text-decoration: none;
    transition: color .2s;
}
.cs-hero__email:hover { color: var(--gold); }

.cs-hero__chips {
    display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .9rem;
}

.cs-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .35rem .75rem; border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--veil);
    color: var(--text-2);
    font-family: var(--f-mono); font-size: .65rem; font-weight: 600;
    letter-spacing: .06em;
    white-space: nowrap;
}
.cs-chip i { font-size: .7rem; color: var(--text-3); }

.cs-chip--unread {
    border-color: var(--gold);
    background: var(--gold-dim);
    color: var(--gold);
}
.cs-chip--unread i {
    color: var(--gold);
    animation: pulseDot 2s ease-in-out infinite;
}

.cs-hero__aside {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .75rem;
    min-width: 280px;
}
@media (max-width: 860px) {
    .cs-hero__aside { grid-template-columns: repeat(2, 1fr); }
}

.cs-meta-card {
    padding: .85rem 1rem;
    border-radius: var(--r-md);
    background: var(--carbon);
    border: 1px solid var(--border);
    transition: border-color .25s;
}
.cs-meta-card:hover { border-color: var(--border-h); }
.cs-meta-label {
    font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
    letter-spacing: .16em; text-transform: uppercase;
    color: var(--text-3); margin-bottom: .3rem;
}
.cs-meta-value {
    font-family: var(--f-body); font-size: .88rem; font-weight: 600;
    color: var(--text); letter-spacing: -.01em;
}

/* ═══════════════════════════════════
   FLASH
═══════════════════════════════════ */
.cs-flash {
    margin-bottom: 1.25rem;
    padding: 1rem 1.25rem;
    border-radius: var(--r-lg);
    border: 1px solid rgba(16,185,129,.3);
    background: var(--green-dim);
    color: var(--green);
    display: flex; align-items: center; gap: .85rem;
    font-size: .88rem; font-weight: 500;
    animation: slideDown .4s var(--ease-out);
}
.cs-flash i { font-size: 1.1rem; }

/* ═══════════════════════════════════
   BADGES
═══════════════════════════════════ */
.cs-badge {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .4rem .9rem; border-radius: 999px;
    font-family: var(--f-mono); font-size: .65rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    border: 1px solid; white-space: nowrap;
    backdrop-filter: blur(6px);
    transition: transform .25s var(--ease-spring);
}
.cs-badge:hover { transform: scale(1.04); }
.cs-badge i { font-size: .7rem; }

.cs-badge--new {
    color: var(--red);
    background: var(--red-dim);
    border-color: rgba(192,37,59,.3);
}
.cs-badge--new i { animation: pulseDot 2s ease infinite; }

.cs-badge--answered {
    color: var(--green);
    background: var(--green-dim);
    border-color: rgba(16,185,129,.3);
}

.cs-badge--ai {
    color: var(--purple);
    background: var(--purple-dim);
    border-color: rgba(139,92,246,.3);
}
.cs-badge--ai i { animation: pulseDot 2.2s ease infinite; }

.cs-badge--closed {
    color: var(--text-3);
    background: var(--veil);
    border-color: var(--border);
}

/* ═══════════════════════════════════
   MAIN GRID
═══════════════════════════════════ */
.cs-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(300px, 1fr);
    gap: 1.25rem;
    margin-top: 1.25rem;
}
@media (max-width: 1024px) {
    .cs-grid { grid-template-columns: 1fr; }
}

.cs-head {
    display: flex; align-items: center; gap: 1rem;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(180deg, var(--carbon) 0%, var(--surface) 100%);
}
.cs-head-title {
    font-family: var(--f-display);
    font-size: 1.15rem; font-weight: 600;
    color: var(--text);
    letter-spacing: -.01em;
    display: flex; align-items: center; gap: .6rem;
}
.cs-head-title i { color: var(--gold); font-size: .95rem; }
.cs-head-sub {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--text-3); margin-top: .2rem;
}

.cs-body { padding: 1.5rem; }

/* ═══════════════════════════════════
   MESSAGE CARD
═══════════════════════════════════ */
.cs-message-card {
    border-radius: var(--r-lg);
    border: 1px solid var(--border);
    background: var(--carbon);
    overflow: hidden;
    position: relative;
}
.cs-message-card::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: linear-gradient(180deg, var(--gold), transparent);
}

.cs-message-head {
    display: flex; align-items: center; gap: 1rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--veil);
}
.cs-message-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    display: flex; align-items: center; justify-content: center;
    font-family: var(--f-display); font-size: 1rem; font-weight: 700;
    color: var(--void);
    flex-shrink: 0;
}
.cs-message-meta { flex: 1; min-width: 0; }
.cs-message-sender {
    font-family: var(--f-body); font-size: .95rem; font-weight: 700;
    color: var(--text);
}
.cs-message-time {
    font-family: var(--f-mono); font-size: .68rem; font-weight: 500;
    color: var(--text-3); letter-spacing: .06em;
    margin-top: .15rem;
}
.cs-message-subject {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .3rem .7rem; border-radius: 999px;
    background: var(--veil2);
    font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--text-2);
}

.cs-message-body {
    padding: 1.5rem 1.25rem;
    font-size: .95rem; line-height: 1.85;
    color: var(--text-2);
    white-space: pre-line;
    font-family: var(--f-body);
}

/* ═══════════════════════════════════
   SIDEBAR STATS
═══════════════════════════════════ */
.cs-sidebar {
    display: flex; flex-direction: column; gap: 1rem;
}

.cs-kpi {
    display: flex; align-items: center; gap: .9rem;
    padding: 1rem 1.1rem;
    border-radius: var(--r-md);
    border: 1px solid var(--border);
    background: var(--carbon);
    transition: all .25s var(--ease-smooth);
}
.cs-kpi:hover {
    border-color: var(--border-h);
    background: var(--gold-dim);
}
.cs-kpi-icon {
    width: 40px; height: 40px; border-radius: var(--r-md);
    background: var(--veil);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 1rem;
    flex-shrink: 0;
    transition: all .3s var(--ease-spring);
}
.cs-kpi:hover .cs-kpi-icon {
    background: var(--gold);
    color: var(--void);
    transform: rotate(-6deg);
}
.cs-kpi-body { flex: 1; min-width: 0; }
.cs-kpi-label {
    font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
    letter-spacing: .16em; text-transform: uppercase;
    color: var(--text-3);
}
.cs-kpi-value {
    font-size: .88rem; font-weight: 600;
    color: var(--text); letter-spacing: -.01em;
    margin-top: .15rem;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* ═══════════════════════════════════
   REPLY BOX
═══════════════════════════════════ */
.cs-reply-section { margin-top: 1.25rem; }

.cs-reply-box {
    border-radius: var(--r-lg);
    border: 1px solid var(--border);
    background: var(--surface);
    overflow: hidden;
    transition: border-color .25s, box-shadow .25s;
}
.cs-reply-box:focus-within {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.cs-reply-top {
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(180deg, var(--carbon) 0%, var(--surface) 100%);
}
.cs-reply-top-left {
    display: flex; align-items: center; gap: .6rem;
}
.cs-reply-top-title {
    font-family: var(--f-display); font-size: 1.05rem; font-weight: 600;
    color: var(--text);
    letter-spacing: -.01em;
}
.cs-reply-top-sub {
    font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--text-3);
}

.cs-textarea {
    width: 100%; min-height: 13rem;
    border: 0; outline: none; resize: vertical;
    padding: 1.25rem 1.25rem;
    background: transparent;
    color: var(--text);
    font-family: var(--f-body);
    font-size: .92rem; font-weight: 400;
    line-height: 1.8;
}
.cs-textarea::placeholder { color: var(--text-4); }

.cs-reply-actions {
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap;
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--veil);
}
.cs-reply-actions-left { display: flex; align-items: center; gap: .7rem; flex-wrap: wrap; }
.cs-reply-actions-right { display: flex; align-items: center; gap: .85rem; flex-wrap: wrap; }

.cs-char-count {
    font-family: var(--f-mono); font-size: .68rem; font-weight: 500;
    letter-spacing: .06em; color: var(--text-3);
}

/* ═══════════════════════════════════
   AI SUGGESTION BANNER
═══════════════════════════════════ */
.cs-ai-banner {
    margin-top: 1rem;
    padding: 1rem 1.25rem;
    border-radius: var(--r-lg);
    border: 1px solid rgba(139,92,246,.3);
    background: linear-gradient(135deg, var(--purple-dim), rgba(139,92,246,.02));
    position: relative; overflow: hidden;
}
.cs-ai-banner::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: var(--purple);
}
.cs-ai-banner-head {
    display: flex; align-items: center; gap: .6rem;
    font-family: var(--f-mono); font-size: .65rem; font-weight: 700;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--purple);
    margin-bottom: .55rem;
}
.cs-ai-banner-head i { font-size: .85rem; }
.cs-ai-banner-body {
    color: var(--text-2);
    font-size: .88rem; line-height: 1.75;
    white-space: pre-line;
    font-style: italic;
}
.cs-ai-banner-actions {
    display: flex; gap: .6rem; margin-top: .85rem; flex-wrap: wrap;
}
.cs-ai-banner-btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .45rem .85rem; border-radius: var(--r-md);
    font-family: var(--f-body); font-size: .78rem; font-weight: 600;
    border: 1px solid rgba(139,92,246,.3);
    background: var(--veil); color: var(--purple);
    cursor: pointer; transition: all .2s var(--ease-smooth);
}
.cs-ai-banner-btn:hover {
    background: var(--purple); color: #fff;
    border-color: var(--purple);
}

/* ═══════════════════════════════════
   BUTTONS
═══════════════════════════════════ */
.cs-btn {
    display: inline-flex; align-items: center; justify-content: center;
    gap: .55rem;
    min-height: 42px; padding: 0 1.25rem;
    border-radius: var(--r-md);
    font-family: var(--f-body); font-size: .85rem; font-weight: 700;
    letter-spacing: .02em;
    text-decoration: none; cursor: pointer;
    border: 1px solid transparent;
    transition: all .3s var(--ease-spring);
    position: relative; overflow: hidden;
    white-space: nowrap;
}
.cs-btn:hover { transform: translateY(-2px); }
.cs-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

.cs-btn-primary {
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--void);
    box-shadow: var(--shadow-sm);
}
.cs-btn-primary::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100px; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: translateX(-100%) skewX(-20deg);
}
.cs-btn-primary:hover::before { animation: shineSweep .7s ease-out; }
.cs-btn-primary:hover { box-shadow: var(--shadow-gold); }

.cs-btn-success {
    background: linear-gradient(135deg, var(--green), #059669);
    color: #fff;
    box-shadow: 0 8px 24px rgba(16,185,129,.28);
}
.cs-btn-success:hover {
    box-shadow: 0 12px 32px rgba(16,185,129,.4);
}

.cs-btn-ghost {
    background: var(--veil);
    border: 1px solid var(--border);
    color: var(--text-2);
}
.cs-btn-ghost:hover {
    background: var(--veil2);
    border-color: var(--border-h);
    color: var(--text);
}

/* ═══════════════════════════════════
   SUCCESS FEEDBACK
═══════════════════════════════════ */
.cs-success-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .55rem 1rem; border-radius: 999px;
    border: 1px solid rgba(16,185,129,.3);
    background: var(--green-dim);
    color: var(--green);
    font-family: var(--f-mono); font-size: .72rem; font-weight: 600;
    letter-spacing: .08em;
    animation: slideDown .35s var(--ease-out);
}

/* ═══════════════════════════════════
   FOOTER SIGNATURE
═══════════════════════════════════ */
.cs-foot-sign {
    text-align: center; margin-top: 4rem;
}
.cs-foot-sig-text {
    font-family: var(--f-mono); font-size: .72rem; font-weight: 500;
    letter-spacing: .25em; text-transform: uppercase;
    color: var(--text-4);
}
.cs-foot-sig-tagline {
    font-family: var(--f-display); font-size: 1.1rem;
    font-style: italic; font-weight: 400;
    color: var(--gold); opacity: .5; margin-top: .5rem;
}
.cs-rule {
    height: 1px;
    background: linear-gradient(to right, transparent, var(--border-h), transparent);
    margin-bottom: 1.5rem;
}

/* ═══════════════════════════════════
   RESPONSIVE
═══════════════════════════════════ */
@media (max-width: 640px) {
    .cs-hero { padding: 1.25rem; }
    .cs-avatar { width: 56px; height: 56px; font-size: 1.5rem; }
    .cs-head { padding: 1rem 1.25rem; }
    .cs-body { padding: 1.25rem; }
    .cs-message-body { padding: 1.25rem 1rem; }
    .cs-reply-actions { flex-direction: column; align-items: stretch; }
    .cs-reply-actions-left, .cs-reply-actions-right { justify-content: center; }
    .cs-btn { width: 100%; }
    .cs-hero__aside { grid-template-columns: 1fr; min-width: 0; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}

:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
</style>

<!-- Ambient background -->
<div class="cs-aurora" aria-hidden="true">
    <div class="cs-orb cs-orb-1"></div>
    <div class="cs-orb cs-orb-2"></div>
    <div class="cs-orb cs-orb-3"></div>
</div>
<div class="cs-grid-bg" aria-hidden="true"></div>
<div class="cs-progress" id="cs-progress"></div>

<div class="cs">
    <div class="cs-wrap">

        {{-- ══════ TOPBAR ══════ --}}
        <div class="cs-topbar rv">
            <a href="{{ route('admin.contacts.index') }}" class="cs-back">
                <i class="fas fa-arrow-left"></i>
                <span>Retour à l'historique</span>
            </a>

            <div class="cs-topbar-actions">
                <span class="cs-badge {{ $statusInfo['class'] }}">
                    <i class="fas {{ $statusInfo['icon'] }}"></i>
                    <span>{{ $statusInfo['label'] }}</span>
                </span>

                <div class="cs-dd-wrap">
                    <button class="cs-dd-btn" type="button" onclick="csToggleDD(this)" aria-label="Actions">
                        <i class="fas fa-ellipsis-vertical"></i>
                    </button>
                    <div class="cs-dd-menu">
                        <div class="cs-dd-head">Actions</div>

                        @unless($contact->is_read)
                        <form action="{{ route('admin.contacts.mark-read', $contact) }}" method="POST" style="margin:0">
                            @csrf
                            <button type="submit" class="cs-dd-item" style="width:100%">
                                <i class="fas fa-envelope-open ic-eye"></i>
                                <span>Marquer comme lu</span>
                            </button>
                        </form>
                        @endunless

                        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $subjectInfo['label'] }}" class="cs-dd-item">
                            <i class="fas fa-envelope ic-eye"></i>
                            <span>Ouvrir dans le client mail</span>
                        </a>

                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="margin:0"
                              onsubmit="return confirm('Supprimer définitivement ce message ?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="cs-dd-item cs-dd-item--danger" style="width:100%">
                                <i class="fas fa-trash-alt ic-del"></i>
                                <span>Supprimer</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════ FLASH ══════ --}}
        @if(session('success'))
        <div class="cs-flash rv d1">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- ══════ HERO ══════ --}}
        <section class="cs-panel cs-hero rv d1">
            <div class="cs-avatar">
                {{ strtoupper(mb_substr($contact->name, 0, 1)) }}
            </div>

            <div class="cs-hero__info">
                <div class="cs-hero__tag">
                    <span class="cs-hero__tag-pip"></span>
                    Message reçu
                </div>
                <h1 class="cs-hero__name">{{ $contact->name }}</h1>
                <a href="mailto:{{ $contact->email }}" class="cs-hero__email">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $contact->email }}</span>
                </a>

                <div class="cs-hero__chips">
                    <span class="cs-chip">
                        <i class="fas {{ $subjectInfo['icon'] }}"></i>
                        <span>{{ $subjectInfo['label'] }}</span>
                    </span>
                    @unless($contact->is_read)
                    <span class="cs-chip cs-chip--unread">
                        <i class="fas fa-circle"></i>
                        <span>Non lu</span>
                    </span>
                    @endunless
                </div>
            </div>

            <div class="cs-hero__aside">
                <div class="cs-meta-card">
                    <div class="cs-meta-label">Reçu le</div>
                    <div class="cs-meta-value">{{ $contact->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="cs-meta-card">
                    <div class="cs-meta-label">Heure</div>
                    <div class="cs-meta-value">{{ $contact->created_at->format('H:i') }}</div>
                </div>
                <div class="cs-meta-card">
                    <div class="cs-meta-label">Il y a</div>
                    <div class="cs-meta-value">{{ $contact->created_at->diffForHumans() }}</div>
                </div>
                <div class="cs-meta-card">
                    <div class="cs-meta-label">Lecture</div>
                    <div class="cs-meta-value">{{ $contact->is_read ? 'Oui' : 'Non' }}</div>
                </div>
            </div>
        </section>

        {{-- ══════ MAIN GRID ══════ --}}
        <div class="cs-grid">

            {{-- Message principal --}}
            <article class="cs-panel rv d2">
                <div class="cs-head">
                    <div>
                        <div class="cs-head-title">
                            <i class="fas fa-message"></i>
                            Message du client
                        </div>
                        <div class="cs-head-sub">Contenu intégral de la demande</div>
                    </div>
                </div>

                <div class="cs-body">
                    <div class="cs-message-card">
                        <div class="cs-message-head">
                            <div class="cs-message-avatar">
                                {{ strtoupper(mb_substr($contact->name, 0, 1)) }}
                            </div>
                            <div class="cs-message-meta">
                                <div class="cs-message-sender">{{ $contact->name }}</div>
                                <div class="cs-message-time">
                                    {{ $contact->created_at->isoFormat('D MMMM YYYY [à] HH:mm') }}
                                </div>
                            </div>
                            <div class="cs-message-subject">
                                <i class="fas {{ $subjectInfo['icon'] }}"></i>
                                <span>{{ $subjectInfo['label'] }}</span>
                            </div>
                        </div>

                        <div class="cs-message-body">{{ $contact->message }}</div>
                    </div>
                </div>
            </article>

            {{-- Sidebar --}}
            <aside class="cs-sidebar rv d3">

                <div class="cs-panel">
                    <div class="cs-head">
                        <div>
                            <div class="cs-head-title">
                                <i class="fas fa-chart-simple"></i>
                                Informations
                            </div>
                            <div class="cs-head-sub">Métadonnées du message</div>
                        </div>
                    </div>
                    <div class="cs-body" style="padding:1rem">
                        <div class="cs-kpi">
                            <div class="cs-kpi-icon"><i class="fas fa-tag"></i></div>
                            <div class="cs-kpi-body">
                                <div class="cs-kpi-label">Sujet</div>
                                <div class="cs-kpi-value">{{ $subjectInfo['label'] }}</div>
                            </div>
                        </div>

                        <div class="cs-kpi" style="margin-top:.6rem">
                            <div class="cs-kpi-icon"><i class="fas fa-circle-check"></i></div>
                            <div class="cs-kpi-body">
                                <div class="cs-kpi-label">Statut actuel</div>
                                <div class="cs-kpi-value">{{ $statusInfo['label'] }}</div>
                            </div>
                        </div>

                        <div class="cs-kpi" style="margin-top:.6rem">
                            <div class="cs-kpi-icon"><i class="fas fa-robot"></i></div>
                            <div class="cs-kpi-body">
                                <div class="cs-kpi-label">Assistance IA</div>
                                <div class="cs-kpi-value">
                                    {{ $contact->ai_reply ? 'Suggestion disponible' : 'Aucune suggestion' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cs-panel">
                    <div class="cs-head">
                        <div>
                            <div class="cs-head-title">
                                <i class="fas fa-bolt"></i>
                                Actions rapides
                            </div>
                        </div>
                    </div>
                    <div class="cs-body" style="padding:1rem; display:grid; gap:.6rem;">
                        <a href="#reply-section" class="cs-btn cs-btn-primary" style="width:100%">
                            <i class="fas fa-reply"></i>
                            <span>Rédiger une réponse</span>
                        </a>
                        <a href="tel:{{ $contact->phone ?? '' }}" class="cs-btn cs-btn-ghost" style="width:100%">
                            <i class="fas fa-phone"></i>
                            <span>Appeler le client</span>
                        </a>
                    </div>
                </div>

            </aside>
        </div>

        {{-- ══════ REPLY SECTION ══════ --}}
        <section
            id="reply-section"
            class="cs-panel cs-reply-section rv d4"
            x-data="{
                success: false,
                aiGenerating: false,
                charCount: document.getElementById('replyBox')?.value.length || 0,
                updateCount(e) { this.charCount = e.target.value.length; },
                async generateAIReply() {
                    this.aiGenerating = true;
                    try {
                        const res = await fetch('{{ route('admin.contacts.ai', $contact) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (data.reply) {
                            const ta = document.getElementById('replyBox');
                            ta.value = data.reply;
                            ta.dispatchEvent(new Event('input'));
                            this.success = true;
                            setTimeout(() => this.success = false, 3500);
                        } else {
                            alert('Erreur lors de la génération de la réponse IA');
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Erreur de connexion');
                    } finally {
                        this.aiGenerating = false;
                    }
                },
                useSuggestion() {
                    const ta = document.getElementById('replyBox');
                    ta.value = @json($contact->ai_reply ?? '');
                    ta.dispatchEvent(new Event('input'));
                    ta.focus();
                }
            }"
        >
            <div class="cs-head">
                <div>
                    <div class="cs-head-title">
                        <i class="fas fa-paper-plane"></i>
                        Répondre au client
                    </div>
                    <div class="cs-head-sub">Rédigez manuellement ou générez une réponse assistée par IA</div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.contacts.reply', $contact) }}">
                @csrf

                @if($contact->ai_reply)
                <div class="cs-ai-banner">
                    <div class="cs-ai-banner-head">
                        <i class="fas fa-robot"></i>
                        <span>Suggestion IA enregistrée</span>
                    </div>
                    <div class="cs-ai-banner-body">{{ $contact->ai_reply }}</div>
                    <div class="cs-ai-banner-actions">
                        <button type="button" @click="useSuggestion()" class="cs-ai-banner-btn">
                            <i class="fas fa-copy"></i>
                            <span>Copier dans le champ</span>
                        </button>
                    </div>
                </div>
                @endif

                <div class="cs-reply-box">
                    <div class="cs-reply-top">
                        <div class="cs-reply-top-left">
                            <i class="fas fa-pen-to-square" style="color:var(--gold)"></i>
                            <div>
                                <div class="cs-reply-top-title">Votre réponse</div>
                                <div class="cs-reply-top-sub">Adresse de destination : {{ $contact->email }}</div>
                            </div>
                        </div>
                        <span class="cs-badge cs-badge--answered" style="pointer-events:none">
                            <i class="fas fa-at"></i>
                            <span>{{ $contact->email }}</span>
                        </span>
                    </div>

                    <textarea
                        name="reply"
                        id="replyBox"
                        rows="10"
                        placeholder="Rédigez votre réponse professionnelle ici..."
                        class="cs-textarea"
                        @input="updateCount($event)"
                    >{{ old('reply', $contact->ai_reply ?? '') }}</textarea>

                    <div class="cs-reply-actions">
                        <div class="cs-reply-actions-left">
                            <button
                                type="button"
                                @click="generateAIReply()"
                                :disabled="aiGenerating"
                                class="cs-btn cs-btn-primary"
                            >
                                <template x-if="!aiGenerating">
                                    <i class="fas fa-wand-magic-sparkles"></i>
                                </template>
                                <template x-if="aiGenerating">
                                    <i class="fas fa-spinner" style="animation:spin .7s linear infinite"></i>
                                </template>
                                <span x-text="aiGenerating ? 'Génération en cours…' : 'Générer avec IA'"></span>
                            </button>

                            <span class="cs-char-count" x-text="charCount + ' caractères'">0 caractères</span>

                            <span x-show="success" x-transition class="cs-success-pill">
                                <i class="fas fa-check-circle"></i>
                                <span>Réponse IA générée</span>
                            </span>
                        </div>

                        <div class="cs-reply-actions-right">
                            <a href="{{ route('admin.contacts.index') }}" class="cs-btn cs-btn-ghost">
                                <i class="fas fa-times"></i>
                                <span>Annuler</span>
                            </a>

                            <button type="submit" class="cs-btn cs-btn-success">
                                <i class="fas fa-paper-plane"></i>
                                <span>{{ __('contact.send') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        {{-- Signature footer --}}
        <div class="cs-foot-sign rv d4">
            <div class="cs-rule"></div>
            <p class="cs-foot-sig-text">AE·Fagaru · Gestion des contacts · Dakar, Sénégal · {{ date('Y') }}</p>
            <p class="cs-foot-sig-tagline">« Précision, confiance, excellence »</p>
        </div>

    </div>
</div>

<script>
/* Progress bar */
const csProgress = document.getElementById('cs-progress');
window.addEventListener('scroll', () => {
    const doc = document.documentElement;
    const ratio = doc.scrollTop / (doc.scrollHeight - doc.clientHeight || 1);
    csProgress.style.transform = `scaleX(${ratio || 0})`;
}, { passive: true });

/* Reveal au scroll */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting) el.classList.add('on');
    }, { threshold: .08 }).observe(el);
});

/* Dropdown actions */
function csToggleDD(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.cs-dd-menu.open').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', (e) => {
    if (!e.target.closest('.cs-dd-wrap')) {
        document.querySelectorAll('.cs-dd-menu.open').forEach(m => m.classList.remove('open'));
    }
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.cs-dd-menu.open').forEach(m => m.classList.remove('open'));
    }
});
</script>

@endsection
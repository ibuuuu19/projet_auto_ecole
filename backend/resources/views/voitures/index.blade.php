@extends('layouts.app')

@section('title', __('fleet.list_title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   FLEET INDEX v2 — AE-FAGARU LUXURY AUTOMOTIVE
   Fraunces · Inter · JetBrains Mono
   Editorial Luxury × Automotive Configurator
═══════════════════════════════════════════════════════════════ */

:root {
    --bg-void: #0a0a0f;
    --bg-deep: #12121a;
    --bg-surface: #1a1a24;
    --bg-raised: #232330;
    --bg-high: #2d2d3d;

    --text: #f5f5f7;
    --text-2: #a8a8b3;
    --text-3: #6b6b78;
    --text-4: #4a4a57;

    --gold: #d4af37;
    --gold-l: #f4d03f;
    --gold-d: #b8941f;
    --gold-glow: rgba(212, 175, 55, 0.2);
    --gold-dim: rgba(212, 175, 55, 0.08);

    --red: #c0253b;
    --red-dim: rgba(192, 37, 59, 0.12);
    --green: #10b981;
    --green-dim: rgba(16, 185, 129, 0.12);
    --blue: #3b82f6;
    --blue-dim: rgba(59, 130, 246, 0.12);
    --amber: #f59e0b;
    --amber-dim: rgba(245, 158, 11, 0.12);

    --border: rgba(255, 255, 255, 0.06);
    --border-2: rgba(255, 255, 255, 0.1);
    --border-h: rgba(212, 175, 55, 0.35);

    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
    --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.4);
    --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.5);
    --shadow-xl: 0 24px 64px rgba(0, 0, 0, 0.6);
    --shadow-gold: 0 12px 40px rgba(212, 175, 55, 0.25);

    --f-display: 'Fraunces', Georgia, serif;
    --f-body: 'Inter', -apple-system, sans-serif;
    --f-mono: 'JetBrains Mono', monospace;

    --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
    --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
    --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
    --ease-cin: cubic-bezier(0.77, 0, 0.175, 1);

    --r-sm: 8px;
    --r-md: 12px;
    --r-lg: 16px;
    --r-xl: 24px;
}

html:not(.dark) {
    --bg-void: #fafaf9;
    --bg-deep: #ffffff;
    --bg-surface: #f5f5f7;
    --bg-raised: #ececed;
    --bg-high: #e4e4e7;
    --text: #0a0a0f;
    --text-2: #3d3d4a;
    --text-3: #6b6b78;
    --text-4: #9d9da8;
    --gold: #b8941f;
    --gold-l: #d4af37;
    --gold-d: #8b6f0f;
    --border: rgba(0, 0, 0, 0.08);
    --border-2: rgba(0, 0, 0, 0.12);
    --border-h: rgba(184, 148, 31, 0.4);
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
    --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.12);
}

.fl *, .fl *::before, .fl *::after { box-sizing: border-box; margin: 0; padding: 0; }

.fl {
    background: var(--bg-void);
    color: var(--text);
    font-family: var(--f-body);
    overflow-x: hidden;
    min-height: 100vh;
    position: relative;
    -webkit-font-smoothing: antialiased;
}

/* ═══════════════════════════════════
   KEYFRAMES
═══════════════════════════════════ */
@keyframes goldShimmer {
    0% { background-position: -200% center; }
    100% { background-position: 200% center; }
}
@keyframes pulseDot {
    0%, 100% { transform: scale(1); opacity: 1; box-shadow: 0 0 0 0 currentColor; }
    50% { transform: scale(1.3); opacity: 0.7; box-shadow: 0 0 0 4px transparent; }
}
@keyframes revealUp {
    from { opacity: 0; transform: translateY(24px); filter: blur(4px); }
    to { opacity: 1; transform: translateY(0); filter: blur(0); }
}
@keyframes aurora1 {
    0%, 100% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(40px, -40px) scale(1.1); }
}
@keyframes aurora2 {
    0%, 100% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(-30px, 30px) scale(1.08); }
}
@keyframes tickerMove {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}
@keyframes cardIn {
    from { opacity: 0; transform: translateY(32px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes borderRun {
    from { background-position: 0% 50%; }
    to { background-position: 300% 50%; }
}
@keyframes scanLine {
    0% { top: -50%; }
    100% { top: 150%; }
}
@keyframes floatY {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}
@keyframes countIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes shineSweep {
    0% { transform: translateX(-100%) skewX(-20deg); }
    100% { transform: translateX(200%) skewX(-20deg); }
}

/* ═══════════════════════════════════
   AMBIENT BACKGROUND
═══════════════════════════════════ */
.fl-aurora { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.fl-orb { position: absolute; border-radius: 50%; filter: blur(120px); opacity: 0.3; }
.fl-orb--1 {
    width: 800px; height: 800px; top: -300px; right: -200px;
    background: radial-gradient(circle, rgba(212, 175, 55, 0.12) 0%, transparent 70%);
    animation: aurora1 30s ease-in-out infinite;
}
.fl-orb--2 {
    width: 600px; height: 600px; bottom: -200px; left: -150px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%);
    animation: aurora2 24s ease-in-out infinite;
    animation-delay: -8s;
}

.fl-grid {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: radial-gradient(circle, rgba(212, 175, 55, 0.04) 1px, transparent 1px);
    background-size: 40px 40px;
    mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 20%, transparent 100%);
}
html:not(.dark) .fl-grid { background-image: radial-gradient(circle, rgba(0, 0, 0, 0.04) 1px, transparent 1px); }
html:not(.dark) .fl-orb { opacity: 0.2; }

.fl-progress {
    position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 9999;
    background: linear-gradient(90deg, var(--gold), var(--gold-l), var(--gold));
    transform-origin: left; transform: scaleX(0);
    box-shadow: 0 0 20px var(--gold-glow);
}

/* ═══════════════════════════════════
   LAYOUT
═══════════════════════════════════ */
.fl-wrap {
    max-width: 1400px; margin: 0 auto;
    padding: clamp(3rem, 6vw, 5rem) clamp(1rem, 3vw, 3rem) 6rem;
    position: relative; z-index: 10;
}

/* ═══════════════════════════════════
   SCROLL REVEAL
═══════════════════════════════════ */
.rv {
    opacity: 0; transform: translateY(24px); filter: blur(4px);
    transition: opacity 0.7s var(--ease-out), transform 0.7s var(--ease-out), filter 0.6s;
}
.rv.on { opacity: 1; transform: none; filter: blur(0); }
.d1 { transition-delay: 0.06s; }
.d2 { transition-delay: 0.12s; }
.d3 { transition-delay: 0.18s; }
.d4 { transition-delay: 0.24s; }
.d5 { transition-delay: 0.30s; }

/* ═══════════════════════════════════
   GOLD TEXT
═══════════════════════════════════ */
.gold-txt {
    background: linear-gradient(90deg, var(--gold-d) 0%, var(--gold) 30%, var(--gold-l) 50%, var(--gold) 70%, var(--gold-d) 100%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.gold-shimmer {
    background: linear-gradient(90deg, var(--gold-d) 0%, var(--gold-l) 40%, #fff8dc 50%, var(--gold-l) 60%, var(--gold-d) 100%);
    background-size: 300% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: goldShimmer 4s linear infinite;
}

/* ═══════════════════════════════════
   PANELS
═══════════════════════════════════ */
.fl-panel {
    background: var(--bg-deep);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    position: relative; overflow: hidden;
    transition: border-color 0.3s, box-shadow 0.3s;
}
.fl-panel::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.fl-panel:hover {
    border-color: var(--border-h);
    box-shadow: var(--shadow-md);
}

/* Section head */
.fl-sect-head {
    display: flex; align-items: center; gap: 1.2rem;
    padding: 1.4rem 1.8rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(180deg, var(--bg-surface) 0%, var(--bg-deep) 100%);
}

.fl-art-num {
    font-family: var(--f-mono); font-size: 0.68rem; letter-spacing: 0.2em;
    color: var(--gold); text-transform: uppercase; font-weight: 600;
    display: flex; align-items: center; gap: 10px; white-space: nowrap; flex-shrink: 0;
}
.fl-art-num::after {
    content: ''; width: 24px; height: 1px;
    background: linear-gradient(90deg, var(--gold), transparent);
}

.fl-icon {
    width: 40px; height: 40px; flex-shrink: 0;
    border: 1px solid var(--border-h);
    border-radius: var(--r-md);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 0.95rem;
    background: var(--gold-dim);
    transition: all 0.35s var(--ease-spring);
}
.fl-icon:hover,
.fl-sect-head:hover .fl-icon {
    background: var(--gold); color: var(--bg-void); border-color: var(--gold);
    transform: rotate(-6deg) scale(1.1);
    box-shadow: var(--shadow-gold);
}

.fl-sect-title {
    font-family: var(--f-display); font-size: 1.2rem; font-weight: 600;
    color: var(--text); line-height: 1.2; letter-spacing: -0.01em;
}
.fl-sect-sub {
    font-family: var(--f-mono); font-size: 0.7rem; letter-spacing: 0.1em;
    text-transform: uppercase; color: var(--text-3); margin-top: 0.25rem;
}

/* Divider */
.fl-rule { height: 1px; background: linear-gradient(to right, transparent, var(--border-h), transparent); }

/* ═══════════════════════════════════
   LABEL / EYEBROW
═══════════════════════════════════ */
.fl-label {
    font-family: var(--f-mono); font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold); display: inline-flex; align-items: center; gap: 12px;
    padding: 0.5rem 1rem;
    background: var(--gold-dim); border: 1px solid var(--border-h);
    border-radius: 999px;
}
.fl-label::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: var(--gold); box-shadow: 0 0 8px var(--gold);
    animation: pulseDot 2s ease-in-out infinite;
}

/* ═══════════════════════════════════
   STAT BAR
═══════════════════════════════════ */
.fl-stat-bar {
    display: grid; grid-template-columns: repeat(4, 1fr);
    border: 1px solid var(--border); border-radius: var(--r-lg);
    overflow: hidden; background: var(--bg-deep);
}
@media (max-width: 768px) {
    .fl-stat-bar { grid-template-columns: repeat(2, 1fr); }
}

.fl-stat {
    padding: 1.5rem 1.2rem; text-align: center;
    border-right: 1px solid var(--border);
    transition: all 0.3s var(--ease-smooth);
    cursor: default; position: relative; overflow: hidden;
}
.fl-stat:last-child { border-right: none; }
.fl-stat::before {
    content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
    background: var(--accent, var(--gold));
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.5s var(--ease-out);
}
.fl-stat:hover {
    background: var(--bg-surface);
}
.fl-stat:hover::before {
    transform: scaleX(1);
}

.fl-stat-value {
    display: block; font-family: var(--f-display);
    font-size: 2.5rem; font-weight: 700; line-height: 1;
    letter-spacing: -0.02em;
    color: var(--accent, var(--gold));
    margin-bottom: 0.5rem;
    animation: countIn 0.6s var(--ease-out) both;
    transition: transform 0.3s var(--ease-spring);
}
.fl-stat:hover .fl-stat-value {
    transform: scale(1.05);
}
.fl-stat-label {
    display: block; font-family: var(--f-mono);
    font-size: 0.7rem; letter-spacing: 0.12em;
    text-transform: uppercase; color: var(--text-3);
}

/* ═══════════════════════════════════
   TICKER
═══════════════════════════════════ */
.fl-ticker {
    background: linear-gradient(135deg, var(--gold), var(--gold-l));
    position: relative; overflow: hidden;
    border-radius: var(--r-md); height: 48px;
    display: flex; align-items: center;
    box-shadow: var(--shadow-gold);
}
.fl-ticker::before, .fl-ticker::after {
    content: ''; position: absolute; top: 0; bottom: 0; width: 80px; z-index: 2;
    pointer-events: none;
}
.fl-ticker::before { left: 0; background: linear-gradient(to right, var(--gold), transparent); }
.fl-ticker::after { right: 0; background: linear-gradient(to left, var(--gold-l), transparent); }

.fl-ticker-inner {
    display: flex; gap: 4rem; white-space: nowrap;
    font-family: var(--f-display); font-size: 1rem; font-weight: 600;
    letter-spacing: 0.08em; color: var(--bg-void);
    animation: tickerMove 30s linear infinite;
}
.fl-ticker-inner span:nth-child(even) { opacity: 0.4; font-size: 0.85rem; }

/* ═══════════════════════════════════
   CONTROLS
═══════════════════════════════════ */
.fl-field-lbl {
    font-family: var(--f-mono); font-size: 0.68rem; font-weight: 600;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--text-3); display: block; margin-bottom: 0.5rem;
}

.fl-input, .fl-select {
    width: 100%; padding: 0.875rem 1.2rem;
    background: var(--bg-surface);
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    color: var(--text); font-family: var(--f-body); font-size: 0.9rem;
    outline: none; appearance: none; -webkit-appearance: none;
    transition: all 0.25s var(--ease-smooth);
}
.fl-input::placeholder { color: var(--text-4); }
.fl-input:focus, .fl-select:focus {
    border-color: var(--gold);
    background: var(--bg-deep);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.fl-select-wrap { position: relative; }
.fl-select-wrap::after {
    content: ''; position: absolute; right: 1.2rem; top: 50%;
    width: 8px; height: 8px;
    border-right: 2px solid var(--gold); border-bottom: 2px solid var(--gold);
    transform: translateY(-70%) rotate(45deg); pointer-events: none;
    transition: transform 0.25s;
}
.fl-select-wrap:focus-within::after { transform: translateY(-30%) rotate(-135deg); }
.fl-select { padding-right: 3rem; cursor: pointer; }
.fl-select option { background: var(--bg-deep); color: var(--text); }

/* Search */
.fl-search-wrap { position: relative; }
.fl-search-wrap i {
    position: absolute; left: 1.15rem; top: 50%; transform: translateY(-50%);
    color: var(--text-3); font-size: 0.85rem; pointer-events: none;
    transition: color 0.25s, transform 0.25s;
}
.fl-search-wrap .fl-input { padding-left: 3rem; }
.fl-search-wrap:focus-within i {
    color: var(--gold);
    transform: translateY(-50%) scale(1.1);
}

/* Add button */
.fl-btn-add {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 0.9rem 1.8rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--bg-void);
    font-family: var(--f-body); font-size: 0.85rem; font-weight: 700;
    letter-spacing: 0.02em;
    border: none; border-radius: var(--r-md); cursor: pointer;
    text-decoration: none; position: relative; overflow: hidden;
    white-space: nowrap; box-shadow: var(--shadow-sm);
    transition: all 0.3s var(--ease-spring);
}
.fl-btn-add::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100px; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transform: translateX(-100%) skewX(-20deg);
    transition: none;
}
.fl-btn-add:hover::before { animation: shineSweep 0.8s ease-out; }
.fl-btn-add:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}
.fl-btn-add > * { position: relative; z-index: 1; }

/* View toggle */
.fl-view-toggle {
    display: flex; border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden;
    background: var(--bg-surface);
}
.fl-view-btn {
    padding: 0.7rem 1.1rem; background: none; border: none;
    color: var(--text-3); font-size: 0.85rem; cursor: pointer;
    transition: all 0.25s var(--ease-smooth);
    display: flex; align-items: center; justify-content: center;
}
.fl-view-btn:not(:last-child) { border-right: 1px solid var(--border); }
.fl-view-btn:hover { color: var(--text); background: var(--bg-raised); }
.fl-view-btn.active {
    background: var(--gold); color: var(--bg-void);
    box-shadow: inset 0 0 0 1px var(--gold);
}

/* Filter checkbox */
.fl-filter-check {
    display: inline-flex; align-items: center; gap: 0.75rem;
    padding: 0.7rem 1.3rem;
    border: 1px solid var(--border); border-radius: var(--r-md);
    font-family: var(--f-body); font-size: 0.85rem; font-weight: 500;
    color: var(--text-2); cursor: pointer;
    background: var(--bg-surface);
    transition: all 0.25s;
}
.fl-filter-check:hover {
    border-color: var(--border-h);
    color: var(--gold);
    background: var(--gold-dim);
}
.fl-filter-check input {
    accent-color: var(--gold); cursor: pointer;
    width: 16px; height: 16px;
}

.fl-reset-btn {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.65rem 1.2rem;
    border: 1px solid rgba(192, 37, 59, 0.3); border-radius: var(--r-md);
    font-family: var(--f-body); font-size: 0.8rem; font-weight: 600;
    color: var(--red); background: var(--red-dim); cursor: pointer;
    text-decoration: none; transition: all 0.25s;
}
.fl-reset-btn:hover {
    background: var(--red); color: #fff; border-color: var(--red);
    transform: translateY(-1px);
}

/* ═══════════════════════════════════
   TABLE VIEW
═══════════════════════════════════ */
.fl-table-wrap {
    overflow-x: auto; -webkit-overflow-scrolling: touch;
}
.fl-table-wrap::-webkit-scrollbar { height: 4px; }
.fl-table-wrap::-webkit-scrollbar-track { background: transparent; }
.fl-table-wrap::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 999px; }

.fl-table { width: 100%; border-collapse: collapse; min-width: 1100px; }

.fl-table thead tr {
    border-bottom: 1px solid var(--border-2);
}
.fl-table th {
    padding: 1.1rem 1.4rem; text-align: left;
    font-family: var(--f-mono); font-size: 0.7rem; font-weight: 600;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--gold); background: var(--bg-surface);
    white-space: nowrap; user-select: none;
    position: sticky; top: 0; z-index: 5;
}
.fl-table th.sortable { cursor: pointer; transition: color 0.2s; }
.fl-table th.sortable:hover { color: var(--gold-l); }
.fl-table th .sort-icon {
    font-size: 0.6rem; opacity: 0.4; margin-left: 6px;
    transition: opacity 0.2s, transform 0.2s;
}
.fl-table th.sortable:hover .sort-icon { opacity: 1; }
.fl-table th.asc .sort-icon { opacity: 1; transform: rotate(180deg); }
.fl-table th.desc .sort-icon { opacity: 1; }

.fl-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.2s;
    position: relative;
    cursor: pointer;
}
.fl-table tbody tr:last-child { border-bottom: none; }
.fl-table tbody tr:hover { background: var(--bg-surface); }
.fl-table tbody tr::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: var(--gold); transform: scaleY(0); transform-origin: center;
    transition: transform 0.3s var(--ease-cin);
}
.fl-table tbody tr:hover::before { transform: scaleY(1); }

.fl-table td {
    padding: 1rem 1.4rem; vertical-align: middle;
    color: var(--text-2); font-size: 0.9rem;
}

/* Vehicle thumb */
.fl-thumb {
    width: 88px; height: 60px;
    border-radius: var(--r-md); overflow: hidden;
    border: 1px solid var(--border-2);
    position: relative; flex-shrink: 0;
    transition: all 0.35s var(--ease-spring);
}
.fl-thumb img {
    width: 100%; height: 100%; object-fit: cover;
    display: block; transition: transform 0.5s var(--ease-out);
}
.fl-table tr:hover .fl-thumb {
    border-color: var(--gold);
    box-shadow: var(--shadow-md);
}
.fl-table tr:hover .fl-thumb img { transform: scale(1.08); }

.fl-thumb::before {
    content: ''; position: absolute; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold-l), transparent);
    opacity: 0.7; z-index: 1;
    animation: scanLine 2.5s linear infinite paused;
}
.fl-table tr:hover .fl-thumb::before { animation-play-state: running; }

/* Marque link */
.fl-marque {
    font-family: var(--f-display); font-size: 1.05rem; font-weight: 600;
    color: var(--text); text-decoration: none;
    transition: color 0.2s;
    letter-spacing: -0.01em;
}
.fl-marque:hover { color: var(--gold); }

/* Plate badge */
.fl-plate {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-family: var(--f-mono); font-size: 0.72rem; font-weight: 500;
    letter-spacing: 0.08em;
    color: var(--text-2); background: var(--bg-surface);
    border: 1px solid var(--border); border-radius: var(--r-sm);
    padding: 0.3rem 0.7rem;
}
.fl-plate i { color: var(--text-3); font-size: 0.65rem; }

/* Tarif */
.fl-tarif {
    display: inline-flex; align-items: baseline; gap: 0.4rem;
    font-family: var(--f-display); font-size: 1.2rem; font-weight: 700;
    letter-spacing: -0.01em;
}
.fl-tarif-cur {
    font-family: var(--f-mono); font-size: 0.65rem; font-weight: 500;
    color: var(--text-3); letter-spacing: 0.1em;
}

/* Status badges */
.fl-badge {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.35rem 0.85rem;
    font-family: var(--f-mono); font-size: 0.68rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    border-radius: 999px; border: 1px solid; white-space: nowrap;
    backdrop-filter: blur(6px);
}
.fl-badge-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: currentColor;
    animation: pulseDot 2s ease infinite;
}

.fl-badge.avail {
    color: var(--green); background: var(--green-dim);
    border-color: rgba(16, 185, 129, 0.3);
}
.fl-badge.rented {
    color: var(--blue); background: var(--blue-dim);
    border-color: rgba(59, 130, 246, 0.3);
}
.fl-badge.rented .fl-badge-dot { animation: none; opacity: 0.6; }
.fl-badge.maint {
    color: var(--amber); background: var(--amber-dim);
    border-color: rgba(245, 158, 11, 0.3);
}
.fl-badge.unavail {
    color: var(--red); background: var(--red-dim);
    border-color: rgba(192, 37, 59, 0.3);
}
.fl-badge.unavail .fl-badge-dot { animation: none; opacity: 0.6; }

/* Dropdown */
.fl-dd-wrap { position: relative; display: inline-block; }

.fl-dd-btn {
    width: 38px; height: 38px; border-radius: var(--r-md);
    border: 1px solid var(--border); background: var(--bg-surface);
    color: var(--text-3); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    transition: all 0.25s var(--ease-spring);
}
.fl-dd-btn:hover {
    border-color: var(--gold);
    color: var(--gold);
    background: var(--gold-dim);
    transform: rotate(90deg);
}

.fl-dd-menu {
    display: none; position: absolute; right: 0; top: calc(100% + 8px);
    min-width: 220px; z-index: 50;
    background: var(--bg-deep);
    backdrop-filter: blur(20px);
    border: 1px solid var(--border-2);
    border-radius: var(--r-md);
    box-shadow: var(--shadow-xl);
    overflow: hidden;
    animation: revealUp 0.25s var(--ease-out) both;
}
.fl-dd-menu.open { display: block; }

.fl-dd-item {
    display: flex; align-items: center; gap: 0.8rem;
    padding: 0.85rem 1.1rem; text-decoration: none; cursor: pointer;
    font-size: 0.85rem; font-weight: 500; color: var(--text-2);
    border-left: 3px solid transparent;
    border-bottom: 1px solid var(--border);
    background: none; border-right: none; border-top: none;
    width: 100%; text-align: left;
    font-family: var(--f-body);
    transition: all 0.2s;
}
.fl-dd-item:last-child { border-bottom: none; }
.fl-dd-item:hover {
    border-left-color: var(--gold);
    padding-left: 1.4rem;
    color: var(--text);
    background: var(--bg-surface);
}
.fl-dd-item .ic {
    width: 28px; flex-shrink: 0; text-align: center;
    font-size: 0.8rem;
}
.fl-dd-item .ic-gold { color: var(--gold); }
.fl-dd-item .ic-red { color: var(--red); }
.fl-dd-item .ic-blue { color: var(--blue); }
.fl-dd-item .ic-heart { color: var(--red); }
.fl-dd-divider { height: 1px; background: var(--border); margin: 0.2rem 0; }

/* ═══════════════════════════════════
   CARDS VIEW
═══════════════════════════════════ */
.fl-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1.5rem;
}
@media (max-width: 480px) {
    .fl-card-grid { grid-template-columns: 1fr; }
}

.fl-card {
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden; position: relative;
    background: var(--bg-deep);
    transition: transform 0.5s var(--ease-out), box-shadow 0.5s, border-color 0.3s;
    cursor: pointer;
    animation: cardIn 0.6s var(--ease-out) both;
}

.fl-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; z-index: 10;
    background: linear-gradient(90deg, transparent, var(--c-holo, var(--gold)) 30%, var(--gold-l) 50%, var(--c-holo, var(--gold)) 70%, transparent);
    opacity: 0; transition: opacity 0.4s;
}
.fl-card:hover::before { opacity: 1; }
.fl-card:hover {
    transform: translateY(-8px);
    border-color: var(--border-h);
    box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}

/* Image */
.fl-card-img {
    position: relative; height: 220px; overflow: hidden;
    background: var(--bg-surface);
}
.fl-card-img img {
    width: 100%; height: 100%; object-fit: cover; display: block;
    transition: transform 0.7s var(--ease-out);
}
.fl-card:hover .fl-card-img img {
    transform: scale(1.08) translateY(-4px);
}

.fl-card-vignette {
    position: absolute; inset: 0; pointer-events: none;
    background: linear-gradient(180deg, transparent 50%, rgba(0, 0, 0, 0.7) 100%);
}
html:not(.dark) .fl-card-vignette {
    background: linear-gradient(180deg, transparent 50%, rgba(255, 255, 255, 0.8) 100%);
}

.fl-card-img::before {
    content: ''; position: absolute; left: 0; right: 0; height: 2px; z-index: 2;
    background: linear-gradient(90deg, transparent, var(--gold-l), transparent);
    opacity: 0; animation: scanLine 2.5s linear infinite paused;
}
.fl-card:hover .fl-card-img::before {
    opacity: 0.8; animation-play-state: running;
}

.fl-card-status {
    position: absolute; top: 14px; right: 14px; z-index: 4;
}

.fl-card-year {
    position: absolute; bottom: 14px; left: 14px; z-index: 4;
    font-family: var(--f-mono); font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.1em;
    color: #fff;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(10px);
    padding: 0.35rem 0.75rem; border-radius: var(--r-sm);
    border: 1px solid rgba(255, 255, 255, 0.15);
}
html:not(.dark) .fl-card-year {
    color: var(--bg-void);
    background: rgba(255, 255, 255, 0.8);
    border-color: rgba(0, 0, 0, 0.1);
}

/* Premium badge */
.fl-card-premium {
    position: absolute; top: 14px; left: 14px; z-index: 4;
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.35rem 0.75rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--bg-void);
    font-family: var(--f-mono); font-size: 0.65rem; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase;
    border-radius: 999px;
    box-shadow: var(--shadow-gold);
}

/* Body */
.fl-card-body { padding: 1.5rem; }

.fl-card-brand {
    font-family: var(--f-mono); font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 0.4rem;
    display: flex; align-items: center; gap: 0.5rem;
}
.fl-card-brand::before {
    content: ''; width: 20px; height: 2px;
    background: var(--gold); flex-shrink: 0;
}

.fl-card-name {
    font-family: var(--f-display); font-size: 1.5rem; font-weight: 600;
    color: var(--text); line-height: 1.15; margin-bottom: 1rem;
    letter-spacing: -0.01em;
    transition: color 0.3s;
}
.fl-card:hover .fl-card-name { color: var(--gold); }

.fl-card-plate { margin-bottom: 1.2rem; }

/* Tarif block */
.fl-card-tarif {
    display: flex; align-items: center; gap: 1rem;
    padding: 1rem 1.2rem;
    border: 1px solid var(--border-h); border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--gold-dim), rgba(212, 175, 55, 0.04));
    margin-bottom: 1.2rem;
    position: relative; overflow: hidden;
    transition: all 0.3s;
}
.fl-card:hover .fl-card-tarif {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.fl-card-tarif-icon {
    width: 40px; height: 40px; flex-shrink: 0; border-radius: var(--r-md);
    background: var(--gold); color: var(--bg-void);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; position: relative;
    transition: transform 0.3s var(--ease-spring);
}
.fl-card:hover .fl-card-tarif-icon {
    transform: rotate(-8deg) scale(1.08);
}
.fl-tarif-num {
    font-family: var(--f-display); font-size: 1.75rem; font-weight: 700;
    line-height: 1; letter-spacing: -0.02em;
    position: relative;
}
.fl-tarif-unit {
    font-family: var(--f-mono); font-size: 0.68rem; font-weight: 500;
    letter-spacing: 0.1em; color: var(--text-3);
    position: relative;
}

/* Progress */
.fl-prog-wrap { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.2rem; }
.fl-prog-track {
    flex: 1; height: 3px; background: var(--bg-raised);
    border-radius: 999px; overflow: hidden;
}
.fl-prog-fill {
    height: 100%; border-radius: 999px;
    background: linear-gradient(90deg, var(--gold), var(--gold-l));
    transform: scaleX(0); transform-origin: left;
    transition: transform 1s var(--ease-out);
}
.fl-card.in-view .fl-prog-fill,
.fl-card:hover .fl-prog-fill {
    transform: scaleX(var(--prog, 0.6));
}
.fl-prog-lbl {
    font-family: var(--f-mono); font-size: 0.68rem; font-weight: 500;
    letter-spacing: 0.08em; text-transform: uppercase;
    color: var(--text-3); white-space: nowrap; flex-shrink: 0;
}

/* Card actions */
.fl-card-actions {
    display: flex; gap: 0.6rem;
    border-top: 1px solid var(--border);
    padding-top: 1.2rem;
}

.fl-ca-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;
    padding: 0.7rem 1rem; border-radius: var(--r-md);
    font-family: var(--f-body); font-size: 0.85rem; font-weight: 600;
    border: 1px solid; cursor: pointer; text-decoration: none;
    background: none; transition: all 0.25s var(--ease-spring);
    white-space: nowrap;
}
.fl-ca-btn:hover { transform: translateY(-2px); }

.fl-ca-btn-primary {
    flex: 1; justify-content: center;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--bg-void); border-color: var(--gold);
    box-shadow: var(--shadow-sm);
    position: relative; overflow: hidden;
}
.fl-ca-btn-primary::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100px; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: translateX(-100%) skewX(-20deg);
}
.fl-ca-btn-primary:hover::before { animation: shineSweep 0.7s ease-out; }
.fl-ca-btn-primary:hover { box-shadow: var(--shadow-gold); }

.fl-ca-btn-ghost {
    color: var(--text-2); border-color: var(--border);
    background: var(--bg-surface);
}
.fl-ca-btn-ghost:hover {
    color: var(--text); border-color: var(--border-h);
    background: var(--bg-raised);
}

.fl-ca-btn-edit {
    color: var(--blue); border-color: rgba(59, 130, 246, 0.3);
    background: var(--blue-dim);
}
.fl-ca-btn-edit:hover {
    background: var(--blue); color: #fff; border-color: var(--blue);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
}

.fl-ca-btn-del {
    color: var(--red); border-color: rgba(192, 37, 59, 0.3);
    background: var(--red-dim);
}
.fl-ca-btn-del:hover {
    background: var(--red); color: #fff; border-color: var(--red);
    box-shadow: 0 8px 20px rgba(192, 37, 59, 0.3);
}

.fl-ca-btn-fav {
    width: 42px; height: 42px; padding: 0; flex-shrink: 0;
    color: var(--red); border-color: rgba(192, 37, 59, 0.3);
    background: var(--red-dim);
}
.fl-ca-btn-fav:hover {
    background: var(--red); color: #fff; border-color: var(--red);
    transform: scale(1.08) rotate(-8deg);
    box-shadow: 0 8px 20px rgba(192, 37, 59, 0.3);
}

.fl-card-admin { display: flex; gap: 0.6rem; margin-top: 0.6rem; }

/* ═══════════════════════════════════
   COMPACT VIEW
═══════════════════════════════════ */
.fl-compact-row {
    display: flex; align-items: center; gap: 1.5rem;
    padding: 1.1rem 1.8rem;
    border-bottom: 1px solid var(--border);
    position: relative;
    transition: all 0.3s var(--ease-smooth);
}
.fl-compact-row:last-child { border-bottom: none; }
.fl-compact-row:hover {
    background: var(--bg-surface);
    padding-left: 2.2rem;
}
.fl-compact-row::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: var(--gold); transform: scaleY(0); transform-origin: bottom;
    transition: transform 0.3s var(--ease-cin);
}
.fl-compact-row:hover::before { transform: scaleY(1); }

.fl-compact-thumb {
    width: 76px; height: 52px; border-radius: var(--r-md); overflow: hidden;
    border: 1px solid var(--border-2); flex-shrink: 0;
    transition: all 0.3s var(--ease-spring);
}
.fl-compact-thumb img {
    width: 100%; height: 100%; object-fit: cover;
    display: block; transition: transform 0.4s;
}
.fl-compact-row:hover .fl-compact-thumb {
    border-color: var(--gold);
    box-shadow: var(--shadow-md);
}
.fl-compact-row:hover .fl-compact-thumb img { transform: scale(1.08); }

.fl-compact-info { flex: 1; min-width: 0; }
.fl-compact-name {
    font-family: var(--f-display); font-size: 1.1rem; font-weight: 600;
    color: var(--text); transition: color 0.2s;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    letter-spacing: -0.01em;
}
.fl-compact-row:hover .fl-compact-name { color: var(--gold); }
.fl-compact-meta {
    font-family: var(--f-mono); font-size: 0.72rem; font-weight: 500;
    color: var(--text-3); letter-spacing: 0.08em; margin-top: 0.25rem;
}

.fl-compact-right {
    display: flex; align-items: center; gap: 1rem; flex-shrink: 0;
}
.fl-compact-tarif {
    font-family: var(--f-display); font-size: 1.2rem; font-weight: 700;
    letter-spacing: -0.01em; white-space: nowrap;
}
.fl-compact-tarif-cur {
    font-family: var(--f-mono); font-size: 0.62rem; font-weight: 500;
    color: var(--text-3); letter-spacing: 0.1em;
    -webkit-text-fill-color: var(--text-3);
    background: none;
}
.fl-compact-action {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    color: var(--bg-void);
    font-family: var(--f-body); font-size: 0.8rem; font-weight: 700;
    letter-spacing: 0.02em;
    border: none; border-radius: var(--r-md); cursor: pointer;
    text-decoration: none; box-shadow: var(--shadow-sm);
    transition: all 0.3s var(--ease-spring);
}
.fl-compact-action:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}

/* ═══════════════════════════════════
   EMPTY STATE
═══════════════════════════════════ */
.fl-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 5rem 2rem; gap: 1.2rem;
}
.fl-empty-icon {
    width: 72px; height: 72px; border-radius: var(--r-lg);
    border: 2px dashed var(--border-2);
    background: var(--bg-surface);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: var(--text-3);
    animation: floatY 3s ease-in-out infinite;
}
.fl-empty-text {
    font-family: var(--f-display); font-size: 1.2rem; font-weight: 500;
    color: var(--text-2); text-align: center;
}
.fl-empty-sub {
    font-family: var(--f-body); font-size: 0.9rem;
    color: var(--text-3); text-align: center;
    max-width: 400px; line-height: 1.6;
}
.fl-no-results td { padding: 3rem; text-align: center; }

/* ═══════════════════════════════════
   FOOTER SIGNATURE
═══════════════════════════════════ */
.fl-foot-sign {
    text-align: center; margin-top: 4rem;
}
.fl-foot-sig-text {
    font-family: var(--f-mono); font-size: 0.7rem; font-weight: 500;
    letter-spacing: 0.25em; text-transform: uppercase;
    color: var(--text-4);
}
.fl-foot-sig-tagline {
    font-family: var(--f-display); font-size: 1.1rem;
    font-style: italic; font-weight: 400;
    color: var(--gold); opacity: 0.5; margin-top: 0.5rem;
    letter-spacing: 0.01em;
}

/* ═══════════════════════════════════
   INFO HINT
═══════════════════════════════════ */
.fl-hint {
    display: flex; align-items: center; gap: 0.85rem;
    padding: 1rem 1.4rem; margin-bottom: 1.5rem;
    border-left: 3px solid var(--gold);
    background: var(--gold-dim);
    border-radius: 0 var(--r-md) var(--r-md) 0;
    font-size: 0.88rem; color: var(--text-2);
}
.fl-hint i {
    color: var(--gold); flex-shrink: 0; font-size: 1rem;
}

/* ═══════════════════════════════════
   RESPONSIVE
═══════════════════════════════════ */
@media (max-width: 768px) {
    .fl-compact-row {
        flex-wrap: wrap; gap: 1rem; padding: 1rem 1.2rem;
    }
    .fl-compact-right { width: 100%; justify-content: space-between; }
    .fl-ticker-inner { font-size: 0.85rem; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}

:focus-visible {
    outline: 2px solid var(--gold);
    outline-offset: 2px;
}
</style>

<!-- Progress bar -->
<div class="fl-progress" id="fl-prog"></div>

<div class="fl">
    <!-- Ambient background -->
    <div class="fl-aurora" aria-hidden="true">
        <div class="fl-orb fl-orb--1"></div>
        <div class="fl-orb fl-orb--2"></div>
    </div>
    <div class="fl-grid" aria-hidden="true"></div>

    <div class="fl-wrap">

        {{-- ══════════════════════════════════════════
             ① HERO HEADER
        ══════════════════════════════════════════ --}}
        <header style="margin-bottom:3.5rem" class="rv">
            <div style="margin-bottom:1.5rem">
                <span class="fl-label">Parc automobile AE-Fagaru</span>
            </div>

            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;flex-wrap:wrap;margin-bottom:2.5rem">
                <h1 style="
                    font-family:var(--f-display);
                    font-size:clamp(3rem, 8vw, 6rem);
                    font-weight:700;
                    letter-spacing:-0.03em;
                    line-height:0.95;
                    color:var(--text);">
                    {{ __('fleet.list_title') }}
                </h1>
                <p style="font-size:1rem;line-height:1.7;color:var(--text-2);max-width:360px;padding-bottom:.5rem">
                    {{ __('fleet.manage_fleet') }}
                </p>
            </div>

            {{-- Stat bar --}}
            @php
                $total = $voitures->total ?? $voitures->count();
                $dispo = $voitures->where(fn($v) => $v->statutReel() === 'disponible')->count();
                $loueur = $voitures->where(fn($v) => $v->statutReel() === 'louée')->count();
                $maint = $voitures->where(fn($v) => $v->statutReel() === 'maintenance')->count();
            @endphp

            <div class="fl-stat-bar rv d1">
                <div class="fl-stat" style="--accent:var(--gold)">
                    <span class="fl-stat-value">{{ $total }}</span>
                    <span class="fl-stat-label">{{ __('fleet.total_vehicles') }}</span>
                </div>
                <div class="fl-stat" style="--accent:var(--green)">
                    <span class="fl-stat-value">{{ $dispo }}</span>
                    <span class="fl-stat-label">Disponibles</span>
                </div>
                <div class="fl-stat" style="--accent:var(--blue)">
                    <span class="fl-stat-value">{{ $loueur }}</span>
                    <span class="fl-stat-label">En location</span>
                </div>
                <div class="fl-stat" style="--accent:var(--amber)">
                    <span class="fl-stat-value">{{ $maint }}</span>
                    <span class="fl-stat-label">Maintenance</span>
                </div>
            </div>

            <div class="fl-rule" style="margin-top:2.5rem"></div>
        </header>

        {{-- ══════════════════════════════════════════
             ② TICKER
        ══════════════════════════════════════════ --}}
        <div class="fl-ticker rv d2" style="margin-bottom:2.5rem">
            <div class="fl-ticker-inner">
                @foreach(array_fill(0, 2, null) as $_)
                    <span>PARC AUTOMOBILE</span><span>✦</span>
                    <span>VÉHICULES DISPONIBLES</span><span>✦</span>
                    <span>FORMATION CONDUITE</span><span>✦</span>
                    <span>EXCELLENCE & SÉCURITÉ</span><span>✦</span>
                    <span>AE-FAGARU · DAKAR</span><span>✦</span>
                @endforeach
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             ③ CONTROLS
        ══════════════════════════════════════════ --}}
        <div class="fl-panel rv d2" style="margin-bottom:1.5rem">
            <div class="fl-sect-head">
                <span class="fl-art-num">Art. I</span>
                <div class="fl-icon"><i class="fas fa-sliders"></i></div>
                <div>
                    <div class="fl-sect-title">Filtres & Recherche</div>
                    <div class="fl-sect-sub">Personnaliser l'affichage du parc</div>
                </div>
            </div>

            <div style="padding:1.6rem 1.8rem;display:flex;flex-wrap:wrap;align-items:flex-end;gap:1.25rem">
                @if(auth()->check() && auth()->user()->is_admin)
                <div>
                    <label class="fl-field-lbl">Action</label>
                    <a href="{{ route('admin.voitures.create') }}" class="fl-btn-add">
                        <i class="fas fa-plus" style="font-size:.8rem"></i>
                        <span>{{ __('fleet.add_vehicle') }}</span>
                    </a>
                </div>
                @endif

                <div style="flex:1;min-width:220px">
                    <label class="fl-field-lbl" for="fl-search">Recherche</label>
                    <div class="fl-search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" id="fl-search"
                               placeholder="{{ __('fleet.search_placeholder') }}"
                               class="fl-input">
                    </div>
                </div>

                <div style="min-width:180px">
                    <label class="fl-field-lbl">Trier par</label>
                    <div class="fl-select-wrap">
                        <select id="fl-sort" class="fl-select">
                            <option value="">— Défaut —</option>
                            <option value="marque">Marque A→Z</option>
                            <option value="tarif_asc">Tarif croissant</option>
                            <option value="tarif_desc">Tarif décroissant</option>
                            <option value="annee">Année (récent)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="fl-field-lbl">Vue</label>
                    <div class="fl-view-toggle">
                        <button class="fl-view-btn active" data-view="table" title="Tableau">
                            <i class="fas fa-table-list"></i>
                        </button>
                        <button class="fl-view-btn" data-view="cards" title="Cartes">
                            <i class="fas fa-grip"></i>
                        </button>
                        <button class="fl-view-btn" data-view="compact" title="Compacte">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>

            @if(auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_admin_principal))
            <div style="padding:.85rem 1.8rem 1.4rem;border-top:1px solid var(--border);display:flex;flex-wrap:wrap;align-items:center;gap:1rem">
                <form method="GET" action="{{ route('voitures.index') }}" style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
                    <label class="fl-filter-check">
                        <input type="checkbox" name="rented" value="1"
                               onchange="this.form.submit()"
                               {{ request('rented') == '1' ? 'checked' : '' }}>
                        <span>{{ __('fleet.filter_rented') }}</span>
                    </label>
                    @if(request('rented') == '1')
                        <a href="{{ route('voitures.index') }}" class="fl-reset-btn">
                            <i class="fas fa-times" style="font-size:.7rem"></i>
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>
            @endif
        </div>

        {{-- ══════════════════════════════════════════
             ④ INFO HINT
        ══════════════════════════════════════════ --}}
        <div class="fl-hint rv d3">
            <i class="fas fa-circle-info"></i>
            <span>{{ __('fleet.marque_sort_hint') }}</span>
        </div>

        {{-- ══════════════════════════════════════════
             ⑤ TABLE VIEW (8 colonnes alignées)
        ══════════════════════════════════════════ --}}
        <div id="view-table" class="fl-panel rv d3">
            <div class="fl-sect-head">
                <span class="fl-art-num">Art. II</span>
                <div class="fl-icon"><i class="fas fa-car"></i></div>
                <div>
                    <div class="fl-sect-title">{{ __('fleet.list_title') }}</div>
                    <div class="fl-sect-sub">{{ __('fleet.fleet_management') }}</div>
                </div>
            </div>

            <div class="fl-table-wrap">
                <table class="fl-table" id="fl-table">
                    <thead>
                        <tr>
                            <th > 
                            </th>
                            <th style="width:180px" data-col="1" data-type="img">
                                {{ __('fleet.photo') }}
                            </th>

                            <th class="sortable" data-col="2" data-type="text">
                                {{ __('fleet.brand') }} <i class="fas fa-sort sort-icon"></i>
                            </th>
                            
                            <th class="sortable" data-col="3" data-type="text">
                                {{ __('fleet.model') }} <i class="fas fa-sort sort-icon"></i>
                            </th>

                            <th style="width:160px" data-col="4" data-type="text">
                                {{ __('fleet.plate') }}
                            </th>

                            <th class="sortable" data-col="5" data-type="num" style="width:120px">
                                {{ __('fleet.year') }} <i class="fas fa-sort sort-icon"></i>
                            </th>

                            <th class="sortable" data-col="6" data-type="num" style="width:160px">
                                {{ __('fleet.daily_rate') }} <i class="fas fa-sort sort-icon"></i>
                            </th>

                            <th style="width:160px" data-col="7" data-type="text">
                                {{ __('fleet.status') }}
                            </th>

                            <th style="text-align:center;width:80px" data-col="8" data-type="text">
                                {{ __('fleet.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody id="fl-tbody">
                        @forelse($voitures as $voiture)
                            @php
                                $stat = $voiture->statutReel();
                                $badgeClass = match($stat) {
                                    'disponible'   => 'avail',
                                    'louée'        => 'rented',
                                    'maintenance'  => 'maint',
                                    default        => 'unavail',
                                };
                                $statusLabels = [
                                    'disponible'   => __('fleet.status_available'),
                                    'louée'        => __('fleet.status_rented'),
                                    'maintenance'  => __('fleet.status_maintenance'),
                                    'indisponible' => __('fleet.status_unavailable'),
                                ];
                                $imgPath = $voiture->image ? 'storage/'.$voiture->image : null;
                                $imgExists = $imgPath && file_exists(public_path($imgPath));
                                $imgSrc = $imgExists ? asset($imgPath)
                                    : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=200';
                            @endphp
                            <tr>
                                {{-- 1 · Photo --}}
                                <td>
                                    <div class="fl-thumb" style="width:120px;height:80px;overflow:hidden;border-radius:var(--r-md);border:1px solid var(--border-2)">
                                        <img src="{{ $imgSrc }}" alt="{{ $voiture->marque }}">
                                    </div>
                                </td>
                                {{-- 2 · Marque --}}
                                <td>
                                    <a href="{{ route('voitures.show', $voiture->id) }}" class="fl-marque">
                                        {{ $voiture->marque }}
                                    </a>
                                </td>
                                {{-- 3 · Modèle --}}
                                <td style="color:var(--text-2)">{{ $voiture->modele }}</td>
                                {{-- 4 · Immatriculation --}}
                                <td>
                                    <div class="fl-plate">
                                        <i class="fas fa-id-card"></i>
                                        {{ $voiture->immatriculation }}
                                    </div>
                                </td>
                                {{-- 5 · Année --}}
                                <td style="font-family:var(--f-mono);font-size:.85rem;color:var(--text-2)">
                                    {{ $voiture->annee }}
                                </td>
                                {{-- 6 · Tarif --}}
                                <td>
                                    <div class="fl-tarif">
                                        <span class="gold-txt">{{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}</span>
                                        <span class="fl-tarif-cur">FCFA</span>
                                    </div>
                                </td>
                                {{-- 7 · Statut --}}
                                <td>
                                    <span class="fl-badge {{ $badgeClass }}">
                                        <span class="fl-badge-dot"></span>
                                        {{ $statusLabels[$stat] ?? $stat }}
                                    </span>
                                </td>
                                {{-- 8 · Actions --}}
                                <td style="text-align:center">
                                    <div class="fl-dd-wrap">
                                        <button class="fl-dd-btn" onclick="toggleDD(this)" type="button">
                                            <i class="fas fa-ellipsis-vertical"></i>
                                        </button>
                                        <div class="fl-dd-menu">
                                            <a href="{{ route('voitures.show', $voiture->id) }}" class="fl-dd-item">
                                                <span class="ic ic-blue"><i class="fas fa-eye"></i></span>
                                                {{ __('fleet.view_details') }}
                                            </a>
                                            <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" style="margin:0">
                                                @csrf
                                                <button type="submit" class="fl-dd-item">
                                                    <span class="ic ic-heart"><i class="fas fa-heart"></i></span>
                                                    {{ __('fleet.add_to_favorites') }}
                                                </button>
                                            </form>
                                            @if(auth()->check() && auth()->user()->is_admin)
                                                <div class="fl-dd-divider"></div>
                                                <a href="{{ route('admin.voitures.edit', $voiture->id) }}" class="fl-dd-item">
                                                    <span class="ic ic-gold"><i class="fas fa-pen"></i></span>
                                                    {{ __('fleet.edit') }}
                                                </a>
                                                <form method="POST" action="{{ route('admin.voitures.destroy', $voiture->id) }}"
                                                    style="margin:0" onsubmit="return confirm('{{ __('fleet.delete_confirm') }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="fl-dd-item">
                                                        <span class="ic ic-red"><i class="fas fa-trash"></i></span>
                                                        {{ __('fleet.delete') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="fl-no-results">
                                <td colspan="8">
                                    <div class="fl-empty">
                                        <div class="fl-empty-icon"><i class="fas fa-car"></i></div>
                                        <p class="fl-empty-text">{{ __('fleet.no_vehicle') }}</p>
                                        <p class="fl-empty-sub">{{ __('fleet.no_vehicles_exist') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             ⑥ CARDS VIEW
        ══════════════════════════════════════════ --}}
        <div id="view-cards" style="display:none">
            <div class="fl-card-grid">
                @forelse($voitures as $voiture)
                    @php
                        $stat2 = $voiture->statutReel();
                        $imgPath2 = $voiture->image ? 'storage/'.$voiture->image : null;
                        $imgExists2 = $imgPath2 && file_exists(public_path($imgPath2));
                        $imgSrc2 = $imgExists2 ? asset($imgPath2)
                            : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=800';
                        $accent = match($stat2) {
                            'disponible'  => 'gold',
                            'louée'       => 'blue',
                            'maintenance' => 'amber',
                            default       => 'red',
                        };
                        $accentColors = [
                            'gold'  => ['holo' => 'rgba(212,175,55,.8)'],
                            'blue'  => ['holo' => 'rgba(59,130,246,.8)'],
                            'amber' => ['holo' => 'rgba(245,158,11,.8)'],
                            'red'   => ['holo' => 'rgba(192,37,59,.8)'],
                        ];
                        $col = $accentColors[$accent];
                        $badgeClass2 = match($stat2) { 'disponible'=>'avail','louée'=>'rented','maintenance'=>'maint',default=>'unavail' };
                        $statusLabels2 = ['disponible'=>__('fleet.status_available'),'louée'=>__('fleet.status_rented'),'maintenance'=>__('fleet.status_maintenance'),'indisponible'=>__('fleet.status_unavailable')];
                        $maxT = 80000;
                        $prog = min(100, round(($voiture->tarif_journalier / $maxT) * 100));
                        $isPremium = $voiture->tarif_journalier > 50000;
                    @endphp
                    <div class="fl-card"
                         style="--c-holo:{{ $col['holo'] }};--prog:{{ $prog/100 }}">
                        <div class="fl-card-img">
                            <img src="{{ $imgSrc2 }}" alt="{{ $voiture->marque }} {{ $voiture->modele }}" loading="lazy">
                            <div class="fl-card-vignette"></div>

                            @if($isPremium)
                            <div class="fl-card-premium">
                                <i class="fas fa-gem" style="font-size:.6rem"></i>
                                Premium
                            </div>
                            @endif

                            <div class="fl-card-status">
                                <span class="fl-badge {{ $badgeClass2 }}">
                                    <span class="fl-badge-dot"></span>
                                    {{ $statusLabels2[$stat2] ?? $stat2 }}
                                </span>
                            </div>
                            @if($voiture->annee)
                            <div class="fl-card-year">{{ $voiture->annee }}</div>
                            @endif
                        </div>

                        <div class="fl-card-body">
                            <div class="fl-card-brand">{{ $voiture->marque }}</div>
                            <a href="{{ route('voitures.show', $voiture->id) }}" style="text-decoration:none;color:inherit">
                                <div class="fl-card-name">{{ $voiture->modele }}</div>
                            </a>

                            @if($voiture->immatriculation)
                            <div class="fl-card-plate">
                                <div class="fl-plate">
                                    <i class="fas fa-id-card"></i>
                                    {{ $voiture->immatriculation }}
                                </div>
                            </div>
                            @endif

                            <div class="fl-card-tarif">
                                <div class="fl-card-tarif-icon"><i class="fas fa-coins"></i></div>
                                <div style="flex:1;position:relative;z-index:1">
                                    <div class="fl-tarif-unit">{{ __('fleet.daily_rate') }}</div>
                                    <div style="display:flex;align-items:baseline;gap:.35rem">
                                        <span class="fl-tarif-num gold-shimmer">{{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}</span>
                                        <span class="fl-tarif-unit">FCFA / j</span>
                                    </div>
                                </div>
                            </div>

                            <div class="fl-prog-wrap">
                                <div class="fl-prog-track"><div class="fl-prog-fill"></div></div>
                                <span class="fl-prog-lbl">{{ $prog }}% du max</span>
                            </div>

                            <div class="fl-card-actions">
                                <a href="{{ route('voitures.show', $voiture->id) }}" class="fl-ca-btn fl-ca-btn-primary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" style="margin:0">
                                    @csrf
                                    <button type="submit" class="fl-ca-btn fl-ca-btn-fav" title="Favoris">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </form>
                            </div>

                            @if(auth()->check() && auth()->user()->is_admin)
                            <div class="fl-card-admin">
                                <a href="{{ route('admin.voitures.edit', $voiture->id) }}" class="fl-ca-btn fl-ca-btn-edit" style="flex:1">
                                    <i class="fas fa-pen"></i> {{ __('fleet.edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.voitures.destroy', $voiture->id) }}"
                                      onsubmit="return confirm('{{ __('fleet.delete_confirm') }}')" style="flex:1;margin:0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="fl-ca-btn fl-ca-btn-del" style="width:100%">
                                        <i class="fas fa-trash"></i> {{ __('fleet.delete') }}
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="fl-empty" style="grid-column:1/-1">
                        <div class="fl-empty-icon"><i class="fas fa-car"></i></div>
                        <p class="fl-empty-text">{{ __('fleet.no_vehicle') }}</p>
                        <p class="fl-empty-sub">{{ __('fleet.no_vehicles_exist') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             ⑦ COMPACT VIEW
        ══════════════════════════════════════════ --}}
        <div id="view-compact" class="fl-panel" style="display:none">
            <div class="fl-sect-head">
                <span class="fl-art-num">Art. III</span>
                <div class="fl-icon"><i class="fas fa-bars"></i></div>
                <div>
                    <div class="fl-sect-title">{{ __('fleet.compact_view') }}</div>
                    <div class="fl-sect-sub">{{ __('fleet.compact_list') }}</div>
                </div>
            </div>
            <div class="fl-compact">
                @forelse($voitures as $voiture)
                    @php
                        $imgPath3 = $voiture->image ? 'storage/'.$voiture->image : null;
                        $imgExists3 = $imgPath3 && file_exists(public_path($imgPath3));
                        $imgSrc3 = $imgExists3 ? asset($imgPath3)
                            : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=200';
                    @endphp
                    <div class="fl-compact-row">
                        <div class="fl-compact-thumb">
                            <img src="{{ $imgSrc3 }}" alt="{{ $voiture->marque }}">
                        </div>
                        <div class="fl-compact-info">
                            <div class="fl-compact-name">{{ $voiture->marque }} {{ $voiture->modele }}</div>
                            <div class="fl-compact-meta">{{ $voiture->immatriculation }} · {{ $voiture->annee }}</div>
                        </div>
                        <div class="fl-compact-right">
                            <div class="fl-compact-tarif gold-txt">
                                {{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}
                                <span class="fl-compact-tarif-cur">FCFA</span>
                            </div>
                            <a href="{{ route('voitures.show', $voiture->id) }}" class="fl-compact-action">
                                <i class="fas fa-eye" style="font-size:.75rem"></i>
                                {{ __('fleet.view') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="fl-empty">
                        <div class="fl-empty-icon"><i class="fas fa-car"></i></div>
                        <p class="fl-empty-text">{{ __('fleet.no_vehicle') }}</p>
                        <p class="fl-empty-sub">{{ __('fleet.no_vehicles_exist') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        @if(method_exists($voitures, 'links'))
        <div style="margin-top:2.5rem" class="rv d4">
            {{ $voitures->links('pagination::tailwind') }}
        </div>
        @endif

        {{-- Footer signature --}}
        <div class="fl-foot-sign rv d5">
            <div class="fl-rule" style="margin-bottom:1.5rem"></div>
            <p class="fl-foot-sig-text">
                AE-Fagaru · Parc Automobile · Dakar, Sénégal · {{ date('Y') }}
            </p>
            <p class="fl-foot-sig-tagline">
                « Qualité, sécurité, performance »
            </p>
        </div>

    </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════════
   FLEET INDEX v2 — JavaScript
   Mapping des cellules <td> (0-indexé) :
     0 = Photo · 1 = Marque · 2 = Modèle · 3 = Immat.
     4 = Année · 5 = Tarif · 6 = Statut · 7 = Actions
═══════════════════════════════════════════════════════════════ */

/* ── Progress bar ── */
const flProg = document.getElementById('fl-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    const p = h.scrollTop / (h.scrollHeight - h.clientHeight);
    flProg.style.transform = `scaleX(${p})`;
}, { passive: true });

/* ── Scroll reveal ── */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting) el.classList.add('on');
    }, { threshold: 0.08 }).observe(el);
});

/* ── Cards in-view (progress fill) ── */
document.querySelectorAll('.fl-card').forEach(card => {
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting) card.classList.add('in-view');
    }, { threshold: 0.25 }).observe(card);
});

/* ── Card parallax ── */
document.querySelectorAll('.fl-card').forEach(card => {
    const img = card.querySelector('.fl-card-img img');
    if (!img) return;
    card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        img.style.transform = `scale(1.08) translate(${x * 12}px, ${(y * 8) - 4}px)`;
    });
    card.addEventListener('mouseleave', () => { img.style.transform = ''; });
});

/* ── Dropdown actions ── */
function toggleDD(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.fl-dd-menu').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.fl-dd-wrap'))
        document.querySelectorAll('.fl-dd-menu').forEach(m => m.classList.remove('open'));
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape')
        document.querySelectorAll('.fl-dd-menu').forEach(m => m.classList.remove('open'));
});

/* ── View toggle (persisté) ── */
const views = { table: 'view-table', cards: 'view-cards', compact: 'view-compact' };
const STORAGE_KEY = 'ae-fleet-view';
let currentView = localStorage.getItem(STORAGE_KEY) || 'table';

function setView(v) {
    currentView = v;
    localStorage.setItem(STORAGE_KEY, v);
    Object.entries(views).forEach(([key, id]) => {
        const el = document.getElementById(id);
        if (el) el.style.display = key === v ? '' : 'none';
    });
    document.querySelectorAll('.fl-view-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === v);
    });
}

document.querySelectorAll('.fl-view-btn').forEach(btn => {
    btn.addEventListener('click', () => setView(btn.dataset.view));
});
setView(currentView);

/* ── Search (table + cards + compact) ── */
document.getElementById('fl-search').addEventListener('input', function () {
    const q = this.value.toUpperCase();
    let found = 0;

    document.querySelectorAll('#fl-tbody tr:not(#fl-no-results)').forEach(row => {
        const txt = [1, 2, 3].map(i => row.cells[i]?.textContent || '').join(' ').toUpperCase();
        const show = !q || txt.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) found++;
    });

    let noRes = document.getElementById('fl-no-results');
    if (q && found === 0) {
        if (!noRes) {
            noRes = document.createElement('tr');
            noRes.id = 'fl-no-results';
            noRes.className = 'fl-no-results';
            noRes.innerHTML = `<td colspan="8"><div class="fl-empty">
                <div class="fl-empty-icon"><i class="fas fa-magnifying-glass"></i></div>
                <p class="fl-empty-text">Aucun véhicule trouvé pour "${this.value}"</p>
            </div></td>`;
            document.getElementById('fl-tbody').appendChild(noRes);
        }
        noRes.style.display = '';
    } else if (noRes) { noRes.style.display = 'none'; }

    document.querySelectorAll('.fl-card').forEach(card => {
        const name = card.querySelector('.fl-card-name')?.textContent?.toUpperCase() || '';
        const brand = card.querySelector('.fl-card-brand')?.textContent?.toUpperCase() || '';
        const plate = card.querySelector('.fl-plate')?.textContent?.toUpperCase() || '';
        card.style.display = (!q || name.includes(q) || brand.includes(q) || plate.includes(q)) ? '' : 'none';
    });

    document.querySelectorAll('.fl-compact-row').forEach(row => {
        const txt = row.querySelector('.fl-compact-name')?.textContent?.toUpperCase() || '';
        const meta = row.querySelector('.fl-compact-meta')?.textContent?.toUpperCase() || '';
        row.style.display = (!q || txt.includes(q) || meta.includes(q)) ? '' : 'none';
    });
});

/* ── Table sort (clic sur en-têtes) ── */
const sortState = { col: -1, dir: 'asc' };

document.querySelectorAll('.fl-table th.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = parseInt(th.dataset.col);
        const type = th.dataset.type;

        if (sortState.col === col) sortState.dir = sortState.dir === 'asc' ? 'desc' : 'asc';
        else { sortState.col = col; sortState.dir = 'asc'; }

        document.querySelectorAll('.fl-table th').forEach(t => t.classList.remove('asc', 'desc'));
        th.classList.add(sortState.dir);

        const tbody = document.getElementById('fl-tbody');
        const rows = Array.from(tbody.querySelectorAll('tr:not(#fl-no-results)'))
            .filter(r => r.style.display !== 'none');

        rows.sort((a, b) => {
            let av = a.cells[col]?.textContent?.trim() || '';
            let bv = b.cells[col]?.textContent?.trim() || '';
            if (type === 'num') {
                av = parseFloat(av.replace(/\D/g, '')) || 0;
                bv = parseFloat(bv.replace(/\D/g, '')) || 0;
                return sortState.dir === 'asc' ? av - bv : bv - av;
            }
            return sortState.dir === 'asc'
                ? av.localeCompare(bv, 'fr', { numeric: true })
                : bv.localeCompare(av, 'fr', { numeric: true });
        });

        rows.forEach(r => tbody.appendChild(r));
    });
});

/* ── Select sort (UN SEUL listener — mapping aligné sur data-col) ── */
document.getElementById('fl-sort').addEventListener('change', function () {
    const val = this.value;
    if (!val) return;

    const colMap = {
        marque:     1,   // th data-col="1" (text)
        annee:      4,   // th data-col="4" (num)
        tarif_asc:  5,   // th data-col="5" (num)
        tarif_desc: 5    // th data-col="5" (num)
    };

    const th = document.querySelector(`.fl-table th[data-col="${colMap[val]}"]`);
    if (!th) return;

    // Force l'état pour que tarif_desc trie directement en descendant
    if (val === 'tarif_desc') {
        sortState.col = 5;
        sortState.dir = 'asc';
    }

    th.click();
});
</script>
@endsection
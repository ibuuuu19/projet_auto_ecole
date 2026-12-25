@extends('layouts.app')

@section('title', __('users.details_title', ['name' => $user->name]))

@section('content')

{{-- Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<div class="us-root" id="usRoot">

    {{-- ── BACKGROUND ── --}}
    <div class="us-bg">
        <div class="us-orb us-orb--1"></div>
        <div class="us-orb us-orb--2"></div>
        <div class="us-orb us-orb--3"></div>
        <div class="us-noise"></div>
    </div>

    {{-- ── THEME TOGGLE ── --}}
    <button class="us-theme-toggle" id="themeToggle" aria-label="Basculer le thème">
        <span class="us-theme-toggle__track">
            <span class="us-theme-toggle__thumb">
                <svg class="icon-moon" viewBox="0 0 20 20" fill="currentColor"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
                <svg class="icon-sun"  viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 1.78a1 1 0 011.415 1.415l-.707.707a1 1 0 01-1.415-1.415l.707-.707zM18 9a1 1 0 110 2h-1a1 1 0 110-2h1zM4.22 15.78a1 1 0 001.415-1.415l-.707-.707a1 1 0 00-1.415 1.415l.707.707zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-5.657-2.343a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM4 10a1 1 0 01-1 1H2a1 1 0 110-2h1a1 1 0 011 1zm11.657-5.657a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 6a4 4 0 100 8 4 4 0 000-8z"/></svg>
            </span>
        </span>
        <span class="us-theme-toggle__label" id="themeLabel">Mode clair</span>
    </button>

    <div class="us-wrapper">

        {{-- ── BACK + HEADER ── --}}
        <div class="us-topbar">
            <a href="{{ route('admin.users.index') }}" class="us-back">
                <span class="us-back__arrow">←</span>
                <span>{{ __('users.back') }}</span>
            </a>
            <div class="us-eyebrow">
                <span class="us-eyebrow__bar"></span>
                <span>Administration</span>
            </div>
        </div>

        {{-- ── HERO CARD ── --}}
        <div class="us-hero-card">

            {{-- Shimmer sweep --}}
            <span class="us-hero-card__sweep"></span>

            <div class="us-hero-inner">

                {{-- AVATAR --}}
                <div class="us-avatar-wrap">
                    <div class="us-avatar-ring"></div>
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}"
                             alt="Photo de {{ $user->name }}"
                             class="us-avatar us-avatar--photo">
                    @else
                        <div class="us-avatar us-avatar--initials">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="us-avatar-badge">#{{ $user->id }}</span>
                </div>

                {{-- IDENTITY --}}
                <div class="us-identity">
                    <h1 class="us-user-name">{{ $user->name }}</h1>
                    <p class="us-user-email">{{ $user->email }}</p>

                    <div class="us-role-row">
                        @if($user->is_super_admin)
                            <span class="us-badge us-badge--super">
                                <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ __('users.roles.super_admin') }}
                            </span>
                        @elseif($user->is_principal_admin)
                            <span class="us-badge us-badge--principal">
                                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                {{ __('users.roles.principal_admin') }}
                            </span>
                        @elseif($user->is_admin)
                            <span class="us-badge us-badge--admin">
                                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/></svg>
                                {{ __('users.roles.admin') }}
                            </span>
                        @else
                            <span class="us-badge us-badge--client">
                                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                {{ __('users.roles.client') }}
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- ── DETAILS GRID ── --}}
        <div class="us-details-grid">

            <div class="us-detail-card" style="animation-delay:.12s">
                <div class="us-detail-card__icon">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 4h6M5 8h10M7 12h6M9 16h2"/></svg>
                </div>
                <div class="us-detail-card__body">
                    <span class="us-detail-card__label">{{ __('users.id') }}</span>
                    <span class="us-detail-card__value us-detail-card__value--gold">#{{ $user->id }}</span>
                </div>
            </div>

            <div class="us-detail-card" style="animation-delay:.2s">
                <div class="us-detail-card__icon">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="5" width="16" height="11" rx="2"/><path d="M2 7l8 5 8-5"/></svg>
                </div>
                <div class="us-detail-card__body">
                    <span class="us-detail-card__label">{{ __('users.email') }}</span>
                    <a href="mailto:{{ $user->email }}" class="us-detail-card__value us-detail-card__value--link">{{ $user->email }}</a>
                </div>
            </div>

            <div class="us-detail-card" style="animation-delay:.28s">
                <div class="us-detail-card__icon">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="14" height="13" rx="2"/><path d="M3 8h14M7 2v4M13 2v4"/></svg>
                </div>
                <div class="us-detail-card__body">
                    <span class="us-detail-card__label">{{ __('users.created_at') }}</span>
                    <span class="us-detail-card__value">
                        {{ $user->created_at->translatedFormat('d F Y') }}
                        <em class="us-detail-card__time">{{ $user->created_at->translatedFormat('H:i') }}</em>
                    </span>
                </div>
            </div>

            <div class="us-detail-card" style="animation-delay:.36s">
                <div class="us-detail-card__icon">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4v5h5M16 16v-5h-5"/><path d="M4 9a8 8 0 0112 0M16 11a8 8 0 01-12 0" stroke-linecap="round"/></svg>
                </div>
                <div class="us-detail-card__body">
                    <span class="us-detail-card__label">{{ __('users.updated_at') }}</span>
                    <span class="us-detail-card__value">
                        {{ $user->updated_at->translatedFormat('d F Y') }}
                        <em class="us-detail-card__time">{{ $user->updated_at->translatedFormat('H:i') }}</em>
                    </span>
                </div>
            </div>

        </div>

        {{-- ── ACTIONS ── --}}
        <div class="us-actions">
            <a href="{{ route('admin.users.edit', $user) }}" class="us-btn-edit">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ __('users.edit') }}</span>
                <span class="us-btn-edit__shine"></span>
            </a>
        </div>

        <p class="us-footer-note">Données protégées · Accès administrateur uniquement</p>

    </div>
</div>

<style>
/* ═══════════════════════════════════════════
   RESET
═══════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ═══════════════════════════════════════════
   TOKENS — DARK
═══════════════════════════════════════════ */
:root {
    --gold:          #c9a84c;
    --gold-light:    #e8c97a;
    --gold-dim:      rgba(201,168,76,0.14);
    --gold-glow:     rgba(201,168,76,0.28);

    --bg:            #0d0d14;
    --card-from:     rgba(42,42,61,0.96);
    --card-to:       rgba(28,28,44,0.98);
    --card-border:   rgba(201,168,76,0.16);
    --card-shadow:   rgba(0,0,0,0.6);
    --card-inset:    rgba(201,168,76,0.07);

    --input-bg:      rgba(255,255,255,0.04);
    --input-border:  rgba(255,255,255,0.08);

    --text:          #e8e6f0;
    --text-muted:    #7e7d96;
    --text-dim:      #4e4d64;

    --back-arrow:    rgba(255,255,255,0.06);
    --footer-color:  rgba(126,125,150,0.45);
    --orb-opacity:   0.20;
    --noise-opacity: 0.04;
    --tr-border:     rgba(255,255,255,0.05);
}

/* ── LIGHT ── */
.us-light {
    --gold:          #a8781e;
    --gold-light:    #8b6510;
    --gold-dim:      rgba(168,120,30,0.11);
    --gold-glow:     rgba(168,120,30,0.20);

    --bg:            #f5f3ee;
    --card-from:     rgba(255,255,252,0.97);
    --card-to:       rgba(248,246,240,0.99);
    --card-border:   rgba(168,120,30,0.20);
    --card-shadow:   rgba(100,80,20,0.10);
    --card-inset:    rgba(168,120,30,0.05);

    --input-bg:      rgba(0,0,0,0.03);
    --input-border:  rgba(0,0,0,0.10);

    --text:          #1a1508;
    --text-muted:    #7a6e58;
    --text-dim:      #b0a896;

    --back-arrow:    rgba(0,0,0,0.05);
    --footer-color:  rgba(100,90,70,0.45);
    --orb-opacity:   0.10;
    --noise-opacity: 0.02;
    --tr-border:     rgba(0,0,0,0.06);
}

/* ═══════════════════════════════════════════
   ROOT
═══════════════════════════════════════════ */
.us-root {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    background: var(--bg);
    color: var(--text);
    position: relative;
    overflow-x: hidden;
    transition: background .4s, color .4s;
}

/* ═══════════════════════════════════════════
   BACKGROUND
═══════════════════════════════════════════ */
.us-bg { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

.us-orb {
    position: absolute; border-radius: 50%;
    filter: blur(100px);
    opacity: var(--orb-opacity);
    animation: orbDrift 14s ease-in-out infinite alternate;
    transition: opacity .4s;
}
.us-orb--1 { width: 560px; height: 560px; background: radial-gradient(circle, #c9a84c, transparent 70%); top: -180px; left: -180px; animation-duration: 16s; }
.us-orb--2 { width: 380px; height: 380px; background: radial-gradient(circle, #5b3fa0, transparent 70%); bottom: -100px; right: -80px; animation-duration: 11s; animation-direction: alternate-reverse; }
.us-orb--3 { width: 280px; height: 280px; background: radial-gradient(circle, #1a5ca8, transparent 70%); top: 45%; left: 55%; animation-duration: 19s; }
.us-noise {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
    opacity: var(--noise-opacity); transition: opacity .4s;
}
@keyframes orbDrift {
    from { transform: translate(0,0) scale(1); }
    to   { transform: translate(35px,22px) scale(1.09); }
}

/* ═══════════════════════════════════════════
   THEME TOGGLE
═══════════════════════════════════════════ */
.us-theme-toggle {
    position: fixed; top: 1.25rem; right: 1.25rem; z-index: 200;
    display: flex; align-items: center; gap: .55rem;
    padding: .35rem .75rem .35rem .4rem;
    background: var(--card-to); border: 1px solid var(--card-border);
    border-radius: 999px; cursor: pointer;
    box-shadow: 0 4px 16px var(--card-shadow);
    backdrop-filter: blur(12px);
    transition: background .3s, border-color .3s, transform .2s;
}
.us-theme-toggle:hover { transform: scale(1.04); }

.us-theme-toggle__track {
    width: 36px; height: 20px; background: var(--input-border);
    border-radius: 999px; position: relative; flex-shrink: 0; transition: background .3s;
}
.us-light .us-theme-toggle__track { background: var(--gold); }
.us-theme-toggle__thumb {
    position: absolute; top: 2px; left: 2px; width: 16px; height: 16px;
    border-radius: 50%; background: var(--text);
    display: flex; align-items: center; justify-content: center;
    transition: transform .35s cubic-bezier(.34,1.56,.64,1), background .3s;
    box-shadow: 0 1px 4px rgba(0,0,0,.3);
}
.us-light .us-theme-toggle__thumb { transform: translateX(16px); background: #fff; }
.us-theme-toggle__thumb svg { width: 10px; height: 10px; position: absolute; transition: opacity .3s, transform .3s; }
.icon-moon { color: #0d0d14; opacity: 1; }
.icon-sun  { color: #a8781e; opacity: 0; transform: rotate(-90deg); }
.us-light .icon-moon { opacity: 0; transform: rotate(90deg); }
.us-light .icon-sun  { opacity: 1; transform: rotate(0); }
.us-theme-toggle__label {
    font-size: .72rem; font-weight: 600; letter-spacing: .06em;
    text-transform: uppercase; color: var(--text-muted); white-space: nowrap;
}

/* ═══════════════════════════════════════════
   WRAPPER
═══════════════════════════════════════════ */
.us-wrapper {
    position: relative; z-index: 1;
    max-width: 820px; margin: 0 auto;
    padding: 3rem 1.5rem 4rem;
    display: flex; flex-direction: column; gap: 1.75rem;
}

/* ═══════════════════════════════════════════
   TOPBAR
═══════════════════════════════════════════ */
.us-topbar {
    display: flex; align-items: center; justify-content: space-between;
    opacity: 0; animation: slideUp .6s .05s cubic-bezier(.22,1,.36,1) forwards;
}

.us-back {
    display: inline-flex; align-items: center; gap: .5rem;
    font-size: .82rem; font-weight: 500; color: var(--text-muted);
    text-decoration: none; letter-spacing: .02em; transition: color .2s;
}
.us-back:hover { color: var(--gold-light); }
.us-back__arrow {
    display: inline-flex; align-items: center; justify-content: center;
    width: 24px; height: 24px; border-radius: 6px;
    background: var(--back-arrow);
    transition: background .2s, transform .2s;
}
.us-back:hover .us-back__arrow { background: var(--gold-dim); transform: translateX(-3px); }

.us-eyebrow {
    display: flex; align-items: center; gap: .5rem;
    font-size: .7rem; font-weight: 600; letter-spacing: .14em;
    text-transform: uppercase; color: var(--gold);
}
.us-eyebrow__bar {
    width: 3px; height: 16px; border-radius: 2px;
    background: linear-gradient(to bottom, var(--gold), transparent);
}

/* ═══════════════════════════════════════════
   HERO CARD
═══════════════════════════════════════════ */
.us-hero-card {
    position: relative; overflow: hidden;
    background: linear-gradient(160deg, var(--card-from), var(--card-to));
    border: 1px solid var(--card-border);
    border-radius: 1.75rem;
    padding: 2.5rem;
    box-shadow:
        0 2px 0 var(--card-inset) inset,
        0 40px 80px var(--card-shadow),
        0 0 0 1px rgba(255,255,255,.025) inset;
    backdrop-filter: blur(24px);
    transition: background .4s, border-color .4s;
    opacity: 0; animation: slideUp .65s .1s cubic-bezier(.22,1,.36,1) forwards;
}

/* Top shimmer line */
.us-hero-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: .5;
}

/* Sweep animation */
.us-hero-card__sweep {
    position: absolute; top: 0; left: -80%;
    width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,.06), transparent);
    transform: skewX(-15deg);
    animation: heroSweep 6s ease-in-out infinite;
    pointer-events: none;
}
@keyframes heroSweep {
    0%   { left: -80%; }
    50%  { left: 150%; }
    100% { left: 150%; }
}

.us-hero-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;
}

/* ── AVATAR ── */
.us-avatar-wrap {
    position: relative; flex-shrink: 0;
    animation: avatarFloat 4s ease-in-out infinite;
}
@keyframes avatarFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-8px); }
}

.us-avatar-ring {
    position: absolute; inset: -5px;
    border-radius: 1.5rem;
    border: 2px solid transparent;
    background: linear-gradient(135deg, var(--gold), transparent, var(--gold)) border-box;
    -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: destination-out;
    mask-composite: exclude;
    animation: ringPulse 3s ease-in-out infinite;
}
@keyframes ringPulse {
    0%,100% { opacity: .6; }
    50%      { opacity: 1; }
}

.us-avatar {
    width: 110px; height: 110px;
    border-radius: 1.25rem;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 12px 40px var(--gold-glow);
}
.us-avatar--photo { object-fit: cover; }
.us-avatar--initials {
    background: linear-gradient(135deg, #c9a84c, #7a5110);
    font-family: 'Cormorant Garamond', serif;
    font-size: 3.2rem; font-weight: 700;
    color: #fff;
    letter-spacing: -.02em;
}

.us-avatar-badge {
    position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%);
    background: linear-gradient(135deg, #c9a84c, #8b6914);
    color: #0d0d14;
    font-size: .65rem; font-weight: 800; letter-spacing: .08em;
    padding: .2rem .6rem; border-radius: 999px;
    white-space: nowrap;
    box-shadow: 0 2px 10px var(--gold-glow);
}

/* ── IDENTITY ── */
.us-identity { flex: 1; min-width: 200px; }

.us-user-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2rem, 5vw, 2.8rem);
    font-weight: 700; letter-spacing: -.02em; line-height: 1.05;
    color: var(--text);
}

.us-user-email {
    margin-top: .4rem;
    font-size: .92rem; color: var(--text-muted); font-weight: 400;
}

.us-role-row { margin-top: 1rem; display: flex; flex-wrap: wrap; gap: .5rem; }

.us-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .32rem .85rem; border-radius: .65rem;
    font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
}
.us-badge svg { width: 12px; height: 12px; flex-shrink: 0; }

.us-badge--super     { background: rgba(201,168,76,.14); border: 1px solid rgba(201,168,76,.3);  color: #c9a84c; }
.us-badge--principal { background: rgba(167,107,255,.12); border: 1px solid rgba(167,107,255,.25); color: #b077ee; }
.us-badge--admin     { background: rgba(99,179,237,.10); border: 1px solid rgba(99,179,237,.22);  color: #63b3ed; }
.us-badge--client    { background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-muted); }

.us-light .us-badge--super     { color: #8b6510; background: rgba(168,120,30,.1);  border-color: rgba(168,120,30,.25); }
.us-light .us-badge--principal { color: #7c3aed; background: rgba(124,58,237,.09); border-color: rgba(124,58,237,.2); }
.us-light .us-badge--admin     { color: #2563eb; background: rgba(37,99,235,.08);  border-color: rgba(37,99,235,.18); }

/* ═══════════════════════════════════════════
   DETAIL CARDS GRID
═══════════════════════════════════════════ */
.us-details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}

.us-detail-card {
    background: linear-gradient(160deg, var(--card-from), var(--card-to));
    border: 1px solid var(--card-border);
    border-radius: 1.25rem;
    padding: 1.4rem 1.5rem;
    display: flex; align-items: center; gap: 1rem;
    box-shadow: 0 8px 24px rgba(0,0,0,.25);
    backdrop-filter: blur(16px);
    transition: transform .25s, box-shadow .25s, border-color .4s, background .4s;
    opacity: 0; animation: slideUp .65s cubic-bezier(.22,1,.36,1) forwards;
    cursor: default;
}
.us-detail-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 40px rgba(0,0,0,.3), 0 0 0 1px var(--gold) inset;
    border-color: var(--gold);
}

.us-detail-card__icon {
    flex-shrink: 0; width: 40px; height: 40px; border-radius: .75rem;
    background: var(--gold-dim); border: 1px solid rgba(201,168,76,.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); transition: background .25s;
}
.us-detail-card:hover .us-detail-card__icon { background: rgba(201,168,76,.2); }
.us-detail-card__icon svg { width: 18px; height: 18px; }

.us-detail-card__body {
    flex: 1; min-width: 0;
    display: flex; flex-direction: column; gap: .2rem;
}
.us-detail-card__label {
    font-size: .68rem; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: var(--gold);
}
.us-detail-card__value {
    font-size: .92rem; font-weight: 500; color: var(--text);
    display: flex; align-items: baseline; gap: .5rem; flex-wrap: wrap;
}
.us-detail-card__value--gold {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.5rem; font-weight: 700; color: var(--gold);
    letter-spacing: -.01em;
}
.us-detail-card__value--link {
    color: var(--text-muted); text-decoration: none; font-size: .88rem;
    transition: color .2s; word-break: break-all;
}
.us-detail-card__value--link:hover { color: var(--gold); }

.us-detail-card__time {
    font-style: normal; font-size: .78rem; color: var(--text-muted);
    font-variant-numeric: tabular-nums;
}

/* ═══════════════════════════════════════════
   ACTIONS
═══════════════════════════════════════════ */
.us-actions {
    display: flex; justify-content: flex-end;
    opacity: 0; animation: slideUp .65s .4s cubic-bezier(.22,1,.36,1) forwards;
}

.us-btn-edit {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; gap: .6rem;
    padding: .9rem 2rem;
    background: linear-gradient(135deg, #c9a84c 0%, #8b6914 60%, #c9a84c 100%);
    background-size: 200% auto;
    border: none; border-radius: .9rem; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    color: #0d0d14; text-decoration: none;
    box-shadow: 0 4px 24px var(--gold-glow);
    transition: background-position .5s, transform .2s, box-shadow .2s;
}
.us-btn-edit svg { width: 17px; height: 17px; }
.us-btn-edit:hover { background-position: right center; box-shadow: 0 8px 32px var(--gold-glow); transform: translateY(-2px); }
.us-btn-edit:active { transform: translateY(0); }
.us-btn-edit__shine {
    position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
    transform: skewX(-20deg);
    animation: shine 3.5s ease-in-out infinite;
}
@keyframes shine { 0%{left:-60%} 40%{left:130%} 100%{left:130%} }

/* ═══════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════ */
.us-footer-note {
    text-align: center; font-size: .72rem; letter-spacing: .06em; color: var(--footer-color);
}

/* ═══════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════ */
@media (max-width: 640px) {
    .us-details-grid { grid-template-columns: 1fr; }
    .us-hero-inner { flex-direction: column; text-align: center; }
    .us-role-row { justify-content: center; }
    .us-topbar { flex-direction: column; align-items: flex-start; gap: .75rem; }
    .us-actions { justify-content: stretch; }
    .us-btn-edit { width: 100%; justify-content: center; }
}
</style>

<script>
const ROOT   = document.getElementById('usRoot');
const TOGGLE = document.getElementById('themeToggle');
const LABEL  = document.getElementById('themeLabel');
const KEY    = 'uc-theme';

function applyTheme(t) {
    const light = t === 'light';
    ROOT.classList.toggle('us-light', light);
    LABEL.textContent = light ? 'Mode sombre' : 'Mode clair';
}

const saved = localStorage.getItem(KEY);
applyTheme(saved ?? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark'));

TOGGLE.addEventListener('click', () => {
    const light = ROOT.classList.toggle('us-light');
    LABEL.textContent = light ? 'Mode sombre' : 'Mode clair';
    localStorage.setItem(KEY, light ? 'light' : 'dark');
});
</script>

@endsection
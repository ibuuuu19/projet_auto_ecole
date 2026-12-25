@extends('layouts.app')

@section('title', __('users.create.title'))

@section('content')

{{-- Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<div class="uc-root" id="ucRoot">

    {{-- Background canvas --}}
    <div class="uc-bg">
        <div class="uc-orb uc-orb--1"></div>
        <div class="uc-orb uc-orb--2"></div>
        <div class="uc-orb uc-orb--3"></div>
        <div class="uc-noise"></div>
    </div>

    {{-- Theme Toggle --}}
    <button class="uc-theme-toggle" id="themeToggle" aria-label="Basculer le thème" title="Basculer le thème">
        <span class="uc-theme-toggle__track">
            <span class="uc-theme-toggle__thumb">
                <svg class="icon-moon" viewBox="0 0 20 20" fill="currentColor"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
                <svg class="icon-sun" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 1.78a1 1 0 011.415 1.415l-.707.707a1 1 0 01-1.415-1.415l.707-.707zM18 9a1 1 0 110 2h-1a1 1 0 110-2h1zM4.22 15.78a1 1 0 001.415-1.415l-.707-.707a1 1 0 00-1.415 1.415l.707.707zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-5.657-2.343a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM4 10a1 1 0 01-1 1H2a1 1 0 110-2h1a1 1 0 011 1zm11.657-5.657a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 6a4 4 0 100 8 4 4 0 000-8z"/></svg>
            </span>
        </span>
        <span class="uc-theme-toggle__label" id="themeLabel">Mode clair</span>
    </button>

    <div class="uc-wrapper">

        {{-- ── HEADER ── --}}
        <header class="uc-header">
            <div class="uc-monogram">U</div>
            <h1 class="uc-title">{{ __('users.create.title') }}</h1>
            <p class="uc-subtitle">{{ __('users.create.subtitle') }}</p>
        </header>

        {{-- ── CARD ── --}}
        <div class="uc-card">

            {{-- Retour --}}
            <a href="{{ route('admin.users.index') }}" class="uc-back">
                <span class="uc-back__arrow">←</span>
                <span>{{ __('users.actions.back') }}</span>
            </a>

            {{-- Divider --}}
            <div class="uc-divider">
                <span></span><em>Nouveau compte</em><span></span>
            </div>

            {{-- Erreurs --}}
            @if ($errors->any())
                <div class="uc-errors">
                    <div class="uc-errors__icon">⚠</div>
                    <div>
                        <p class="uc-errors__title">{{ __('messages.form_error') }}</p>
                        <ul class="uc-errors__list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('admin.users.store') }}" class="uc-form">
                @csrf

                {{-- Nom --}}
                <div class="uc-field">
                    <label class="uc-label" for="uc-name">
                        {{ __('users.fields.name') }}
                    </label>
                    <div class="uc-input-wrap @error('name') is-error @enderror">
                        <span class="uc-input-icon">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="7" r="3"/><path d="M3 17c0-3.3 3.1-6 7-6s7 2.7 7 6"/></svg>
                        </span>
                        <input id="uc-name" type="text" name="name"
                               value="{{ old('name') }}" required
                               placeholder="{{ __('users.placeholders.name') }}"
                               class="uc-input">
                        <div class="uc-input-line"></div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="uc-field">
                    <label class="uc-label" for="uc-email">
                        {{ __('users.fields.email') }}
                    </label>
                    <div class="uc-input-wrap @error('email') is-error @enderror">
                        <span class="uc-input-icon">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="5" width="16" height="11" rx="2"/><path d="M2 7l8 5 8-5"/></svg>
                        </span>
                        <input id="uc-email" type="email" name="email"
                               value="{{ old('email') }}" required
                               placeholder="{{ __('users.placeholders.email') }}"
                               class="uc-input">
                        <div class="uc-input-line"></div>
                    </div>
                </div>

                {{-- Mot de passe --}}
                <div class="uc-field">
                    <label class="uc-label" for="uc-password">
                        {{ __('users.fields.password') }}
                    </label>
                    <div class="uc-input-wrap @error('password') is-error @enderror">
                        <span class="uc-input-icon">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="9" width="12" height="9" rx="2"/><path d="M7 9V6a3 3 0 0 1 6 0v3"/></svg>
                        </span>
                        <input id="uc-password" type="password" name="password" required
                               placeholder="{{ __('users.placeholders.password') }}"
                               class="uc-input">
                        <button type="button" class="uc-eye" onclick="togglePass('uc-password', this)" aria-label="Afficher mot de passe">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 10s3.5-6 9-6 9 6 9 6-3.5 6-9 6-9-6-9-6z"/><circle cx="10" cy="10" r="2.5"/></svg>
                        </button>
                        <div class="uc-input-line"></div>
                    </div>
                </div>

                {{-- Confirmation --}}
                <div class="uc-field">
                    <label class="uc-label" for="uc-confirm">
                        {{ __('users.fields.password_confirmation') }}
                    </label>
                    <div class="uc-input-wrap">
                        <span class="uc-input-icon">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 10l4 4 6-6"/><circle cx="10" cy="10" r="8"/></svg>
                        </span>
                        <input id="uc-confirm" type="password" name="password_confirmation" required
                               placeholder="{{ __('users.placeholders.password_confirmation') }}"
                               class="uc-input">
                        <button type="button" class="uc-eye" onclick="togglePass('uc-confirm', this)" aria-label="Afficher mot de passe">
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 10s3.5-6 9-6 9 6 9 6-3.5 6-9 6-9-6-9-6z"/><circle cx="10" cy="10" r="2.5"/></svg>
                        </button>
                        <div class="uc-input-line"></div>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="uc-btn">
                    <span class="uc-btn__text">{{ __('users.actions.save') }}</span>
                    <span class="uc-btn__icon">→</span>
                    <span class="uc-btn__shine"></span>
                </button>

            </form>

        </div>

        <p class="uc-footer-note">Données protégées · Accès administrateur uniquement</p>
    </div>
</div>

<style>
/* ═══════════════════════════════════════
   RESET & ROOT
═══════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── DARK (default) ── */
:root {
    --gold:          #c9a84c;
    --gold-light:    #e8c97a;
    --gold-dim:      rgba(201,168,76,0.15);
    --bg:            #0d0d14;
    --card-bg-from:  rgba(42,42,61,0.95);
    --card-bg-to:    rgba(30,30,46,0.98);
    --card-border:   rgba(201,168,76,0.18);
    --card-shadow:   rgba(0,0,0,0.55);
    --input-bg:      rgba(255,255,255,0.04);
    --input-border:  rgba(255,255,255,0.10);
    --back-arrow-bg: rgba(255,255,255,0.06);
    --text:          #e8e6f0;
    --text-muted:    #7e7d96;
    --footer-color:  rgba(126,125,150,0.5);
    --orb-opacity:   0.22;
    --error:         #e05252;
    --error-list:    #f08080;
    --noise-opacity: 0.04;
}
/* ── LIGHT ── */
.uc-light {
    --gold:          #a8781e;
    --gold-light:    #8b6510;
    --gold-dim:      rgba(168,120,30,0.12);
    --bg:            #f5f3ee;
    --card-bg-from:  rgba(255,255,252,0.97);
    --card-bg-to:    rgba(248,246,240,0.99);
    --card-border:   rgba(168,120,30,0.22);
    --card-shadow:   rgba(100,80,20,0.12);
    --input-bg:      rgba(0,0,0,0.03);
    --input-border:  rgba(0,0,0,0.12);
    --back-arrow-bg: rgba(0,0,0,0.05);
    --text:          #1a1508;
    --text-muted:    #7a6e58;
    --footer-color:  rgba(100,90,70,0.5);
    --orb-opacity:   0.12;
    --error:         #c0392b;
    --error-list:    #a93226;
    --noise-opacity: 0.02;
}

/* ═══════════════════════════════════════
   LAYOUT ROOT
═══════════════════════════════════════ */
.uc-root {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 1.5rem;
    background: var(--bg);
    transition: background 0.4s ease, color 0.4s ease;
    position: relative;
    overflow: hidden;
    color: var(--text);
}

/* ═══════════════════════════════════════
   BACKGROUND ORBS
═══════════════════════════════════════ */
.uc-bg { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

.uc-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    opacity: var(--orb-opacity);
    animation: orbFloat 12s ease-in-out infinite alternate;
}
.uc-orb--1 {
    width: 520px; height: 520px;
    background: radial-gradient(circle, #c9a84c, transparent 70%);
    top: -140px; left: -140px;
    animation-duration: 14s;
}
.uc-orb--2 {
    width: 380px; height: 380px;
    background: radial-gradient(circle, #5b3fa0, transparent 70%);
    bottom: -100px; right: -80px;
    animation-duration: 10s; animation-direction: alternate-reverse;
}
.uc-orb--3 {
    width: 260px; height: 260px;
    background: radial-gradient(circle, #1a5ca8, transparent 70%);
    top: 50%; left: 60%;
    animation-duration: 18s;
}
.uc-noise {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
    opacity: var(--noise-opacity);
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(30px, 20px) scale(1.08); }
}

/* ═══════════════════════════════════════
   WRAPPER
═══════════════════════════════════════ */
.uc-wrapper {
    position: relative; z-index: 1;
    width: 100%; max-width: 480px;
    display: flex; flex-direction: column; align-items: center;
    gap: 1.75rem;
    animation: fadeUp 0.7s cubic-bezier(0.22,1,0.36,1) both;
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ═══════════════════════════════════════
   HEADER
═══════════════════════════════════════ */
.uc-header { text-align: center; }

.uc-monogram {
    width: 56px; height: 56px;
    margin: 0 auto 1rem;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--gold), #8b6914);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.75rem; font-weight: 700;
    color: #fff;
    box-shadow: 0 4px 24px rgba(201,168,76,0.35);
}

.uc-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.4rem; font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--text);
    line-height: 1.1;
}

.uc-subtitle {
    margin-top: 0.4rem;
    font-size: 0.88rem; font-weight: 400;
    color: var(--text-muted);
    letter-spacing: 0.01em;
}

/* ═══════════════════════════════════════
   CARD
═══════════════════════════════════════ */
.uc-card {
    width: 100%;
    background: linear-gradient(160deg, var(--card-bg-from), var(--card-bg-to));
    border: 1px solid var(--card-border);
    border-radius: 1.5rem;
    padding: 2.25rem 2rem;
    box-shadow:
        0 2px 0 0 rgba(201,168,76,0.12) inset,
        0 32px 64px var(--card-shadow),
        0 0 0 1px rgba(255,255,255,0.03) inset;
    display: flex; flex-direction: column; gap: 1.5rem;
    backdrop-filter: blur(24px);
    transition: background 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
}

/* ═══════════════════════════════════════
   BACK LINK
═══════════════════════════════════════ */
.uc-back {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.82rem; font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    letter-spacing: 0.02em;
    transition: color 0.2s;
}
.uc-back:hover { color: var(--gold-light); }
.uc-back__arrow {
    display: inline-flex; align-items: center; justify-content: center;
    width: 22px; height: 22px; border-radius: 6px;
    background: var(--back-arrow-bg);
    font-size: 0.9rem;
    transition: background 0.2s, transform 0.2s;
}
.uc-back:hover .uc-back__arrow { background: var(--gold-dim); transform: translateX(-3px); }

/* ═══════════════════════════════════════
   DIVIDER
═══════════════════════════════════════ */
.uc-divider {
    display: flex; align-items: center; gap: 0.75rem;
}
.uc-divider span {
    flex: 1; height: 1px;
    background: linear-gradient(to right, transparent, rgba(201,168,76,0.25), transparent);
}
.uc-divider em {
    font-style: normal; font-size: 0.72rem; font-weight: 500;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--gold);
    white-space: nowrap;
}

/* ═══════════════════════════════════════
   ERRORS
═══════════════════════════════════════ */
.uc-errors {
    display: flex; align-items: flex-start; gap: 0.85rem;
    padding: 1rem 1.1rem;
    background: rgba(224,82,82,0.08);
    border: 1px solid rgba(224,82,82,0.3);
    border-radius: 0.85rem;
    font-size: 0.84rem;
}
.uc-errors__icon {
    font-size: 1.1rem; color: var(--error);
    flex-shrink: 0; margin-top: 1px;
}
.uc-errors__title {
    font-weight: 600; color: var(--error); margin-bottom: 0.4rem;
}
.uc-errors__list {
    list-style: disc; padding-left: 1.1rem;
    color: var(--error-list); line-height: 1.6;
}

/* ═══════════════════════════════════════
   FORM
═══════════════════════════════════════ */
.uc-form { display: flex; flex-direction: column; gap: 1.2rem; }

/* ── FIELD ── */
.uc-field { display: flex; flex-direction: column; gap: 0.45rem; }

.uc-label {
    font-size: 0.78rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    color: var(--text-muted);
}

/* ── INPUT WRAP ── */
.uc-input-wrap {
    position: relative;
    display: flex; align-items: center;
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 0.85rem;
    transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
    overflow: hidden;
}
.uc-input-wrap:focus-within {
    border-color: var(--gold);
    background: rgba(201,168,76,0.06);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.15);
}
.uc-input-wrap.is-error {
    border-color: var(--error);
    background: rgba(224,82,82,0.06);
}
.uc-input-wrap.is-error:focus-within {
    box-shadow: 0 0 0 3px rgba(224,82,82,0.18);
}

/* Bottom shimmer line */
.uc-input-line {
    position: absolute; bottom: 0; left: 10%; right: 10%;
    height: 1px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    opacity: 0;
    transition: opacity 0.3s;
}
.uc-input-wrap:focus-within .uc-input-line { opacity: 1; }

/* ── ICON ── */
.uc-input-icon {
    display: flex; align-items: center;
    padding: 0 0.6rem 0 0.9rem;
    color: var(--text-muted);
    flex-shrink: 0;
    transition: color 0.25s;
}
.uc-input-wrap:focus-within .uc-input-icon { color: var(--gold); }
.uc-input-icon svg { width: 16px; height: 16px; }

/* ── INPUT ── */
.uc-input {
    flex: 1;
    padding: 0.8rem 0.5rem;
    background: transparent;
    border: none; outline: none;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem; font-weight: 400;
    color: var(--text);
    min-width: 0;
}
.uc-input::placeholder { color: rgba(126,125,150,0.6); }

/* ── EYE TOGGLE ── */
.uc-eye {
    display: flex; align-items: center;
    padding: 0 0.85rem;
    background: transparent; border: none;
    color: var(--text-muted); cursor: pointer;
    flex-shrink: 0;
    transition: color 0.2s;
}
.uc-eye:hover { color: var(--gold-light); }
.uc-eye svg { width: 16px; height: 16px; }

/* ═══════════════════════════════════════
   SUBMIT BUTTON
═══════════════════════════════════════ */
.uc-btn {
    position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: center; gap: 0.6rem;
    width: 100%; padding: 0.95rem 1.5rem;
    border: none; border-radius: 0.85rem; cursor: pointer;
    background: linear-gradient(135deg, #c9a84c 0%, #8b6914 60%, #c9a84c 100%);
    background-size: 200% auto;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem; font-weight: 600;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #0d0d14;
    box-shadow: 0 4px 20px rgba(201,168,76,0.3), 0 1px 0 rgba(255,255,255,0.2) inset;
    transition: background-position 0.5s, transform 0.2s, box-shadow 0.2s;
    margin-top: 0.35rem;
}
.uc-btn:hover {
    background-position: right center;
    box-shadow: 0 6px 28px rgba(201,168,76,0.45);
    transform: translateY(-2px);
}
.uc-btn:active { transform: translateY(0); }

.uc-btn__icon {
    font-size: 1.05rem;
    transition: transform 0.2s;
}
.uc-btn:hover .uc-btn__icon { transform: translateX(4px); }

.uc-btn__shine {
    position: absolute; top: 0; left: -60%;
    width: 40%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
    transform: skewX(-20deg);
    animation: btnShine 3.5s ease-in-out infinite;
}
@keyframes btnShine {
    0%   { left: -60%; }
    40%  { left: 130%; }
    100% { left: 130%; }
}

/* ═══════════════════════════════════════
   THEME TOGGLE
═══════════════════════════════════════ */
.uc-theme-toggle {
    position: fixed; top: 1.25rem; right: 1.25rem;
    z-index: 100;
    display: flex; align-items: center; gap: 0.6rem;
    background: var(--card-bg-to);
    border: 1px solid var(--card-border);
    border-radius: 999px;
    padding: 0.35rem 0.75rem 0.35rem 0.4rem;
    cursor: pointer;
    box-shadow: 0 4px 16px var(--card-shadow);
    transition: background 0.3s, border-color 0.3s, box-shadow 0.3s, transform 0.2s;
    backdrop-filter: blur(12px);
}
.uc-theme-toggle:hover { transform: scale(1.04); }

.uc-theme-toggle__track {
    width: 36px; height: 20px;
    background: var(--input-border);
    border-radius: 999px;
    position: relative;
    transition: background 0.3s;
    flex-shrink: 0;
}
.uc-light .uc-theme-toggle__track { background: var(--gold); }

.uc-theme-toggle__thumb {
    position: absolute;
    top: 2px; left: 2px;
    width: 16px; height: 16px;
    border-radius: 50%;
    background: var(--text);
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1), background 0.3s;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
}
.uc-light .uc-theme-toggle__thumb { transform: translateX(16px); background: #fff; }

.uc-theme-toggle__thumb svg {
    width: 10px; height: 10px;
    transition: opacity 0.3s, transform 0.3s;
}
.icon-moon { color: #0d0d14; opacity: 1; position: absolute; }
.icon-sun  { color: #a8781e; opacity: 0; position: absolute; transform: rotate(-90deg); }

.uc-light .icon-moon { opacity: 0; transform: rotate(90deg); }
.uc-light .icon-sun  { opacity: 1; transform: rotate(0deg); }

.uc-theme-toggle__label {
    font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.06em; text-transform: uppercase;
    color: var(--text-muted);
    white-space: nowrap;
    transition: color 0.3s;
}

/* ═══════════════════════════════════════
   FOOTER NOTE
═══════════════════════════════════════ */
.uc-footer-note {
    font-size: 0.72rem; font-weight: 400;
    color: var(--footer-color);
    letter-spacing: 0.06em;
    text-align: center;
}
</style>

<script>
/* ── Theme toggle ── */
const root = document.getElementById('ucRoot');
const btn = document.getElementById('themeToggle');
const label = document.getElementById('themeLabel');
const STORAGE_KEY = 'ae-users-theme';
const SYSTEM_THEME = window.matchMedia('(prefers-color-scheme: light)');

function syncToggleState(isLight) {
    label.textContent = isLight ? 'Mode sombre' : 'Mode clair';
    btn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
    btn.setAttribute('title', isLight ? 'Activer le mode sombre' : 'Activer le mode clair');
}

function applyTheme(theme) {
    const isLight = theme === 'light';
    root.classList.toggle('uc-light', isLight);
    root.dataset.theme = isLight ? 'light' : 'dark';
    syncToggleState(isLight);
}

const savedTheme = localStorage.getItem(STORAGE_KEY);
applyTheme(savedTheme ?? (SYSTEM_THEME.matches ? 'light' : 'dark'));

if (!savedTheme && typeof SYSTEM_THEME.addEventListener === 'function') {
    SYSTEM_THEME.addEventListener('change', ({ matches }) => {
        applyTheme(matches ? 'light' : 'dark');
    });
}

btn.addEventListener('click', () => {
    const nextTheme = root.classList.contains('uc-light') ? 'dark' : 'light';
    applyTheme(nextTheme);
    localStorage.setItem(STORAGE_KEY, nextTheme);
});

/* ── Password visibility toggle ── */
function togglePass(id, eyeBtn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    eyeBtn.style.color = isHidden ? 'var(--gold-light)' : '';
}
</script>

@endsection

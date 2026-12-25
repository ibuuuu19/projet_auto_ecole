@extends('layouts.app')

@section('title', __('users.title'))

@section('content')

{{-- Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<div class="ui-root" id="uiRoot">

    {{-- ── BACKGROUND ── --}}
    <div class="ui-bg">
        <div class="ui-orb ui-orb--1"></div>
        <div class="ui-orb ui-orb--2"></div>
        <div class="ui-orb ui-orb--3"></div>
        <div class="ui-noise"></div>
    </div>

    {{-- ── THEME TOGGLE ── --}}
    <button class="ui-theme-toggle" id="themeToggle" aria-label="Basculer le thème" title="Basculer le thème">
        <span class="ui-theme-toggle__track">
            <span class="ui-theme-toggle__thumb">
                <svg class="icon-moon" viewBox="0 0 20 20" fill="currentColor"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
                <svg class="icon-sun"  viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 1.78a1 1 0 011.415 1.415l-.707.707a1 1 0 01-1.415-1.415l.707-.707zM18 9a1 1 0 110 2h-1a1 1 0 110-2h1zM4.22 15.78a1 1 0 001.415-1.415l-.707-.707a1 1 0 00-1.415 1.415l.707.707zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-5.657-2.343a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM4 10a1 1 0 01-1 1H2a1 1 0 110-2h1a1 1 0 011 1zm11.657-5.657a1 1 0 010 1.414l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 6a4 4 0 100 8 4 4 0 000-8z"/></svg>
            </span>
        </span>
        <span class="ui-theme-toggle__label" id="themeLabel">Mode clair</span>
    </button>

    <div class="ui-wrapper">

        {{-- ── BACK ── --}}
        <a href="{{ route('profile.show') }}" class="ui-back" style="animation-delay:.05s">
            <span class="ui-back__arrow">←</span>
            <span>{{ __('profile_show.back_profile') }}</span>
        </a>

        {{-- ── HEADER ── --}}
        <header class="ui-header" style="animation-delay:.1s">
            <div class="ui-header__left">
                <div class="ui-eyebrow">
                    <span class="ui-eyebrow__bar"></span>
                    <span class="ui-eyebrow__text">Administration</span>
                </div>
                <h1 class="ui-title">{{ __('users.title') }}</h1>
                <p class="ui-subtitle">{{ __('users.subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="ui-btn-primary">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10 4v12M4 10h12"/></svg>
                <span>{{ __('users.add') }}</span>
                <span class="ui-btn-primary__shine"></span>
            </a>
        </header>

        {{-- ── SEARCH ── --}}
        <div class="ui-search-card" style="animation-delay:.18s">
            <form method="GET" class="ui-search-form">
                <div class="ui-search-field">
                    <span class="ui-search-icon">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8.5" cy="8.5" r="5"/><path d="M13 13l3.5 3.5"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('users.search_placeholder') }}"
                           class="ui-search-input">
                    <div class="ui-search-line"></div>
                </div>

                <div class="ui-search-actions">
                    <button type="submit" class="ui-btn-search">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8.5" cy="8.5" r="5"/><path d="M13 13l3.5 3.5"/></svg>
                        {{ __('users.search') ?? 'Rechercher' }}
                        <span class="ui-btn-primary__shine"></span>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.users.index') }}" class="ui-btn-clear">
                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            {{ __('users.clear') ?? 'Effacer' }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ── TABLE CARD ── --}}
        <div class="ui-table-card" style="animation-delay:.26s">

            <div class="ui-table-wrap">
                <table class="ui-table">

                    {{-- HEAD --}}
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>{{ __('users.name') }}</th>
                            <th>{{ __('users.email') }}</th>
                            <th>{{ __('users.role') }}</th>
                            <th>{{ __('users.created_at') }}</th>
                            <th class="text-center">{{ __('users.actions_label') }}</th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="ui-tr">

                                {{-- ID --}}
                                <td>
                                    <span class="ui-id">#{{ $user->id }}</span>
                                </td>

                                {{-- NAME --}}
                                <td>
                                    <a href="{{ route('admin.users.show', $user) }}" class="ui-name-link">
                                        {{ $user->name }}
                                    </a>
                                </td>

                                {{-- EMAIL --}}
                                <td>
                                    <a href="mailto:{{ $user->email }}" class="ui-email-link">
                                        {{ $user->email }}
                                    </a>
                                </td>

                                {{-- ROLE --}}
                                <td>
                                    @if($user->is_super_admin)
                                        <span class="ui-badge ui-badge--super">
                                            <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            {{ __('users.roles.super_admin') }}
                                        </span>
                                    @elseif($user->is_principal_admin)
                                        <span class="ui-badge ui-badge--principal">
                                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                            {{ __('users.roles.principal_admin') }}
                                        </span>
                                    @elseif($user->is_admin)
                                        <span class="ui-badge ui-badge--admin">
                                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/></svg>
                                            {{ __('users.roles.admin') }}
                                        </span>
                                    @else
                                        <span class="ui-badge ui-badge--client">
                                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                            {{ __('users.roles.client') }}
                                        </span>
                                    @endif
                                </td>

                                {{-- DATE --}}
                                <td>
                                    <div class="ui-date">
                                        <span class="ui-date__day">{{ $user->created_at?->format('d/m/Y') }}</span>
                                        <span class="ui-date__time">{{ $user->created_at?->format('H:i') }}</span>
                                    </div>
                                </td>

                                {{-- ACTIONS --}}
                                <td>
                                    <div x-data="{ open: false }" class="ui-actions">
                                        <button @click="open = !open" @click.outside="open = false"
                                                class="ui-actions__trigger"
                                                :class="{ 'is-open': open }">
                                            <svg viewBox="0 0 20 20" fill="currentColor"><path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        </button>

                                        <transition
                                            enter-active-class="ui-dd-enter-active"
                                            enter-from-class="ui-dd-enter-from"
                                            enter-to-class="ui-dd-enter-to"
                                            leave-active-class="ui-dd-leave-active"
                                            leave-from-class="ui-dd-leave-to"
                                            leave-to-class="ui-dd-enter-from">

                                            <div x-show="open" class="ui-dropdown">
                                                <a href="{{ route('admin.users.show', $user) }}" class="ui-dd-item ui-dd-item--view">
                                                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                                    {{ __('users.view') }}
                                                </a>
                                                <a href="{{ route('admin.users.edit', $user) }}" class="ui-dd-item ui-dd-item--edit">
                                                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                                    {{ __('users.edit') }}
                                                </a>
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                      onsubmit="return confirm('{{ __('users.confirm_delete') }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="ui-dd-item ui-dd-item--delete">
                                                        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                        {{ __('users.delete') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </transition>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="ui-empty">
                                    <div class="ui-empty__inner">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 20H3v-2a6 6 0 0112 0v2zm0 0h5v-2a3 3 0 00-5.856-1.487M15 20H9m12-5a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <p>{{ __('users.empty') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="ui-pagination">
                {{ $users->links() }}
            </div>

        </div>

        <p class="ui-footer-note">Données protégées · Accès administrateur uniquement</p>

    </div>{{-- /wrapper --}}
</div>{{-- /root --}}

<style>
/* ═══════════════════════════════════════════════
   RESET
═══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ═══════════════════════════════════════════════
   TOKENS — DARK (default)
═══════════════════════════════════════════════ */
:root {
    --gold:           #c9a84c;
    --gold-light:     #e8c97a;
    --gold-dim:       rgba(201,168,76,0.15);
    --gold-glow:      rgba(201,168,76,0.25);

    --bg:             #0d0d14;
    --card-from:      rgba(42,42,61,0.96);
    --card-to:        rgba(28,28,44,0.98);
    --card-border:    rgba(201,168,76,0.16);
    --card-shadow:    rgba(0,0,0,0.6);
    --card-inset:     rgba(201,168,76,0.08);

    --input-bg:       rgba(255,255,255,0.04);
    --input-border:   rgba(255,255,255,0.09);

    --th-bg:          rgba(18,18,32,0.8);
    --tr-hover:       rgba(201,168,76,0.05);
    --tr-border:      rgba(255,255,255,0.05);

    --text:           #e8e6f0;
    --text-muted:     #7e7d96;
    --text-dim:       #4e4d64;

    --back-arrow:     rgba(255,255,255,0.06);
    --footer-color:   rgba(126,125,150,0.45);
    --orb-opacity:    0.20;
    --noise-opacity:  0.04;
}

/* ── LIGHT ── */
.ui-light {
    --gold:           #a8781e;
    --gold-light:     #8b6510;
    --gold-dim:       rgba(168,120,30,0.12);
    --gold-glow:      rgba(168,120,30,0.20);

    --bg:             #f5f3ee;
    --card-from:      rgba(255,255,252,0.97);
    --card-to:        rgba(248,246,240,0.99);
    --card-border:    rgba(168,120,30,0.20);
    --card-shadow:    rgba(100,80,20,0.10);
    --card-inset:     rgba(168,120,30,0.06);

    --input-bg:       rgba(0,0,0,0.03);
    --input-border:   rgba(0,0,0,0.11);

    --th-bg:          rgba(245,242,234,0.95);
    --tr-hover:       rgba(168,120,30,0.05);
    --tr-border:      rgba(0,0,0,0.06);

    --text:           #1a1508;
    --text-muted:     #7a6e58;
    --text-dim:       #b0a896;

    --back-arrow:     rgba(0,0,0,0.05);
    --footer-color:   rgba(100,90,70,0.45);
    --orb-opacity:    0.10;
    --noise-opacity:  0.02;
}

/* ═══════════════════════════════════════════════
   ROOT
═══════════════════════════════════════════════ */
.ui-root {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    background: var(--bg);
    color: var(--text);
    position: relative;
    overflow-x: hidden;
    transition: background .4s, color .4s;
}

/* ═══════════════════════════════════════════════
   BACKGROUND
═══════════════════════════════════════════════ */
.ui-bg { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

.ui-orb {
    position: absolute; border-radius: 50%;
    filter: blur(100px);
    opacity: var(--orb-opacity);
    animation: orbDrift 14s ease-in-out infinite alternate;
    transition: opacity .4s;
}
.ui-orb--1 { width: 600px; height: 600px; background: radial-gradient(circle, #c9a84c, transparent 70%); top: -200px; left: -200px; animation-duration: 16s; }
.ui-orb--2 { width: 420px; height: 420px; background: radial-gradient(circle, #5b3fa0, transparent 70%); bottom: -120px; right: -100px; animation-duration: 11s; animation-direction: alternate-reverse; }
.ui-orb--3 { width: 300px; height: 300px; background: radial-gradient(circle, #1a5ca8, transparent 70%); top: 40%; left: 55%; animation-duration: 20s; }

.ui-noise {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
    opacity: var(--noise-opacity);
    transition: opacity .4s;
}

@keyframes orbDrift {
    from { transform: translate(0,0) scale(1); }
    to   { transform: translate(40px,25px) scale(1.1); }
}

/* ═══════════════════════════════════════════════
   THEME TOGGLE
═══════════════════════════════════════════════ */
.ui-theme-toggle {
    position: fixed; top: 1.25rem; right: 1.25rem; z-index: 200;
    display: flex; align-items: center; gap: .55rem;
    padding: .35rem .75rem .35rem .4rem;
    background: var(--card-to);
    border: 1px solid var(--card-border);
    border-radius: 999px; cursor: pointer;
    box-shadow: 0 4px 16px var(--card-shadow);
    backdrop-filter: blur(12px);
    transition: background .3s, border-color .3s, transform .2s;
}
.ui-theme-toggle:hover { transform: scale(1.04); }

.ui-theme-toggle__track {
    width: 36px; height: 20px;
    background: var(--input-border);
    border-radius: 999px; position: relative;
    transition: background .3s; flex-shrink: 0;
}
.ui-light .ui-theme-toggle__track { background: var(--gold); }

.ui-theme-toggle__thumb {
    position: absolute; top: 2px; left: 2px;
    width: 16px; height: 16px; border-radius: 50%;
    background: var(--text);
    display: flex; align-items: center; justify-content: center;
    transition: transform .35s cubic-bezier(.34,1.56,.64,1), background .3s;
    box-shadow: 0 1px 4px rgba(0,0,0,.3);
}
.ui-light .ui-theme-toggle__thumb { transform: translateX(16px); background: #fff; }
.ui-theme-toggle__thumb svg { width: 10px; height: 10px; position: absolute; transition: opacity .3s, transform .3s; }
.icon-moon { color: #0d0d14; opacity: 1; }
.icon-sun  { color: #a8781e; opacity: 0; transform: rotate(-90deg); }
.ui-light .icon-moon { opacity: 0; transform: rotate(90deg); }
.ui-light .icon-sun  { opacity: 1; transform: rotate(0); }

.ui-theme-toggle__label {
    font-size: .72rem; font-weight: 600; letter-spacing: .06em;
    text-transform: uppercase; color: var(--text-muted); white-space: nowrap;
}

/* ═══════════════════════════════════════════════
   WRAPPER
═══════════════════════════════════════════════ */
.ui-wrapper {
    position: relative; z-index: 1;
    max-width: 1200px; margin: 0 auto;
    padding: 3rem 1.5rem 4rem;
    display: flex; flex-direction: column; gap: 1.75rem;
}

/* Staggered entrance */
.ui-back, .ui-header, .ui-search-card, .ui-table-card {
    opacity: 0;
    animation: slideUp .65s cubic-bezier(.22,1,.36,1) forwards;
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ═══════════════════════════════════════════════
   BACK LINK
═══════════════════════════════════════════════ */
.ui-back {
    display: inline-flex; align-items: center; gap: .5rem;
    font-size: .82rem; font-weight: 500; letter-spacing: .02em;
    color: var(--text-muted); text-decoration: none;
    transition: color .2s;
}
.ui-back:hover { color: var(--gold-light); }
.ui-back__arrow {
    display: inline-flex; align-items: center; justify-content: center;
    width: 24px; height: 24px; border-radius: 6px;
    background: var(--back-arrow);
    transition: background .2s, transform .2s;
}
.ui-back:hover .ui-back__arrow { background: var(--gold-dim); transform: translateX(-3px); }

/* ═══════════════════════════════════════════════
   HEADER
═══════════════════════════════════════════════ */
.ui-header {
    display: flex; flex-wrap: wrap; align-items: flex-end;
    justify-content: space-between; gap: 1.5rem;
}

.ui-eyebrow {
    display: flex; align-items: center; gap: .6rem; margin-bottom: .5rem;
}
.ui-eyebrow__bar {
    width: 3px; height: 18px; border-radius: 2px;
    background: linear-gradient(to bottom, var(--gold), transparent);
}
.ui-eyebrow__text {
    font-size: .7rem; font-weight: 600; letter-spacing: .16em;
    text-transform: uppercase; color: var(--gold);
}

.ui-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2.2rem, 5vw, 3.2rem); font-weight: 700;
    letter-spacing: -.02em; line-height: 1;
    color: var(--text);
}
.ui-subtitle {
    margin-top: .5rem;
    font-size: .9rem; color: var(--text-muted); max-width: 42ch; line-height: 1.6;
}

/* ── Primary Button ── */
.ui-btn-primary {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; gap: .55rem;
    padding: .85rem 1.6rem;
    background: linear-gradient(135deg, #c9a84c 0%, #8b6914 60%, #c9a84c 100%);
    background-size: 200% auto;
    border: none; border-radius: .9rem; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem; font-weight: 600; letter-spacing: .05em; text-transform: uppercase;
    color: #0d0d14; text-decoration: none;
    box-shadow: 0 4px 20px var(--gold-glow);
    transition: background-position .5s, transform .2s, box-shadow .2s;
    white-space: nowrap;
}
.ui-btn-primary svg { width: 16px; height: 16px; flex-shrink: 0; }
.ui-btn-primary:hover { background-position: right center; box-shadow: 0 6px 28px var(--gold-glow); transform: translateY(-2px); }
.ui-btn-primary:active { transform: translateY(0); }
.ui-btn-primary__shine {
    position: absolute; top: 0; left: -60%;
    width: 40%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
    transform: skewX(-20deg);
    animation: shine 3.5s ease-in-out infinite;
}
@keyframes shine { 0%{left:-60%} 40%{left:130%} 100%{left:130%} }

/* ═══════════════════════════════════════════════
   SEARCH CARD
═══════════════════════════════════════════════ */
.ui-search-card {
    background: linear-gradient(160deg, var(--card-from), var(--card-to));
    border: 1px solid var(--card-border);
    border-radius: 1.25rem;
    padding: 1.5rem;
    box-shadow: 0 2px 0 var(--card-inset) inset, 0 16px 48px var(--card-shadow);
    backdrop-filter: blur(20px);
    transition: background .4s, border-color .4s;
}

.ui-search-form {
    display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem;
}

.ui-search-field {
    flex: 1; min-width: 200px; position: relative;
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: .85rem;
    display: flex; align-items: center;
    transition: border-color .25s, background .25s, box-shadow .25s;
    overflow: hidden;
}
.ui-search-field:focus-within {
    border-color: var(--gold);
    background: rgba(201,168,76,.05);
    box-shadow: 0 0 0 3px var(--gold-dim);
}
.ui-search-icon {
    padding: 0 .6rem 0 .9rem; color: var(--text-muted); flex-shrink: 0;
    transition: color .25s;
}
.ui-search-field:focus-within .ui-search-icon { color: var(--gold); }
.ui-search-icon svg { width: 16px; height: 16px; display: block; }
.ui-search-input {
    flex: 1; padding: .8rem .5rem;
    background: transparent; border: none; outline: none;
    font-family: 'DM Sans', sans-serif; font-size: .9rem;
    color: var(--text); min-width: 0;
}
.ui-search-input::placeholder { color: var(--text-dim); }
.ui-search-line {
    position: absolute; bottom: 0; left: 10%; right: 10%; height: 1px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    opacity: 0; transition: opacity .3s;
}
.ui-search-field:focus-within .ui-search-line { opacity: 1; }

.ui-search-actions { display: flex; gap: .75rem; flex-shrink: 0; }

.ui-btn-search {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .8rem 1.4rem;
    background: linear-gradient(135deg, #c9a84c 0%, #8b6914 60%, #c9a84c 100%);
    background-size: 200% auto;
    border: none; border-radius: .85rem; cursor: pointer;
    font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 600;
    letter-spacing: .04em; text-transform: uppercase; color: #0d0d14;
    box-shadow: 0 4px 16px var(--gold-glow);
    transition: background-position .5s, transform .2s, box-shadow .2s;
    white-space: nowrap;
}
.ui-btn-search svg { width: 15px; height: 15px; }
.ui-btn-search:hover { background-position: right center; transform: translateY(-1px); box-shadow: 0 6px 24px var(--gold-glow); }
.ui-btn-search:active { transform: translateY(0); }

.ui-btn-clear {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .8rem 1.2rem;
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: .85rem; cursor: pointer;
    font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 500;
    color: var(--text-muted); text-decoration: none;
    transition: border-color .2s, color .2s, background .2s;
    white-space: nowrap;
}
.ui-btn-clear svg { width: 14px; height: 14px; }
.ui-btn-clear:hover { border-color: var(--gold); color: var(--gold); background: var(--gold-dim); }

/* ═══════════════════════════════════════════════
   TABLE CARD
═══════════════════════════════════════════════ */
.ui-table-card {
    background: linear-gradient(160deg, var(--card-from), var(--card-to));
    border: 1px solid var(--card-border);
    border-radius: 1.5rem;
    box-shadow: 0 2px 0 var(--card-inset) inset, 0 32px 64px var(--card-shadow);
    backdrop-filter: blur(24px);
    overflow: hidden;
    transition: background .4s, border-color .4s;
}

.ui-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

/* ── TABLE ── */
.ui-table {
    width: 100%; border-collapse: collapse;
}

.ui-table thead tr {
    background: var(--th-bg);
    border-bottom: 1px solid var(--card-border);
}
.ui-table th {
    padding: 1rem 1.25rem;
    font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: var(--gold); text-align: left; white-space: nowrap;
}
.ui-table th.text-center { text-align: center; }

.ui-table tbody tr { border-bottom: 1px solid var(--tr-border); transition: background .15s; }
.ui-table tbody tr:last-child { border-bottom: none; }
.ui-table tbody tr:hover { background: var(--tr-hover); }
.ui-table td { padding: 1rem 1.25rem; vertical-align: middle; }

/* ── ID ── */
.ui-id {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 40px; padding: .25rem .5rem;
    border-radius: .5rem;
    background: var(--gold-dim); border: 1px solid rgba(201,168,76,.2);
    font-size: .78rem; font-weight: 700; font-variant-numeric: tabular-nums;
    color: var(--gold); letter-spacing: .02em;
}

/* ── NAME / EMAIL ── */
.ui-name-link {
    font-weight: 600; font-size: .95rem;
    color: var(--text); text-decoration: none;
    transition: color .2s;
}
.ui-name-link:hover { color: var(--gold-light); }

.ui-email-link {
    font-size: .84rem; font-weight: 400;
    color: var(--text-muted); text-decoration: none;
    transition: color .2s; word-break: break-all;
}
.ui-email-link:hover { color: var(--gold); }

/* ── BADGES ── */
.ui-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .3rem .8rem;
    border-radius: .6rem;
    font-size: .75rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase;
    white-space: nowrap;
}
.ui-badge svg { width: 12px; height: 12px; flex-shrink: 0; }

.ui-badge--super    { background: rgba(201,168,76,.14); border: 1px solid rgba(201,168,76,.3);  color: #c9a84c; }
.ui-badge--principal{ background: rgba(167,107,255,.12); border: 1px solid rgba(167,107,255,.25); color: #b077ee; }
.ui-badge--admin    { background: rgba(99,179,237,.10); border: 1px solid rgba(99,179,237,.22);  color: #63b3ed; }
.ui-badge--client   { background: var(--input-bg);      border: 1px solid var(--input-border);   color: var(--text-muted); }

.ui-light .ui-badge--super    { color: #8b6510; background: rgba(168,120,30,.1);  border-color: rgba(168,120,30,.25); }
.ui-light .ui-badge--principal{ color: #7c3aed; background: rgba(124,58,237,.09); border-color: rgba(124,58,237,.2); }
.ui-light .ui-badge--admin    { color: #2563eb; background: rgba(37,99,235,.08);  border-color: rgba(37,99,235,.18); }
.ui-light .ui-badge--client   { color: var(--text-muted); }

/* ── DATE ── */
.ui-date { display: flex; flex-direction: column; gap: .1rem; }
.ui-date__day  { font-size: .85rem; font-weight: 500; color: var(--text); font-variant-numeric: tabular-nums; }
.ui-date__time { font-size: .73rem; color: var(--text-muted); font-variant-numeric: tabular-nums; }

/* ── EMPTY ── */
.ui-empty { text-align: center; padding: 4rem 1rem; }
.ui-empty__inner { display: flex; flex-direction: column; align-items: center; gap: 1rem; }
.ui-empty__inner svg { width: 56px; height: 56px; color: var(--text-dim); }
.ui-empty__inner p  { font-size: 1rem; color: var(--text-muted); }

/* ═══════════════════════════════════════════════
   ACTIONS DROPDOWN
═══════════════════════════════════════════════ */
.ui-actions { position: relative; display: flex; justify-content: center; }

.ui-actions__trigger {
    display: flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; border-radius: .65rem;
    background: transparent; border: 1px solid transparent;
    color: var(--text-muted); cursor: pointer;
    transition: background .2s, border-color .2s, color .2s;
}
.ui-actions__trigger svg { width: 18px; height: 18px; }
.ui-actions__trigger:hover,
.ui-actions__trigger.is-open {
    background: var(--gold-dim);
    border-color: var(--card-border);
    color: var(--gold);
}

.ui-dropdown {
    position: absolute; right: 0; top: calc(100% + 6px);
    width: 200px; z-index: 50;
    background: linear-gradient(160deg, var(--card-from), var(--card-to));
    border: 1px solid var(--card-border);
    border-radius: 1rem;
    box-shadow: 0 16px 48px var(--card-shadow);
    backdrop-filter: blur(20px);
    overflow: hidden;
}

.ui-dd-enter-active { transition: opacity .18s ease, transform .18s ease; }
.ui-dd-enter-from   { opacity: 0; transform: scale(.95) translateY(-6px); }
.ui-dd-enter-to     { opacity: 1; transform: scale(1) translateY(0); }
.ui-dd-leave-active { transition: opacity .14s ease; }

.ui-dd-item {
    display: flex; align-items: center; gap: .7rem;
    width: 100%; padding: .75rem 1rem;
    font-family: 'DM Sans', sans-serif;
    font-size: .84rem; font-weight: 500;
    text-decoration: none; background: transparent; border: none; cursor: pointer;
    transition: background .15s, color .15s;
    border-bottom: 1px solid var(--tr-border);
}
.ui-dd-item:last-child { border-bottom: none; }
.ui-dd-item svg { width: 15px; height: 15px; flex-shrink: 0; }

.ui-dd-item--view   { color: var(--text-muted); }
.ui-dd-item--view:hover { background: var(--gold-dim); color: var(--gold); }

.ui-dd-item--edit   { color: #c9a84c; }
.ui-dd-item--edit:hover { background: rgba(201,168,76,.1); color: var(--gold-light); }

.ui-dd-item--delete { color: #e05252; }
.ui-dd-item--delete:hover { background: rgba(224,82,82,.08); color: #f08080; }

.ui-light .ui-dd-item--delete { color: #c0392b; }
.ui-light .ui-dd-item--delete:hover { color: #a93226; }

/* ═══════════════════════════════════════════════
   PAGINATION
═══════════════════════════════════════════════ */
.ui-pagination {
    padding: 1.25rem 1.5rem;
    border-top: 1px solid var(--card-border);
    background: var(--th-bg);
    display: flex; justify-content: center;
}
.ui-pagination nav { display: flex; align-items: center; gap: .35rem; flex-wrap: wrap; justify-content: center; }
.ui-pagination a,
.ui-pagination span {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 36px; height: 36px; padding: 0 .6rem;
    border-radius: .6rem; font-size: .82rem; font-weight: 500;
    transition: background .2s, color .2s, border-color .2s;
    border: 1px solid transparent;
}
.ui-pagination a {
    color: var(--text-muted); text-decoration: none;
    border-color: var(--input-border);
}
.ui-pagination a:hover { border-color: var(--gold); color: var(--gold); background: var(--gold-dim); }
.ui-pagination .active span {
    background: linear-gradient(135deg, #c9a84c, #8b6914);
    color: #0d0d14; font-weight: 700; border-color: transparent;
    box-shadow: 0 2px 12px var(--gold-glow);
}
.ui-pagination .disabled span { color: var(--text-dim); cursor: not-allowed; }

/* ═══════════════════════════════════════════════
   FOOTER NOTE
═══════════════════════════════════════════════ */
.ui-footer-note {
    text-align: center;
    font-size: .72rem; letter-spacing: .06em;
    color: var(--footer-color);
}

/* ═══════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════ */
@media (max-width: 640px) {
    .ui-header { flex-direction: column; align-items: flex-start; }
    .ui-btn-primary { width: 100%; justify-content: center; }
    .ui-search-form { flex-direction: column; }
    .ui-search-actions { width: 100%; }
    .ui-btn-search { flex: 1; justify-content: center; }
}
</style>

<script>
/* ── Theme ── */
const ROOT = document.getElementById('uiRoot');
const TOGGLE = document.getElementById('themeToggle');
const LABEL = document.getElementById('themeLabel');
const STORAGE_KEY = 'ae-users-theme';
const SYSTEM_THEME = window.matchMedia('(prefers-color-scheme: light)');

function syncToggleState(isLight) {
    LABEL.textContent = isLight ? 'Mode sombre' : 'Mode clair';
    TOGGLE.setAttribute('aria-pressed', isLight ? 'true' : 'false');
    TOGGLE.setAttribute('title', isLight ? 'Activer le mode sombre' : 'Activer le mode clair');
}

function applyTheme(theme) {
    const isLight = theme === 'light';
    ROOT.classList.toggle('ui-light', isLight);
    ROOT.dataset.theme = isLight ? 'light' : 'dark';
    syncToggleState(isLight);
}

const savedTheme = localStorage.getItem(STORAGE_KEY);
applyTheme(savedTheme ?? (SYSTEM_THEME.matches ? 'light' : 'dark'));

if (!savedTheme && typeof SYSTEM_THEME.addEventListener === 'function') {
    SYSTEM_THEME.addEventListener('change', ({ matches }) => {
        applyTheme(matches ? 'light' : 'dark');
    });
}

TOGGLE.addEventListener('click', () => {
    const nextTheme = ROOT.classList.contains('ui-light') ? 'dark' : 'light';
    applyTheme(nextTheme);
    localStorage.setItem(STORAGE_KEY, nextTheme);
});
</script>

@endsection

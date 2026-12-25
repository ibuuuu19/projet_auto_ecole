@extends('layouts.app')

@section('title', __('users.index.title'))

@section('content')

<style>
  /* ════════════════════════════════════════════════════════════════
     USERS PAGE — Premium Design v2 Dark/Light Mode Robuste
     CSS Variables + Smooth Transitions + Dynamic Theming
  ════════════════════════════════════════════════════════════════ */

  :root {
    /* Brand Colors */
    --primary: #6366f1;
    --primary-light: #818cf8;
    --secondary: #a855f7;
    --gold: #eab308;
    
    /* Light Mode Colors */
    --light-bg: #f5f7fa;
    --light-bg2: #c3cfe2;
    --light-card: #ffffff;
    --light-text: #1f2937;
    --light-text-secondary: #6b7280;
    --light-border: rgba(99, 102, 241, 0.1);
    --light-hover: rgba(99, 102, 241, 0.05);
    --light-line: rgba(99, 102, 241, 0.3);
    --light-table-row-bg: rgba(99, 102, 241, 0.02);
    --light-table-hover: rgba(99, 102, 241, 0.1);
    --light-header-bg: rgba(99, 102, 241, 0.08);
    --light-cell-text: #374151;
    
    /* Dark Mode Colors */
    --dark-bg: #1a1a2e;
    --dark-bg2: #16213e;
    --dark-card: #111827;
    --dark-text: #f3f4f6;
    --dark-text-secondary: #d1d5db;
    --dark-border: rgba(99, 102, 241, 0.2);
    --dark-hover: rgba(99, 102, 241, 0.1);
    --dark-line: rgba(99, 102, 241, 0.4);
    --dark-table-row-bg: rgba(99, 102, 241, 0.02);
    --dark-table-hover: rgba(99, 102, 241, 0.08);
    --dark-header-bg: rgba(99, 102, 241, 0.12);
    --dark-cell-text: #d1d5db;
  }

  /* ════════════════ TRANSITION SMOOTH GLOBALE ════════════════ */
  * {
    transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, 
                box-shadow 0.3s ease, text-shadow 0.3s ease, background 0.3s ease;
  }

  body {
    background: linear-gradient(135deg, var(--light-bg) 0%, var(--light-bg2) 100%);
    color: var(--light-text);
  }

  html.dark body {
    background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-bg2) 100%);
    color: var(--dark-text);
  }

  /* ════════════════ ANIMATIONS ULTRA PREMIUM ════════════════ */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-40px) scale(0.95);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  @keyframes slideInUp {
    from {
      opacity: 0;
      transform: translateY(40px) scale(0.95);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  @keyframes rowSlideIn {
    from {
      opacity: 0;
      transform: translateX(-30px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes shimmerGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  @keyframes pulseGlow {
    0%, 100% {
      box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
    }
    50% {
      box-shadow: 0 0 40px rgba(99, 102, 241, 0.4);
    }
  }

  @keyframes badgeFloat {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-4px) scale(1.05); }
  }

  @keyframes textGlow {
    0%, 100% {
      text-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
    }
    50% {
      text-shadow: 0 0 20px rgba(99, 102, 241, 0.6);
    }
  }

  @keyframes moveBackground {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
  }

  /* ════════════════ UTILITY CLASSES ════════════════ */
  .animate-fade-in { animation: fadeInDown 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
  .animate-slide-up { animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
  .animate-row { animation: rowSlideIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
  .animate-pulse-glow { animation: pulseGlow 3s ease-in-out infinite; }
  .animate-text-glow { animation: textGlow 3s ease-in-out infinite; }
  .animate-badge { animation: badgeFloat 3s ease-in-out infinite; }

  /* ════════════════ GLASS MORPHISM ULTRA ════════════════ */
  .glass-ultra {
    backdrop-filter: blur(30px) saturate(180%) brightness(1.08);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.8));
    border: 1.5px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.6);
  }

  html.dark .glass-ultra {
    background: linear-gradient(135deg, rgba(17, 24, 39, 0.9), rgba(17, 24, 39, 0.75));
    border: 1.5px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 8px 32px rgba(99, 102, 241, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  }

  /* ════════════════ PAGE CONTAINER ════════════════ */
  .page-container {
    min-height: 100vh;
    background: linear-gradient(135deg, var(--light-bg) 0%, var(--light-bg2) 100%);
    position: relative;
    overflow: hidden;
  }

  html.dark .page-container {
    background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-bg2) 100%);
  }

  .page-container::before {
    content: '';
    position: fixed;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: moveBackground 20s linear infinite;
    z-index: -1;
    opacity: 0.5;
  }

  html.dark .page-container::before {
    opacity: 0.3;
  }

  /* ════════════════ HEADER SECTION ════════════════ */
  .header-section {
    animation: fadeInDown 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    margin-bottom: 2rem;
  }

  .page-title {
    font-size: clamp(1.875rem, 5vw, 3rem);
    font-weight: 900;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #1f2937 0%, #6366f1 50%, #a855f7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    background-size: 200% 200%;
    animation: shimmerGradient 8s ease infinite;
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  html.dark .page-title {
    background: linear-gradient(135deg, #f3f4f6 0%, #a78bfa 50%, #ec4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .page-subtitle {
    color: var(--light-text-secondary);
    margin-top: 0.75rem;
  }

  html.dark .page-subtitle {
    color: var(--dark-text-secondary);
  }

  /* ════════════════ TABLE CONTAINER ════════════════ */
  .table-container {
    animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s both;
    border-radius: 1.5rem;
    overflow: hidden;
    position: relative;
    border: 2px solid transparent;
    background-clip: padding-box;
  }

  .table-container::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    padding: 2px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(168, 85, 247, 0.2));
    border-radius: 1.5rem;
    opacity: 0;
  }

  .table-container:hover::before {
    opacity: 1;
  }

  .table-container:hover {
    box-shadow: 0 20px 60px rgba(99, 102, 241, 0.2);
  }

  html.dark .table-container:hover {
    box-shadow: 0 20px 60px rgba(99, 102, 241, 0.15);
  }

  /* ════════════════ TABLE HEADER ════════════════ */
  .table-header {
    background: linear-gradient(135deg, 
      rgba(99, 102, 241, 0.08) 0%,
      rgba(168, 85, 247, 0.05) 100%);
    border-bottom: 2px solid var(--light-border);
    position: relative;
  }

  html.dark .table-header {
    background: linear-gradient(135deg, 
      rgba(99, 102, 241, 0.12) 0%,
      rgba(168, 85, 247, 0.08) 100%);
    border-bottom-color: var(--dark-border);
  }

  .table-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  }

  .table-header-cell {
    padding: 1.25rem 1rem;
    font-size: 0.85rem;
    font-weight: 900;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #4f46e5;
    position: relative;
  }

  html.dark .table-header-cell {
    color: #a78bfa;
  }

  .table-header-cell::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 1rem;
    width: 30px;
    height: 2px;
    background: linear-gradient(90deg, #6366f1, #a855f7);
    border-radius: 1px;
    box-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
  }

  /* ════════════════ TABLE ROWS ════════════════ */
  .table-row {
    position: relative;
    animation: rowSlideIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    opacity: 0;
    border-bottom: 1px solid var(--light-border);
  }

  html.dark .table-row {
    border-bottom-color: var(--dark-border);
  }

  .table-row:nth-child(odd) {
    background: linear-gradient(90deg, 
      var(--light-table-row-bg) 0%,
      transparent 100%);
  }

  html.dark .table-row:nth-child(odd) {
    background: linear-gradient(90deg, 
      var(--dark-table-row-bg) 0%,
      transparent 100%);
  }

  .table-row:nth-child(1) { animation-delay: 0.1s; }
  .table-row:nth-child(2) { animation-delay: 0.15s; }
  .table-row:nth-child(3) { animation-delay: 0.2s; }
  .table-row:nth-child(4) { animation-delay: 0.25s; }
  .table-row:nth-child(5) { animation-delay: 0.3s; }
  .table-row:nth-child(n+6) { animation-delay: 0.35s; }

  .table-row:hover {
    background: linear-gradient(90deg, 
      var(--light-table-hover) 0%,
      rgba(168, 85, 247, 0.05) 100%);
    transform: translateX(4px);
    box-shadow: inset 4px 0 20px var(--light-hover);
  }

  html.dark .table-row:hover {
    background: linear-gradient(90deg, 
      var(--dark-table-hover) 0%,
      rgba(168, 85, 247, 0.1) 100%);
    box-shadow: inset 4px 0 20px var(--dark-hover);
  }

  .table-row:hover::before {
    opacity: 1;
  }

  .table-row::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 3px;
    background: linear-gradient(180deg, #6366f1, #a855f7);
    opacity: 0;
  }

  /* ════════════════ TABLE CELL ════════════════ */
  .table-cell {
    padding: 1rem;
    color: var(--light-cell-text);
  }

  html.dark .table-cell {
    color: var(--dark-cell-text);
  }

  .table-cell-name {
    font-weight: 700;
    font-size: 0.95rem;
    color: #1f2937;
  }

  html.dark .table-cell-name {
    color: #f3f4f6;
  }

  .table-row:hover .table-cell-name {
    color: #6366f1;
  }

  html.dark .table-row:hover .table-cell-name {
    color: #a78bfa;
  }

  .table-cell-email {
    font-size: 0.9rem;
    color: #6b7280;
    font-family: 'Courier New', monospace;
  }

  html.dark .table-cell-email {
    color: #9ca3af;
  }

  /* ════════════════ ROLE BADGES ════════════════ */
  .role-badge {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    animation: badgeFloat 3s ease-in-out infinite;
    backdrop-filter: blur(10px);
    border: 1.5px solid;
  }

  .role-badge:hover {
    transform: scale(1.08);
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
  }

  /* ════════════════ SUPER ADMIN BADGE ════════════════ */
  .badge-super-admin {
    background: linear-gradient(135deg, rgba(234, 179, 8, 0.15), rgba(217, 119, 6, 0.08));
    color: #b45309;
    border-color: rgba(234, 179, 8, 0.4);
    box-shadow: 0 0 20px rgba(234, 179, 8, 0.2);
  }

  html.dark .badge-super-admin {
    background: linear-gradient(135deg, rgba(234, 179, 8, 0.2), rgba(217, 119, 6, 0.1));
    color: #facc15;
    border-color: rgba(234, 179, 8, 0.5);
  }

  .badge-super-admin:hover {
    background: linear-gradient(135deg, rgba(234, 179, 8, 0.25), rgba(217, 119, 6, 0.15));
  }

  html.dark .badge-super-admin:hover {
    background: linear-gradient(135deg, rgba(234, 179, 8, 0.3), rgba(217, 119, 6, 0.2));
  }

  /* ════════════════ PRINCIPAL ADMIN BADGE ════════════════ */
  .badge-principal-admin {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(139, 92, 246, 0.08));
    color: #7c3aed;
    border-color: rgba(168, 85, 247, 0.4);
    box-shadow: 0 0 20px rgba(168, 85, 247, 0.2);
  }

  html.dark .badge-principal-admin {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(139, 92, 246, 0.1));
    color: #d8b4fe;
    border-color: rgba(168, 85, 247, 0.5);
  }

  .badge-principal-admin:hover {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.25), rgba(139, 92, 246, 0.15));
  }

  html.dark .badge-principal-admin:hover {
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.3), rgba(139, 92, 246, 0.2));
  }

  /* ════════════════ ADMIN BADGE ════════════════ */
  .badge-admin {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(79, 70, 229, 0.08));
    color: #4f46e5;
    border-color: rgba(99, 102, 241, 0.4);
    box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
  }

  html.dark .badge-admin {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(79, 70, 229, 0.1));
    color: #a5b4fc;
    border-color: rgba(99, 102, 241, 0.5);
  }

  .badge-admin:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.25), rgba(79, 70, 229, 0.15));
  }

  html.dark .badge-admin:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(79, 70, 229, 0.2));
  }

  /* ════════════════ CLIENT BADGE ════════════════ */
  .badge-client {
    background: linear-gradient(135deg, rgba(107, 114, 128, 0.15), rgba(75, 85, 99, 0.08));
    color: #4b5563;
    border-color: rgba(107, 114, 128, 0.4);
    box-shadow: 0 0 15px rgba(107, 114, 128, 0.1);
  }

  html.dark .badge-client {
    background: linear-gradient(135deg, rgba(107, 114, 128, 0.2), rgba(75, 85, 99, 0.1));
    color: #d1d5db;
    border-color: rgba(107, 114, 128, 0.5);
  }

  .badge-client:hover {
    background: linear-gradient(135deg, rgba(107, 114, 128, 0.25), rgba(75, 85, 99, 0.15));
  }

  html.dark .badge-client:hover {
    background: linear-gradient(135deg, rgba(107, 114, 128, 0.3), rgba(75, 85, 99, 0.2));
  }

  /* ════════════════ EMPTY STATE ════════════════ */
  .empty-state {
    color: var(--light-text-secondary);
  }

  html.dark .empty-state {
    color: var(--dark-text-secondary);
  }

  /* ════════════════ PAGINATION ════════════════ */
  .pagination-container {
    animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s both;
    margin-top: 2rem;
  }

  .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
  }

  .pagination-link {
    position: relative;
    padding: 0.75rem 1rem;
    border-radius: 0.875rem;
    border: 1.5px solid rgba(99, 102, 241, 0.3);
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(168, 85, 247, 0.02));
    color: #4f46e5;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    overflow: hidden;
  }

  html.dark .pagination-link {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.05));
    color: #a78bfa;
    border-color: rgba(99, 102, 241, 0.4);
  }

  .pagination-link::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(99, 102, 241, 0.1);
    transform: translate(-50%, -50%);
  }

  .pagination-link:hover::before {
    width: 300px;
    height: 300px;
  }

  .pagination-link:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(168, 85, 247, 0.1));
    border-color: rgba(99, 102, 241, 0.6);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
  }

  html.dark .pagination-link:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(168, 85, 247, 0.15));
    border-color: rgba(99, 102, 241, 0.6);
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.15);
  }

  .pagination-link.active {
    background: linear-gradient(135deg, #6366f1, #a855f7);
    color: #fff;
    border-color: rgba(99, 102, 241, 0.8);
    box-shadow: 0 0 30px rgba(99, 102, 241, 0.4);
  }

  /* ════════════════ RESPONSIVE ════════════════ */
  @media (max-width: 768px) {
    .page-title {
      font-size: 1.5rem;
    }

    .table-cell {
      padding: 0.75rem;
      font-size: 0.85rem;
    }

    .table-header-cell {
      padding: 1rem 0.75rem;
      font-size: 0.75rem;
    }

    .role-badge {
      font-size: 0.75rem;
      padding: 0.4rem 0.8rem;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<div class="page-container py-16 px-4 lg:px-8">
    <div class="max-w-7xl mx-auto relative z-10">

        {{-- HEADER --}}
        <div class="header-section">
            <h1 class="page-title">
                <span>👥</span>
                {{ __('users.index.header') }}
            </h1>
            <p class="page-subtitle text-lg font-semibold">
                Gérez et supervisez tous les utilisateurs de la plateforme
            </p>
        </div>

        {{-- TABLE CARD --}}
        <div class="table-container glass-ultra">

            <table class="w-full">

                {{-- TABLE HEADER --}}
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell text-left">{{ __('users.fields.name') }}</th>
                        <th class="table-header-cell text-left">{{ __('users.fields.email') }}</th>
                        <th class="table-header-cell text-left">{{ __('users.fields.role') }}</th>
                    </tr>
                </thead>

                {{-- TABLE BODY --}}
                <tbody>
                    @forelse($users as $user)
                        <tr class="table-row">

                            {{-- NOM --}}
                            <td class="table-cell">
                                <a href="{{ route('principal.users.index', $user) }}" 
                                   class="table-cell-name hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ $user->name }}
                                </a>
                            </td>

                            {{-- EMAIL --}}
                            <td class="table-cell">
                                <span class="table-cell-email">{{ $user->email }}</span>
                            </td>

                            {{-- ROLE --}}
                            <td class="table-cell">
                                @if($user->is_super_admin)
                                    <span class="role-badge badge-super-admin">
                                        👑 {{ __('users.roles.super_admin') }}
                                    </span>

                                @elseif($user->is_principal_admin)
                                    <span class="role-badge badge-principal-admin">
                                        ⭐ {{ __('users.roles.principal_admin') }}
                                    </span>

                                @elseif($user->is_admin)
                                    <span class="role-badge badge-admin">
                                        🛠️ {{ __('users.roles.admin') }}
                                    </span>

                                @else
                                    <span class="role-badge badge-client">
                                        👤 {{ __('users.roles.client') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="table-row">
                            <td colspan="3" class="table-cell text-center py-8">
                                <p class="empty-state text-lg font-semibold">
                                    ℹ️ {{ __('users.empty.message', 'Aucun utilisateur trouvé') }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($users->hasPages())
            <div class="pagination-container">
                <div class="pagination">
                    {{-- Previous Page Link --}}
                    @if ($users->onFirstPage())
                        <span class="pagination-link opacity-50 cursor-not-allowed">
                            ← {{ __('pagination.previous') }}
                        </span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="pagination-link">
                            ← {{ __('pagination.previous') }}
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        @if ($page == $users->currentPage())
                            <span class="pagination-link active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="pagination-link">
                            {{ __('pagination.next') }} →
                        </a>
                    @else
                        <span class="pagination-link opacity-50 cursor-not-allowed">
                            {{ __('pagination.next') }} →
                        </span>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
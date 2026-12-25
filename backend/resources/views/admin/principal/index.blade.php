@extends('layouts.app')

@section('title', __('admins.title'))

@section('content')

<style>
  /* ════════════════════════════════════════════════════════════════
     ADMINS PAGE — Premium Design System v2
     Dark/Light Mode Robuste + Traductions Natives (CORRIGÉ)
  ════════════════════════════════════════════════════════════════ */

  :root {
    /* Brand Colors */
    --primary: #c0253b;
    --primary-light: #e63950;
    --gold: #b8923a;
    --gold-light: #d4aa55;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #dc2626;
    
    /* Light Mode */
    --light-bg: #f9fafb;
    --light-card-bg: #ffffff;
    --light-text: #111827;
    --light-text-secondary: #6b7280;
    --light-border: rgba(192, 37, 59, 0.1);
    --light-hover-bg: rgba(192, 37, 59, 0.04);
    
    /* Dark Mode */
    --dark-bg: #070b12;
    --dark-card-bg: #0d1520;
    --dark-text: #f3f4f6;
    --dark-text-secondary: #d1d5db;
    --dark-border: rgba(230, 57, 80, 0.15);
    --dark-hover-bg: rgba(230, 57, 80, 0.08);
  }

  /* ════════════════ BASE STYLES ════════════════ */
  body {
    background-color: var(--light-bg);
    color: var(--light-text);
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  html.dark body {
    background-color: var(--dark-bg);
    color: var(--dark-text);
  }

  /* ════════════════ HEADER SECTION ════════════════ */
  .admins-header {
    position: relative;
    background: linear-gradient(135deg, 
      rgba(192, 37, 59, 0.08) 0%, 
      rgba(184, 146, 58, 0.06) 100%);
    border: 1px solid var(--light-border);
    border-radius: 2rem;
    padding: 3rem 2rem;
    margin-bottom: 3rem;
    overflow: hidden;
    transition: all 0.3s ease;
  }

  html.dark .admins-header {
    background: linear-gradient(135deg, 
      rgba(230, 57, 80, 0.12) 0%, 
      rgba(212, 170, 85, 0.08) 100%);
    border-color: var(--dark-border);
    box-shadow: 0 10px 40px rgba(192, 37, 59, 0.1);
  }

  .admins-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(192, 37, 59, 0.1) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
  }

  html.dark .admins-header::before {
    background: radial-gradient(circle, rgba(230, 57, 80, 0.08) 0%, transparent 70%);
  }

  .admins-header::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(184, 146, 58, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
  }

  html.dark .admins-header::after {
    background: radial-gradient(circle, rgba(212, 170, 85, 0.06) 0%, transparent 70%);
  }

  .admins-header-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
  }

  .admins-header-left {
    flex: 1;
    min-width: 300px;
  }

  .admins-header-title {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, var(--primary) 0%, var(--gold) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 0.5rem;
    letter-spacing: -1px;
    transition: text-shadow 0.3s ease;
  }

  html.dark .admins-header-title {
    background: linear-gradient(135deg, #e63950 0%, #d4aa55 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .admins-header-subtitle {
    font-size: 1.125rem;
    color: var(--light-text-secondary);
    font-weight: 600;
    margin: 0;
    transition: color 0.3s ease;
  }

  html.dark .admins-header-subtitle {
    color: var(--dark-text-secondary);
  }

  .admins-header-stats {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    flex-wrap: wrap;
  }

  .stat-badge {
    background: rgba(192, 37, 59, 0.1);
    border: 1px solid rgba(192, 37, 59, 0.2);
    padding: 0.75rem 1.5rem;
    border-radius: 0.875rem;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--primary);
    transition: all 0.3s ease;
  }

  html.dark .stat-badge {
    background: rgba(230, 57, 80, 0.15);
    border-color: rgba(230, 57, 80, 0.3);
    color: #ff7d8d;
  }

  .stat-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(192, 37, 59, 0.2);
  }

  .stat-badge.gold {
    background: rgba(184, 146, 58, 0.1);
    border-color: rgba(184, 146, 58, 0.2);
    color: var(--gold);
  }

  html.dark .stat-badge.gold {
    background: rgba(212, 170, 85, 0.15);
    border-color: rgba(212, 170, 85, 0.3);
    color: #e4c564;
  }

  .admins-header-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
  }

  /* ════════════════ BUTTONS ════════════════ */
  .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.75rem;
    border-radius: 0.875rem;
    font-weight: 700;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    box-shadow: 0 10px 30px rgba(192, 37, 59, 0.3);
    position: relative;
    overflow: hidden;
  }

  .btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.2);
    transition: left 0.4s;
  }

  .btn-primary:hover::before {
    left: 100%;
  }

  .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(192, 37, 59, 0.4);
  }

  /* ════════════════ FILTERS ════════════════ */
  .filters-section {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
  }

  .filter-input {
    flex: 1;
    min-width: 200px;
    padding: 0.875rem 1.25rem;
    border-radius: 0.875rem;
    background: rgba(192, 37, 59, 0.05);
    border: 1px solid rgba(192, 37, 59, 0.15);
    color: var(--light-text);
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s;
  }

  html.dark .filter-input {
    background: rgba(230, 57, 80, 0.1);
    border-color: rgba(230, 57, 80, 0.25);
    color: var(--dark-text);
  }

  .filter-input::placeholder {
    color: var(--light-text-secondary);
  }

  html.dark .filter-input::placeholder {
    color: var(--dark-text-secondary);
  }

  .filter-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(192, 37, 59, 0.1);
    background: rgba(192, 37, 59, 0.08);
  }

  html.dark .filter-input:focus {
    box-shadow: 0 0 0 3px rgba(230, 57, 80, 0.15);
    background: rgba(230, 57, 80, 0.12);
  }

  /* ════════════════ CARDS LAYOUT ════════════════ */
  .admins-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
  }

  .admin-card {
    background: var(--light-card-bg);
    border: 1px solid var(--light-border);
    border-radius: 1.5rem;
    padding: 2rem;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  }

  html.dark .admin-card {
    background: var(--dark-card-bg);
    border-color: var(--dark-border);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
  }

  .admin-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--gold));
    opacity: 0;
    transition: opacity 0.3s;
  }

  .admin-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(192, 37, 59, 0.2);
    border-color: rgba(192, 37, 59, 0.3);
  }

  html.dark .admin-card:hover {
    box-shadow: 0 20px 60px rgba(192, 37, 59, 0.3);
    border-color: rgba(230, 57, 80, 0.25);
  }

  .admin-card:hover::before {
    opacity: 1;
  }

  .admin-card-header {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
  }

  .admin-avatar {
    width: 60px;
    height: 60px;
    border-radius: 1rem;
    background: linear-gradient(135deg, var(--primary), var(--gold));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(192, 37, 59, 0.2);
    font-weight: 800;
  }

  .admin-header-content {
    flex: 1;
  }

  .admin-name {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--light-text);
    margin: 0 0 0.25rem;
    letter-spacing: -0.5px;
    transition: color 0.3s ease;
  }

  html.dark .admin-name {
    color: var(--dark-text);
  }

  .admin-email {
    font-size: 0.875rem;
    color: var(--light-text-secondary);
    word-break: break-all;
    font-family: 'DM Mono', monospace;
    transition: color 0.3s ease;
  }

  html.dark .admin-email {
    color: var(--dark-text-secondary);
  }

  .admin-role-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    border-radius: 0.625rem;
    font-size: 0.8rem;
    font-weight: 700;
    margin-top: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
  }

  .role-super {
    background: linear-gradient(135deg, rgba(192, 37, 59, 0.15), rgba(230, 57, 80, 0.1));
    color: var(--primary);
    border: 1px solid rgba(192, 37, 59, 0.25);
  }

  html.dark .role-super {
    background: rgba(230, 57, 80, 0.15);
    color: #ff7d8d;
    border-color: rgba(230, 57, 80, 0.3);
  }

  .role-admin {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(96, 165, 250, 0.1));
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.25);
  }

  html.dark .role-admin {
    background: rgb(205, 203, 197);
    color: #93c5fd;
    border-color: rgba(59, 130, 246, 0.3);
  }

  .admin-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--light-border), transparent);
    margin: 1.5rem 0;
    transition: background 0.3s ease;
  }

  html.dark .admin-divider {
    background: linear-gradient(90deg, transparent, var(--dark-border), transparent);
  }

  .admin-actions {
    display: flex;
    gap: 0.75rem;
  }

  .action-btn {
    flex: 1;
    padding: 0.75rem;
    border: none;
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    position: relative;
    overflow: hidden;
  }

  .btn-edit {
    background: rgba(184, 146, 58, 0.15);
    color: var(--gold);
    border: 1px solid rgba(184, 146, 58, 0.3);
  }

  html.dark .btn-edit {
    background: rgba(212, 170, 85, 0.15);
    color: #e4c564;
    border-color: rgba(212, 170, 85, 0.3);
  }

  .btn-edit:hover {
    background: var(--gold);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(184, 146, 58, 0.3);
  }

  .btn-delete {
    background: rgba(220, 38, 38, 0.15);
    color: var(--danger);
    border: 1px solid rgba(220, 38, 38, 0.3);
  }

  html.dark .btn-delete {
    background: rgba(220, 38, 38, 0.15);
    color: #fca5a5;
    border-color: rgba(220, 38, 38, 0.3);
  }

  .btn-delete:hover {
    background: var(--danger);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
  }

  /* ════════════════ ALERT ════════════════ */
  .alert {
    padding: 1.25rem;
    border-radius: 1rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    border: 1px solid;
    animation: slideDown 0.4s ease;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .alert-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(34, 197, 94, 0.08));
    border-color: rgba(16, 185, 129, 0.3);
    color: #10b981;
  }

  html.dark .alert-success {
    background: rgba(16, 185, 129, 0.15);
    border-color: rgba(16, 185, 129, 0.3);
    color: #86efac;
  }

  .alert-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
  }

  .alert-content {
    flex: 1;
    font-weight: 600;
  }

  /* ════════════════ EMPTY STATE ════════════════ */
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
  }

  .empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.7;
  }

  .empty-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--light-text);
    margin-bottom: 0.5rem;
    transition: color 0.3s ease;
  }

  html.dark .empty-title {
    color: var(--dark-text);
  }

  .empty-text {
    color: var(--light-text-secondary);
    font-weight: 500;
    margin-bottom: 2rem;
    transition: color 0.3s ease;
  }

  html.dark .empty-text {
    color: var(--dark-text-secondary);
  }

  /* ════════════════ RESPONSIVE ════════════════ */
  @media (max-width: 768px) {
    .admins-header {
      padding: 2rem 1.5rem;
    }

    .admins-header-content {
      flex-direction: column;
    }

    .admins-header-title {
      font-size: 2rem;
    }

    .admins-header-actions {
      width: 100%;
    }

    .btn-primary {
      flex: 1;
      justify-content: center;
    }

    .admins-container {
      grid-template-columns: 1fr;
    }

    .filters-section {
      flex-direction: column;
    }

    .filter-input {
      min-width: 100%;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

  {{-- HEADER --}}
  <div class="admins-header animate-fade-in">
    <div class="admins-header-content">
      <div class="admins-header-left">
        <h1 class="admins-header-title">
          👑 {{ __('admins.header.title') }}
        </h1>
        <p class="admins-header-subtitle">
          {{ __('admins.header.subtitle') }}
        </p>
        
        <div class="admins-header-stats">
          <div class="stat-badge">
            <strong id="total-admins">{{ $admins->count() }}</strong> 
            {{ __('admins.stats.total') }}
          </div>
          <div class="stat-badge gold">
            <strong>{{ $admins->where('is_super_admin', true)->count() }}</strong> 
            {{ __('admins.stats.super') }}
          </div>
        </div>
      </div>

      <div class="admins-header-actions">
        <a href="{{ route('principal.admins.create') }}" class="btn-primary">
          <span>➕</span>
          {{ __('admins.header.new') }}
        </a>
      </div>
    </div>
  </div>

  {{-- ALERT SUCCESS --}}
  @if(session('success'))
    <div class="alert alert-success">
      <div class="alert-icon">✅</div>
      <div class="alert-content">
        {{ session('success') }}
      </div>
    </div>
  @endif

  {{-- FILTERS --}}
  @if($admins->count() > 0)
    <div class="filters-section">
      <input type="text" 
             id="searchInput"
             class="filter-input"
             placeholder="🔍 {{ __('admins.search.placeholder') }}"
             onkeyup="filterAdmins()"
             autocomplete="off">
    </div>
  @endif

  {{-- CARDS VIEW --}}
  @if($admins->count() > 0)
    <div class="admins-container" id="adminsContainer">
      @foreach($admins as $admin)
        <div class="admin-card" 
             data-name="{{ strtolower($admin->name) }}" 
             data-email="{{ strtolower($admin->email) }}">
          
          {{-- Card Header --}}
          <div class="admin-card-header">
            <div class="admin-avatar" title="{{ $admin->name }}">
              {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>
            <div class="admin-header-content">
              <h3 class="admin-name">{{ $admin->name }}</h3>
              <p class="admin-email" title="{{ $admin->email }}">{{ $admin->email }}</p>
              
              @if($admin->is_super_admin)
                <div class="admin-role-badge role-super" title="{{ __('admins.roles.super') }}">
                  👑 {{ __('admins.roles.super') }}
                </div>
              @else
                <div class="admin-role-badge role-admin" title="{{ __('admins.roles.admin') }}">
                  🛠 {{ __('admins.roles.admin') }}
                </div>
              @endif
            </div>
          </div>

          {{-- Divider --}}
          <div class="admin-divider"></div>

          {{-- Actions --}}
          <div class="admin-actions">
            <a href="{{ route('principal.admins.edit', $admin) }}"
               class="action-btn btn-edit"
               title="{{ __('admins.actions.edit') }}"
               aria-label="{{ __('admins.actions.edit') }} {{ $admin->name }}">
              <span>✏️</span>
              <span>{{ __('admins.actions.edit_short') }}</span>
            </a>

            <form method="POST"
                  action="{{ route('principal.admins.destroy', $admin) }}"
                  class="flex-1"
                  onsubmit="return confirm('{{ __('admins.actions.confirm') }}')">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="action-btn btn-delete w-full"
                      title="{{ __('admins.actions.delete') }}"
                      aria-label="{{ __('admins.actions.delete') }} {{ $admin->name }}">
                <span>🗑</span>
                <span>{{ __('admins.actions.delete_short') }}</span>
              </button>
            </form>
          </div>

        </div>
      @endforeach
    </div>

  @else

    {{-- EMPTY STATE --}}
    <div class="empty-state">
      <div class="empty-icon">👻</div>
      <h3 class="empty-title">{{ __('admins.empty.title') }}</h3>
      <p class="empty-text">{{ __('admins.empty.text') }}</p>
      <a href="{{ route('principal.admins.create') }}" class="btn-primary">
        <span>➕</span>
        {{ __('admins.header.new') }}
      </a>
    </div>

  @endif

</div>

{{-- SCRIPT: Search & Filter --}}
<script>
  function filterAdmins() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('.admin-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const name = card.dataset.name;
      const email = card.dataset.email;
      const matches = name.includes(input) || email.includes(input);
      
      card.style.display = matches ? 'block' : 'none';
      if(matches) visibleCount++;
    });

    // Show/hide no results message
    const container = document.getElementById('adminsContainer');
    if(visibleCount === 0 && !document.getElementById('noResults')) {
      const empty = document.createElement('div');
      empty.id = 'noResults';
      empty.className = 'empty-state';
      empty.innerHTML = `
        <div class="empty-icon">🔍</div>
        <h3 class="empty-title">{{ __('admins.search.no_results') }}</h3>
        <p class="empty-text">{{ __('admins.search.try_again') }}</p>
      `;
      container.parentNode.insertBefore(empty, container.nextSibling);
    } else if(visibleCount > 0 && document.getElementById('noResults')) {
      document.getElementById('noResults').remove();
    }
  }
</script>

<style>
  @keyframes fade-in {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .animate-fade-in {
    animation: fade-in 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
  }
</style>

@endsection
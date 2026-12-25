@extends('layouts.app')

@section('title', __('fleet.title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,300;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ================================================================
   FLEET v3 — AE-FAGARU · Catalogue Automobile Ultra-Premium
   Fraunces · Inter · JetBrains Mono
   Design System: Editorial Luxury × Modern Fluidity
   ================================================================ */

:root {
    --void: #0a0a0f;
    --surface-1: #12121a;
    --surface-2: #1a1a24;
    --surface-3: #232330;
    --surface-4: #2d2d3d;
    
    --text-primary: #f5f5f7;
    --text-secondary: #a8a8b3;
    --text-tertiary: #6b6b78;
    --text-muted: #4a4a57;
    
    --gold: #d4af37;
    --gold-light: #f4d03f;
    --gold-dark: #b8941f;
    --gold-glow: rgba(212, 175, 55, 0.15);
    
    --success: #10b981;
    --info: #3b82f6;
    --warning: #f59e0b;
    --danger: #ef4444;
    
    --border: rgba(255, 255, 255, 0.06);
    --border-hover: rgba(212, 175, 55, 0.3);
    
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
    --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.4);
    --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.5);
    --shadow-gold: 0 12px 40px rgba(212, 175, 55, 0.25);
    
    --radius-sm: 6px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 24px;
    
    --font-display: 'Fraunces', Georgia, serif;
    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-mono: 'JetBrains Mono', 'Courier New', monospace;
    
    --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
    --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
    --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
}

html:not(.dark) {
    --void: #fafafa;
    --surface-1: #ffffff;
    --surface-2: #f5f5f7;
    --surface-3: #ececed;
    --surface-4: #e4e4e7;
    
    --text-primary: #0a0a0f;
    --text-secondary: #3d3d4a;
    --text-tertiary: #6b6b78;
    --text-muted: #9d9da8;
    
    --gold: #b8941f;
    --gold-light: #d4af37;
    --gold-dark: #8b6f0f;
    --gold-glow: rgba(184, 148, 31, 0.12);
    
    --border: rgba(0, 0, 0, 0.08);
    --border-hover: rgba(184, 148, 31, 0.35);
    
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
    --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.12);
    --shadow-gold: 0 12px 40px rgba(184, 148, 31, 0.2);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

.fleet-page {
    background: var(--void);
    color: var(--text-primary);
    font-family: var(--font-body);
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
}

/* ═══════════════════════════════════════
   AMBIENT BACKGROUND
═══════════════════════════════════════ */
.ambient-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}

.ambient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.4;
    animation: orbFloat 30s ease-in-out infinite;
}

.ambient-orb-1 {
    width: 600px;
    height: 600px;
    top: -200px;
    left: -200px;
    background: radial-gradient(circle, var(--gold-glow) 0%, transparent 70%);
    animation-duration: 35s;
}

.ambient-orb-2 {
    width: 500px;
    height: 500px;
    bottom: -150px;
    right: -150px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%);
    animation-duration: 28s;
    animation-delay: -10s;
}

.ambient-orb-3 {
    width: 400px;
    height: 400px;
    top: 40%;
    right: 10%;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.06) 0%, transparent 70%);
    animation-duration: 32s;
    animation-delay: -5s;
}

@keyframes orbFloat {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -30px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.95); }
}

/* ═══════════════════════════════════════
   PROGRESS BAR
═══════════════════════════════════════ */
.progress-bar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light), var(--gold));
    transform-origin: left;
    transform: scaleX(0);
    z-index: 9999;
    transition: transform 0.1s linear;
    box-shadow: 0 0 20px var(--gold-glow);
}

/* ═══════════════════════════════════════
   CONTAINER
═══════════════════════════════════════ */
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: clamp(2rem, 5vw, 4rem) clamp(1rem, 3vw, 2rem);
    position: relative;
    z-index: 10;
}

/* ═══════════════════════════════════════
   HERO SECTION
═══════════════════════════════════════ */
.hero {
    margin-bottom: 4rem;
    animation: fadeInUp 0.8s var(--ease-out);
}

.hero-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 3rem;
    flex-wrap: wrap;
    margin-bottom: 3rem;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--gold-glow);
    border: 1px solid var(--border-hover);
    border-radius: 999px;
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    color: var(--gold);
    margin-bottom: 1.5rem;
}

.hero-badge-dot {
    width: 6px;
    height: 6px;
    background: var(--gold);
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.5); }
}

.hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.5rem, 7vw, 5rem);
    font-weight: 600;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.hero-title-highlight {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-style: italic;
    display: block;
}

.hero-description {
    font-size: 1.0625rem;
    color: var(--text-secondary);
    line-height: 1.7;
    max-width: 500px;
    margin-bottom: 2rem;
}

.hero-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    align-items: flex-end;
}

@media (max-width: 768px) {
    .hero-actions { align-items: stretch; }
}

/* ═══════════════════════════════════════
   STATS BAR
═══════════════════════════════════════ */
.stats-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    padding: 1.5rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    margin-bottom: 3rem;
}

.stat-item {
    position: relative;
    padding: 1rem;
    text-align: center;
    border-radius: var(--radius-md);
    transition: all 0.3s var(--ease-smooth);
    overflow: hidden;
}

.stat-item::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--accent, var(--gold));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.5s var(--ease-out);
}

.stat-item:hover {
    background: var(--surface-2);
}

.stat-item:hover::before {
    transform: scaleX(1);
}

.stat-value {
    font-family: var(--font-display);
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1;
    color: var(--accent, var(--gold));
    margin-bottom: 0.5rem;
    transition: transform 0.3s var(--ease-spring);
}

.stat-item:hover .stat-value {
    transform: scale(1.05);
}

.stat-label {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-tertiary);
}

/* ═══════════════════════════════════════
   FILTER PANEL
═══════════════════════════════════════ */
.filter-panel {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    margin-bottom: 2rem;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s var(--ease-smooth);
}

.filter-panel:hover {
    box-shadow: var(--shadow-md);
}

.filter-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface-2);
}

.filter-icon {
    width: 40px;
    height: 40px;
    background: var(--gold-glow);
    border: 1px solid var(--border-hover);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gold);
    font-size: 1rem;
    flex-shrink: 0;
    transition: all 0.3s var(--ease-spring);
}

.filter-panel:hover .filter-icon {
    background: var(--gold);
    color: var(--void);
    transform: rotate(-8deg) scale(1.1);
}

.filter-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.filter-subtitle {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    color: var(--text-tertiary);
}

.filter-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.filter-section-title {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 1rem;
}

.filter-pills {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: 999px;
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.3s var(--ease-spring);
    position: relative;
    overflow: hidden;
}

.filter-pill::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    opacity: 0;
    transition: opacity 0.3s;
}

.filter-pill:hover {
    border-color: var(--border-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.filter-pill.active {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-color: var(--gold);
    color: var(--void);
    font-weight: 600;
    box-shadow: var(--shadow-gold);
}

.filter-pill-count {
    font-size: 0.75rem;
    opacity: 0.7;
}

.filter-pill-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}

.filter-pill.active .filter-pill-dot {
    background: var(--void);
}

/* Search & Sort */
.filter-controls {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1rem;
    margin-top: 1rem;
}

@media (max-width: 640px) {
    .filter-controls {
        grid-template-columns: 1fr;
    }
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-tertiary);
    font-size: 0.875rem;
    pointer-events: none;
}

.search-input {
    width: 100%;
    padding: 0.875rem 1rem 0.875rem 2.75rem;
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.9375rem;
    color: var(--text-primary);
    transition: all 0.3s var(--ease-smooth);
}

.search-input:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--surface-1);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.search-input::placeholder {
    color: var(--text-muted);
}

.sort-select {
    padding: 0.875rem 2.5rem 0.875rem 1rem;
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.9375rem;
    color: var(--text-primary);
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b6b78' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    transition: all 0.3s var(--ease-smooth);
}

.sort-select:focus {
    outline: none;
    border-color: var(--gold);
    background-color: var(--surface-1);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

/* ═══════════════════════════════════════
   VEHICLE GRID
═══════════════════════════════════════ */
.vehicle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

@media (max-width: 640px) {
    .vehicle-grid {
        grid-template-columns: 1fr;
    }
}

/* ═══════════════════════════════════════
   VEHICLE CARD
═══════════════════════════════════════ */
.vehicle-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.4s var(--ease-out);
    position: relative;
    animation: cardFadeIn 0.6s var(--ease-out) both;
}

.vehicle-card:nth-child(1) { animation-delay: 0.05s; }
.vehicle-card:nth-child(2) { animation-delay: 0.1s; }
.vehicle-card:nth-child(3) { animation-delay: 0.15s; }
.vehicle-card:nth-child(4) { animation-delay: 0.2s; }
.vehicle-card:nth-child(5) { animation-delay: 0.25s; }
.vehicle-card:nth-child(n+6) { animation-delay: 0.3s; }

@keyframes cardFadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.vehicle-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: 0;
    transition: opacity 0.4s;
    z-index: 5;
}

.vehicle-card:hover {
    transform: translateY(-8px);
    border-color: var(--border-hover);
    box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}

.vehicle-card:hover::before {
    opacity: 1;
}

/* Card Image */
.card-image-wrapper {
    position: relative;
    height: 240px;
    overflow: hidden;
    background: var(--surface-2);
    flex-shrink: 0;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s var(--ease-out);
}

.vehicle-card:hover .card-image {
    transform: scale(1.08);
}

.card-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 50%, rgba(0, 0, 0, 0.6) 100%);
    pointer-events: none;
}

.card-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    border-radius: 999px;
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    backdrop-filter: blur(12px);
    border: 1px solid;
}

.card-badge.available {
    background: rgba(16, 185, 129, 0.15);
    border-color: rgba(16, 185, 129, 0.3);
    color: var(--success);
}

.card-badge.rented {
    background: rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
    color: var(--info);
}

.card-badge.maintenance {
    background: rgba(245, 158, 11, 0.15);
    border-color: rgba(245, 158, 11, 0.3);
    color: var(--warning);
}

.card-badge.unavailable {
    background: rgba(239, 68, 68, 0.15);
    border-color: rgba(239, 68, 68, 0.3);
    color: var(--danger);
}

.card-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    animation: pulse 2s ease-in-out infinite;
}

.card-premium-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--void);
    border-radius: 999px;
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    box-shadow: var(--shadow-gold);
}

.card-year-badge {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    z-index: 3;
    padding: 0.375rem 0.75rem;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: var(--radius-sm);
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 600;
    color: #fff;
}

.card-hover-actions {
    position: absolute;
    inset: 0;
    z-index: 4;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(8px);
    opacity: 0;
    transition: opacity 0.3s var(--ease-smooth);
}

.vehicle-card:hover .card-hover-actions {
    opacity: 1;
}

.hover-action-btn {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s var(--ease-spring);
    text-decoration: none;
}

.hover-action-btn:hover {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--void);
    transform: scale(1.15);
    box-shadow: var(--shadow-gold);
}

/* Card Body */
.card-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.card-brand {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-brand::before {
    content: '';
    width: 20px;
    height: 2px;
    background: var(--gold);
    flex-shrink: 0;
}

.card-model {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.2;
    margin-bottom: 1rem;
    text-decoration: none;
    transition: color 0.3s;
}

.card-model:hover {
    color: var(--gold);
}

.card-plate {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 1rem;
}

.card-plate i {
    color: var(--text-tertiary);
    font-size: 0.6875rem;
}

/* Specs Grid */
.card-specs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    margin-bottom: 1rem;
    overflow: hidden;
}

.spec-item {
    padding: 0.75rem;
    background: var(--surface-1);
    transition: background 0.3s;
}

.vehicle-card:hover .spec-item {
    background: var(--surface-2);
}

.spec-label {
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-tertiary);
    margin-bottom: 0.25rem;
}

.spec-value {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--text-primary);
    transition: color 0.3s;
}

.vehicle-card:hover .spec-value {
    color: var(--gold);
}

/* Price */
.card-price {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--gold-glow);
    border: 1px solid var(--border-hover);
    border-radius: var(--radius-md);
    margin-bottom: 1rem;
    transition: all 0.3s var(--ease-smooth);
}

.vehicle-card:hover .card-price {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.price-icon {
    width: 40px;
    height: 40px;
    background: var(--gold);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--void);
    font-size: 1rem;
    flex-shrink: 0;
    transition: all 0.3s var(--ease-spring);
}

.vehicle-card:hover .price-icon {
    transform: rotate(-8deg) scale(1.1);
}

.price-label {
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-tertiary);
    margin-bottom: 0.25rem;
}

.price-value {
    font-family: var(--font-display);
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
}

.price-unit {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    color: var(--text-tertiary);
    margin-left: 0.25rem;
}

/* Card Actions */
.card-actions {
    display: flex;
    gap: 0.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
    margin-top: auto;
}

.btn-primary {
    flex: 1;
    padding: 0.75rem 1.25rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--void);
    border: none;
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.3s var(--ease-spring);
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-primary::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: translateX(-100%);
    transition: transform 0.6s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}

.btn-primary:hover::before {
    transform: translateX(100%);
}

.btn-secondary {
    padding: 0.75rem 1rem;
    background: var(--surface-2);
    color: var(--text-secondary);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.3s var(--ease-smooth);
    text-decoration: none;
}

.btn-secondary:hover {
    background: var(--surface-3);
    border-color: var(--border-hover);
    color: var(--text-primary);
}

.btn-favorite {
    padding: 0.75rem 1rem;
    background: transparent;
    color: var(--danger);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: all 0.3s var(--ease-spring);
}

.btn-favorite:hover {
    background: var(--danger);
    border-color: var(--danger);
    color: #fff;
    transform: scale(1.05);
}

/* ═══════════════════════════════════════
   EMPTY STATE
═══════════════════════════════════════ */
.empty-state {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 5rem 2rem;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: var(--gold-glow);
    border: 2px solid var(--border-hover);
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: var(--gold);
    opacity: 0.6;
}

.empty-title {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
}

.empty-text {
    font-size: 1rem;
    color: var(--text-secondary);
    max-width: 400px;
    line-height: 1.6;
}

/* ═══════════════════════════════════════
   BUTTONS
═══════════════════════════════════════ */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.875rem 2rem;
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.9375rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s var(--ease-spring);
    text-decoration: none;
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-gold {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--void);
    box-shadow: var(--shadow-md);
}

.btn-gold::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: translateX(-100%);
    transition: transform 0.6s;
}

.btn-gold:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}

.btn-gold:hover::before {
    transform: translateX(100%);
}

.btn-outline {
    background: transparent;
    color: var(--text-secondary);
    border: 1px solid var(--border);
}

.btn-outline:hover {
    background: var(--surface-2);
    border-color: var(--border-hover);
    color: var(--text-primary);
}

/* ═══════════════════════════════════════
   FOOTER SIGNATURE
═══════════════════════════════════════ */
.footer-signature {
    text-align: center;
    margin-top: 5rem;
    padding-top: 2rem;
    border-top: 1px solid var(--border);
}

.footer-text {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
}

/* ═══════════════════════════════════════
   ANIMATIONS
═══════════════════════════════════════ */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* ═══════════════════════════════════════
   ACCESSIBILITY
═══════════════════════════════════════ */
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

:focus-visible {
    outline: 2px solid var(--gold);
    outline-offset: 2px;
}

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 1024px) {
    .hero-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .hero-actions {
        width: 100%;
        align-items: stretch;
    }
}

@media (max-width: 768px) {
    .stats-bar {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-body {
        padding: 1rem;
    }
    
    .filter-pills {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 0.5rem;
    }
    
    .filter-pill {
        flex-shrink: 0;
    }
}
</style>

<div class="fleet-page">
    {{-- Ambient Background --}}
    <div class="ambient-bg" aria-hidden="true">
        <div class="ambient-orb ambient-orb-1"></div>
        <div class="ambient-orb ambient-orb-2"></div>
        <div class="ambient-orb ambient-orb-3"></div>
    </div>

    {{-- Progress Bar --}}
    <div class="progress-bar" id="progress-bar"></div>

    <div class="container">
        {{-- ══════════ HERO ══════════ --}}
        <header class="hero">
            <div class="hero-header">
                <div>
                    <div class="hero-badge">
                        <span class="hero-badge-dot"></span>
                        <span>{{ __('fleet.badge') }}</span>
                    </div>

                    <h1 class="hero-title">
                        {{ __('fleet.explore') }}
                        <span class="hero-title-highlight">{{ __('fleet.subtitle') }}</span>
                    </h1>

                    <p class="hero-description">
                        {{ __('fleet.description') }}
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ route('voitures.disponibles') }}" class="btn btn-gold">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ __('fleet.available') }}</span>
                    </a>
                    <a href="{{ route('previsions.prevision') }}" class="btn btn-outline">
                        <i class="fas fa-chart-bar"></i>
                        <span>{{ __('fleet.statistics') }}</span>
                    </a>
                </div>
            </div>

            {{-- Stats Bar --}}
            @php
                $total = $voitures->count();
                $dispo = $voitures->filter(fn($v) => ($v->statutReel() ?? '') === 'disponible')->count();
                $louees = $voitures->filter(fn($v) => in_array($v->statutReel() ?? '', ['louee', 'louée']))->count();
                $maint = $voitures->filter(fn($v) => ($v->statutReel() ?? '') === 'maintenance')->count();
                $pct = $total > 0 ? round($dispo / $total * 100) : 0;
            @endphp

            <div class="stats-bar">
                <div class="stat-item" style="--accent: var(--gold);">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">{{ __('fleet.total_vehicles') }}</div>
                </div>
                <div class="stat-item" style="--accent: var(--success);">
                    <div class="stat-value">{{ $dispo }}</div>
                    <div class="stat-label">{{ __('fleet.available') }}</div>
                </div>
                <div class="stat-item" style="--accent: var(--info);">
                    <div class="stat-value">{{ $louees }}</div>
                    <div class="stat-label">{{ __('fleet.rented') }}</div>
                </div>
                <div class="stat-item" style="--accent: var(--warning);">
                    <div class="stat-value">{{ $pct }}%</div>
                    <div class="stat-label">{{ __('fleet.availability_rate') }}</div>
                </div>
            </div>
        </header>

        {{-- ══════════ CATALOGUE ══════════ --}}
        @if($voitures->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h2 class="empty-title">{{ __('fleet.empty_title') }}</h2>
                <p class="empty-text">{{ __('fleet.empty_text') }}</p>
                <a href="{{ route('home') }}" class="btn btn-gold">
                    <i class="fas fa-home"></i>
                    <span>{{ __('fleet.back_home') }}</span>
                </a>
            </div>
        @else
            {{-- Filter Panel --}}
            <div class="filter-panel">
                <div class="filter-header">
                    <div class="filter-icon">
                        <i class="fas fa-filter"></i>
                    </div>
                    <div>
                        <div class="filter-title">{{ __('fleet.filter_title') }}</div>
                        <div class="filter-subtitle">{{ $total }} {{ __('fleet.vehicles') }} · {{ __('fleet.complete_fleet') }}</div>
                    </div>
                </div>

                <div class="filter-body">
                    {{-- Status Filters --}}
                    <div>
                        <div class="filter-section-title">{{ __('fleet.filter_by_status') }}</div>
                        <div class="filter-pills">
                            <button class="filter-pill active" data-filter="all">
                                <i class="fas fa-list" style="font-size: 0.75rem;"></i>
                                <span>{{ __('fleet.all') }}</span>
                                <span class="filter-pill-count">({{ $total }})</span>
                            </button>
                            <button class="filter-pill" data-filter="disponible">
                                <span class="filter-pill-dot" style="color: var(--success);"></span>
                                <span>{{ __('fleet.available') }}</span>
                                <span class="filter-pill-count">({{ $dispo }})</span>
                            </button>
                            <button class="filter-pill" data-filter="louee">
                                <span class="filter-pill-dot" style="color: var(--info);"></span>
                                <span>{{ __('fleet.rented') }}</span>
                                <span class="filter-pill-count">({{ $louees }})</span>
                            </button>
                            <button class="filter-pill" data-filter="maintenance">
                                <span class="filter-pill-dot" style="color: var(--warning);"></span>
                                <span>{{ __('fleet.maintenance') }}</span>
                                <span class="filter-pill-count">({{ $maint }})</span>
                            </button>
                        </div>
                    </div>

                    {{-- Search & Sort --}}
                    <div>
                        <div class="filter-section-title">{{ __('fleet.search_and_sort') }}</div>
                        <div class="filter-controls">
                            <div class="search-wrapper">
                                <i class="fas fa-search search-icon"></i>
                                <input 
                                    type="text" 
                                    class="search-input" 
                                    id="search-input"
                                    placeholder="{{ __('fleet.search_placeholder') }}"
                                >
                            </div>
                            <select class="sort-select" id="sort-select">
                                <option value="default">{{ __('fleet.sort_default') }}</option>
                                <option value="price-asc">{{ __('fleet.sort_price_asc') }}</option>
                                <option value="price-desc">{{ __('fleet.sort_price_desc') }}</option>
                                <option value="year-desc">{{ __('fleet.sort_year_desc') }}</option>
                                <option value="brand">{{ __('fleet.sort_brand') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vehicle Grid --}}
            <div class="vehicle-grid" id="vehicle-grid">
                @foreach($voitures as $voiture)
                    @php
                        $statut = $voiture->statutReel() ?? 'indisponible';
                        $normSt = $statut === 'louée' ? 'louee' : $statut;
                        
                        $badgeMap = [
                            'disponible' => ['class' => 'available', 'text' => __('fleet.status_available')],
                            'louee' => ['class' => 'rented', 'text' => __('fleet.status_rented')],
                            'maintenance' => ['class' => 'maintenance', 'text' => __('fleet.status_maintenance')],
                            'indisponible' => ['class' => 'unavailable', 'text' => __('fleet.status_unavailable')]
                        ];
                        
                        $badge = $badgeMap[$normSt] ?? $badgeMap['indisponible'];
                        $imagePath = $voiture->image ? 'storage/' . $voiture->image : null;
                        $hasImage = $imagePath && file_exists(public_path($imagePath));
                        $imageSrc = $hasImage ? asset($imagePath) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=900';
                        $tarif = $voiture->tarif_journalier ?? $voiture->prix_journalier ?? null;
                        $isPremium = $tarif && $tarif > 50000;
                    @endphp

                    <article class="vehicle-card" data-status="{{ $normSt }}" data-brand="{{ strtolower($voiture->marque) }}" data-model="{{ strtolower($voiture->modele) }}" data-price="{{ $tarif ?? 0 }}" data-year="{{ $voiture->annee ?? 0 }}">
                        {{-- Card Image --}}
                        <div class="card-image-wrapper">
                            <img src="{{ $imageSrc }}" alt="{{ $voiture->marque }} {{ $voiture->modele }}" class="card-image" loading="lazy">
                            <div class="card-image-overlay"></div>

                            @if($isPremium)
                                <div class="card-premium-badge">
                                    <i class="fas fa-gem" style="font-size: 0.625rem;"></i>
                                    <span>{{ __('fleet.premium') }}</span>
                                </div>
                            @endif

                            @if($voiture->annee)
                                <div class="card-year-badge">{{ $voiture->annee }}</div>
                            @endif

                            <div class="card-badge {{ $badge['class'] }}">
                                <span class="card-badge-dot"></span>
                                <span>{{ $badge['text'] }}</span>
                            </div>

                            <div class="card-hover-actions">
                                <a href="{{ route('voitures.fiche_technique', $voiture->id) }}" class="hover-action-btn" title="{{ __('fleet.view_sheet') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="hover-action-btn" title="{{ __('fleet.add_favorite') }}">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="card-body">
                            <div class="card-brand">{{ $voiture->marque }}</div>
                            
                            <a href="{{ route('voitures.fiche_technique', $voiture->id) }}" class="card-model">
                                {{ $voiture->modele }}
                            </a>

                            @if($voiture->immatriculation)
                                <div class="card-plate">
                                    <i class="fas fa-id-card"></i>
                                    <span>{{ $voiture->immatriculation }}</span>
                                </div>
                            @endif

                            @if($voiture->couleur || $voiture->type_carburant || $voiture->kilometrage)
                                <div class="card-specs">
                                    @if($voiture->couleur)
                                        <div class="spec-item">
                                            <div class="spec-label">{{ __('fleet.color') }}</div>
                                            <div class="spec-value">{{ $voiture->couleur }}</div>
                                        </div>
                                    @endif
                                    @if($voiture->type_carburant)
                                        <div class="spec-item">
                                            <div class="spec-label">{{ __('fleet.fuel') }}</div>
                                            <div class="spec-value">{{ $voiture->type_carburant }}</div>
                                        </div>
                                    @endif
                                    @if($voiture->kilometrage)
                                        <div class="spec-item">
                                            <div class="spec-label">{{ __('fleet.mileage') }}</div>
                                            <div class="spec-value">{{ number_format($voiture->kilometrage, 0, ',', ' ') }} km</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($tarif)
                                <div class="card-price">
                                    <div class="price-icon">
                                        <i class="fas fa-coins"></i>
                                    </div>
                                    <div>
                                        <div class="price-label">{{ __('fleet.daily_rate') }}</div>
                                        <div class="price-value">
                                            {{ number_format($tarif, 0, ',', ' ') }}
                                            <span class="price-unit">{{ __('fleet.fcfa_per_day') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="card-actions">
                                <a href="{{ route('voitures.fiche_technique', $voiture->id) }}" class="btn-primary">
                                    <i class="fas fa-eye"></i>
                                    <span>{{ __('fleet.view_sheet') }}</span>
                                </a>
                                <form method="POST" action="{{ route('favoris.toggle', $voiture) }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-favorite" title="{{ __('fleet.add_favorite') }}">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- ══════════ FOOTER SIGNATURE ══════════ --}}
        <div class="footer-signature">
            <div class="footer-text">
                AE-Fagaru · {{ __('fleet.concession') }} · Dakar, Sénégal · {{ date('Y') }}
            </div>
        </div>
    </div>
</div>

<script>
// ═══════════════════════════════════════════════════════════════
// PROGRESS BAR
// ═══════════════════════════════════════════════════════════════
const progressBar = document.getElementById('progress-bar');
window.addEventListener('scroll', () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollPercent = scrollTop / docHeight;
    progressBar.style.transform = `scaleX(${scrollPercent})`;
}, { passive: true });

// ═══════════════════════════════════════════════════════════════
// FILTER FUNCTIONALITY
// ═══════════════════════════════════════════════════════════════
const filterPills = document.querySelectorAll('.filter-pill');
const vehicleCards = document.querySelectorAll('.vehicle-card');
const searchInput = document.getElementById('search-input');
const sortSelect = document.getElementById('sort-select');
const vehicleGrid = document.getElementById('vehicle-grid');

let currentFilter = 'all';
let currentSearch = '';
let currentSort = 'default';

// Filter by status
filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
        filterPills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        currentFilter = pill.dataset.filter;
        applyFilters();
    });
});

// Search
searchInput?.addEventListener('input', (e) => {
    currentSearch = e.target.value.toLowerCase();
    applyFilters();
});

// Sort
sortSelect?.addEventListener('change', (e) => {
    currentSort = e.target.value;
    applyFilters();
});

function applyFilters() {
    const cards = Array.from(vehicleCards);
    
    // Filter
    const filtered = cards.filter(card => {
        const status = card.dataset.status;
        const brand = card.dataset.brand;
        const model = card.dataset.model;
        
        const statusMatch = currentFilter === 'all' || status === currentFilter;
        const searchMatch = !currentSearch || 
            brand.includes(currentSearch) || 
            model.includes(currentSearch);
        
        return statusMatch && searchMatch;
    });
    
    // Sort
    filtered.sort((a, b) => {
        switch (currentSort) {
            case 'price-asc':
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            case 'price-desc':
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            case 'year-desc':
                return parseInt(b.dataset.year) - parseInt(a.dataset.year);
            case 'brand':
                return a.dataset.brand.localeCompare(b.dataset.brand);
            default:
                return 0;
        }
    });
    
    // Reorder DOM
    filtered.forEach(card => {
        vehicleGrid.appendChild(card);
        card.style.display = '';
    });
    
    // Hide non-matching
    cards.forEach(card => {
        if (!filtered.includes(card)) {
            card.style.display = 'none';
        }
    });
}

// ═══════════════════════════════════════════════════════════════
// INTERSECTION OBSERVER FOR ANIMATIONS
// ═══════════════════════════════════════════════════════════════
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.vehicle-card').forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `opacity 0.6s ease ${index * 0.05}s, transform 0.6s ease ${index * 0.05}s`;
    observer.observe(card);
});

// ═══════════════════════════════════════════════════════════════
// SMOOTH SCROLL
// ═══════════════════════════════════════════════════════════════
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href.startsWith('#')) {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});
</script>
@endsection
@extends('layouts.app')

@section('title', __('contact.hero_title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CONTACT v4.1 — UX-FIRST · CLEAN · ACCESSIBLE
   Inter · Playfair Display · JetBrains Mono
   + Box de consentement repensé (checkbox custom animée)
═══════════════════════════════════════════════════════════════ */

:root {
    --bg: #fafaf9;
    --surface: #ffffff;
    --surface-hover: #f9f9f8;
    --border: #e8e8e6;
    --border-focus: #c9a84c;

    --text-primary: #1a1a1a;
    --text-secondary: #666666;
    --text-tertiary: #999999;
    --text-inverse: #ffffff;

    --gold: #c9a84c;
    --gold-light: #e8ca7c;
    --gold-dark: #9e7c28;
    --gold-bg: rgba(201, 168, 76, 0.08);
    --gold-glow: rgba(201, 168, 76, 0.15);

    --success: #2ea876;
    --error: #d94f4f;
    --info: #3b82f6;

    --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
    --shadow-lg: 0 12px 32px rgba(0,0,0,0.12);

    --radius-sm: 6px;
    --radius-md: 12px;
    --radius-lg: 16px;

    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-display: 'Playfair Display', Georgia, serif;
    --font-mono: 'JetBrains Mono', 'Courier New', monospace;

    --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

html.dark {
    --bg: #0a0a0a;
    --surface: #141414;
    --surface-hover: #1a1a1a;
    --border: #2a2a2a;
    --border-focus: #c9a84c;

    --text-primary: #f5f5f5;
    --text-secondary: #a0a0a0;
    --text-tertiary: #666666;
    --text-inverse: #0a0a0a;

    --gold-bg: rgba(201, 168, 76, 0.12);
    --gold-glow: rgba(201, 168, 76, 0.2);

    --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.3);
    --shadow-lg: 0 12px 32px rgba(0,0,0,0.4);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

.contact-page {
    background: var(--bg);
    color: var(--text-primary);
    font-family: var(--font-body);
    min-height: 100vh;
    transition: background var(--transition-base), color var(--transition-base);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 clamp(1rem, 5vw, 3rem);
}

/* ═══════════════════════════════════════
   HERO
═══════════════════════════════════════ */
.hero {
    padding: clamp(3rem, 8vw, 6rem) 0;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: 0.3;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--gold-bg);
    border: 1px solid var(--gold);
    border-radius: 999px;
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    color: var(--gold-dark);
    margin-bottom: 2rem;
    animation: fadeInUp 0.6s ease-out;
}

html.dark .hero-badge { color: var(--gold-light); }

.hero-badge-dot {
    width: 6px;
    height: 6px;
    background: var(--gold);
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

.hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    margin-bottom: 1.5rem;
    animation: fadeInUp 0.6s ease-out 0.1s both;
}

.hero-title-highlight {
    font-style: italic;
    color: var(--gold);
    position: relative;
}

.hero-title-highlight::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 2px;
    background: var(--gold);
    opacity: 0.3;
}

.hero-subtitle {
    font-size: clamp(1rem, 2vw, 1.25rem);
    color: var(--text-secondary);
    line-height: 1.6;
    max-width: 600px;
    margin: 0 auto 3rem;
    animation: fadeInUp 0.6s ease-out 0.2s both;
}

.hero-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
    animation: fadeInUp 0.6s ease-out 0.3s both;
}

.hero-action {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.5rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    color: var(--text-primary);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.9375rem;
    transition: all var(--transition-base);
    box-shadow: var(--shadow-sm);
}

.hero-action:hover {
    border-color: var(--gold);
    background: var(--gold-bg);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.hero-action i { color: var(--gold); font-size: 1rem; }

/* ═══════════════════════════════════════
   STATS
═══════════════════════════════════════ */
.stats-section {
    padding: 4rem 0;
    background: var(--surface);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.stat-item {
    text-align: center;
    padding: 1.5rem;
    transition: all var(--transition-base);
}

.stat-item:hover { transform: translateY(-4px); }

.stat-value {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-secondary);
}

/* ═══════════════════════════════════════
   MAIN CONTENT
═══════════════════════════════════════ */
.main-content { padding: 5rem 0; }

.main-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 4rem;
    align-items: start;
}

@media (max-width: 968px) {
    .main-grid { grid-template-columns: 1fr; gap: 3rem; }
}

/* ═══════════════════════════════════════
   FORM
═══════════════════════════════════════ */
.form-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: clamp(2rem, 4vw, 3rem);
    box-shadow: var(--shadow-md);
}

.form-header {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--border);
}

.form-title {
    font-family: var(--font-display);
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.form-subtitle {
    font-size: 0.9375rem;
    color: var(--text-secondary);
    line-height: 1.6;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
}

.form-field { position: relative; }

.form-field.full-width { grid-column: 1 / -1; }

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.form-label .required { color: var(--error); margin-left: 2px; }

.form-input-wrapper { position: relative; }

.form-input,
.form-select,
.form-textarea {
    width: 100%;
    padding: 0.875rem 1rem;
    background: var(--bg);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 1rem;
    color: var(--text-primary);
    transition: all var(--transition-fast);
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.form-input::placeholder,
.form-textarea::placeholder { color: var(--text-tertiary); }

.form-input.error,
.form-select.error,
.form-textarea.error {
    border-color: var(--error);
    background: rgba(217, 79, 79, 0.05);
}

.form-input.success,
.form-select.success,
.form-textarea.success {
    border-color: var(--success);
    background: rgba(46, 168, 118, 0.05);
}

.form-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-tertiary);
    pointer-events: none;
    transition: color var(--transition-fast);
}

.form-input-wrapper:focus-within .form-icon { color: var(--gold); }

.form-input.has-icon,
.form-select.has-icon { padding-left: 2.75rem; }

.form-textarea {
    resize: vertical;
    min-height: 140px;
    line-height: 1.6;
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    padding-right: 2.5rem;
    cursor: pointer;
}

.form-error {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.5rem;
    font-size: 0.8125rem;
    color: var(--error);
    font-weight: 500;
}

.form-error i { font-size: 0.75rem; }

/* ═══════════════════════════════════════
   CONSENT BOX v2 — carte dédiée, checkbox custom
═══════════════════════════════════════ */
.consent-box {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.25rem 1.375rem;
    background: var(--gold-bg);
    border: 1px solid var(--border);
    border-left: 3px solid var(--gold);
    border-radius: var(--radius-md);
    margin-bottom: 1.75rem;
    cursor: pointer;
    position: relative;
    transition: border-color var(--transition-base), background var(--transition-base), box-shadow var(--transition-base);
    -webkit-user-select: none;
    user-select: none;
}

.consent-box:hover {
    border-color: var(--gold);
    box-shadow: var(--shadow-sm);
}

.consent-box.checked {
    border-color: var(--gold);
    background: var(--gold-bg);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

.consent-box.error {
    border-color: var(--error);
    border-left-color: var(--error);
    background: rgba(217, 79, 79, 0.05);
    animation: shake 0.4s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-6px); }
    75% { transform: translateX(6px); }
}

/* Input natif invisible mais accessible */
.consent-box input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
    pointer-events: none;
}

/* Checkbox custom */
.consent-check {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
    margin-top: 1px;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all var(--transition-fast);
    position: relative;
}

.consent-check i {
    font-size: 0.7rem;
    color: var(--text-inverse);
    opacity: 0;
    transform: scale(0.4) rotate(-20deg);
    transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.consent-box input:checked ~ .consent-check {
    background: var(--gold);
    border-color: var(--gold);
    box-shadow: 0 4px 12px var(--gold-glow);
}

.consent-box input:checked ~ .consent-check i {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}

.consent-box input:focus-visible ~ .consent-check {
    outline: 2px solid var(--gold);
    outline-offset: 3px;
}

.consent-box.error .consent-check {
    border-color: var(--error);
}

/* Texte du consentement */
.consent-content {
    flex: 1;
    min-width: 0;
}

.consent-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.375rem;
    line-height: 1.4;
}

.consent-title i {
    color: var(--gold);
    font-size: 0.875rem;
}

.consent-text {
    font-size: 0.8438rem;
    color: var(--text-secondary);
    line-height: 1.7;
}

.consent-text a {
    color: var(--gold);
    font-weight: 600;
    text-decoration: underline;
    text-decoration-color: var(--gold-glow);
    text-underline-offset: 3px;
    transition: text-decoration-color var(--transition-fast);
    white-space: nowrap;
}

.consent-text a:hover {
    text-decoration-color: var(--gold);
}

.consent-error-msg {
    display: none;
    align-items: center;
    gap: 0.375rem;
    margin-top: 0.625rem;
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--error);
}

.consent-box.error .consent-error-msg { display: flex; }

/* ═══════════════════════════════════════
   BUTTONS
═══════════════════════════════════════ */
.form-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-submit {
    flex: 1;
    min-width: 200px;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: var(--text-inverse);
    border: none;
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--transition-base);
    box-shadow: var(--shadow-md);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
}

.btn-submit::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-submit:hover::before { left: 100%; }

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg), 0 0 0 3px var(--gold-glow);
}

.btn-submit:active { transform: translateY(0); }

.btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }

.btn-submit .spinner {
    display: none;
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

.btn-submit.loading .spinner { display: inline-block; }
.btn-submit.loading .btn-icon,
.btn-submit.loading .btn-text { display: none; }

.btn-ghost {
    padding: 0.875rem 1.5rem;
    background: transparent;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    color: var(--text-secondary);
    font-weight: 500;
    cursor: pointer;
    transition: all var(--transition-base);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-ghost:hover {
    border-color: var(--gold);
    color: var(--gold);
    background: var(--gold-bg);
}

/* ═══════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════ */
.sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
    position: sticky;
    top: 2rem;
}

.sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
}

.sidebar-title {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 1.25rem;
}

.contact-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    text-decoration: none;
    color: var(--text-primary);
    transition: all var(--transition-base);
}

.contact-item:hover {
    border-color: var(--gold);
    background: var(--gold-bg);
    transform: translateX(4px);
}

.contact-icon {
    width: 40px; height: 40px;
    background: var(--gold-bg);
    border: 1px solid var(--gold);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gold);
    font-size: 1rem;
    flex-shrink: 0;
    transition: all var(--transition-base);
}

.contact-item:hover .contact-icon {
    background: var(--gold);
    color: var(--text-inverse);
    transform: rotate(-5deg) scale(1.1);
}

.contact-info { flex: 1; min-width: 0; }

.contact-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.contact-value {
    font-size: 0.8125rem;
    color: var(--text-secondary);
    line-height: 1.5;
}

.socials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
}

.social-link {
    aspect-ratio: 1;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all var(--transition-base);
}

.social-link:hover {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--text-inverse);
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.social-link i {
    font-size: 1.25rem;
    transition: transform var(--transition-base);
}

.social-link:hover i { transform: scale(1.2) rotate(-8deg); }

.social-link span {
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.certification-card {
    background: linear-gradient(135deg, var(--gold-bg), transparent);
    border: 1px solid var(--gold);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
}

.certification-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light), var(--gold));
}

.certification-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.certification-icon {
    width: 36px; height: 36px;
    background: var(--gold);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-inverse);
    font-size: 1rem;
}

.certification-label {
    font-family: var(--font-mono);
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--gold-dark);
}

html.dark .certification-label { color: var(--gold-light); }

.certification-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
    line-height: 1.6;
}

/* ═══════════════════════════════════════
   MAP
═══════════════════════════════════════ */
.map-section {
    padding: 5rem 0;
    background: var(--surface);
    border-top: 1px solid var(--border);
}

.map-header { text-align: center; margin-bottom: 3rem; }

.map-title {
    font-family: var(--font-display);
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.map-subtitle { font-size: 1rem; color: var(--text-secondary); }

.map-container {
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
}

.map-container iframe {
    width: 100%; height: 450px;
    border: 0; display: block;
}

/* ═══════════════════════════════════════
   FAQ
═══════════════════════════════════════ */
.faq-section { padding: 5rem 0; }

.faq-header { text-align: center; margin-bottom: 3rem; }

.faq-title {
    font-family: var(--font-display);
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.faq-subtitle { font-size: 1rem; color: var(--text-secondary); }

.faq-list { max-width: 800px; margin: 0 auto; }

.faq-item {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    margin-bottom: 1rem;
    overflow: hidden;
    transition: all var(--transition-base);
}

.faq-item:hover {
    border-color: var(--gold);
    box-shadow: var(--shadow-md);
}

.faq-trigger {
    width: 100%;
    padding: 1.25rem 1.5rem;
    background: transparent;
    border: none;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    font-family: var(--font-body);
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    transition: all var(--transition-fast);
}

.faq-trigger:hover { color: var(--gold); }

.faq-icon {
    width: 32px; height: 32px;
    background: var(--gold-bg);
    border: 1px solid var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gold);
    font-size: 0.875rem;
    flex-shrink: 0;
    transition: all var(--transition-base);
}

.faq-item.active .faq-icon {
    background: var(--gold);
    color: var(--text-inverse);
    transform: rotate(45deg);
}

.faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.faq-item.active .faq-content { max-height: 500px; }

.faq-answer {
    padding: 0 1.5rem 1.25rem;
    font-size: 0.9375rem;
    color: var(--text-secondary);
    line-height: 1.7;
}

/* ═══════════════════════════════════════
   FOOTER
═══════════════════════════════════════ */
.footer {
    padding: 3rem 0;
    border-top: 1px solid var(--border);
    text-align: center;
}

.footer-text {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-tertiary);
    margin-bottom: 0.5rem;
}

.footer-tagline {
    font-family: var(--font-display);
    font-size: 1rem;
    font-style: italic;
    color: var(--gold);
    opacity: 0.6;
}

/* ═══════════════════════════════════════
   TOASTS
═══════════════════════════════════════ */
.toast-container {
    position: fixed;
    top: 2rem; right: 2rem;
    z-index: 10000;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.toast {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 1rem 1.5rem;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 300px;
    animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.toast.success { border-left: 4px solid var(--success); }
.toast.error { border-left: 4px solid var(--error); }
.toast.info { border-left: 4px solid var(--info); }

.toast-icon { font-size: 1.25rem; flex-shrink: 0; }
.toast.success .toast-icon { color: var(--success); }
.toast.error .toast-icon { color: var(--error); }
.toast.info .toast-icon { color: var(--info); }

.toast-message { flex: 1; font-size: 0.9375rem; color: var(--text-primary); }

.toast-close {
    background: transparent;
    border: none;
    color: var(--text-tertiary);
    cursor: pointer;
    padding: 0.25rem;
    font-size: 1.25rem;
    transition: color var(--transition-fast);
}

.toast-close:hover { color: var(--text-primary); }

/* ═══════════════════════════════════════
   ANIMATIONS
═══════════════════════════════════════ */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@keyframes spin { to { transform: rotate(360deg); } }

@keyframes slideInRight {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes slideOutRight {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(100%); }
}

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

@media (max-width: 768px) {
    .hero-actions { flex-direction: column; width: 100%; }
    .hero-action { width: 100%; justify-content: center; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    .form-actions { flex-direction: column; }
    .btn-submit, .btn-ghost { width: 100%; }
    .toast-container { top: 1rem; right: 1rem; left: 1rem; }
    .toast { min-width: auto; }
    .consent-text a { white-space: normal; }
}
</style>

<div class="contact-page">
    {{-- ══════════ HERO ══════════ --}}
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    <span>AE-Fagaru · Contact</span>
                </div>

                <h1 class="hero-title">
                    {{ __('contact.hero_title') }}
                    <br>
                    <span class="hero-title-highlight">{{ __('contact.hero_highlight') }}</span>
                </h1>

                <p class="hero-subtitle">{{ __('contact.hero_subtitle') }}</p>

                <div class="hero-actions">
                    <a href="tel:+221775316596" class="hero-action">
                        <i class="fas fa-phone"></i>
                        <span>+221 77 531 65 96</span>
                    </a>
                    <a href="tel:+221781262719" class="hero-action">
                        <i class="fas fa-phone"></i>
                        <span>+221 78 126 27 19</span>
                    </a>
                    <a href="mailto:contact@aefagaru-sn.com" class="hero-action">
                        <i class="fas fa-envelope"></i>
                        <span>Email</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════ STATS ══════════ --}}
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">16+</div>
                    <div class="stat-label">Années d'expérience</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">98%</div>
                    <div class="stat-label">Taux de réussite</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">5K+</div>
                    <div class="stat-label">Élèves formés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">50+</div>
                    <div class="stat-label">Véhicules</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════ MAIN ══════════ --}}
    <section class="main-content">
        <div class="container">
            <div class="main-grid">

                {{-- FORM --}}
                <div class="form-card">
                    <div class="form-header">
                        <h2 class="form-title">{{ __('contact.form_title') }}</h2>
                        <p class="form-subtitle">{{ __('contact.form_subtitle') }}</p>
                    </div>

                    <form method="POST" action="{{ route('contact.send') }}" id="contact-form" novalidate>
                        @csrf

                        <div class="form-grid">
                            <div class="form-field">
                                <label class="form-label" for="name">
                                    {{ __('contact.full_name') }} <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <i class="fas fa-user form-icon"></i>
                                    <input type="text" id="name" name="name" class="form-input has-icon"
                                           placeholder="Prénom Nom" value="{{ old('name') }}">
                                </div>
                                @error('name')
                                    <div class="form-error"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="email">
                                    {{ __('contact.email') }} <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <i class="fas fa-envelope form-icon"></i>
                                    <input type="email" id="email" name="email" class="form-input has-icon"
                                           placeholder="exemple@email.com" value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <div class="form-error"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="phone">Téléphone</label>
                                <div class="form-input-wrapper">
                                    <i class="fas fa-phone form-icon"></i>
                                    <input type="tel" id="phone" name="phone" class="form-input has-icon"
                                           placeholder="+221 77 000 00 00" value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="subject">
                                    {{ __('contact.subject') }} <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <i class="fas fa-tag form-icon"></i>
                                    <select id="subject" name="subject" class="form-select has-icon">
                                        <option value="" disabled {{ old('subject') ? '' : 'selected' }}>— Choisir —</option>
                                        <option value="registration" {{ old('subject') == 'registration' ? 'selected' : '' }}>{{ __('contact.subject_inscription') }}</option>
                                        <option value="pricing" {{ old('subject') == 'pricing' ? 'selected' : '' }}>{{ __('contact.subject_tarifs') }}</option>
                                        <option value="schedule" {{ old('subject') == 'schedule' ? 'selected' : '' }}>{{ __('contact.subject_horaires') }}</option>
                                        <option value="license" {{ old('subject') == 'license' ? 'selected' : '' }}>{{ __('contact.subject_permis') }}</option>
                                        <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>{{ __('contact.subject_autre') }}</option>
                                    </select>
                                </div>
                                @error('subject')
                                    <div class="form-error"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
                                @enderror
                            </div>

                            <div class="form-field full-width">
                                <label class="form-label" for="message">
                                    {{ __('contact.message') }} <span class="required">*</span>
                                </label>
                                <div class="form-input-wrapper">
                                    <textarea id="message" name="message" class="form-textarea" rows="6"
                                              placeholder="Votre message…">{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                    <div class="form-error"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
                                @enderror
                            </div>
                        </div>

                        {{-- ═══ BOX DE CONSENTEMENT v2 ═══ --}}
                        <label class="consent-box {{ old('privacy') ? 'checked' : '' }} @error('privacy') error @enderror" id="consent-box" for="privacy-consent">
                            <input type="checkbox" id="privacy-consent" name="privacy" {{ old('privacy') ? 'checked' : '' }}>
                            <span class="consent-check" aria-hidden="true">
                                <i class="fas fa-check"></i>
                            </span>
                            <span class="consent-content">
                                <span class="consent-title">
                                    <i class="fas fa-shield-halved"></i>
                                    {{ __('contact.accept_privacy') }}
                                </span>
                                <span class="consent-text">
                                    En cochant cette case, vous acceptez notre
                                    <a href="{{ route('politique-confidentialite') }}" target="_blank" rel="noopener">politique de confidentialité</a>
                                    et nos <a href="#" onclick="event.preventDefault(); event.stopPropagation();">conditions d'utilisation</a>.
                                    Vos données sont chiffrées et ne seront utilisées que pour traiter votre demande.
                                </span>
                                <span class="consent-error-msg">
                                    <i class="fas fa-exclamation-circle"></i>
                                    Vous devez accepter la politique de confidentialité pour continuer.
                                </span>
                            </span>
                        </label>
                        @error('privacy')
                            <div class="form-error" style="margin-top:-1rem;margin-bottom:1.25rem"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
                        @enderror

                        <div class="form-actions">
                            <button type="submit" class="btn-submit" id="submit-btn">
                                <span class="spinner"></span>
                                <i class="fas fa-paper-plane btn-icon"></i>
                                <span class="btn-text">{{ __('contact.send_message') }}</span>
                            </button>
                            <a href="{{ route('home') }}" class="btn-ghost">
                                <i class="fas fa-arrow-left"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- SIDEBAR --}}
                <aside class="sidebar">
                    <div class="sidebar-card">
                        <div class="sidebar-title">Coordonnées</div>
                        <div class="contact-list">
                            <a href="tel:+221775316596" class="contact-item">
                                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                                <div class="contact-info">
                                    <div class="contact-label">Téléphone</div>
                                    <div class="contact-value">+221 77 531 65 96<br>+221 78 126 27 19</div>
                                </div>
                            </a>
                            <a href="mailto:contact@aefagaru-sn.com" class="contact-item">
                                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                                <div class="contact-info">
                                    <div class="contact-label">Email</div>
                                    <div class="contact-value">contact@aefagaru-sn.com</div>
                                </div>
                            </a>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                                <div class="contact-info">
                                    <div class="contact-label">Horaires</div>
                                    <div class="contact-value">Lun–Ven : 8h–18h<br>Sam : 8h–14h</div>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-location-dot"></i></div>
                                <div class="contact-info">
                                    <div class="contact-label">Adresse</div>
                                    <div class="contact-value">Fadia Rue GS 43<br>Dakar, Sénégal</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <div class="sidebar-title">Réseaux sociaux</div>
                        <div class="socials-grid">
                            <a href="#" class="social-link" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i><span>Facebook</span>
                            </a>
                            <a href="#" class="social-link" aria-label="Instagram">
                                <i class="fab fa-instagram"></i><span>Instagram</span>
                            </a>
                            <a href="#" class="social-link" aria-label="WhatsApp">
                                <i class="fab fa-whatsapp"></i><span>WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <div class="certification-card">
                        <div class="certification-header">
                            <div class="certification-icon"><i class="fas fa-award"></i></div>
                            <div class="certification-label">Auto-école certifiée</div>
                        </div>
                        <p class="certification-text">
                            Établissement agréé par les autorités sénégalaises, moniteurs diplômés d'État.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ══════════ MAP ══════════ --}}
    <section class="map-section">
        <div class="container">
            <div class="map-header">
                <h2 class="map-title">{{ __('contact.location_title') }}</h2>
                <p class="map-subtitle">Fadia Rue GS 43 — Dakar, Sénégal</p>
            </div>
            <div class="map-container">
                <iframe src="https://www.google.com/maps?q=Fadia%20Dakar%20Senegal&z=16&output=embed"
                        loading="lazy" title="Localisation AE-Fagaru"></iframe>
            </div>
        </div>
    </section>

    {{-- ══════════ FAQ ══════════ --}}
    <section class="faq-section">
        <div class="container">
            <div class="faq-header">
                <h2 class="faq-title">{{ __('contact.faq_title') }}</h2>
                <p class="faq-subtitle">Questions fréquemment posées</p>
            </div>
            <div class="faq-list">
                @for($i = 1; $i <= 5; $i++)
                <div class="faq-item" data-faq="{{ $i }}">
                    <button class="faq-trigger" aria-expanded="false">
                        <span>{{ __('contact.faq.q'.$i) }}</span>
                        <div class="faq-icon"><i class="fas fa-plus"></i></div>
                    </button>
                    <div class="faq-content">
                        <div class="faq-answer">{{ __('contact.faq.a'.$i) }}</div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- ══════════ FOOTER ══════════ --}}
    <footer class="footer">
        <div class="container">
            <div class="footer-text">
                AE-Fagaru · Excellence & Formation · Dakar, Sénégal · {{ date('Y') }}
            </div>
            <div class="footer-tagline">Votre réussite, notre engagement</div>
        </div>
    </footer>
</div>

<div class="toast-container" id="toast-container"></div>

<script>
// ═══════════════════════════════════════
// CONSENT BOX v2 — interactions
// ═══════════════════════════════════════
const consentBox = document.getElementById('consent-box');
const consentInput = document.getElementById('privacy-consent');

consentInput.addEventListener('change', () => {
    consentBox.classList.toggle('checked', consentInput.checked);
    if (consentInput.checked) consentBox.classList.remove('error');
});

// Empêcher le clic sur les liens de cocher/décocher la case
consentBox.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', e => e.stopPropagation());
});

// ═══════════════════════════════════════
// FORM
// ═══════════════════════════════════════
const form = document.getElementById('contact-form');
const submitBtn = document.getElementById('submit-btn');

// Auto-format téléphone
const phoneInput = document.getElementById('phone');
if (phoneInput) {
    phoneInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, '');
        if (value.startsWith('221')) value = value.slice(3);
        value = value.slice(0, 9);
        let formatted = '+221';
        if (value.length > 0) formatted += ' ' + value.slice(0, 2);
        if (value.length > 2) formatted += ' ' + value.slice(2, 5);
        if (value.length > 5) formatted += ' ' + value.slice(5, 7);
        if (value.length > 7) formatted += ' ' + value.slice(7, 9);
        e.target.value = value ? formatted : '';
    });
}

// Validation temps réel
const requiredFields = form.querySelectorAll('.form-input, .form-select, .form-textarea');
requiredFields.forEach(field => {
    field.addEventListener('blur', () => validateField(field));
    field.addEventListener('input', () => {
        if (field.classList.contains('error')) validateField(field);
    });
});

function validateField(field) {
    let valid = !!field.value.trim();
    if (valid && field.type === 'email') valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value);
    field.classList.toggle('error', !valid);
    field.classList.toggle('success', valid);
    return valid;
}

form.addEventListener('submit', (e) => {
    let isValid = true;

    requiredFields.forEach(field => {
        const isRequired = field.closest('.form-field')?.querySelector('.required') || field.hasAttribute('required');
        if (isRequired && !validateField(field)) isValid = false;
    });

    if (!consentInput.checked) {
        isValid = false;
        consentBox.classList.add('error');
        consentBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast('Veuillez accepter la politique de confidentialité.', 'error');
    }

    if (!isValid) {
        e.preventDefault();
        if (consentInput.checked) showToast('Veuillez corriger les erreurs du formulaire.', 'error');
        return;
    }

    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
});

// ═══════════════════════════════════════
// FAQ
// ═══════════════════════════════════════
document.querySelectorAll('.faq-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
        const item = trigger.closest('.faq-item');
        const wasActive = item.classList.contains('active');

        document.querySelectorAll('.faq-item').forEach(faq => {
            faq.classList.remove('active');
            faq.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
        });

        if (!wasActive) {
            item.classList.add('active');
            trigger.setAttribute('aria-expanded', 'true');
        }
    });
});

// ═══════════════════════════════════════
// TOASTS
// ═══════════════════════════════════════
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    const icons = { success: 'fa-circle-check', error: 'fa-circle-exclamation', info: 'fa-circle-info' };
    toast.innerHTML = `
        <i class="fas ${icons[type]} toast-icon"></i>
        <div class="toast-message">${message}</div>
        <button type="button" class="toast-close" aria-label="Fermer"><i class="fas fa-times"></i></button>
    `;
    toast.querySelector('.toast-close').addEventListener('click', () => toast.remove());
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.4s cubic-bezier(0.4,0,0.2,1)';
        setTimeout(() => toast.remove(), 400);
    }, 5000);
}

@if(session('success')) showToast(@json(session('success')), 'success'); @endif
@if(session('error')) showToast(@json(session('error')), 'error'); @endif

// ═══════════════════════════════════════
// SCROLL REVEAL
// ═══════════════════════════════════════
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.stat-item, .faq-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    observer.observe(el);
});
</script>
@endsection
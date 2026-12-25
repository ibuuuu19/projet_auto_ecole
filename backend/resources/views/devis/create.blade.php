@extends('layouts.app')

@section('title', __('devis.page_title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════════
   DEVIS v5 — PROFESSIONAL CLEAN DESIGN
   Inter · Playfair Display
   Stripe-inspired · Minimal · Fluid
═══════════════════════════════════════════════════════════════════ */

:root {
    --bg: #fafafa;
    --surface: #ffffff;
    --surface-hover: #f9f9f9;
    --border: #e5e5e5;
    --border-focus: #6366f1;
    
    --text-primary: #1a1a1a;
    --text-secondary: #666666;
    --text-tertiary: #999999;
    --text-inverse: #ffffff;
    
    --gold: #c9a84c;
    --gold-light: #e8ca7c;
    --gold-dark: #9e7c28;
    --gold-bg: rgba(201, 168, 76, 0.08);
    --gold-border: rgba(201, 168, 76, 0.2);
    
    --success: #10b981;
    --success-bg: rgba(16, 185, 129, 0.08);
    --success-border: rgba(16, 185, 129, 0.2);
    
    --error: #ef4444;
    --error-bg: rgba(239, 68, 68, 0.08);
    --error-border: rgba(239, 68, 68, 0.2);
    
    --info: #3b82f6;
    --info-bg: rgba(59, 130, 246, 0.08);
    --info-border: rgba(59, 130, 246, 0.2);
    
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
    --shadow-lg: 0 12px 32px rgba(0,0,0,0.12);
    --shadow-xl: 0 20px 48px rgba(0,0,0,0.16);
    
    --radius-sm: 6px;
    --radius-md: 8px;
    --radius-lg: 12px;
    --radius-xl: 16px;
    
    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-display: 'Playfair Display', Georgia, serif;
    
    --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

html.dark {
    --bg: #0a0a0a;
    --surface: #141414;
    --surface-hover: #1a1a1a;
    --border: #2a2a2a;
    
    --text-primary: #f5f5f5;
    --text-secondary: #a0a0a0;
    --text-tertiary: #666666;
    
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.3);
    --shadow-lg: 0 12px 32px rgba(0,0,0,0.4);
    --shadow-xl: 0 20px 48px rgba(0,0,0,0.5);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

.dv-page {
    font-family: var(--font-body);
    background: var(--bg);
    color: var(--text-primary);
    min-height: 100vh;
    transition: background var(--transition-base), color var(--transition-base);
}

.container {
    max-width: 880px;
    margin: 0 auto;
    padding: clamp(2rem, 5vw, 4rem) clamp(1rem, 3vw, 2rem);
}

/* ═══════════════════════════════════════
   PROGRESS BAR
═══════════════════════════════════════ */
.progress-bar {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    transform-origin: left;
    transform: scaleX(0);
    z-index: 9999;
    transition: transform 0.1s;
}

/* ═══════════════════════════════════════
   HEADER
═══════════════════════════════════════ */
.header {
    text-align: center;
    margin-bottom: 4rem;
    animation: fadeInUp 0.6s ease-out;
}

.header-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--gold-bg);
    border: 1px solid var(--gold-border);
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    color: var(--gold-dark);
    margin-bottom: 1.5rem;
}

html.dark .header-badge { color: var(--gold-light); }

.header-badge-dot {
    width: 6px; height: 6px;
    background: var(--gold);
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

.header-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 1rem;
    letter-spacing: -0.02em;
}

.header-title-highlight {
    font-style: italic;
    color: var(--gold);
    display: block;
    font-weight: 600;
    margin-top: 0.25rem;
}

.header-subtitle {
    font-size: 1rem;
    color: var(--text-secondary);
    margin-bottom: 1rem;
}

.header-ref {
    font-size: 0.75rem;
    color: var(--text-tertiary);
    font-family: 'SF Mono', Monaco, monospace;
    letter-spacing: 0.05em;
}

/* ═══════════════════════════════════════
   STEPS NAVIGATION
═══════════════════════════════════════ */
.steps-nav {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 3rem;
    padding: 1rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

@media (max-width: 768px) {
    .steps-nav {
        flex-direction: column;
    }
}

.step {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: var(--radius-md);
    transition: all var(--transition-base);
    position: relative;
}

.step.active {
    background: var(--gold-bg);
}

.step.completed {
    background: var(--success-bg);
}

.step-number {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 600;
    flex-shrink: 0;
    transition: all var(--transition-base);
}

.step.active .step-number {
    background: var(--gold);
    color: var(--text-inverse);
}

.step.completed .step-number {
    background: var(--success);
    color: var(--text-inverse);
}

.step-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    transition: color var(--transition-base);
}

.step.active .step-label {
    color: var(--gold-dark);
    font-weight: 600;
}

.step.completed .step-label {
    color: var(--success);
}

html.dark .step.active .step-label { color: var(--gold-light); }

/* ═══════════════════════════════════════
   CARDS
═══════════════════════════════════════ */
.card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all var(--transition-base);
    box-shadow: var(--shadow-sm);
}

.card:hover {
    box-shadow: var(--shadow-md);
}

.card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface-hover);
    cursor: pointer;
    transition: background var(--transition-base);
}

.card-header:hover {
    background: var(--gold-bg);
}

.card-icon {
    width: 40px; height: 40px;
    background: var(--gold-bg);
    border: 1px solid var(--gold-border);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gold);
    font-size: 1rem;
    flex-shrink: 0;
    transition: all var(--transition-base);
}

.card-header:hover .card-icon {
    background: var(--gold);
    color: var(--text-inverse);
    transform: scale(1.05);
}

.card-info { flex: 1; }

.card-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.card-subtitle {
    font-size: 0.75rem;
    color: var(--text-tertiary);
}

.card-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    transition: all var(--transition-base);
}

.card-status.locked {
    background: var(--border);
    color: var(--text-tertiary);
}

.card-status.unlocked {
    background: var(--success-bg);
    color: var(--success);
}

.card-status-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.card-status.unlocked .card-status-dot {
    animation: pulse 2s ease-in-out infinite;
}

.card-chevron {
    color: var(--text-tertiary);
    transition: transform var(--transition-base);
}

.card.open .card-chevron {
    transform: rotate(180deg);
}

.card-body {
    display: none;
    padding: 1.5rem;
    animation: slideDown 0.3s ease-out;
}

.card.open .card-body {
    display: block;
}

/* ═══════════════════════════════════════
   FORM FIELDS
═══════════════════════════════════════ */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}

.form-field {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-field.full-width {
    grid-column: 1 / -1;
}

.form-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-label i {
    color: var(--gold);
    font-size: 0.875rem;
}

.form-required {
    color: var(--error);
    margin-left: 2px;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 0.875rem;
    color: var(--text-tertiary);
    font-size: 0.875rem;
    pointer-events: none;
    transition: color var(--transition-fast);
}

.form-input,
.form-select {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--bg);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 0.9375rem;
    color: var(--text-primary);
    transition: all var(--transition-fast);
}

.form-input.has-icon,
.form-select.has-icon {
    padding-left: 2.5rem;
}

.form-input:focus,
.form-select:focus {
    outline: none;
    border-color: var(--border-focus);
    background: var(--surface);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.input-wrapper:focus-within .input-icon {
    color: var(--gold);
}

.form-input::placeholder {
    color: var(--text-tertiary);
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
    font-size: 0.8125rem;
    color: var(--error);
    font-weight: 500;
}

.form-error i {
    font-size: 0.75rem;
}

.info-box {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    background: var(--info-bg);
    border: 1px solid var(--info-border);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    color: var(--text-secondary);
    line-height: 1.6;
}

.info-box i {
    color: var(--info);
    font-size: 1rem;
    margin-top: 2px;
}

.success-box {
    background: var(--success-bg);
    border-color: var(--success-border);
}

.success-box i {
    color: var(--success);
}

.warning-box {
    background: var(--error-bg);
    border-color: var(--error-border);
}

.warning-box i {
    color: var(--error);
}

/* ═══════════════════════════════════════
   PAYMENT OPTIONS
═══════════════════════════════════════ */
.payment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.payment-option {
    display: block;
    cursor: pointer;
}

.payment-radio {
    display: none;
}

.payment-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem 1rem;
    background: var(--bg);
    border: 2px solid var(--border);
    border-radius: var(--radius-lg);
    text-align: center;
    transition: all var(--transition-base);
    position: relative;
}

.payment-card:hover {
    border-color: var(--gold-border);
    background: var(--gold-bg);
}

.payment-radio:checked + .payment-card {
    border-color: var(--gold);
    background: var(--gold-bg);
    box-shadow: 0 0 0 3px var(--gold-bg);
}

.payment-icon {
    width: 48px; height: 48px;
    background: var(--gold-bg);
    border: 1px solid var(--gold-border);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: var(--gold);
    transition: all var(--transition-base);
}

.payment-radio:checked + .payment-card .payment-icon {
    background: var(--gold);
    color: var(--text-inverse);
    border-color: var(--gold);
    transform: scale(1.1);
}

.payment-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.payment-desc {
    font-size: 0.75rem;
    color: var(--text-tertiary);
}

.payment-check {
    position: absolute;
    top: 0.5rem; right: 0.5rem;
    width: 20px; height: 20px;
    background: var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-inverse);
    font-size: 0.625rem;
    opacity: 0;
    transform: scale(0.5);
    transition: all var(--transition-base);
}

.payment-radio:checked + .payment-card .payment-check {
    opacity: 1;
    transform: scale(1);
}

/* ═══════════════════════════════════════
   CONDITIONS LIST
═══════════════════════════════════════ */
.conditions-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 1.25rem;
    background: var(--gold-bg);
    border: 1px solid var(--gold-border);
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
}

.condition-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.condition-number {
    width: 28px; height: 28px;
    background: var(--gold);
    color: var(--text-inverse);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    flex-shrink: 0;
}

.condition-content {
    flex: 1;
    font-size: 0.875rem;
    line-height: 1.6;
    color: var(--text-secondary);
}

.condition-content strong {
    color: var(--text-primary);
    font-weight: 600;
}

/* ═══════════════════════════════════════
   SUMMARY
═══════════════════════════════════════ */
.summary {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    margin-top: 1.5rem;
}

.summary-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 1.25rem;
    background: var(--gold-bg);
    border-bottom: 1px solid var(--gold-border);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gold-dark);
}

html.dark .summary-header { color: var(--gold-light); }

.summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    transition: background var(--transition-fast);
}

.summary-row:last-child {
    border-bottom: none;
}

.summary-row:hover {
    background: var(--surface-hover);
}

.summary-key {
    font-size: 0.875rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.summary-key i {
    color: var(--gold);
    font-size: 0.875rem;
}

.summary-value {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
}

.summary-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem;
    background: var(--gold);
}

.summary-total-key {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-inverse);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.summary-total-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-inverse);
}

/* ═══════════════════════════════════════
   VEHICLE SELECTION
═══════════════════════════════════════ */
.vehicle-row {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1rem;
    align-items: end;
}

@media (max-width: 600px) {
    .vehicle-row {
        grid-template-columns: 1fr;
    }
}

.view-btn {
    padding: 0.75rem 1.5rem;
    background: var(--success);
    color: var(--text-inverse);
    border: none;
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all var(--transition-base);
    box-shadow: var(--shadow-sm);
}

.view-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.view-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* ═══════════════════════════════════════
   ACTIONS
═══════════════════════════════════════ */
.actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-top: 3rem;
    flex-wrap: wrap;
}

@media (max-width: 600px) {
    .actions {
        flex-direction: column;
    }
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.875rem 2rem;
    border: none;
    border-radius: var(--radius-md);
    font-size: 0.9375rem;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--transition-base);
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-submit {
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: var(--text-inverse);
    box-shadow: var(--shadow-md);
    flex: 1;
    max-width: 400px;
}

.btn-submit::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-submit:hover::before {
    left: 100%;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-back {
    background: transparent;
    border: 1px solid var(--border);
    color: var(--text-secondary);
}

.btn-back:hover {
    border-color: var(--gold);
    color: var(--gold);
    background: var(--gold-bg);
}

.spinner {
    display: none;
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

.btn-submit.loading .spinner {
    display: inline-block;
}

.btn-submit.loading .btn-icon,
.btn-submit.loading .btn-text {
    display: none;
}

/* ═══════════════════════════════════════
   MODAL
═══════════════════════════════════════ */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    z-index: 10000;
    animation: fadeIn 0.2s ease-out;
}

.modal-backdrop.open {
    display: flex;
}

.modal {
    background: var(--surface);
    border-radius: var(--radius-xl);
    max-width: 640px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-xl);
    animation: slideUp 0.3s ease-out;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    border-bottom: 1px solid var(--border);
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.modal-title i {
    color: var(--gold);
}

.modal-close {
    width: 36px; height: 36px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all var(--transition-base);
}

.modal-close:hover {
    background: var(--error-bg);
    border-color: var(--error-border);
    color: var(--error);
    transform: rotate(90deg);
}

.modal-image {
    height: 240px;
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}

.modal-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-slow);
}

.modal-image:hover img {
    transform: scale(1.05);
}

.modal-placeholder {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: var(--text-tertiary);
}

.modal-body {
    padding: 1.5rem;
}

.modal-specs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

@media (max-width: 480px) {
    .modal-specs {
        grid-template-columns: 1fr;
    }
}

.spec {
    padding: 1rem;
    background: var(--gold-bg);
    border: 1px solid var(--gold-border);
    border-radius: var(--radius-md);
}

.spec-key {
    font-size: 0.75rem;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.spec-key i {
    color: var(--gold);
    font-size: 0.875rem;
}

.spec-value {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--gold);
}

.modal-actions {
    display: flex;
    gap: 1rem;
}

@media (max-width: 480px) {
    .modal-actions {
        flex-direction: column;
    }
}

/* ═══════════════════════════════════════
   SIGNATURE
═══════════════════════════════════════ */
.signature {
    text-align: center;
    margin-top: 4rem;
    padding-top: 2rem;
    border-top: 1px solid var(--border);
}

.signature-text {
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-tertiary);
    margin-bottom: 0.5rem;
}

.signature-tagline {
    font-family: var(--font-display);
    font-size: 1rem;
    font-style: italic;
    color: var(--gold);
    opacity: 0.6;
}

/* ═══════════════════════════════════════
   ANIMATIONS
═══════════════════════════════════════ */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
    }
    to {
        opacity: 1;
        max-height: 2000px;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-8px); }
    75% { transform: translateX(8px); }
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
    outline: 2px solid var(--border-focus);
    outline-offset: 2px;
}

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 768px) {
    .container {
        padding: 2rem 1rem;
    }
    
    .header {
        margin-bottom: 2rem;
    }
    
    .steps-nav {
        margin-bottom: 2rem;
    }
    
    .actions {
        flex-direction: column;
    }
    
    .btn-submit,
    .btn-back {
        width: 100%;
    }
}
</style>

<div class="dv-page">
    <div class="progress-bar" id="progress-bar"></div>

    <div class="container">
        {{-- ══════════ HEADER ══════════ --}}
        <header class="header">
            <div class="header-badge">
                <span class="header-badge-dot"></span>
                <span>{{ __('devis.page_title') }}</span>
            </div>

            <h1 class="header-title">
                @if(request()->has('admin'))
                    {{ __('devis.create_admin') }}
                @else
                    {{ __('devis.create_client') }}
                @endif
                <span class="header-title-highlight">{{ __('devis.subtitle') }}</span>
            </h1>

            <p class="header-subtitle">Demande de location de véhicule</p>
            <p class="header-ref">Réf · {{ date('Y') }}-{{ str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT) }}</p>
        </header>

        {{-- ══════════ STEPS NAV ══════════ --}}
        <nav class="steps-nav" aria-label="Progression">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-label">Informations</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-label">{{ __('devis.select_vehicle') }}</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-label">{{ __('devis.select_dates') }}</div>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-label">{{ __('devis.confirmation') }}</div>
            </div>
        </nav>

        {{-- ══════════ FORM ══════════ --}}
        <form action="{{ route('devis.store') }}" method="POST" id="devis-form" novalidate>
        @csrf

        <div x-data="{
            date_debut: '{{ old('date_debut') ?? now()->format('Y-m-d') }}',
            date_fin: '{{ old('date_fin') ?? now()->addDay()->format('Y-m-d') }}',
            tarif: {{ old('tarif_journalier') ?? 0 }},
            jours: 1,
            montant: 0,
            nom: '{{ old('nom') }}',
            email: '{{ old('email') }}',
            telephone: '{{ old('telephone') }}',
            date_naissance: '{{ old('date_naissance') }}',
            lieu_naissance: '{{ old('lieu_naissance') }}',
            piece_identite: '{{ old('piece_identite') }}',
            selectedClientId: '{{ old('client_lookup_id') }}',
            clientOptions: {{ Js::from($clientOptions ?? []) }},
            update() {
                if (!this.date_debut || !this.date_fin) return;
                const d1 = new Date(this.date_debut);
                const d2 = new Date(this.date_fin);
                if (d2 < d1) return;
                this.jours = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
                this.montant = this.jours * this.tarif;
            },
            applySelectedClient(clientId) {
                this.selectedClientId = clientId;
                const client = this.clientOptions.find(opt => String(opt.id) === String(clientId));
                if (!client) return;
                this.nom = client.nom || '';
                this.email = client.email || '';
                this.telephone = client.telephone || '';
                this.date_naissance = client.date_naissance || '';
                this.lieu_naissance = client.lieu_naissance || '';
                this.piece_identite = client.piece_identite || '';
                if (typeof updateStatus === 'function') {
                    requestAnimationFrame(() => updateStatus());
                }
            },
            fmt(v) {
                return new Intl.NumberFormat('fr-FR', {
                    style: 'currency',
                    currency: 'XOF',
                    minimumFractionDigits: 0
                }).format(v);
            }
        }" x-init="update()" @change="update()">

            {{-- ══════════ ART. I — INFORMATIONS ══════════ --}}
            <div class="card open">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="card-info">
                        <div class="card-title">{{ __('devis.personal_information') }}</div>
                        <div class="card-subtitle">{{ __('devis.fill_your_contact_info') }}</div>
                    </div>
                    <div class="card-status unlocked">
                        <span class="card-status-dot"></span>
                        <span>Complet</span>
                    </div>
                    <i class="fas fa-chevron-down card-chevron"></i>
                </div>

                <div class="card-body">
                    @if($canSelectClients)
                    <div class="form-field full-width" style="margin-bottom: 1.5rem;">
                        <label class="form-label">
                            <i class="fas fa-users"></i>
                            Client existant
                        </label>
                        <div class="input-wrapper">
                            <select name="client_lookup_id" x-model="selectedClientId" @change="applySelectedClient($event.target.value)" class="form-select has-icon">
                                <option value="">— Choisir un client —</option>
                                @foreach(($clientOptions ?? []) as $client)
                                <option value="{{ $client['id'] }}">
                                    {{ $client['nom'] }} — {{ $client['email'] }}@if(!empty($client['telephone'])) · {{ $client['telephone'] }}@endif
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="info-box" style="margin-top: 1rem;">
                            <i class="fas fa-bolt"></i>
                            <span>Réservé aux administrateurs : la sélection d'un client remplit automatiquement ses informations.</span>
                        </div>
                    </div>
                    @endif

                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-user-pen"></i>
                                {{ __('devis.full_name') }}
                                <span class="form-required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" name="nom" x-model="nom" value="{{ old('nom') }}" required placeholder="Prénom NOM" class="form-input has-icon">
                            </div>
                            @error('nom')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i>
                                {{ __('devis.email') }}
                                <span class="form-required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" name="email" x-model="email" value="{{ old('email') }}" required placeholder="nom@email.com" class="form-input has-icon">
                            </div>
                            @error('email')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-id-card"></i>
                                {{ __('devis.identity') }}
                                <span class="form-required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-id-card input-icon"></i>
                                <input type="text" name="piece_identite" x-model="piece_identite" value="{{ old('piece_identite') }}" required placeholder="N° pièce" class="form-input has-icon">
                            </div>
                            @error('piece_identite')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-phone"></i>
                                {{ __('devis.phone') }}
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel" name="telephone" x-model="telephone" value="{{ old('telephone') }}" placeholder="+221 77 000 00 00" class="form-input has-icon">
                            </div>
                        </div>

                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-cake-candles"></i>
                                {{ __('devis.birth_date') }}
                                <span class="form-required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-cake-candles input-icon"></i>
                                <input type="date" name="date_naissance" x-model="date_naissance" value="{{ old('date_naissance') }}" required class="form-input has-icon">
                            </div>
                            @error('date_naissance')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-location-dot"></i>
                                {{ __('devis.birth_place') }}
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-location-dot input-icon"></i>
                                <input type="text" name="lieu_naissance" x-model="lieu_naissance" value="{{ old('lieu_naissance') }}" placeholder="Lieu de naissance" class="form-input has-icon">
                            </div>
                        </div>
                    </div>

                    <div class="info-box">
                        <i class="fas fa-shield-halved"></i>
                        <span>{{ __('devis.info_secure') }}</span>
                    </div>
                </div>
            </div>

            {{-- ══════════ ART. II — LOCATION ══════════ --}}
            <div class="card" id="card-location">
                <div class="card-header" id="trigger-location">
                    <div class="card-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="card-info">
                        <div class="card-title">{{ __('devis.location_details') }}</div>
                        <div class="card-subtitle">Véhicule et dates de location</div>
                    </div>
                    <div class="card-status locked" id="status-location-locked">
                        <span class="card-status-dot"></span>
                        <span>{{ __('devis.complete_above_info') }}</span>
                    </div>
                    <div class="card-status unlocked" id="status-location-unlocked" style="display: none;">
                        <span class="card-status-dot"></span>
                        <span>{{ __('devis.ready_to_continue') }}</span>
                    </div>
                    <i class="fas fa-chevron-down card-chevron"></i>
                </div>

                <div class="card-body" id="body-location">
                    <div style="margin-bottom: 1.5rem;">
                        <label class="form-label" style="margin-bottom: 0.75rem;">
                            <i class="fas fa-car-side"></i>
                            {{ __('devis.choose_vehicle') }}
                            <span class="form-required">*</span>
                        </label>

                        <div class="vehicle-row">
                            <div class="input-wrapper">
                                <i class="fas fa-car input-icon"></i>
                                <select name="voiture_id" id="vehicle-select" required class="form-select has-icon"
                                        onchange="onVehicleChange(this)"
                                        @change="const opt = $event.target.selectedOptions[0]; tarif = parseFloat(opt.dataset.tarif || 0); update();">
                                    <option value="">— {{ __('devis.choose_vehicle') }} —</option>
                                    @foreach($voitures as $v)
                                    <option value="{{ $v->id }}"
                                            data-tarif="{{ $v->tarif_journalier }}"
                                            data-marque="{{ $v->marque }}"
                                            data-modele="{{ $v->modele }}"
                                            data-couleur="{{ $v->couleur }}"
                                            data-image="{{ asset('storage/'.$v->image) }}"
                                            {{ old('voiture_id') == $v->id ? 'selected' : '' }}>
                                        {{ $v->marque }} {{ $v->modele }} ({{ $v->couleur }}) — {{ number_format($v->tarif_journalier, 0, ',', ' ') }} FCFA/j
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" class="view-btn" id="view-btn" onclick="openModal()" disabled>
                                <i class="fas fa-eye"></i>
                                <span>{{ __('devis.view') }}</span>
                            </button>
                        </div>
                        @error('voiture_id')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label class="form-label" style="margin-bottom: 0.75rem;">
                            <i class="fas fa-calendar-alt"></i>
                            {{ __('devis.select_dates') }}
                        </label>
                        <div class="form-grid">
                            <div class="form-field">
                                <label class="form-label">
                                    <i class="fas fa-calendar-check"></i>
                                    {{ __('devis.start_date') }}
                                    <span class="form-required">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-calendar-check input-icon"></i>
                                    <input type="date" name="date_debut" x-model="date_debut" required @change="update()" class="form-input has-icon">
                                </div>
                                @error('date_debut')
                                    <div class="form-error">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            <div class="form-field">
                                <label class="form-label">
                                    <i class="fas fa-calendar-xmark"></i>
                                    {{ __('devis.end_date') }}
                                    <span class="form-required">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-calendar-xmark input-icon"></i>
                                    <input type="date" name="date_fin" x-model="date_fin" required @change="update()" class="form-input has-icon">
                                </div>
                                @error('date_fin')
                                    <div class="form-error">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="tarif_journalier" :value="tarif">
                    <input type="hidden" name="jours" :value="jours">
                    <input type="hidden" name="montant_total" :value="montant">
                    <input type="hidden" name="type_devis" value="location_jour">

                    <div class="summary">
                        <div class="summary-header">
                            <i class="fas fa-file-invoice"></i>
                            <span>{{ __('devis.summary') }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-key">
                                <i class="fas fa-tag"></i>
                                {{ __('devis.daily_rate') }}
                            </span>
                            <span class="summary-value" x-text="fmt(tarif)"></span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-key">
                                <i class="fas fa-calendar-days"></i>
                                {{ __('devis.duration') }}
                            </span>
                            <span class="summary-value">
                                <span x-text="jours"></span> {{ __('devis.days') }}
                            </span>
                        </div>
                        <div class="summary-total">
                            <span class="summary-total-key">
                                <i class="fas fa-coins"></i>
                                {{ __('devis.total_amount') }}
                            </span>
                            <span class="summary-total-value" x-text="fmt(montant)"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══════════ ART. III — PAIEMENT ══════════ --}}
            <div class="card" id="card-payment">
                <div class="card-header" id="trigger-payment">
                    <div class="card-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="card-info">
                        <div class="card-title">Modalités de Paiement</div>
                        <div class="card-subtitle">Choisissez votre mode de règlement</div>
                    </div>
                    <div class="card-status locked" id="status-payment-locked">
                        <span class="card-status-dot"></span>
                        <span>Complétez d'abord les détails de location</span>
                    </div>
                    <div class="card-status unlocked" id="status-payment-unlocked" style="display: none;">
                        <span class="card-status-dot"></span>
                        <span>Prêt</span>
                    </div>
                    <i class="fas fa-chevron-down card-chevron"></i>
                </div>

                <div class="card-body" id="body-payment">
                    <label class="form-label" style="margin-bottom: 1rem;">
                        <i class="fas fa-wallet"></i>
                        Mode de Paiement
                        <span class="form-required">*</span>
                    </label>

                    <div class="payment-grid" x-data="{ paymentMethod: '{{ old('methode_paiement') === 'mobile_money' ? 'wave' : (old('methode_paiement') ?? 'virement') }}' }">
                        <label class="payment-option">
                            <input type="radio" name="methode_paiement" value="virement" x-model="paymentMethod" required class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-icon">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="payment-title">Virement Bancaire</div>
                                <div class="payment-desc">Virement sur compte</div>
                                <div class="payment-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="methode_paiement" value="wave" x-model="paymentMethod" required class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-icon">
                                    <i class="fas fa-wave-square"></i>
                                </div>
                                <div class="payment-title">Wave</div>
                                <div class="payment-desc">Checkout app mobile</div>
                                <div class="payment-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="methode_paiement" value="omoney" x-model="paymentMethod" required class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-icon">
                                    <i class="fas fa-sim-card"></i>
                                </div>
                                <div class="payment-title">Orange Money</div>
                                <div class="payment-desc">App ou code USSD</div>
                                <div class="payment-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="methode_paiement" value="especes" x-model="paymentMethod" required class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="payment-title">Paiement en Espèces</div>
                                <div class="payment-desc">Règlement à la signature</div>
                                <div class="payment-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="methode_paiement" value="carte" x-model="paymentMethod" required class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="payment-title">Carte Bancaire</div>
                                <div class="payment-desc">Visa, Mastercard</div>
                                <div class="payment-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('methode_paiement')
                        <div class="form-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <label class="form-label" style="margin-bottom: 1rem; margin-top: 1.5rem;">
                        <i class="fas fa-list-check"></i>
                        Conditions de Paiement
                    </label>

                    <div class="conditions-list">
                        <div class="condition-item">
                            <div class="condition-number">1</div>
                            <div class="condition-content">
                                <strong>Dépôt de garantie</strong><br>
                                30% du montant total à la signature du contrat
                            </div>
                        </div>
                        <div class="condition-item">
                            <div class="condition-number">2</div>
                            <div class="condition-content">
                                <strong>Solde</strong><br>
                                70% avant la remise du véhicule
                            </div>
                        </div>
                        <div class="condition-item">
                            <div class="condition-number">3</div>
                            <div class="condition-content">
                                <strong>Annulation</strong><br>
                                Remboursable à 100% si annulation 7 jours avant
                            </div>
                        </div>
                        <div class="condition-item">
                            <div class="condition-number">4</div>
                            <div class="condition-content">
                                <strong>Frais de retard</strong><br>
                                Pénalité de 25 000 FCFA par jour supplémentaire
                            </div>
                        </div>
                    </div>

                    <div class="form-grid" style="margin-bottom: 1.5rem;">
                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-shield-halved"></i>
                                Assurance
                            </label>
                            <div class="input-wrapper">
                                <select name="assurance" class="form-select has-icon">
                                    <option value="comprise">Assurance Comprise</option>
                                    <option value="supplementaire">Assurance Supplémentaire</option>
                                    <option value="sans">Sans Assurance</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-field">
                            <label class="form-label">
                                <i class="fas fa-user-shield"></i>
                                Assurance Conducteur
                            </label>
                            <div class="input-wrapper">
                                <select name="assurance_conducteur" class="form-select has-icon">
                                    <option value="non">Non</option>
                                    <option value="oui">Oui (+ 5%)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <span>Paiement sécurisé · Facture émise automatiquement · Reçu envoyé par email</span>
                    </div>
                </div>
            </div>

            {{-- ══════════ ACTIONS ══════════ --}}
            <div class="actions">
                @auth
                    <a href="{{ route('devis.index') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <span>{{ __('devis.back_to_list') }}</span>
                    </a>
                @endauth
                @guest
                    <a href="{{ route('previsions.index') }}" class="btn btn-back">
                        <i class="fas fa-home"></i>
                        <span>{{ __('devis.back_to_home') }}</span>
                    </a>
                @endguest
                <button type="submit" class="btn btn-submit" id="submit-btn">
                    <div class="spinner"></div>
                    <i class="fas fa-check btn-icon"></i>
                    <span class="btn-text">{{ __('devis.create_quote') }}</span>
                </button>
            </div>

        </div>
        </form>

        {{-- ══════════ SIGNATURE ══════════ --}}
        <div class="signature">
            <div class="signature-text">AE-FAGARU · Concession Automobile · Dakar, Sénégal · {{ date('Y') }}</div>
            <div class="signature-tagline">Document officiel de demande de devis</div>
        </div>
    </div>
</div>

{{-- ══════════ MODAL VÉHICULE ══════════ --}}
<div class="modal-backdrop" id="modal-vehicle">
    <div class="modal">
        <div class="modal-header">
            <h2 class="modal-title" id="modal-title">
                <i class="fas fa-car"></i>
                <span>Détails du véhicule</span>
            </h2>
            <button type="button" class="modal-close" onclick="closeModal()" aria-label="Fermer">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-image">
            <img id="modal-img" src="" alt="Véhicule" style="display: none;">
            <div class="modal-placeholder" id="modal-placeholder">
                <i class="fas fa-car"></i>
            </div>
        </div>
        <div class="modal-body">
            <div class="modal-specs">
                <div class="spec">
                    <div class="spec-key">
                        <i class="fas fa-industry"></i>
                        Marque
                    </div>
                    <div class="spec-value" id="modal-brand">—</div>
                </div>
                <div class="spec">
                    <div class="spec-key">
                        <i class="fas fa-cube"></i>
                        Modèle
                    </div>
                    <div class="spec-value" id="modal-model">—</div>
                </div>
                <div class="spec">
                    <div class="spec-key">
                        <i class="fas fa-palette"></i>
                        Couleur
                    </div>
                    <div class="spec-value" id="modal-color">—</div>
                </div>
                <div class="spec">
                    <div class="spec-key">
                        <i class="fas fa-tag"></i>
                        Tarif / jour
                    </div>
                    <div class="spec-value" id="modal-price">—</div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-submit" style="flex: 1;" onclick="selectFromModal()">
                    <i class="fas fa-check btn-icon"></i>
                    <span class="btn-text">Choisir ce véhicule</span>
                </button>
                <button type="button" class="btn btn-back" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                    <span>Fermer</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ════════════════════════════════════════════════════════════════════════════
// PROGRESS BAR
// ════════════════════════════════════════════════════════════════════════════
const progressBar = document.getElementById('progress-bar');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    const scrollPercent = h.scrollTop / (h.scrollHeight - h.clientHeight) || 0;
    progressBar.style.transform = `scaleX(${scrollPercent})`;
}, { passive: true });

// ════════════════════════════════════════════════════════════════════════════
// CARD TOGGLE
// ════════════════════════════════════════════════════════════════════════════
document.querySelectorAll('.card-header').forEach(header => {
    header.addEventListener('click', () => {
        const card = header.closest('.card');
        card.classList.toggle('open');
    });
});

// ════════════════════════════════════════════════════════════════════════════
// STATUS MANAGEMENT
// ════════════════════════════════════════════════════════════════════════════
function canExpandLocation() {
    const nom = document.querySelector('[name="nom"]').value.trim();
    const email = document.querySelector('[name="email"]').value.trim();
    const dob = document.querySelector('[name="date_naissance"]').value.trim();
    const piece = document.querySelector('[name="piece_identite"]').value.trim();
    return nom && email && dob && piece;
}

function updateLocationStatus() {
    const ok = canExpandLocation();
    const locked = document.getElementById('status-location-locked');
    const unlocked = document.getElementById('status-location-unlocked');
    locked.style.display = ok ? 'none' : 'flex';
    unlocked.style.display = ok ? 'flex' : 'none';
}

function canExpandPayment() {
    const vehicle = document.querySelector('[name="voiture_id"]')?.value?.trim();
    const start = document.querySelector('[name="date_debut"]')?.value?.trim();
    const end = document.querySelector('[name="date_fin"]')?.value?.trim();
    return vehicle && start && end;
}

function updatePaymentStatus() {
    const ok = canExpandPayment();
    const locked = document.getElementById('status-payment-locked');
    const unlocked = document.getElementById('status-payment-unlocked');
    locked.style.display = ok ? 'none' : 'flex';
    unlocked.style.display = ok ? 'flex' : 'none';
}

['nom', 'email', 'date_naissance', 'piece_identite'].forEach(name => {
    document.querySelector(`[name="${name}"]`)?.addEventListener('input', updateLocationStatus);
});

['voiture_id', 'date_debut', 'date_fin'].forEach(name => {
    document.querySelector(`[name="${name}"]`)?.addEventListener('change', updatePaymentStatus);
    document.querySelector(`[name="${name}"]`)?.addEventListener('input', updatePaymentStatus);
});

updateLocationStatus();
updatePaymentStatus();

document.getElementById('trigger-location').addEventListener('click', () => {
    if (!canExpandLocation()) {
        const card = document.getElementById('card-location');
        card.style.animation = 'shake 0.4s ease';
        setTimeout(() => card.style.animation = '', 400);
        return;
    }
});

document.getElementById('trigger-payment').addEventListener('click', () => {
    if (!canExpandPayment()) {
        const card = document.getElementById('card-payment');
        card.style.animation = 'shake 0.4s ease';
        setTimeout(() => card.style.animation = '', 400);
        return;
    }
});

// ════════════════════════════════════════════════════════════════════════════
// VEHICLE SELECTION
// ════════════════════════════════════════════════════════════════════════════
let currentVehicle = null;

function onVehicleChange(sel) {
    const opt = sel.options[sel.selectedIndex];
    const btn = document.getElementById('view-btn');
    
    if (!opt.value) {
        btn.disabled = true;
        currentVehicle = null;
        return;
    }
    
    btn.disabled = false;
    currentVehicle = {
        id: opt.value,
        marque: opt.dataset.marque,
        modele: opt.dataset.modele,
        couleur: opt.dataset.couleur,
        tarif: opt.dataset.tarif,
        image: opt.dataset.image
    };
    
    const comp = document.querySelector('[x-data]').__x?.$data;
    if (comp) {
        comp.tarif = parseFloat(opt.dataset.tarif || 0);
        comp.update();
    }
}

// ════════════════════════════════════════════════════════════════════════════
// MODAL
// ════════════════════════════════════════════════════════════════════════════
const fmtXOF = v => new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'XOF',
    minimumFractionDigits: 0
}).format(v);

function openModal() {
    if (!currentVehicle) return;
    
    document.getElementById('modal-title').querySelector('span').textContent = `${currentVehicle.marque} ${currentVehicle.modele}`;
    document.getElementById('modal-brand').textContent = currentVehicle.marque;
    document.getElementById('modal-model').textContent = currentVehicle.modele;
    document.getElementById('modal-color').textContent = currentVehicle.couleur;
    document.getElementById('modal-price').textContent = fmtXOF(currentVehicle.tarif);
    
    const img = document.getElementById('modal-img');
    const placeholder = document.getElementById('modal-placeholder');
    
    img.onload = () => {
        img.style.display = 'block';
        placeholder.style.display = 'none';
    };
    img.onerror = () => {
        img.style.display = 'none';
        placeholder.style.display = 'flex';
    };
    img.src = currentVehicle.image;
    
    document.getElementById('modal-vehicle').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modal-vehicle').classList.remove('open');
    document.body.style.overflow = '';
}

function selectFromModal() {
    if (currentVehicle) {
        const sel = document.getElementById('vehicle-select');
        sel.value = currentVehicle.id;
        sel.dispatchEvent(new Event('change', { bubbles: true }));
        onVehicleChange(sel);
    }
    closeModal();
}

document.getElementById('modal-vehicle').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
});

// ════════════════════════════════════════════════════════════════════════════
// FORM SUBMISSION
// ════════════════════════════════════════════════════════════════════════════
document.getElementById('devis-form').addEventListener('submit', () => {
    const btn = document.getElementById('submit-btn');
    btn.classList.add('loading');
    btn.disabled = true;
});
</script>
@endsection
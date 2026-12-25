{{-- ═══════════════════════════════════════════════════════════════════
     FOOTER PREMIUM v3 — AE-FAGARU
     Toutes les routes synchronisées avec web.php
═══════════════════════════════════════════════════════════════════ --}}

<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap');

:root {
    --navy-900: #0a0e1a;
    --navy-800: #0f1524;
    --navy-700: #151c2e;
    --gold: #d4af5a;
    --gold-2: #f0d78a;
    --gold-glow: rgba(212, 175, 90, 0.25);
    --gold-dim: rgba(212, 175, 90, 0.08);
    --carmin: #b8202e;
    --text-1: #f0f2fa;
    --text-2: #a8b0c8;
    --text-3: #64708a;
    --border: rgba(212, 175, 90, 0.12);
    --f-display: 'Cormorant Garamond', Georgia, serif;
    --f-body: 'DM Sans', sans-serif;
    --f-mono: 'DM Mono', monospace;
}

/* ═══════ PRE-FOOTER CTA ═══════ */
.pre-footer {
    position: relative;
    background: linear-gradient(135deg, var(--navy-800) 0%, var(--navy-900) 100%);
    border-top: 1px solid var(--border);
    overflow: hidden;
}
.pre-footer::before {
    content: ''; position: absolute; top: -50%; right: -10%;
    width: 600px; height: 600px;
    background: radial-gradient(circle, var(--gold-glow) 0%, transparent 60%);
    filter: blur(80px); pointer-events: none;
}
.pre-footer::after {
    content: ''; position: absolute; bottom: -30%; left: 10%;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(184, 32, 46, 0.08) 0%, transparent 60%);
    filter: blur(60px); pointer-events: none;
}
.pre-footer-content {
    position: relative; z-index: 2;
    max-width: 1280px; margin: 0 auto;
    padding: 4rem 2rem;
    display: grid; grid-template-columns: 1.3fr 1fr; gap: 3rem;
    align-items: center;
}
@media (max-width: 900px) {
    .pre-footer-content { grid-template-columns: 1fr; padding: 3rem 1.5rem; text-align: center; }
}
.pre-footer-badge {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.4rem 0.9rem; background: var(--gold-dim);
    border: 1px solid var(--border); border-radius: 999px;
    font-family: var(--f-mono); font-size: 0.68rem;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 1.25rem;
}
.pre-footer-badge .dot {
    width: 6px; height: 6px; background: var(--gold);
    border-radius: 50%; animation: ftPulse 2s ease-in-out infinite;
}
@keyframes ftPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.4); }
}
.pre-footer-title {
    font-family: var(--f-display);
    font-size: clamp(1.75rem, 3.5vw, 2.5rem);
    font-weight: 600; color: var(--text-1);
    line-height: 1.15; margin-bottom: 0.75rem;
    letter-spacing: -0.01em;
}
.pre-footer-title em { font-style: italic; color: var(--gold); font-weight: 400; }
.pre-footer-sub {
    font-size: 0.95rem; color: var(--text-2);
    line-height: 1.6; max-width: 480px;
}
@media (max-width: 900px) { .pre-footer-sub { margin: 0 auto; } }
.pre-footer-actions {
    display: flex; gap: 1rem; justify-content: flex-end; flex-wrap: wrap;
}
@media (max-width: 900px) { .pre-footer-actions { justify-content: center; } }

.btn-premium {
    display: inline-flex; align-items: center; gap: 0.65rem;
    padding: 0.9rem 1.75rem; border-radius: 4px;
    font-family: var(--f-body); font-size: 0.85rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    text-decoration: none; position: relative; overflow: hidden;
    transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.btn-premium-primary {
    background: linear-gradient(135deg, var(--gold) 0%, #b8922f 100%);
    color: var(--navy-900); box-shadow: 0 8px 24px var(--gold-glow);
}
.btn-premium-primary::before {
    content: ''; position: absolute; top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}
.btn-premium-primary:hover {
    transform: translateY(-2px); box-shadow: 0 12px 32px var(--gold-glow);
}
.btn-premium-primary:hover::before { left: 100%; }
.btn-premium-ghost {
    background: transparent; color: var(--text-1);
    border: 1px solid var(--border);
}
.btn-premium-ghost:hover {
    border-color: var(--gold); color: var(--gold);
    transform: translateY(-2px);
}

/* ═══════ FOOTER ROOT ═══════ */
.footer-root {
    position: relative; background: var(--navy-900);
    color: var(--text-2); overflow: hidden;
}
.footer-root::before {
    content: ''; position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(212, 175, 90, 0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(212, 175, 90, 0.015) 1px, transparent 1px);
    background-size: 48px 48px;
    mask-image: radial-gradient(ellipse 80% 60% at 50% 50%, #000 20%, transparent 100%);
    pointer-events: none;
}
.footer-content {
    position: relative; z-index: 2;
    max-width: 1280px; margin: 0 auto;
    padding: 5rem 2rem 3rem;
}

/* ═══════ TOP ROW ═══════ */
.footer-top {
    display: grid; grid-template-columns: 1.4fr 1fr 1fr;
    gap: 3rem; padding-bottom: 3.5rem;
    border-bottom: 1px solid var(--border); margin-bottom: 3.5rem;
}
@media (max-width: 1000px) {
    .footer-top { grid-template-columns: 1fr 1fr; }
    .footer-top > :first-child { grid-column: 1 / -1; }
}
@media (max-width: 640px) {
    .footer-top { grid-template-columns: 1fr; gap: 2.5rem; }
}

.footer-brand {
    display: flex; align-items: center; gap: 0.9rem; margin-bottom: 1.25rem;
}
.footer-logo {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, var(--gold) 0%, #b8922f 100%);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: var(--navy-900); font-size: 1.1rem;
    box-shadow: 0 4px 16px var(--gold-glow);
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.footer-brand:hover .footer-logo { transform: rotate(-8deg) scale(1.08); }
.footer-brand-name {
    font-family: var(--f-display); font-size: 1.6rem;
    font-weight: 700; color: var(--text-1);
    letter-spacing: -0.01em; line-height: 1;
}
.footer-brand-name em {
    font-style: italic; color: var(--gold); font-weight: 400;
    display: block; font-size: 0.72em;
    margin-top: 2px; letter-spacing: 0.04em;
}
.footer-description {
    font-size: 0.9rem; line-height: 1.7; color: var(--text-2);
    max-width: 420px; margin-bottom: 1.5rem;
}
.footer-certifications {
    display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem;
}
.cert-badge {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.35rem 0.75rem; background: var(--gold-dim);
    border: 1px solid var(--border); border-radius: 999px;
    font-family: var(--f-mono); font-size: 0.68rem;
    letter-spacing: 0.05em; color: var(--gold);
}
.cert-badge i { font-size: 0.7rem; }
.footer-socials { display: flex; gap: 0.6rem; }
.footer-social-link {
    width: 38px; height: 38px; border-radius: 8px;
    background: var(--navy-700); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-2); font-size: 0.9rem; text-decoration: none;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.footer-social-link:hover {
    background: var(--gold); color: var(--navy-900);
    border-color: var(--gold); transform: translateY(-3px);
    box-shadow: 0 8px 20px var(--gold-glow);
}

/* Contact & Hours cards */
.footer-contact-card, .footer-hours-card {
    background: linear-gradient(160deg, var(--navy-800) 0%, var(--navy-700) 100%);
    border: 1px solid var(--border); border-radius: 12px;
    padding: 1.5rem;
}
.footer-hours-card { position: relative; }
.footer-section-title {
    font-family: var(--f-mono); font-size: 0.7rem; font-weight: 500;
    letter-spacing: 0.22em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 1.25rem;
    display: flex; align-items: center; gap: 0.5rem;
}
.footer-section-title::after {
    content: ''; flex: 1; height: 1px;
    background: linear-gradient(90deg, var(--border), transparent);
}
.contact-item {
    display: flex; align-items: flex-start; gap: 0.85rem;
    padding: 0.75rem 0; text-decoration: none; color: inherit;
    transition: all 0.3s; border-bottom: 1px dashed var(--border);
}
.contact-item:last-child { border-bottom: none; padding-bottom: 0; }
.contact-item:first-of-type { padding-top: 0; }
.contact-item:hover { color: var(--text-1); }
.contact-icon {
    width: 32px; height: 32px; border-radius: 7px;
    background: var(--gold-dim); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 0.8rem; flex-shrink: 0;
    transition: all 0.3s;
}
.contact-item:hover .contact-icon {
    background: var(--gold); color: var(--navy-900); border-color: var(--gold);
}
.contact-label {
    font-family: var(--f-mono); font-size: 0.62rem;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--text-3); margin-bottom: 2px;
}
.contact-value {
    font-size: 0.88rem; color: var(--text-1);
    font-weight: 500; line-height: 1.4;
}

/* Hours status */
.hours-status {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.3rem 0.7rem; border-radius: 999px;
    font-family: var(--f-mono); font-size: 0.65rem;
    letter-spacing: 0.12em; text-transform: uppercase;
    margin-bottom: 1.1rem;
}
.hours-status.open {
    background: rgba(46, 168, 118, 0.12);
    border: 1px solid rgba(46, 168, 118, 0.3); color: #4ade80;
}
.hours-status.closed {
    background: rgba(184, 32, 46, 0.12);
    border: 1px solid rgba(184, 32, 46, 0.3); color: #f87171;
}
.hours-status .status-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: currentColor; box-shadow: 0 0 8px currentColor;
    animation: ftPulse 2s ease-in-out infinite;
}
.hours-list { display: flex; flex-direction: column; gap: 0.45rem; }
.hours-row {
    display: flex; justify-content: space-between;
    align-items: center; padding: 0.4rem 0;
    font-size: 0.85rem; border-bottom: 1px dashed var(--border);
}
.hours-row:last-child { border-bottom: none; }
.hours-day { color: var(--text-2); font-weight: 500; }
.hours-time {
    color: var(--text-1); font-family: var(--f-mono);
    font-size: 0.78rem; letter-spacing: 0.03em;
}
.hours-row.today {
    background: var(--gold-dim); padding: 0.5rem 0.7rem;
    margin: 0 -0.7rem; border-radius: 6px; border-bottom: none;
}
.hours-row.today .hours-day { color: var(--gold); font-weight: 600; }
.hours-row.closed-day .hours-time { color: var(--text-3); font-style: italic; }

/* ═══════ MIDDLE ROW ═══════ */
.footer-middle {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 3rem; padding-bottom: 3.5rem;
    border-bottom: 1px solid var(--border); margin-bottom: 2.5rem;
}
@media (max-width: 900px) {
    .footer-middle { grid-template-columns: repeat(2, 1fr); gap: 2.5rem 2rem; }
}
@media (max-width: 500px) {
    .footer-middle { grid-template-columns: 1fr 1fr; gap: 2rem 1.5rem; }
}
.footer-column-title {
    font-family: var(--f-display); font-size: 1.15rem;
    font-weight: 600; color: var(--text-1);
    margin-bottom: 1.35rem; letter-spacing: -0.01em;
    position: relative; padding-bottom: 0.75rem;
}
.footer-column-title::after {
    content: ''; position: absolute; left: 0; bottom: 0;
    width: 24px; height: 2px; background: var(--gold);
    transition: width 0.4s ease;
}
.footer-column:hover .footer-column-title::after { width: 40px; }
.footer-links {
    display: flex; flex-direction: column;
    gap: 0.7rem; list-style: none; padding: 0; margin: 0;
}
.footer-link {
    display: inline-flex; align-items: center; gap: 0.5rem;
    font-size: 0.88rem; color: var(--text-2);
    text-decoration: none; transition: all 0.3s;
    position: relative; padding-left: 0;
}
.footer-link::before {
    content: '→'; font-size: 0.75rem; color: var(--gold);
    opacity: 0; transform: translateX(-8px); transition: all 0.3s;
}
.footer-link:hover { color: var(--text-1); padding-left: 1.25rem; }
.footer-link:hover::before { opacity: 1; transform: translateX(0); }
.footer-link-badge {
    font-family: var(--f-mono); font-size: 0.58rem;
    letter-spacing: 0.1em; text-transform: uppercase;
    padding: 2px 6px; background: var(--carmin);
    color: #fff; border-radius: 3px; margin-left: auto;
}

/* ═══════ NEWSLETTER ═══════ */
.footer-newsletter {
    display: grid; grid-template-columns: 1.2fr 1fr;
    gap: 3rem; align-items: center; padding: 2rem;
    background: linear-gradient(135deg, var(--navy-800) 0%, var(--navy-700) 100%);
    border: 1px solid var(--border); border-radius: 14px;
    margin-bottom: 3rem; position: relative; overflow: hidden;
}
.footer-newsletter::before {
    content: '✦'; position: absolute; top: 1rem; right: 1.5rem;
    font-size: 3rem; color: var(--gold); opacity: 0.06; pointer-events: none;
}
@media (max-width: 768px) {
    .footer-newsletter { grid-template-columns: 1fr; text-align: center; gap: 1.5rem; }
}
.newsletter-content h3 {
    font-family: var(--f-display); font-size: 1.6rem;
    font-weight: 600; color: var(--text-1); margin-bottom: 0.5rem;
    letter-spacing: -0.01em;
}
.newsletter-content h3 em { font-style: italic; color: var(--gold); font-weight: 400; }
.newsletter-content p {
    font-size: 0.9rem; color: var(--text-2); line-height: 1.6;
}
.newsletter-form {
    display: flex; gap: 0.5rem; background: var(--navy-900);
    border: 1px solid var(--border); border-radius: 8px;
    padding: 0.35rem; transition: all 0.3s;
}
.newsletter-form:focus-within {
    border-color: var(--gold); box-shadow: 0 0 0 3px var(--gold-dim);
}
.newsletter-input {
    flex: 1; padding: 0.75rem 1rem; background: transparent;
    border: none; color: var(--text-1); font-family: var(--f-body);
    font-size: 0.9rem; outline: none; min-width: 0;
}
.newsletter-input::placeholder { color: var(--text-3); }
.newsletter-submit {
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, var(--gold) 0%, #b8922f 100%);
    border: none; border-radius: 6px; color: var(--navy-900);
    font-family: var(--f-body); font-size: 0.82rem; font-weight: 700;
    letter-spacing: 0.08em; text-transform: uppercase;
    cursor: pointer; display: inline-flex; align-items: center;
    gap: 0.4rem; transition: all 0.3s; white-space: nowrap;
}
.newsletter-submit:hover {
    transform: translateY(-1px); box-shadow: 0 6px 16px var(--gold-glow);
}
.newsletter-submit i { font-size: 0.75rem; transition: transform 0.3s; }
.newsletter-submit:hover i { transform: translateX(3px); }

/* ═══════ BOTTOM ROW ═══════ */
.footer-bottom {
    display: flex; flex-direction: column; gap: 1.5rem;
    padding-top: 2rem; border-top: 1px solid var(--border);
}
.footer-bottom-row {
    display: flex; justify-content: space-between;
    align-items: center; flex-wrap: wrap; gap: 1rem;
    font-size: 0.82rem; color: var(--text-3);
}
@media (max-width: 640px) {
    .footer-bottom-row { flex-direction: column; text-align: center; }
}
.footer-legal-links {
    display: flex; gap: 1.5rem; flex-wrap: wrap; justify-content: center;
}
.footer-legal-link {
    color: var(--text-3); text-decoration: none;
    transition: color 0.3s; font-size: 0.82rem;
}
.footer-legal-link:hover { color: var(--gold); }
.footer-credit {
    display: flex; align-items: center; gap: 0.5rem;
    font-family: var(--f-mono); font-size: 0.72rem;
    letter-spacing: 0.08em; color: var(--text-3);
}
.footer-credit-link {
    color: var(--gold); text-decoration: none; font-weight: 600;
    display: inline-flex; align-items: center; gap: 0.35rem;
    transition: all 0.3s;
}
.footer-credit-link:hover { color: var(--gold-2); }
.footer-credit-link i {
    font-size: 0.6rem; transition: transform 0.3s;
}
.footer-credit-link:hover i { transform: translateX(2px) rotate(45deg); }
.footer-tagline {
    font-family: var(--f-display); font-style: italic;
    font-size: 0.95rem; color: var(--gold); opacity: 0.7;
    text-align: center; letter-spacing: 0.02em;
}

/* ═══════ ANIMATIONS ═══════ */
.footer-section {
    opacity: 0; animation: ftFadeUp 0.7s cubic-bezier(0.19, 1, 0.22, 1) forwards;
}
.footer-section:nth-child(1) { animation-delay: 0.05s; }
.footer-section:nth-child(2) { animation-delay: 0.1s; }
.footer-section:nth-child(3) { animation-delay: 0.15s; }
.footer-section:nth-child(4) { animation-delay: 0.2s; }
@keyframes ftFadeUp {
    from { opacity: 0; transform: translateY(20px); filter: blur(4px); }
    to   { opacity: 1; transform: translateY(0); filter: blur(0); }
}
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
</style>

{{-- ═══════════ PRE-FOOTER CTA ═══════════ --}}
<section class="pre-footer">
    <div class="pre-footer-content">
        <div class="pre-footer-text">
            <div class="pre-footer-badge">
                <span class="dot"></span>
                <span>{{ __('footer.cta.badge') }}</span>
            </div>
            <h2 class="pre-footer-title">
                {{ __('footer.cta.title_start') }} <em>{{ __('footer.cta.title_highlight') }}</em>
            </h2>
            <p class="pre-footer-sub">{{ __('footer.cta.subtitle') }}</p>
        </div>
        <div class="pre-footer-actions">
            <a href="{{ route('devis.create') }}" class="btn-premium btn-premium-primary">
                <i class="fas fa-file-signature"></i>
                <span>{{ __('footer.cta.devis') }}</span>
            </a>
            <a href="{{ route('contact.index') }}" class="btn-premium btn-premium-ghost">
                <i class="fas fa-phone"></i>
                <span>{{ __('footer.cta.call') }}</span>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════ FOOTER ═══════════ --}}
<footer class="footer-root">
    <div class="footer-content">

        {{-- ═══ TOP ROW : Brand + Contact + Hours ═══ --}}
        <div class="footer-top">

            {{-- Brand column --}}
            <div class="footer-section">
                <a href="{{ route('home') }}" class="footer-brand" style="text-decoration:none">
                    <div class="footer-logo">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="footer-brand-name">
                        {{ __('footer.brand_name') }}
                        <em>{{ __('footer.brand_tagline') }}</em>
                    </div>
                </a>

                <p class="footer-description">{{ __('footer.description') }}</p>

                <div class="footer-certifications">
                    <span class="cert-badge">
                        <i class="fas fa-award"></i> {{ __('footer.certifications.state') }}
                    </span>
                    <span class="cert-badge">
                        <i class="fas fa-user-graduate"></i> {{ __('footer.certifications.diploma') }}
                    </span>
                    <span class="cert-badge">
                        <i class="fas fa-shield-halved"></i> {{ __('footer.certifications.iso') }}
                    </span>
                </div>

                <div class="footer-socials">
                    <a href="#" class="footer-social-link" aria-label="Facebook" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="footer-social-link" aria-label="Instagram" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="footer-social-link" aria-label="TikTok" title="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="#" class="footer-social-link" aria-label="YouTube" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="footer-social-link" aria-label="LinkedIn" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            {{-- Contact card --}}
            <div class="footer-section">
                <div class="footer-contact-card">
                    <div class="footer-section-title">{{ __('footer.contact.title') }}</div>

                    <a href="tel:+221775316596" class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <div class="contact-label">{{ __('footer.contact.phone') }}</div>
                            <div class="contact-value">+221 77 531 65 96</div>
                        </div>
                    </a>

                    <a href="tel:+221781262719" class="contact-item">
                        <div class="contact-icon"><i class="fas fa-mobile-screen"></i></div>
                        <div>
                            <div class="contact-label">{{ __('footer.contact.phone2') }}</div>
                            <div class="contact-value">+221 78 126 27 19</div>
                        </div>
                    </a>

                    <a href="mailto:contact@aefagaru-sn.com" class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div class="contact-label">{{ __('footer.contact.email') }}</div>
                            <div class="contact-value">contact@aefagaru-sn.com</div>
                        </div>
                    </a>

                    <a href="https://maps.google.com/?q=Fadia+Dakar+Senegal" target="_blank" rel="noopener" class="contact-item">
                        <div class="contact-icon"><i class="fas fa-location-dot"></i></div>
                        <div>
                            <div class="contact-label">{{ __('footer.contact.address') }}</div>
                            <div class="contact-value">
                                {{ __('footer.contact.address_line1') }}<br>
                                {{ __('footer.contact.address_line2') }}
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Hours card --}}
            <div class="footer-section">
                <div class="footer-hours-card">
                    <div class="footer-section-title">{{ __('footer.hours.title') }}</div>

                    @php
                        $currentDay = now()->dayOfWeek; // 0=Dim, 1=Lun...6=Sam
                        $isOpen = $currentDay >= 1 && $currentDay <= 6;
                    @endphp

                    <div class="hours-status {{ $isOpen ? 'open' : 'closed' }}">
                        <span class="status-dot"></span>
                        {{ $isOpen ? __('footer.hours.open') : __('footer.hours.closed') }}
                    </div>

                    <div class="hours-list">
                        {{-- Lun-Ven --}}
                        <div class="hours-row {{ in_array($currentDay, [1,2,3,4,5]) ? 'today' : '' }}">
                            <span class="hours-day">{{ __('footer.hours.weekdays') }}</span>
                            <span class="hours-time">{{ __('footer.hours.weekdays_time') }}</span>
                        </div>
                        {{-- Samedi --}}
                        <div class="hours-row {{ $currentDay === 6 ? 'today' : '' }}">
                            <span class="hours-day">{{ __('footer.hours.saturday') }}</span>
                            <span class="hours-time">{{ __('footer.hours.saturday_time') }}</span>
                        </div>
                        {{-- Dimanche --}}
                        <div class="hours-row closed-day {{ $currentDay === 0 ? 'today' : '' }}">
                            <span class="hours-day">{{ __('footer.hours.sunday') }}</span>
                            <span class="hours-time">{{ __('footer.hours.sunday_time') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══ MIDDLE ROW : 4 colonnes de liens ═══ --}}
        <div class="footer-middle">

            {{-- Services --}}
            <div class="footer-section">
                <h3 class="footer-column-title">{{ __('footer.services.title') }}</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('devis.create') }}" class="footer-link">
                            {{ __('footer.services.rent') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}" class="footer-link">
                            {{ __('footer.services.driving') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('code-course.index') }}" class="footer-link">
                            {{ __('footer.services.code') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('previsions.index') }}" class="footer-link">
                            {{ __('footer.services.fleet') }}
                        </a>
                    </li>
                    @auth
                    <li>
                        <a href="{{ route('exercise-code.index') }}" class="footer-link">
                            {{ __('footer.services.perfectionnement') }}
                        </a>
                    </li>
                    @endauth
                    <li>
                        <a href="{{ route('voitures.disponibles') }}" class="footer-link">
                            {{ __('footer.services.conduite_accompagnee') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Formations --}}
            <div class="footer-section">
                <h3 class="footer-column-title">{{ __('footer.formations.title') }}</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('home') }}" class="footer-link">
                            {{ __('footer.formations.classic') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('devis.create') }}" class="footer-link">
                            {{ __('footer.formations.accelerated') }}
                            <span class="footer-link-badge">{{ __('footer.formations.accelerated_badge') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('devis.create') }}" class="footer-link">
                            {{ __('footer.formations.premium') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.formations.intensive') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.formations.auto') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Entreprise --}}
            <div class="footer-section">
                <h3 class="footer-column-title">{{ __('footer.company.title') }}</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/a-propos') }}" class="footer-link">
                            {{ __('footer.company.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/a-propos') }}" class="footer-link">
                            {{ __('footer.company.team') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('voitures.index') }}" class="footer-link">
                            {{ __('footer.company.fleet') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/a-propos') }}" class="footer-link">
                            {{ __('footer.company.testimonials') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/a-propos') }}" class="footer-link">
                            {{ __('footer.company.blog') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.company.careers') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Support --}}
            <div class="footer-section">
                <h3 class="footer-column-title">{{ __('footer.support.title') }}</h3>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.support.contact') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/a-propos') }}" class="footer-link">
                            {{ __('footer.support.faq') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.support.help') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="footer-link">
                            {{ __('footer.support.complaint') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}" class="footer-link">
                            {{ __('footer.support.sitemap') }}
                        </a>
                    </li>
                    @auth
                    <li>
                        <a href="{{ route('favoris.index') }}" class="footer-link">
                            <i class="fas fa-heart" style="font-size:0.75rem;color:var(--carmin)"></i>
                            {{ __('Mes favoris') }}
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>

        </div>

        {{-- ═══ NEWSLETTER ═══ --}}
        <div class="footer-newsletter">
            <div class="newsletter-content">
                <h3>
                    {{ __('footer.newsletter.title_start') }}
                    <em>{{ __('footer.newsletter.title_highlight') }}</em>
                </h3>
                <p>{{ __('footer.newsletter.subtitle') }}</p>
            </div>
            <form class="newsletter-form" id="newsletter-form">
                @csrf
                <input
                    type="email"
                    name="email"
                    class="newsletter-input"
                    placeholder="{{ __('footer.newsletter.placeholder') }}"
                    required
                    aria-label="Email"
                >
                <button type="submit" class="newsletter-submit">
                    <span>{{ __('footer.newsletter.submit') }}</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>

        {{-- ═══ BOTTOM ═══ --}}
        <div class="footer-bottom">
            <div class="footer-bottom-row">
                <div>
                    © {{ now()->year }}
                    <strong style="color: var(--text-1);">{{ __('footer.brand_name') }} SARL</strong>
                    — {{ __('footer.rights') }}
                </div>

                <div class="footer-legal-links">
                    <a href="{{ route('mentions-legales') }}" class="footer-legal-link">
                        {{ __('footer.legal.mentions') }}
                    </a>
                    <a href="{{ route('termes') }}" class="footer-legal-link">
                        {{ __('footer.legal.cgv') }}
                    </a>
                    <a href="{{ route('politique-confidentialite') }}" class="footer-legal-link">
                        {{ __('footer.legal.privacy') }}
                    </a>
                    <a href="{{ route('politique-confidentialite') }}" class="footer-legal-link">
                        {{ __('footer.legal.cookies') }}
                    </a>
                </div>

                <div class="footer-credit">
                    {{ __('footer.dev') }}
                    <a href="https://tiny-strudel-28ac26.netlify.app" target="_blank" rel="noopener" class="footer-credit-link">
                        Wajaba-Dev
                        <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>

            <div class="footer-tagline">{{ __('footer.tagline') }}</div>
        </div>

    </div>
</footer>

<script>
// Newsletter AJAX (optionnel, fallback sur submit natif)
document.getElementById('newsletter-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.newsletter-submit');
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;

    // Simulation (à remplacer par un vrai endpoint)
    setTimeout(() => {
        btn.innerHTML = '<i class="fas fa-check"></i> {{ __('footer.newsletter.success') }}';
        btn.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
        this.querySelector('input').value = '';
        setTimeout(() => {
            btn.innerHTML = original;
            btn.style.background = '';
            btn.disabled = false;
        }, 3000);
    }, 1200);
});
</script>
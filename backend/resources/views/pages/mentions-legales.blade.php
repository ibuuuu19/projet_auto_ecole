@extends('layouts.app')

@section('title', __('mentions-legales.page_title'))

@section('content')
<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-stone-50 via-amber-50 to-yellow-50 dark:from-neutral-950 dark:via-stone-950 dark:to-amber-950 px-4 py-8 md:px-6 md:py-16">
    <div class="pointer-events-none fixed -top-40 -left-24 h-[34rem] w-[34rem] rounded-full bg-amber-300/35 blur-3xl animate-blob"></div>
    <div class="pointer-events-none fixed right-0 bottom-0 h-[38rem] w-[38rem] rounded-full bg-orange-300/20 blur-3xl animate-blob-slow"></div>

    <div class="relative mx-auto max-w-6xl">
        <header class="animate-fade-in-down">
            <div class="mb-6 flex justify-center">
                <div class="inline-flex items-center gap-3 rounded-full border border-amber-300/50 bg-white/70 px-5 py-2.5 backdrop-blur-xl dark:border-amber-700/50 dark:bg-amber-950/35">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.28em] text-amber-700 dark:text-amber-300">{{ __('mentions-legales.header_badge') }}</span>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] border border-white/20 bg-gradient-to-br from-amber-500 via-orange-500 to-yellow-600 p-8 text-white shadow-[0_30px_90px_rgba(180,83,9,0.28)] md:p-14">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.3),transparent_45%)]"></div>
                <div class="relative grid gap-10 lg:grid-cols-[1.3fr_.8fr] lg:items-end">
                    <div>
                        <div class="mb-5 inline-flex items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-4 py-2 backdrop-blur-md">
                            <span class="text-2xl">📜</span>
                            <span class="text-sm font-bold uppercase tracking-[0.2em] text-white/90">{{ __('mentions-legales.page_title') }}</span>
                        </div>

                        <h1 class="max-w-4xl text-4xl font-black leading-tight md:text-6xl">{{ __('mentions-legales.header_title') }}</h1>
                        <p class="mt-5 max-w-3xl text-base leading-8 text-amber-50/95 md:text-xl">{{ __('mentions-legales.header_subtitle') }}</p>
                    </div>

                    <div class="grid gap-3 text-sm text-amber-50/95">
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                            <div class="font-semibold uppercase tracking-[0.18em] text-white/80">{{ __('mentions-legales.last_updated') }}</div>
                            <div class="mt-2 text-lg font-bold">{{ now()->format('d F Y') }}</div>
                        </div>
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                            <div class="font-semibold uppercase tracking-[0.18em] text-white/80">Disponibilite</div>
                            <div class="mt-2 text-lg font-bold">{{ __('mentions-legales.available_anytime') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3 animate-fade-in-up">
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Editeur</div>
                    <div class="legal-kpi-value">{{ __('mentions-legales.editor_company_value') }}</div>
                    <p class="legal-kpi-copy">{!! __('mentions-legales.editor_address_value') !!}</p>
                </div>
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Hebergement</div>
                    <div class="legal-kpi-value">{{ __('mentions-legales.hosting_provider_value') }}</div>
                    <p class="legal-kpi-copy">{{ __('mentions-legales.hosting_address_value') }}</p>
                </div>
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Contact</div>
                    <div class="legal-kpi-value">{{ __('mentions-legales.editor_email_value') }}</div>
                    <p class="legal-kpi-copy">{{ __('mentions-legales.editor_phone_value') }}</p>
                </div>
            </div>
        </header>

        <main class="mt-10 space-y-8 animate-fade-in-up">
            <section class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">1</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.editor_title') }}</h2>
                        <p class="legal-subtitle">Informations officielles relatives a l'entite exploitante.</p>
                    </div>
                </div>

                <div class="legal-panel">
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.editor_company_name') }}</div>
                            <div class="legal-value">{{ __('mentions-legales.editor_company_value') }}</div>
                        </div>
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.editor_siret_label') }}</div>
                            <div class="legal-value">{{ __('mentions-legales.editor_siret_value') }}</div>
                        </div>
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.editor_address_label') }}</div>
                            <div class="legal-copy">{!! __('mentions-legales.editor_address_value') !!}</div>
                        </div>
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.editor_fax_label') }}</div>
                            <div class="legal-value">{{ __('mentions-legales.editor_fax_value') }}</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.editor_email_label') }}</div>
                        <a href="mailto:contact@aefagaru-sn.com" class="legal-contact-value">{{ __('mentions-legales.editor_email_value') }}</a>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.editor_phone_label') }}</div>
                        <a href="tel:+221775316596" class="legal-contact-value">{{ __('mentions-legales.editor_phone_value') }}</a>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.editor_fax_label') }}</div>
                        <div class="legal-contact-value">{{ __('mentions-legales.editor_fax_value') }}</div>
                    </div>
                </div>
            </section>

            <section class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">2</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.intellectual_title') }}</h2>
                        <p class="legal-subtitle">{{ __('mentions-legales.intellectual_description') }}</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="legal-panel">
                        <div class="legal-panel-title">{{ __('mentions-legales.copyright_subtitle') }}</div>
                        <p class="legal-copy">{{ str_replace('{year}', now()->year, __('mentions-legales.copyright_text')) }}</p>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">{{ __('mentions-legales.trademark_subtitle') }}</div>
                        <p class="legal-copy">{{ __('mentions-legales.trademark_text') }}</p>
                    </div>
                </div>
            </section>

            <section class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">3</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.liability_title') }}</h2>
                        <p class="legal-subtitle">{{ __('mentions-legales.liability_intro') }}</p>
                    </div>
                </div>

                <div class="rounded-[1.6rem] border border-amber-200/70 bg-amber-50/85 p-6 dark:border-amber-800/40 dark:bg-amber-900/15">
                    <ul class="legal-list">
                        <li>{{ __('mentions-legales.liability_item_1') }}</li>
                        <li>{{ __('mentions-legales.liability_item_2') }}</li>
                        <li>{{ __('mentions-legales.liability_item_3') }}</li>
                        <li>{{ __('mentions-legales.liability_item_4') }}</li>
                    </ul>
                </div>
            </section>

            <section class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">4</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.hosting_title') }}</h2>
                        <p class="legal-subtitle">Informations relatives a l'infrastructure technique du site.</p>
                    </div>
                </div>

                <div class="legal-panel">
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.hosting_provider_label') }}</div>
                            <div class="legal-value">{{ __('mentions-legales.hosting_provider_value') }}</div>
                        </div>
                        <div>
                            <div class="legal-label">{{ __('mentions-legales.hosting_address_label') }}</div>
                            <div class="legal-value">{{ __('mentions-legales.hosting_address_value') }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">5</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.terms_title') }}</h2>
                        <p class="legal-subtitle">Regles encadrant l'usage des contenus, services et informations publies.</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="legal-panel">
                        <div class="legal-panel-title">{{ __('mentions-legales.terms_authorized_subtitle') }}</div>
                        <p class="legal-copy">{{ __('mentions-legales.terms_authorized_text') }}</p>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">{{ __('mentions-legales.terms_forbidden_subtitle') }}</div>
                        <p class="legal-copy">{{ __('mentions-legales.terms_forbidden_text') }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[2rem] border border-amber-200/80 bg-gradient-to-br from-amber-50 to-yellow-50 p-8 shadow-xl shadow-amber-100/60 dark:border-amber-800/50 dark:from-amber-950/35 dark:to-stone-900">
                <div class="legal-head border-amber-200/70 dark:border-amber-800/40">
                    <div class="legal-number">6</div>
                    <div>
                        <h2 class="legal-title">{{ __('mentions-legales.contact_title') }}</h2>
                        <p class="legal-subtitle">{{ __('mentions-legales.contact_subtitle') }}</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.contact_email_label') }}</div>
                        <a href="mailto:contact@aefagaru-sn.com" class="legal-contact-value">{{ __('mentions-legales.editor_email_value') }}</a>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.contact_phone_label') }}</div>
                        <a href="tel:+221775316596" class="legal-contact-value">{{ __('mentions-legales.editor_phone_value') }}</a>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('mentions-legales.contact_address_label') }}</div>
                        <div class="legal-contact-value">{{ __('mentions-legales.contact_address_value') }}</div>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl border border-amber-200/70 bg-white/75 p-6 dark:border-amber-800/40 dark:bg-stone-900/80">
                    <div class="text-sm font-black uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300">{{ __('mentions-legales.abuse_report_title') }}</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">{{ __('mentions-legales.abuse_report_text') }}</p>
                </div>
            </section>
        </main>

        <footer class="mt-14 border-t border-amber-200/70 pt-8 text-center dark:border-amber-900/40">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                © {{ now()->year }} <span class="font-black text-amber-700 dark:text-amber-300">{{ __('mentions-legales.footer_text') }}</span>
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold uppercase tracking-[0.16em] text-amber-700 dark:text-amber-300">
                <a href="{{ route('termes') }}" class="hover:text-orange-600 dark:hover:text-orange-300">{{ __('mentions-legales.footer_link_terms') }}</a>
                <span class="text-slate-300 dark:text-slate-600">•</span>
                <a href="{{ route('politique-confidentialite') }}" class="hover:text-orange-600 dark:hover:text-orange-300">{{ __('mentions-legales.footer_link_privacy') }}</a>
                <span class="text-slate-300 dark:text-slate-600">•</span>
                <a href="{{ route('home') }}" class="hover:text-orange-600 dark:hover:text-orange-300">Accueil</a>
            </div>
        </footer>
    </div>
</div>

<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(18px, -32px) scale(1.06); }
    }

    @keyframes blob-slow {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-22px, 20px) scale(1.08); }
    }

    @keyframes fade-in-down {
        from { opacity: 0; transform: translateY(-28px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(28px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-blob { animation: blob 10s ease-in-out infinite; }
    .animate-blob-slow { animation: blob-slow 14s ease-in-out infinite; }
    .animate-fade-in-down { animation: fade-in-down .7s ease-out both; }
    .animate-fade-in-up { animation: fade-in-up .8s ease-out both; }

    .legal-kpi,
    .legal-card {
        border: 1px solid rgba(251, 191, 36, 0.28);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        border-radius: 2rem;
        box-shadow: 0 24px 60px rgba(245, 158, 11, 0.08);
    }

    .legal-kpi { padding: 1.5rem; }
    .legal-card { padding: 2rem; }

    html.dark .legal-kpi,
    html.dark .legal-card {
        background: rgba(28, 25, 23, 0.86);
        border-color: rgba(180, 83, 9, 0.35);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
    }

    .legal-kpi-label,
    .legal-label,
    .legal-panel-title,
    .legal-contact-label {
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: #b45309;
    }

    .legal-kpi-value,
    .legal-value,
    .legal-title,
    .legal-contact-value {
        color: #0f172a;
        font-weight: 800;
    }

    .legal-kpi-value { margin-top: .55rem; font-size: 1.05rem; line-height: 1.5; }
    .legal-value { margin-top: .45rem; line-height: 1.8; }

    html.dark .legal-kpi-value,
    html.dark .legal-value,
    html.dark .legal-title,
    html.dark .legal-contact-value { color: #fff7ed; }

    .legal-kpi-copy,
    .legal-copy,
    .legal-subtitle {
        color: #57534e;
        line-height: 1.8;
    }

    .legal-kpi-copy { margin-top: .5rem; font-size: .92rem; }
    html.dark .legal-kpi-copy,
    html.dark .legal-copy,
    html.dark .legal-subtitle { color: #d6d3d1; }

    .legal-head {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        border-bottom: 1px solid rgba(251, 191, 36, 0.22);
        padding-bottom: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .legal-number {
        width: 3.25rem;
        height: 3.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        background: linear-gradient(135deg, #f59e0b, #ea580c);
        color: white;
        font-weight: 800;
        font-size: 1.125rem;
        box-shadow: 0 14px 30px rgba(234, 88, 12, 0.22);
        flex-shrink: 0;
    }

    .legal-title {
        font-size: 1.8rem;
        line-height: 1.15;
    }

    .legal-panel,
    .legal-contact-card {
        border: 1px solid rgba(251, 191, 36, 0.24);
        background: linear-gradient(180deg, rgba(255, 251, 235, 0.85), rgba(255, 255, 255, 0.92));
        border-radius: 1.5rem;
        padding: 1.35rem;
    }

    html.dark .legal-panel,
    html.dark .legal-contact-card {
        background: linear-gradient(180deg, rgba(120, 53, 15, 0.12), rgba(28, 25, 23, 0.92));
        border-color: rgba(180, 83, 9, 0.32);
    }

    .legal-contact-card {
        display: block;
        transition: transform .2s ease, border-color .2s ease;
    }

    .legal-contact-card:hover {
        transform: translateY(-2px);
        border-color: rgba(245, 158, 11, 0.55);
    }

    .legal-list {
        display: grid;
        gap: .75rem;
        color: #334155;
        line-height: 1.8;
        padding-left: 1rem;
        list-style: disc;
    }

    html.dark .legal-list { color: #e7e5e4; }
    html { scroll-behavior: smooth; }
</style>

@endsection

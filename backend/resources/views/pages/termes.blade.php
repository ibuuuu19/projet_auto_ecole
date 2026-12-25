@extends('layouts.app')

@section('title', __('cgu.title'))

@section('content')
@php
    $sections = __('cgu.sections');
@endphp

<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-stone-50 via-amber-50 to-yellow-50 dark:from-neutral-950 dark:via-stone-950 dark:to-amber-950 px-4 py-8 md:px-6 md:py-16">
    <div class="pointer-events-none fixed -top-40 -left-24 h-[34rem] w-[34rem] rounded-full bg-amber-300/35 blur-3xl animate-blob"></div>
    <div class="pointer-events-none fixed right-0 bottom-0 h-[38rem] w-[38rem] rounded-full bg-orange-300/20 blur-3xl animate-blob-slow"></div>

    <div class="relative mx-auto max-w-6xl">
        <header class="animate-fade-in-down">
            <div class="mb-6 flex justify-center">
                <div class="inline-flex items-center gap-3 rounded-full border border-amber-300/50 bg-white/70 px-5 py-2.5 backdrop-blur-xl dark:border-amber-700/50 dark:bg-amber-950/35">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.28em] text-amber-700 dark:text-amber-300">Conditions generales</span>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] border border-white/20 bg-gradient-to-br from-amber-500 via-orange-500 to-yellow-600 p-8 text-white shadow-[0_30px_90px_rgba(180,83,9,0.28)] md:p-14">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.3),transparent_45%)]"></div>
                <div class="relative grid gap-10 lg:grid-cols-[1.3fr_.8fr] lg:items-end">
                    <div>
                        <div class="mb-5 inline-flex items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-4 py-2 backdrop-blur-md">
                            <span class="text-2xl">⚖️</span>
                            <span class="text-sm font-bold uppercase tracking-[0.2em] text-white/90">Legal & usage</span>
                        </div>

                        <h1 class="max-w-4xl text-4xl font-black leading-tight md:text-6xl">{{ __('cgu.title') }}</h1>
                        <p class="mt-5 max-w-3xl text-base leading-8 text-amber-50/95 md:text-xl">{{ __('cgu.subtitle') }}</p>
                    </div>

                    <div class="grid gap-3 text-sm text-amber-50/95">
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                            <div class="font-semibold uppercase tracking-[0.18em] text-white/80">Prise d'effet</div>
                            <div class="mt-2 text-lg font-bold">{{ __('cgu.effective_date') }}</div>
                        </div>
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                            <div class="font-semibold uppercase tracking-[0.18em] text-white/80">Portee</div>
                            <div class="mt-2 text-lg font-bold">Utilisation du site et des services</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3 animate-fade-in-up">
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Transparence</div>
                    <div class="legal-kpi-value">Regles claires</div>
                    <p class="legal-kpi-copy">Les conditions d'utilisation sont presentees de maniere lisible et structuree.</p>
                </div>
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Responsabilite</div>
                    <div class="legal-kpi-value">Cadre partage</div>
                    <p class="legal-kpi-copy">Chaque utilisateur connait ses obligations, ses droits et les limites d'usage.</p>
                </div>
                <div class="legal-kpi">
                    <div class="legal-kpi-label">Support</div>
                    <div class="legal-kpi-value">Contact direct</div>
                    <p class="legal-kpi-copy">Une section de contact est disponible pour toute question sur les conditions.</p>
                </div>
            </div>
        </header>

        <div class="mt-8 rounded-[1.75rem] border border-amber-200/70 bg-white/90 p-6 shadow-xl shadow-amber-100/50 backdrop-blur-xl dark:border-amber-800/40 dark:bg-stone-900/88">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-lg">#</div>
                <div>
                    <div class="text-sm font-black uppercase tracking-[0.2em] text-slate-900 dark:text-white">Sommaire</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Sections principales des conditions generales</div>
                </div>
            </div>

            <nav class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @foreach($sections as $index => $section)
                    <a href="#section-{{ $index + 1 }}" class="group rounded-2xl border border-transparent bg-amber-50/70 px-4 py-4 transition hover:border-amber-300 hover:bg-amber-100/70 dark:bg-amber-900/20 dark:hover:border-amber-700 dark:hover:bg-amber-900/35">
                        <div class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300">0{{ $index + 1 }}</div>
                        <div class="mt-2 text-sm font-semibold text-slate-700 transition group-hover:text-amber-700 dark:text-slate-200 dark:group-hover:text-amber-300">{{ $section['title'] ?? 'Section ' . ($index + 1) }}</div>
                    </a>
                @endforeach
            </nav>
        </div>

        <main class="mt-10 space-y-8 animate-fade-in-up">
            @foreach($sections as $index => $section)
                <section id="section-{{ $index + 1 }}" class="legal-card">
                    <div class="legal-head">
                        <div class="legal-number">{{ $index + 1 }}</div>
                        <div>
                            <h2 class="legal-title">{{ $section['title'] ?? 'Section ' . ($index + 1) }}</h2>
                            <p class="legal-subtitle">Cadre d'usage et precision sur ce chapitre des conditions generales.</p>
                        </div>
                    </div>

                    <div class="legal-copy-grid">
                        @foreach($section['content'] as $paragraph)
                            <div class="legal-panel">
                                <p class="legal-copy">{!! $paragraph !!}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <section class="rounded-[2rem] border border-amber-200/80 bg-gradient-to-br from-amber-50 to-yellow-50 p-8 shadow-xl shadow-amber-100/60 dark:border-amber-800/50 dark:from-amber-950/35 dark:to-stone-900">
                <div class="legal-head border-amber-200/70 dark:border-amber-800/40">
                    <div class="legal-number">C</div>
                    <div>
                        <h2 class="legal-title">{{ __('cgu.contact.title') ?? 'Nous contacter' }}</h2>
                        <p class="legal-subtitle">Une question sur les conditions ou leur application ? Nous restons joignables.</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('cgu.contact.email') ?? 'Email' }}</div>
                        <a href="mailto:contact@aefagaru-sn.com" class="legal-contact-value">contact@aefagaru-sn.com</a>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('cgu.contact.phone') ?? 'Telephone' }}</div>
                        <div class="legal-contact-value">77 531 65 96<br>78 126 27 19</div>
                    </div>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">{{ __('cgu.contact.address') ?? 'Adresse' }}</div>
                        <div class="legal-contact-value">Parcelles Assainies<br>Dakar, Senegal</div>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl border border-amber-200/70 bg-white/75 p-6 dark:border-amber-800/40 dark:bg-stone-900/80">
                    <div class="text-sm font-black uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300">Engagement</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">
                        En utilisant nos services, vous acceptez les presentes conditions generales d'utilisation.
                        Nous nous engageons a maintenir une information transparente et un service aligne avec la legislation applicable.
                    </p>
                </div>
            </section>
        </main>

        <footer class="mt-14 border-t border-amber-200/70 pt-8 text-center dark:border-amber-900/40">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                © {{ now()->year }} <span class="font-black text-amber-700 dark:text-amber-300">Auto-Ecole Fagaru</span>
            </p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-500">
                {{ __('cgu.footer') ?? 'Tous droits reserves.' }}
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold uppercase tracking-[0.16em] text-amber-700 dark:text-amber-300">
                <a href="{{ route('politique-confidentialite') }}" class="hover:text-orange-600 dark:hover:text-orange-300">Politique de confidentialite</a>
                <span class="text-slate-300 dark:text-slate-600">•</span>
                <a href="{{ route('mentions-legales') }}" class="hover:text-orange-600 dark:hover:text-orange-300">Mentions legales</a>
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
    .legal-contact-label {
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: #b45309;
    }

    .legal-kpi-value,
    .legal-title,
    .legal-contact-value {
        color: #0f172a;
        font-weight: 800;
    }

    .legal-kpi-value { margin-top: .55rem; font-size: 1.05rem; line-height: 1.5; }

    html.dark .legal-kpi-value,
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

    .legal-copy-grid {
        display: grid;
        gap: 1rem;
    }

    .legal-panel,
    .legal-contact-card {
        border: 1px solid rgba(251, 191, 36, 0.24);
        background: linear-gradient(180deg, rgba(255, 251, 235, 0.85), rgba(255, 255, 255, 0.92));
        border-radius: 1.5rem;
        padding: 1.25rem;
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

    html { scroll-behavior: smooth; }
</style>

@endsection

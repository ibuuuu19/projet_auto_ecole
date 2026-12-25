@extends('layouts.app')

@section('title', 'Politique de Confidentialite')

@section('content')
@php
    $sections = [
        ['id' => 'section-1', 'title' => 'Introduction'],
        ['id' => 'section-2', 'title' => 'Donnees collectées'],
        ['id' => 'section-3', 'title' => 'Utilisation des donnees'],
        ['id' => 'section-4', 'title' => 'Securite'],
        ['id' => 'section-5', 'title' => 'Vos droits'],
        ['id' => 'section-6', 'title' => 'Contact & reclamations'],
    ];
@endphp

<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-stone-50 via-amber-50 to-yellow-50 dark:from-neutral-950 dark:via-stone-950 dark:to-amber-950 px-4 py-8 md:px-6 md:py-16">
    <div class="pointer-events-none fixed -top-40 -left-24 h-[34rem] w-[34rem] rounded-full bg-amber-300/35 blur-3xl animate-blob"></div>
    <div class="pointer-events-none fixed right-0 bottom-0 h-[38rem] w-[38rem] rounded-full bg-orange-300/20 blur-3xl animate-blob-slow"></div>

    <div class="relative mx-auto max-w-6xl">
        <header class="animate-fade-in-down">
            <div class="mb-6 flex justify-center">
                <div class="inline-flex items-center gap-3 rounded-full border border-amber-300/50 bg-white/70 px-5 py-2.5 backdrop-blur-xl dark:border-amber-700/50 dark:bg-amber-950/35">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.28em] text-amber-700 dark:text-amber-300">Protection des donnees</span>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] border border-white/20 bg-gradient-to-br from-amber-500 via-orange-500 to-yellow-600 p-8 text-white shadow-[0_30px_90px_rgba(180,83,9,0.28)] md:p-14">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.3),transparent_45%)]"></div>
                <div class="relative">
                    <div class="mb-5 inline-flex items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-4 py-2 backdrop-blur-md">
                        <span class="text-2xl">🛡️</span>
                        <span class="text-sm font-bold uppercase tracking-[0.2em] text-white/90">Confidentialite</span>
                    </div>

                    <div class="grid gap-10 lg:grid-cols-[1.4fr_.8fr] lg:items-end">
                        <div>
                            <h1 class="max-w-4xl text-4xl font-black leading-tight md:text-6xl">
                                Une politique claire, lisible et alignee sur un service premium.
                            </h1>
                            <p class="mt-5 max-w-3xl text-base leading-8 text-amber-50/95 md:text-xl">
                                Nous collectons uniquement les donnees utiles a la relation client, a la gestion des contrats
                                et a l'amelioration continue de la plateforme Auto-Ecole Fagaru.
                            </p>
                        </div>

                        <div class="grid gap-3 text-sm text-amber-50/95">
                            <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                                <div class="font-semibold uppercase tracking-[0.18em] text-white/80">Derniere mise a jour</div>
                                <div class="mt-2 text-lg font-bold">{{ now()->format('d F Y') }}</div>
                            </div>
                            <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                                <div class="font-semibold uppercase tracking-[0.18em] text-white/80">Cadre</div>
                                <div class="mt-2 text-lg font-bold">RGPD & bonnes pratiques</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3 animate-fade-in-up">
                <div class="rounded-3xl border border-amber-200/70 bg-white/85 p-6 shadow-lg shadow-amber-100/50 backdrop-blur-xl dark:border-amber-800/50 dark:bg-stone-900/85">
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-amber-700 dark:text-amber-300">Collecte maitrisee</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">Nous limitons la collecte aux informations necessaires au devis, au contrat, au paiement et au support.</p>
                </div>
                <div class="rounded-3xl border border-amber-200/70 bg-white/85 p-6 shadow-lg shadow-amber-100/50 backdrop-blur-xl dark:border-amber-800/50 dark:bg-stone-900/85">
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-amber-700 dark:text-amber-300">Protection active</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">Acces controle, sauvegardes, chiffrement et revues regulieres pour proteger les donnees traitees.</p>
                </div>
                <div class="rounded-3xl border border-amber-200/70 bg-white/85 p-6 shadow-lg shadow-amber-100/50 backdrop-blur-xl dark:border-amber-800/50 dark:bg-stone-900/85">
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-amber-700 dark:text-amber-300">Droits utilisateur</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">Acces, rectification, opposition, suppression et portabilite de vos donnees sur simple demande.</p>
                </div>
            </div>
        </header>

        <div class="mt-8 rounded-[1.75rem] border border-amber-200/70 bg-white/90 p-6 shadow-xl shadow-amber-100/50 backdrop-blur-xl dark:border-amber-800/40 dark:bg-stone-900/88">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-lg">#</div>
                <div>
                    <div class="text-sm font-black uppercase tracking-[0.2em] text-slate-900 dark:text-white">Sommaire</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Navigation rapide dans la politique</div>
                </div>
            </div>

            <nav class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @foreach($sections as $index => $section)
                    <a href="#{{ $section['id'] }}" class="group rounded-2xl border border-transparent bg-amber-50/70 px-4 py-4 transition hover:border-amber-300 hover:bg-amber-100/70 dark:bg-amber-900/20 dark:hover:border-amber-700 dark:hover:bg-amber-900/35">
                        <div class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300">0{{ $index + 1 }}</div>
                        <div class="mt-2 text-sm font-semibold text-slate-700 transition group-hover:text-amber-700 dark:text-slate-200 dark:group-hover:text-amber-300">{{ $section['title'] }}</div>
                    </a>
                @endforeach
            </nav>
        </div>

        <main class="mt-10 space-y-8 animate-fade-in-up">
            <section id="section-1" class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">1</div>
                    <div>
                        <h2 class="legal-title">Introduction</h2>
                        <p class="legal-subtitle">Le cadre de traitement de vos donnees personnelles.</p>
                    </div>
                </div>
                <div class="legal-copy">
                    <p>Auto-Ecole Fagaru respecte votre vie privee et s'engage a proteger les donnees personnelles qui lui sont confiees dans le cadre de ses activites.</p>
                    <p>Cette politique explique de maniere transparente quelles donnees sont collectées, pourquoi elles le sont, comment elles sont securisees et quels sont vos droits.</p>
                </div>
            </section>

            <section id="section-2" class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">2</div>
                    <div>
                        <h2 class="legal-title">Donnees collectées</h2>
                        <p class="legal-subtitle">Informations communiquees directement ou generees pendant l'usage du service.</p>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="legal-panel">
                        <div class="legal-panel-title">Donnees directes</div>
                        <ul class="legal-list">
                            <li><strong>Informations personnelles :</strong> nom, prenom, email, telephone, adresse.</li>
                            <li><strong>Donnees de location :</strong> dates, vehicule, duree, montant et statut.</li>
                            <li><strong>Pieces d'identite :</strong> type et reference du document lorsque necessaire.</li>
                            <li><strong>Facturation :</strong> informations utiles au paiement et au suivi administratif.</li>
                        </ul>
                    </div>

                    <div class="legal-panel">
                        <div class="legal-panel-title">Donnees automatiques</div>
                        <ul class="legal-list">
                            <li><strong>Cookies et session :</strong> maintien de la navigation et des preferences.</li>
                            <li><strong>Journaux techniques :</strong> IP, navigateur, date, heure et pages consultees.</li>
                            <li><strong>Analyse d'usage :</strong> indicateurs de frequentation et de performance du site.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="section-3" class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">3</div>
                    <div>
                        <h2 class="legal-title">Utilisation des donnees</h2>
                        <p class="legal-subtitle">Des finalites claires et liees au service rendu.</p>
                    </div>
                </div>
                <div class="legal-copy">
                    <p>Les donnees personnelles sont utilisees pour traiter les devis, etablir les contrats, assurer le suivi client et respecter les obligations administratives et legales.</p>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="legal-panel">
                        <div class="legal-panel-title">Operations</div>
                        <ul class="legal-list">
                            <li>Gestion des devis, contrats et locations.</li>
                            <li>Communication avec le client et confirmations de service.</li>
                            <li>Support, suivi et resolution des demandes.</li>
                        </ul>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">Amelioration continue</div>
                        <ul class="legal-list">
                            <li>Analyse de la frequentation du site.</li>
                            <li>Optimisation de l'experience utilisateur.</li>
                            <li>Respect des obligations reglementaires et de conformite.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="section-4" class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">4</div>
                    <div>
                        <h2 class="legal-title">Securite</h2>
                        <p class="legal-subtitle">Mesures techniques et organisationnelles adaptees.</p>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="legal-panel">
                        <div class="legal-panel-title">Chiffrement</div>
                        <p class="legal-copy">Les donnees en transit sont protegees par des protocoles de securite adaptes.</p>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">Controle d'acces</div>
                        <p class="legal-copy">L'acces est limite aux personnes autorisees en fonction de leur role.</p>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">Sauvegardes</div>
                        <p class="legal-copy">Des sauvegardes regulieres aident a prevenir les pertes de donnees.</p>
                    </div>
                    <div class="legal-panel">
                        <div class="legal-panel-title">Revue continue</div>
                        <p class="legal-copy">Les pratiques de securite sont revisees pour rester adaptees aux usages.</p>
                    </div>
                </div>
            </section>

            <section id="section-5" class="legal-card">
                <div class="legal-head">
                    <div class="legal-number">5</div>
                    <div>
                        <h2 class="legal-title">Vos droits</h2>
                        <p class="legal-subtitle">Des droits simples a exercer sur vos informations.</p>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="legal-right">
                        <strong>Droit d'acces</strong>
                        <span>Obtenir la confirmation des donnees traitees et y acceder.</span>
                    </div>
                    <div class="legal-right">
                        <strong>Droit de rectification</strong>
                        <span>Faire corriger des informations inexactes ou incompletes.</span>
                    </div>
                    <div class="legal-right">
                        <strong>Droit a l'effacement</strong>
                        <span>Demander la suppression des donnees lorsque cela est applicable.</span>
                    </div>
                    <div class="legal-right">
                        <strong>Droit d'opposition</strong>
                        <span>Vous opposer a certains traitements selon le cadre legal applicable.</span>
                    </div>
                    <div class="legal-right md:col-span-2">
                        <strong>Droit a la portabilite</strong>
                        <span>Recevoir vos donnees dans un format exploitable lorsque ce droit s'applique.</span>
                    </div>
                </div>
            </section>

            <section id="section-6" class="rounded-[2rem] border border-amber-200/80 bg-gradient-to-br from-amber-50 to-yellow-50 p-8 shadow-xl shadow-amber-100/60 dark:border-amber-800/50 dark:from-amber-950/35 dark:to-stone-900">
                <div class="legal-head border-amber-200/70 dark:border-amber-800/40">
                    <div class="legal-number">6</div>
                    <div>
                        <h2 class="legal-title">Contact & reclamations</h2>
                        <p class="legal-subtitle">Pour toute question relative a votre confidentialite.</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <a href="mailto:dpo@aefagaru-sn.com" class="legal-contact-card">
                        <div class="legal-contact-label">DPO</div>
                        <div class="legal-contact-value">dpo@aefagaru-sn.com</div>
                    </a>
                    <a href="tel:+221775316596" class="legal-contact-card">
                        <div class="legal-contact-label">Telephone</div>
                        <div class="legal-contact-value">77 531 65 96</div>
                    </a>
                    <div class="legal-contact-card">
                        <div class="legal-contact-label">Adresse</div>
                        <div class="legal-contact-value">Dakar, Senegal</div>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl border border-amber-200/70 bg-white/75 p-6 dark:border-amber-800/40 dark:bg-stone-900/80">
                    <div class="text-sm font-black uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300">Reclamation</div>
                    <p class="mt-3 text-sm leading-7 text-slate-700 dark:text-slate-300">
                        Vous pouvez egalement deposer une reclamation aupres de l'autorite competente de protection des donnees si vous estimez que vos droits n'ont pas ete respectes.
                    </p>
                </div>
            </section>
        </main>

        <footer class="mt-14 border-t border-amber-200/70 pt-8 text-center dark:border-amber-900/40">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                © {{ now()->year }} <span class="font-black text-amber-700 dark:text-amber-300">Auto-Ecole Fagaru</span>
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold uppercase tracking-[0.16em] text-amber-700 dark:text-amber-300">
                <a href="{{ route('termes') }}" class="hover:text-orange-600 dark:hover:text-orange-300">CGU</a>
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

    .legal-card {
        border: 1px solid rgba(251, 191, 36, 0.28);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        border-radius: 2rem;
        padding: 2rem;
        box-shadow: 0 24px 60px rgba(245, 158, 11, 0.08);
    }

    html.dark .legal-card {
        background: rgba(28, 25, 23, 0.86);
        border-color: rgba(180, 83, 9, 0.35);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
    }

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
        font-weight: 900;
        color: #0f172a;
    }

    html.dark .legal-title { color: #fff7ed; }

    .legal-subtitle {
        margin-top: .4rem;
        color: #78716c;
        line-height: 1.7;
    }

    html.dark .legal-subtitle { color: #d6d3d1; }

    .legal-copy {
        display: grid;
        gap: 1rem;
        color: #334155;
        line-height: 1.9;
    }

    html.dark .legal-copy { color: #e7e5e4; }

    .legal-panel {
        border: 1px solid rgba(251, 191, 36, 0.24);
        background: linear-gradient(180deg, rgba(255, 251, 235, 0.85), rgba(255, 255, 255, 0.92));
        border-radius: 1.5rem;
        padding: 1.35rem;
    }

    html.dark .legal-panel {
        background: linear-gradient(180deg, rgba(120, 53, 15, 0.12), rgba(28, 25, 23, 0.92));
        border-color: rgba(180, 83, 9, 0.32);
    }

    .legal-panel-title {
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: #b45309;
        margin-bottom: .9rem;
    }

    .legal-list {
        display: grid;
        gap: .7rem;
        color: #334155;
        line-height: 1.8;
        padding-left: 1rem;
        list-style: disc;
    }

    html.dark .legal-list { color: #e7e5e4; }

    .legal-right {
        border: 1px solid rgba(251, 191, 36, 0.22);
        background: rgba(255, 251, 235, 0.78);
        border-radius: 1.3rem;
        padding: 1rem 1.1rem;
        display: grid;
        gap: .35rem;
    }

    html.dark .legal-right {
        background: rgba(120, 53, 15, 0.12);
        border-color: rgba(180, 83, 9, 0.3);
    }

    .legal-right strong {
        color: #0f172a;
        font-size: .98rem;
    }

    html.dark .legal-right strong { color: #fff7ed; }
    .legal-right span { color: #475569; line-height: 1.7; }
    html.dark .legal-right span { color: #d6d3d1; }

    .legal-contact-card {
        border: 1px solid rgba(251, 191, 36, 0.24);
        background: rgba(255, 255, 255, 0.82);
        border-radius: 1.5rem;
        padding: 1.25rem;
        transition: transform .2s ease, border-color .2s ease;
        display: block;
    }

    html.dark .legal-contact-card {
        background: rgba(28, 25, 23, 0.86);
        border-color: rgba(180, 83, 9, 0.34);
    }

    .legal-contact-card:hover {
        transform: translateY(-2px);
        border-color: rgba(245, 158, 11, 0.55);
    }

    .legal-contact-label {
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: #b45309;
    }

    .legal-contact-value {
        margin-top: .55rem;
        color: #0f172a;
        font-weight: 700;
        line-height: 1.7;
    }

    html.dark .legal-contact-value { color: #fff7ed; }
    html { scroll-behavior: smooth; }
</style>

@endsection

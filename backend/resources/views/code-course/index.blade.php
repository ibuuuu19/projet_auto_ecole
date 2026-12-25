@extends('layouts.app')

@section('title', 'Cours de code AE-FAGARU')

@section('content')
@php
    $isManager = $user->canManageCodeCourse();
@endphp

<style>
:root {
    --cc-bg:#08090d;
    --cc-panel:#10131c;
    --cc-panel-2:#161b26;
    --cc-border:rgba(255,255,255,.08);
    --cc-border-strong:rgba(201,168,76,.24);
    --cc-text:#f2ede3;
    --cc-muted:#a8a6b8;
    --cc-soft:#73778c;
    --cc-gold:#c9a84c;
    --cc-gold-2:#e8cd82;
    --cc-gold-3:#f5e6b5;
    --cc-gold-dim:rgba(201,168,76,.10);
    --cc-gold-glow:rgba(201,168,76,.22);
    --cc-green:#32b07d;
    --cc-blue:#4b8fd8;
    --cc-red:#d45969;
    --cc-shadow:0 22px 54px rgba(0,0,0,.28);
}

html:not(.dark) {
    --cc-bg:#f5f0e5;
    --cc-panel:#fffdf7;
    --cc-panel-2:#f3ecdf;
    --cc-border:rgba(0,0,0,.08);
    --cc-border-strong:rgba(158,124,40,.22);
    --cc-text:#10131c;
    --cc-muted:#54586d;
    --cc-soft:#7f8398;
    --cc-gold:#9e7c28;
    --cc-gold-2:#c79d3c;
    --cc-gold-3:#eddbab;
    --cc-gold-dim:rgba(158,124,40,.08);
    --cc-gold-glow:rgba(158,124,40,.15);
    --cc-shadow:0 18px 42px rgba(28,21,10,.08);
}

.cc-page,
.cc-page * {
    box-sizing:border-box;
}

.cc-page {
    min-height:100vh;
    padding:2.8rem 1rem 4rem;
    background:
        radial-gradient(circle at top left, rgba(201,168,76,.16), transparent 28%),
        radial-gradient(circle at bottom right, rgba(72,127,197,.12), transparent 24%),
        linear-gradient(180deg, var(--cc-bg) 0%, #0b0d13 100%);
    color:var(--cc-text);
}

html:not(.dark) .cc-page {
    background:
        radial-gradient(circle at top left, rgba(201,168,76,.15), transparent 28%),
        radial-gradient(circle at bottom right, rgba(72,127,197,.08), transparent 24%),
        linear-gradient(180deg, var(--cc-bg) 0%, #efe8d9 100%);
}

.cc-shell {
    max-width:1380px;
    margin:0 auto;
}

.cc-hero,
.cc-panel,
.cc-lesson,
.cc-section,
.cc-admin-grid article {
    background:linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.015));
    border:1px solid var(--cc-border);
    box-shadow:var(--cc-shadow);
    backdrop-filter:blur(14px);
}

html:not(.dark) .cc-hero,
html:not(.dark) .cc-panel,
html:not(.dark) .cc-lesson,
html:not(.dark) .cc-section,
html:not(.dark) .cc-admin-grid article {
    background:linear-gradient(180deg, rgba(255,255,255,.95), rgba(255,255,255,.82));
}

.cc-hero {
    position:relative;
    overflow:hidden;
    padding:2rem;
    border-radius:30px;
}

.cc-hero::before,
.cc-panel::before,
.cc-section::before,
.cc-lesson::before,
.cc-admin-grid article::before {
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:1px;
    background:linear-gradient(90deg, transparent, rgba(201,168,76,.7), transparent);
    opacity:.85;
}

.cc-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:.7rem;
    color:var(--cc-gold);
    font-size:.58rem;
    letter-spacing:.24em;
    text-transform:uppercase;
    font-weight:700;
}

.cc-eyebrow::before {
    content:'';
    width:28px;
    height:1px;
    background:var(--cc-gold);
    opacity:.7;
}

.cc-hero__grid {
    display:grid;
    grid-template-columns:1.25fr .75fr;
    gap:1.25rem;
    align-items:end;
}

.cc-title {
    margin-top:1rem;
    font-size:clamp(2.9rem, 7vw, 5.2rem);
    line-height:.92;
    text-transform:uppercase;
    letter-spacing:.04em;
    font-weight:900;
}

.cc-title .gold {
    background:linear-gradient(90deg, var(--cc-gold), var(--cc-gold-2), var(--cc-gold-3), var(--cc-gold));
    background-size:220% auto;
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}

.cc-copy {
    margin-top:1rem;
    max-width:800px;
    color:var(--cc-muted);
    font-size:1.03rem;
    line-height:1.85;
}

.cc-hero__stats {
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:.85rem;
}

.cc-stat {
    padding:1rem 1.1rem;
    border-radius:20px;
    border:1px solid var(--cc-border);
    background:var(--cc-gold-dim);
}

.cc-stat__value {
    display:block;
    font-size:1.8rem;
    font-weight:900;
    color:var(--cc-text);
}

.cc-stat__label {
    display:block;
    margin-top:.25rem;
    color:var(--cc-muted);
    font-size:.82rem;
}

.cc-panel {
    position:relative;
    margin-top:1.2rem;
    padding:1.5rem;
    border-radius:26px;
}

.cc-panel__head {
    display:flex;
    justify-content:space-between;
    align-items:start;
    gap:1rem;
    flex-wrap:wrap;
}

.cc-panel__title {
    font-size:1.6rem;
    font-weight:800;
    color:var(--cc-text);
}

.cc-panel__sub {
    margin-top:.35rem;
    color:var(--cc-muted);
    line-height:1.7;
}

.cc-badge {
    display:inline-flex;
    align-items:center;
    gap:.5rem;
    padding:.7rem 1rem;
    border-radius:999px;
    background:var(--cc-gold-dim);
    border:1px solid var(--cc-border-strong);
    color:var(--cc-gold-2);
    font-size:.72rem;
    font-weight:700;
}

.cc-admin-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:1rem;
    margin-top:1.2rem;
}

.cc-admin-grid article {
    position:relative;
    padding:1.2rem;
    border-radius:22px;
}

.cc-admin-grid h3 {
    font-size:1.05rem;
    font-weight:800;
    margin-bottom:.35rem;
}

.cc-admin-grid p {
    color:var(--cc-muted);
    margin-bottom:1rem;
}

.cc-client-list {
    display:grid;
    gap:.8rem;
    max-height:460px;
    overflow:auto;
    padding-right:.25rem;
}

.cc-client {
    display:flex;
    justify-content:space-between;
    gap:1rem;
    align-items:center;
    padding:1rem;
    border-radius:18px;
    background:rgba(255,255,255,.025);
    border:1px solid var(--cc-border);
}

html:not(.dark) .cc-client {
    background:rgba(255,255,255,.62);
}

.cc-client__name {
    font-weight:800;
    color:var(--cc-text);
}

.cc-client__meta {
    margin-top:.25rem;
    color:var(--cc-muted);
    font-size:.86rem;
    line-height:1.65;
}

.cc-client__grantor {
    margin-top:.25rem;
    font-size:.8rem;
    color:var(--cc-soft);
}

.cc-action {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:42px;
    padding:.8rem 1rem;
    border:none;
    border-radius:999px;
    cursor:pointer;
    font-size:.68rem;
    font-weight:800;
    letter-spacing:.16em;
    text-transform:uppercase;
    transition:transform .2s ease, box-shadow .2s ease, opacity .2s ease;
}

.cc-action:hover {
    transform:translateY(-1px);
}

.cc-action--grant {
    background:linear-gradient(135deg, var(--cc-gold-3), var(--cc-gold-2), var(--cc-gold));
    color:#090909;
    box-shadow:0 12px 24px var(--cc-gold-glow);
}

.cc-action--revoke {
    background:rgba(212,89,105,.12);
    color:#ffb9c3;
    border:1px solid rgba(212,89,105,.26);
}

.cc-empty {
    padding:1rem;
    border-radius:16px;
    color:var(--cc-muted);
    background:rgba(255,255,255,.025);
    border:1px dashed var(--cc-border);
}

.cc-content {
    display:grid;
    grid-template-columns:280px minmax(0, 1fr);
    gap:1.2rem;
    margin-top:1.2rem;
    align-items:start;
}

.cc-sidebar {
    position:sticky;
    top:1rem;
}

.cc-section {
    position:relative;
    padding:1.2rem;
    border-radius:24px;
}

.cc-section + .cc-section {
    margin-top:1rem;
}

.cc-section__title {
    font-size:.92rem;
    font-weight:800;
    color:var(--cc-text);
}

.cc-section__count {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:28px;
    height:28px;
    padding:0 .5rem;
    margin-left:.5rem;
    border-radius:999px;
    background:var(--cc-gold-dim);
    color:var(--cc-gold);
    font-size:.74rem;
    font-weight:800;
}

.cc-section__intro {
    margin-top:.55rem;
    color:var(--cc-muted);
    line-height:1.65;
    font-size:.9rem;
}

.cc-section__link {
    display:block;
    margin-top:.85rem;
    color:var(--cc-gold);
    text-decoration:none;
    font-size:.82rem;
    font-weight:700;
}

.cc-main {
    display:grid;
    gap:1.1rem;
}

.cc-block {
    display:grid;
    gap:1rem;
}

.cc-block__header {
    padding:1.4rem 1.5rem;
    border-radius:24px;
    border:1px solid var(--cc-border);
    background:rgba(255,255,255,.02);
}

html:not(.dark) .cc-block__header {
    background:rgba(255,255,255,.6);
}

.cc-block__title {
    font-size:1.8rem;
    font-weight:900;
    color:var(--cc-text);
}

.cc-block__intro {
    margin-top:.55rem;
    color:var(--cc-muted);
    line-height:1.75;
}

.cc-lesson {
    position:relative;
    overflow:hidden;
    padding:1.1rem;
    border-radius:26px;
}

.cc-lesson__grid {
    display:grid;
    grid-template-columns:minmax(260px, 360px) minmax(0, 1fr);
    gap:1.1rem;
    align-items:start;
}

.cc-lesson__media {
    position:relative;
    overflow:hidden;
    border-radius:22px;
    background:var(--cc-panel-2);
    border:1px solid var(--cc-border);
}

.cc-lesson__media img {
    width:100%;
    display:block;
    height:auto;
}

.cc-lesson__number {
    position:absolute;
    top:1rem;
    left:1rem;
    z-index:1;
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    padding:.6rem .85rem;
    border-radius:999px;
    background:rgba(8,9,13,.72);
    border:1px solid var(--cc-border-strong);
    color:var(--cc-gold-2);
    font-size:.72rem;
    font-weight:800;
    letter-spacing:.14em;
    text-transform:uppercase;
}

.cc-lesson__body {
    display:grid;
    gap:.85rem;
}

.cc-lesson__tag {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    color:var(--cc-gold);
    font-size:.58rem;
    font-weight:800;
    letter-spacing:.2em;
    text-transform:uppercase;
}

.cc-lesson__title {
    font-size:1.45rem;
    font-weight:900;
    color:var(--cc-text);
    line-height:1.2;
}

.cc-lesson__subtitle {
    color:var(--cc-gold-2);
    font-size:.95rem;
    line-height:1.65;
}

.cc-lesson__summary {
    color:var(--cc-muted);
    line-height:1.8;
}

.cc-points {
    display:grid;
    gap:.7rem;
}

.cc-point {
    display:flex;
    gap:.8rem;
    align-items:flex-start;
    padding:.85rem .95rem;
    border-radius:18px;
    background:rgba(255,255,255,.025);
    border:1px solid var(--cc-border);
}

html:not(.dark) .cc-point {
    background:rgba(255,255,255,.58);
}

.cc-point i {
    color:var(--cc-gold);
    margin-top:.18rem;
}

.cc-point span {
    color:var(--cc-text);
    line-height:1.75;
}

.cc-highlight {
    padding:1rem 1.05rem;
    border-radius:18px;
    background:linear-gradient(135deg, rgba(201,168,76,.12), rgba(201,168,76,.04));
    border:1px solid var(--cc-border-strong);
    color:var(--cc-text);
    line-height:1.75;
}

.cc-highlight strong {
    color:var(--cc-gold-2);
}

@media (max-width: 1100px) {
    .cc-hero__grid,
    .cc-content,
    .cc-admin-grid {
        grid-template-columns:1fr;
    }

    .cc-sidebar {
        position:static;
    }
}

@media (max-width: 780px) {
    .cc-page {
        padding:2rem .85rem 3rem;
    }

    .cc-hero,
    .cc-panel,
    .cc-section,
    .cc-lesson,
    .cc-admin-grid article {
        padding:1.2rem;
    }

    .cc-lesson__grid {
        grid-template-columns:1fr;
    }

    .cc-hero__stats {
        grid-template-columns:1fr 1fr;
    }

    .cc-client {
        flex-direction:column;
        align-items:flex-start;
    }

    .cc-action {
        width:100%;
    }
}

@media (max-width: 560px) {
    .cc-hero__stats {
        grid-template-columns:1fr;
    }

    .cc-title {
        font-size:2.5rem;
    }
}
</style>

<div class="cc-page">
    <div class="cc-shell">
        <section class="cc-hero">
            <div class="cc-hero__grid">
                <div>
                    <span class="cc-eyebrow">Cours privé AE-FAGARU</span>
                    <h1 class="cc-title">Cours de <span class="gold">code illustré</span></h1>
                    <p class="cc-copy">
                        Ce parcours rassemble les planches du dossier <strong>cours_code_AE_fagaru</strong> dans une version plus lisible, plus structurée et plus pédagogique. Chaque image est accompagnée d’une explication claire pour aider à comprendre la règle, le contexte d’usage et le bon réflexe de conduite.
                    </p>
                </div>

                <div class="cc-hero__stats">
                    <div class="cc-stat">
                        <span class="cc-stat__value">{{ $lessons->count() }}</span>
                        <span class="cc-stat__label">Planches commentées</span>
                    </div>
                    <div class="cc-stat">
                        <span class="cc-stat__value">{{ $sections->count() }}</span>
                        <span class="cc-stat__label">Modules thématiques</span>
                    </div>
                    <div class="cc-stat">
                        <span class="cc-stat__value">{{ $isManager ? 'Admin' : 'Client' }}</span>
                        <span class="cc-stat__label">Niveau d’accès actif</span>
                    </div>
                    <div class="cc-stat">
                        <span class="cc-stat__value">{{ $isManager ? $grantedClients->count() : 'Oui' }}</span>
                        <span class="cc-stat__label">{{ $isManager ? 'Clients autorisés' : 'Accès validé' }}</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="cc-panel">
            <div class="cc-panel__head">
                <div>
                    <div class="cc-panel__title">Règle d’accès</div>
                    <div class="cc-panel__sub">
                        Les super admins, admins principaux et admins accèdent directement au cours. Les clients n’y accèdent qu’après <strong>paiement encaissé</strong> et <strong>autorisation explicite d’un admin</strong>.
                    </div>
                </div>

                <span class="cc-badge">
                    <i class="fas fa-lock"></i>
                    Ressources privées protégées
                </span>
            </div>

            @if($isManager)
                <div class="cc-admin-grid">
                    <article>
                        <h3>Clients éligibles en attente</h3>
                        <p>Clients ayant déjà un paiement encaissé, mais dont l’accès n’a pas encore été ouvert.</p>

                        <div class="cc-client-list">
                            @forelse($pendingClients as $client)
                                <div class="cc-client">
                                    <div>
                                        <div class="cc-client__name">{{ $client->nom }}</div>
                                        <div class="cc-client__meta">
                                            {{ $client->user->email }}<br>
                                            {{ $client->paid_contracts_count }} paiement(s) encaissé(s) · {{ number_format((float) ($client->total_paid_amount ?? 0), 0, ',', ' ') }} FCFA
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('code-course.grant', $client->user) }}">
                                        @csrf
                                        <button type="submit" class="cc-action cc-action--grant">Accorder l’accès</button>
                                    </form>
                                </div>
                            @empty
                                <div class="cc-empty">Aucun client payé n’attend actuellement d’activation.</div>
                            @endforelse
                        </div>
                    </article>

                    <article>
                        <h3>Clients déjà autorisés</h3>
                        <p>Suivi des accès déjà ouverts au cours de code et possibilité de retirer l’autorisation.</p>

                        <div class="cc-client-list">
                            @forelse($grantedClients as $client)
                                <div class="cc-client">
                                    <div>
                                        <div class="cc-client__name">{{ $client->nom }}</div>
                                        <div class="cc-client__meta">
                                            {{ $client->user->email }}<br>
                                            Activé le {{ optional($client->user->code_course_access_granted_at)->format('d/m/Y H:i') ?? '—' }} · {{ number_format((float) ($client->total_paid_amount ?? 0), 0, ',', ' ') }} FCFA encaissés
                                        </div>
                                        <div class="cc-client__grantor">
                                            Par {{ $client->user->codeCourseGrantor->name ?? 'administration' }}
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('code-course.revoke', $client->user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cc-action cc-action--revoke">Retirer l’accès</button>
                                    </form>
                                </div>
                            @empty
                                <div class="cc-empty">Aucun accès client n’est actif pour le moment.</div>
                            @endforelse
                        </div>
                    </article>
                </div>
            @endif
        </section>

        <div class="cc-content">
            <aside class="cc-sidebar">
                @foreach($sections as $section)
                    <article class="cc-section">
                        <div class="cc-section__title">
                            {{ $section['title'] }}
                            <span class="cc-section__count">{{ $section['count'] }}</span>
                        </div>
                        <div class="cc-section__intro">{{ $section['intro'] }}</div>
                        <a href="#{{ $section['id'] }}" class="cc-section__link">Voir les fiches de ce module</a>
                    </article>
                @endforeach
            </aside>

            <main class="cc-main">
                @foreach($sections as $section)
                    <section id="{{ $section['id'] }}" class="cc-block">
                        <header class="cc-block__header">
                            <div class="cc-eyebrow">Module {{ $loop->iteration }}</div>
                            <div class="cc-block__title">{{ $section['title'] }}</div>
                            <div class="cc-block__intro">{{ $section['intro'] }}</div>
                        </header>

                        @foreach($section['lessons'] as $lesson)
                            <article class="cc-lesson">
                                <div class="cc-lesson__grid">
                                    <div class="cc-lesson__media">
                                        <span class="cc-lesson__number">Fiche {{ str_pad($lesson['index'], 2, '0', STR_PAD_LEFT) }}</span>
                                        <img src="{{ $lesson['image_url'] }}" alt="{{ $lesson['title'] }}" loading="lazy">
                                    </div>

                                    <div class="cc-lesson__body">
                                        <div class="cc-lesson__tag">
                                            <i class="fas fa-book-open-reader"></i>
                                            Détail de l’image
                                        </div>

                                        <div class="cc-lesson__title">{{ $lesson['title'] }}</div>
                                        <div class="cc-lesson__subtitle">{{ $lesson['subtitle'] }}</div>
                                        <div class="cc-lesson__summary">{{ $lesson['summary'] }}</div>

                                        <div class="cc-points">
                                            @foreach($lesson['details'] as $detail)
                                                <div class="cc-point">
                                                    <i class="fas fa-check-circle"></i>
                                                    <span>{{ $detail }}</span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="cc-highlight">
                                            <strong>À retenir :</strong> {{ $lesson['highlight'] }}
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>
                @endforeach
            </main>
        </div>
    </div>
</div>
@endsection

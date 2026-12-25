@extends('layouts.app')

@section('title', 'Exercices de code AE-FAGARU')

@section('content')
@php
    $result = session('exercise_result');
    $formatScore = function ($score) {
        return $score === null ? 'En attente' : number_format((float) $score, 1, ',', ' ') . '%';
    };
@endphp

<style>
:root {
    --ec-bg:#11100f;
    --ec-surface:#181716;
    --ec-surface-2:#211f1d;
    --ec-line:rgba(255,255,255,.1);
    --ec-line-strong:rgba(221,170,76,.32);
    --ec-text:#f8f4ee;
    --ec-muted:#b7ada0;
    --ec-soft:#81776d;
    --ec-gold:#d7a649;
    --ec-red:#d9414f;
    --ec-teal:#35b6a6;
    --ec-green:#36b979;
    --ec-shadow:0 20px 48px rgba(0,0,0,.28);
}

html:not(.dark) {
    --ec-bg:#f3f1ed;
    --ec-surface:#fffdf8;
    --ec-surface-2:#f7f2e9;
    --ec-line:rgba(35,28,21,.1);
    --ec-line-strong:rgba(169,123,42,.24);
    --ec-text:#191715;
    --ec-muted:#625a51;
    --ec-soft:#8c8379;
    --ec-shadow:0 18px 38px rgba(45,34,20,.09);
}

.ec-page,
.ec-page * { box-sizing:border-box; }

.ec-page {
    min-height:100vh;
    padding:2.5rem 1rem 4rem;
    background:
        linear-gradient(135deg, rgba(217,65,79,.11), transparent 34%),
        linear-gradient(225deg, rgba(53,182,166,.1), transparent 32%),
        var(--ec-bg);
    color:var(--ec-text);
}

.ec-shell {
    max-width:1420px;
    margin:0 auto;
}

.ec-hero,
.ec-panel,
.ec-series-card,
.ec-question,
.ec-access-card {
    border:1px solid var(--ec-line);
    background:linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018));
    box-shadow:var(--ec-shadow);
}

html:not(.dark) .ec-hero,
html:not(.dark) .ec-panel,
html:not(.dark) .ec-series-card,
html:not(.dark) .ec-question,
html:not(.dark) .ec-access-card {
    background:linear-gradient(180deg, rgba(255,255,255,.96), rgba(255,255,255,.84));
}

.ec-hero {
    border-radius:26px;
    padding:2rem;
    display:grid;
    grid-template-columns:minmax(0, 1.2fr) minmax(320px, .8fr);
    gap:1.5rem;
    align-items:end;
}

.ec-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:.65rem;
    color:var(--ec-gold);
    font-size:.72rem;
    letter-spacing:.16em;
    text-transform:uppercase;
    font-weight:800;
}

.ec-eyebrow::before {
    content:'';
    width:26px;
    height:1px;
    background:var(--ec-gold);
}

.ec-title {
    margin-top:.9rem;
    font-size:3.4rem;
    line-height:1;
    font-weight:900;
    letter-spacing:0;
}

.ec-title span { color:var(--ec-gold); }

.ec-copy {
    margin-top:1rem;
    max-width:760px;
    color:var(--ec-muted);
    line-height:1.75;
    font-size:1rem;
}

.ec-stats {
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:.85rem;
}

.ec-stat {
    padding:1rem;
    border-radius:16px;
    border:1px solid var(--ec-line);
    background:rgba(255,255,255,.045);
}

html:not(.dark) .ec-stat { background:rgba(0,0,0,.025); }

.ec-stat strong {
    display:block;
    font-size:1.8rem;
    line-height:1;
    font-weight:900;
}

.ec-stat span {
    display:block;
    margin-top:.35rem;
    color:var(--ec-muted);
    font-size:.82rem;
}

.ec-panel {
    margin-top:1.2rem;
    border-radius:22px;
    padding:1.4rem;
}

.ec-panel-head {
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:1rem;
    flex-wrap:wrap;
}

.ec-panel-title {
    font-size:1.35rem;
    font-weight:900;
}

.ec-panel-sub {
    margin-top:.35rem;
    color:var(--ec-muted);
    line-height:1.65;
}

.ec-badge {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    padding:.55rem .8rem;
    border-radius:999px;
    border:1px solid var(--ec-line-strong);
    color:var(--ec-gold);
    background:rgba(215,166,73,.1);
    font-size:.78rem;
    font-weight:800;
}

.ec-alert {
    margin-top:1rem;
    padding:1rem 1.1rem;
    border-radius:16px;
    border:1px solid rgba(217,65,79,.3);
    background:rgba(217,65,79,.1);
    color:var(--ec-text);
    line-height:1.6;
}

.ec-alert.ok {
    border-color:rgba(54,185,121,.32);
    background:rgba(54,185,121,.1);
}

.ec-admin-grid {
    display:grid;
    grid-template-columns:repeat(4, minmax(0, 1fr));
    gap:.85rem;
    margin-top:1rem;
}

.ec-admin-stat {
    border:1px solid var(--ec-line);
    border-radius:16px;
    padding:1rem;
    background:rgba(255,255,255,.035);
}

html:not(.dark) .ec-admin-stat { background:rgba(0,0,0,.025); }

.ec-admin-stat strong {
    display:block;
    font-size:1.55rem;
    font-weight:900;
}

.ec-admin-stat span {
    display:block;
    margin-top:.3rem;
    color:var(--ec-muted);
    font-size:.78rem;
}

.ec-table-wrap {
    margin-top:1rem;
    overflow:auto;
    border:1px solid var(--ec-line);
    border-radius:16px;
}

.ec-table {
    width:100%;
    min-width:760px;
    border-collapse:collapse;
}

.ec-table th,
.ec-table td {
    padding:.85rem 1rem;
    border-bottom:1px solid var(--ec-line);
    text-align:left;
    font-size:.9rem;
}

.ec-table th {
    color:var(--ec-soft);
    font-size:.72rem;
    letter-spacing:.1em;
    text-transform:uppercase;
    background:rgba(255,255,255,.035);
}

html:not(.dark) .ec-table th { background:rgba(0,0,0,.025); }
.ec-table tr:last-child td { border-bottom:0; }

.ec-score {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:74px;
    padding:.35rem .55rem;
    border-radius:999px;
    background:rgba(53,182,166,.12);
    color:var(--ec-teal);
    border:1px solid rgba(53,182,166,.22);
    font-weight:900;
}

.ec-score.pending {
    color:var(--ec-gold);
    background:rgba(215,166,73,.1);
    border-color:rgba(215,166,73,.22);
}

.ec-access-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:1rem;
    margin-top:1rem;
}

.ec-access-card {
    border-radius:18px;
    padding:1rem;
}

.ec-access-card h3 {
    font-size:1rem;
    font-weight:900;
    margin-bottom:.25rem;
}

.ec-access-card p {
    color:var(--ec-muted);
    font-size:.88rem;
    line-height:1.55;
    margin-bottom:.8rem;
}

.ec-client-row {
    display:grid;
    grid-template-columns:minmax(0, 1fr) auto;
    gap:.8rem;
    align-items:center;
    padding:.75rem 0;
    border-top:1px solid var(--ec-line);
}

.ec-client-name {
    font-weight:800;
}

.ec-client-meta {
    margin-top:.2rem;
    color:var(--ec-soft);
    font-size:.78rem;
}

.ec-btn {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    min-height:40px;
    padding:.65rem .9rem;
    border-radius:10px;
    border:1px solid var(--ec-line);
    background:var(--ec-surface-2);
    color:var(--ec-text);
    font-weight:900;
    font-size:.84rem;
    cursor:pointer;
    transition:transform .18s ease, border-color .18s ease, background .18s ease;
}

.ec-btn:hover {
    transform:translateY(-1px);
    border-color:var(--ec-line-strong);
}

.ec-btn.primary {
    border-color:rgba(217,65,79,.35);
    background:linear-gradient(135deg, var(--ec-red), #8d2430);
    color:#fff;
}

.ec-btn.gold {
    border-color:rgba(215,166,73,.35);
    background:rgba(215,166,73,.14);
    color:var(--ec-gold);
}

.ec-btn.danger {
    border-color:rgba(217,65,79,.28);
    background:rgba(217,65,79,.1);
    color:var(--ec-red);
}

.ec-series-grid {
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:1rem;
    margin-top:1rem;
}

.ec-series-card {
    overflow:hidden;
    border-radius:20px;
}

.ec-series-img {
    position:relative;
    aspect-ratio:16 / 10;
    background:#f8fafc;
    overflow:hidden;
}

.ec-series-img img {
    width:100%;
    height:100%;
    object-fit:cover;
    filter:contrast(1.05) saturate(1.03);
    transform:scale(1.01);
}

.ec-series-img::after {
    content:'';
    position:absolute;
    inset:auto 0 0;
    height:46%;
    background:linear-gradient(180deg, transparent, rgba(0,0,0,.66));
}

.ec-series-chip {
    position:absolute;
    left:.9rem;
    bottom:.8rem;
    z-index:1;
    padding:.38rem .65rem;
    border-radius:999px;
    background:rgba(0,0,0,.58);
    color:#fff;
    font-size:.76rem;
    font-weight:900;
}

.ec-series-body {
    padding:1rem;
}

.ec-series-title {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:.8rem;
    font-size:1.1rem;
    font-weight:900;
}

.ec-series-meta {
    margin-top:.55rem;
    display:flex;
    flex-wrap:wrap;
    gap:.5rem;
}

.ec-pill {
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    padding:.35rem .55rem;
    border-radius:999px;
    background:rgba(255,255,255,.055);
    border:1px solid var(--ec-line);
    color:var(--ec-muted);
    font-size:.75rem;
    font-weight:800;
}

html:not(.dark) .ec-pill { background:rgba(0,0,0,.025); }

.ec-start-link {
    margin-top:1rem;
    width:100%;
    justify-content:center;
}

.ec-series-detail {
    margin-top:1rem;
    border:1px solid var(--ec-line);
    border-radius:20px;
    overflow:hidden;
    background:rgba(255,255,255,.025);
}

html:not(.dark) .ec-series-detail { background:rgba(0,0,0,.015); }

.ec-series-detail summary {
    list-style:none;
    cursor:pointer;
    padding:1rem 1.2rem;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    font-weight:900;
}

.ec-series-detail summary::-webkit-details-marker { display:none; }

.ec-progress {
    display:flex;
    align-items:center;
    gap:.8rem;
    min-width:230px;
}

.ec-progress-track {
    height:9px;
    flex:1;
    border-radius:999px;
    background:rgba(255,255,255,.1);
    overflow:hidden;
}

html:not(.dark) .ec-progress-track { background:rgba(0,0,0,.08); }

.ec-progress-fill {
    display:block;
    height:100%;
    width:0;
    border-radius:inherit;
    background:linear-gradient(90deg, var(--ec-teal), var(--ec-gold));
    transition:width .2s ease;
}

.ec-progress-count {
    min-width:72px;
    color:var(--ec-muted);
    font-size:.8rem;
    text-align:right;
}

.ec-question-list {
    display:grid;
    gap:1rem;
    padding:1rem;
}

.ec-question {
    border-radius:18px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(340px, .96fr) minmax(320px, 1.04fr);
}

.ec-question-media {
    position:relative;
    min-height:340px;
    background:#f8fafc;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:.75rem;
}

.ec-question-media img {
    max-width:100%;
    max-height:560px;
    width:100%;
    height:100%;
    object-fit:contain;
    filter:contrast(1.06) saturate(1.02);
}

.ec-zoom {
    position:absolute;
    top:.85rem;
    right:.85rem;
    width:40px;
    height:40px;
    border-radius:999px;
    border:1px solid rgba(0,0,0,.14);
    background:rgba(255,255,255,.92);
    color:#111827;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}

.ec-question-body {
    padding:1.1rem;
}

.ec-question-top {
    display:flex;
    justify-content:space-between;
    gap:1rem;
    align-items:flex-start;
    margin-bottom:.85rem;
}

.ec-question-title {
    font-size:1.05rem;
    font-weight:900;
}

.ec-question-help {
    margin-top:.3rem;
    color:var(--ec-muted);
    line-height:1.55;
    font-size:.9rem;
}

.ec-choice-grid {
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:.7rem;
    margin-top:.95rem;
}

.ec-choice {
    position:relative;
    min-height:58px;
    display:flex;
    align-items:center;
    gap:.75rem;
    padding:.75rem;
    border-radius:12px;
    border:1px solid var(--ec-line);
    background:rgba(255,255,255,.04);
    cursor:pointer;
    transition:border-color .16s ease, background .16s ease, transform .16s ease;
}

html:not(.dark) .ec-choice { background:rgba(0,0,0,.025); }

.ec-choice:hover {
    transform:translateY(-1px);
    border-color:var(--ec-line-strong);
}

.ec-choice input {
    width:20px;
    height:20px;
    accent-color:var(--ec-red);
    flex:0 0 auto;
}

.ec-choice strong {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:30px;
    height:30px;
    border-radius:9px;
    background:rgba(217,65,79,.13);
    color:var(--ec-red);
    font-weight:900;
}

.ec-written {
    margin-top:1rem;
}

.ec-written label {
    display:block;
    color:var(--ec-muted);
    font-weight:800;
    font-size:.82rem;
    margin-bottom:.45rem;
}

.ec-written textarea {
    width:100%;
    min-height:118px;
    resize:vertical;
    border-radius:12px;
    border:1px solid var(--ec-line);
    background:rgba(0,0,0,.18);
    color:var(--ec-text);
    padding:.85rem;
    font:inherit;
    line-height:1.55;
}

html:not(.dark) .ec-written textarea {
    background:#fff;
}

.ec-written textarea:focus {
    outline:none;
    border-color:var(--ec-line-strong);
    box-shadow:0 0 0 4px rgba(215,166,73,.12);
}

.ec-form-actions {
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:.8rem;
    flex-wrap:wrap;
    padding:0 1rem 1rem;
}

.ec-empty {
    padding:1.4rem;
    border:1px dashed var(--ec-line);
    border-radius:16px;
    color:var(--ec-muted);
    text-align:center;
    line-height:1.6;
}

.ec-dialog {
    width:min(1100px, 94vw);
    border:0;
    border-radius:18px;
    padding:0;
    background:#0b0b0c;
    box-shadow:0 30px 100px rgba(0,0,0,.55);
}

.ec-dialog::backdrop { background:rgba(0,0,0,.72); }

.ec-dialog-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:.8rem 1rem;
    color:#fff;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.ec-dialog img {
    display:block;
    width:100%;
    max-height:82vh;
    object-fit:contain;
    background:#fff;
}

@media (max-width:1100px) {
    .ec-hero,
    .ec-question {
        grid-template-columns:1fr;
    }

    .ec-series-grid,
    .ec-admin-grid {
        grid-template-columns:repeat(2, minmax(0, 1fr));
    }
}

@media (max-width:760px) {
    .ec-page { padding:1rem .75rem 3rem; }
    .ec-hero { padding:1.2rem; border-radius:20px; }
    .ec-title { font-size:2.2rem; }
    .ec-stats,
    .ec-series-grid,
    .ec-access-grid,
    .ec-admin-grid,
    .ec-choice-grid {
        grid-template-columns:1fr;
    }
    .ec-series-detail summary {
        align-items:flex-start;
        flex-direction:column;
    }
    .ec-progress {
        width:100%;
        min-width:0;
    }
    .ec-question-media { min-height:260px; }
}
</style>

<div class="ec-page">
    <div class="ec-shell">
        <section class="ec-hero">
            <div>
                <div class="ec-eyebrow">Espace privé AE-FAGARU</div>
                <h1 class="ec-title">Exercices <span>de code</span></h1>
                <p class="ec-copy">
                    Les élèves autorisés après validation admin peuvent s’entraîner série par série,
                    cocher les réponses A/B/C/D, ajouter une réponse écrite, puis recevoir leur résultat.
                    Les admins suivent ensuite les scores pour repérer rapidement les besoins de révision.
                </p>
            </div>
            <div class="ec-stats">
                <div class="ec-stat"><strong>{{ $series->count() }}</strong><span>Séries disponibles</span></div>
                <div class="ec-stat"><strong>{{ $totalQuestions }}</strong><span>Questions en images</span></div>
                <div class="ec-stat"><strong>{{ $managerStats['attempts_count'] ?? 0 }}</strong><span>Tentatives reçues</span></div>
                <div class="ec-stat"><strong>{{ $formatScore($managerStats['average_score'] ?? null) }}</strong><span>Moyenne élèves</span></div>
            </div>
        </section>

        @if($result)
            <div class="ec-alert ok">
                <strong>Résultat de la série {{ $result['series'] }} :</strong>
                @if($result['score_percent'] !== null)
                    {{ $formatScore($result['score_percent']) }}
                    avec {{ $result['correct_answers_count'] }}/{{ $result['gradable_questions'] }} réponses corrigées.
                @else
                    réponses enregistrées. Le score automatique sera disponible quand les corrigés de cette série seront complétés.
                @endif
                {{ $result['answered_questions'] }}/{{ $result['total_questions'] }} questions ont reçu une réponse.
            </div>
        @endif

        @if(!$hasResultsTable)
            <div class="ec-alert">
                Le suivi des scores attend la migration de la table <strong>code_exercise_attempts</strong>.
            </div>
        @endif

        @if($missingSeries->isNotEmpty())
            <div class="ec-alert">
                Séries attendues mais non encore disponibles :
                <strong>{{ $missingSeries->join(', ') }}</strong>.
            </div>
        @endif

        @if($isManager)
            <section class="ec-panel">
                <div class="ec-panel-head">
                    <div>
                        <h2 class="ec-panel-title">Aperçu du niveau des élèves</h2>
                        <p class="ec-panel-sub">Chaque soumission validée par un élève apparaît ici et déclenche une notification admin.</p>
                    </div>
                    <span class="ec-badge"><i class="fas fa-bell"></i> Notifications actives</span>
                </div>

                <div class="ec-admin-grid">
                    <div class="ec-admin-stat"><strong>{{ $managerStats['attempts_count'] }}</strong><span>Tentatives totales</span></div>
                    <div class="ec-admin-stat"><strong>{{ $managerStats['students_count'] }}</strong><span>Élèves actifs</span></div>
                    <div class="ec-admin-stat"><strong>{{ $managerStats['scored_attempts_count'] }}</strong><span>Tentatives notées</span></div>
                    <div class="ec-admin-stat"><strong>{{ $formatScore($managerStats['average_score']) }}</strong><span>Moyenne générale</span></div>
                </div>

                @if($latestAttempts->isNotEmpty())
                    <div class="ec-table-wrap">
                        <table class="ec-table">
                            <thead>
                                <tr>
                                    <th>Élève</th>
                                    <th>Série</th>
                                    <th>Score</th>
                                    <th>Réponses</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestAttempts as $attempt)
                                    <tr id="attempt-{{ $attempt->id }}">
                                        <td>
                                            <strong>{{ $attempt->client?->nom ?? $attempt->user?->name ?? 'Élève' }}</strong><br>
                                            <span style="color:var(--ec-soft);font-size:.8rem">{{ $attempt->user?->email }}</span>
                                        </td>
                                        <td>{{ $attempt->series }}</td>
                                        <td>
                                            <span class="ec-score {{ $attempt->score_percent === null ? 'pending' : '' }}">
                                                {{ $formatScore($attempt->score_percent) }}
                                            </span>
                                        </td>
                                        <td>{{ $attempt->answered_questions }}/{{ $attempt->total_questions }}</td>
                                        <td>{{ $attempt->submitted_at?->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="ec-empty" style="margin-top:1rem">Aucune tentative reçue pour le moment.</div>
                @endif

                @if($seriesAverages->isNotEmpty())
                    <div class="ec-table-wrap">
                        <table class="ec-table">
                            <thead>
                                <tr>
                                    <th>Série</th>
                                    <th>Moyenne</th>
                                    <th>Tentatives notées</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($seriesAverages as $average)
                                    <tr>
                                        <td>{{ $average->series }}</td>
                                        <td><span class="ec-score">{{ $formatScore($average->average_score) }}</span></td>
                                        <td>{{ $average->attempts_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="ec-panel">
                <div class="ec-panel-head">
                    <div>
                        <h2 class="ec-panel-title">Validation des accès élèves</h2>
                        <p class="ec-panel-sub">Les exercices utilisent le même accès privé que la page cours de code.</p>
                    </div>
                    <span class="ec-badge"><i class="fas fa-user-check"></i> Accès partagé avec les cours</span>
                </div>

                <div class="ec-access-grid">
                    <article class="ec-access-card">
                        <h3>Clients éligibles en attente</h3>
                        <p>Paiement encaissé, accès pas encore validé.</p>
                        @forelse($pendingClients as $client)
                            <div class="ec-client-row">
                                <div>
                                    <div class="ec-client-name">{{ $client->nom }}</div>
                                    <div class="ec-client-meta">{{ $client->email }} · {{ number_format((float) $client->total_paid_amount, 0, ',', ' ') }} FCFA encaissés</div>
                                </div>
                                <form method="POST" action="{{ route('code-course.grant', $client->user) }}">
                                    @csrf
                                    <button class="ec-btn gold" type="submit"><i class="fas fa-check"></i> Valider</button>
                                </form>
                            </div>
                        @empty
                            <div class="ec-empty">Aucun client en attente.</div>
                        @endforelse
                    </article>

                    <article class="ec-access-card">
                        <h3>Accès déjà validés</h3>
                        <p>Ces élèves peuvent consulter les cours et répondre aux exercices.</p>
                        @forelse($grantedClients as $client)
                            <div class="ec-client-row">
                                <div>
                                    <div class="ec-client-name">{{ $client->nom }}</div>
                                    <div class="ec-client-meta">
                                        Validé {{ $client->user->code_course_access_granted_at?->diffForHumans() }}
                                        @if($client->user->codeCourseGrantor)
                                            par {{ $client->user->codeCourseGrantor->name }}
                                        @endif
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('code-course.revoke', $client->user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ec-btn danger" type="submit"><i class="fas fa-xmark"></i> Retirer</button>
                                </form>
                            </div>
                        @empty
                            <div class="ec-empty">Aucun accès validé pour le moment.</div>
                        @endforelse
                    </article>
                </div>
            </section>
        @elseif($studentAttempts->isNotEmpty())
            <section class="ec-panel">
                <div class="ec-panel-head">
                    <div>
                        <h2 class="ec-panel-title">Mes derniers résultats</h2>
                        <p class="ec-panel-sub">Retrouvez vos séries récentes et reprenez l’entraînement sur les points faibles.</p>
                    </div>
                </div>
                <div class="ec-table-wrap">
                    <table class="ec-table">
                        <thead>
                            <tr>
                                <th>Série</th>
                                <th>Score</th>
                                <th>Réponses</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentAttempts as $attempt)
                                <tr>
                                    <td>{{ $attempt->series }}</td>
                                    <td><span class="ec-score {{ $attempt->score_percent === null ? 'pending' : '' }}">{{ $formatScore($attempt->score_percent) }}</span></td>
                                    <td>{{ $attempt->answered_questions }}/{{ $attempt->total_questions }}</td>
                                    <td>{{ $attempt->submitted_at?->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="ec-panel">
            <div class="ec-panel-head">
                <div>
                    <h2 class="ec-panel-title">Choisir une série</h2>
                    <p class="ec-panel-sub">Chaque section reprend les images officielles de la série avec un affichage agrandi, lisible et zoomable.</p>
                </div>
                <a class="ec-btn" href="{{ route('code-course.index') }}"><i class="fas fa-book-open"></i> Revoir le cours</a>
            </div>

            <div class="ec-series-grid">
                @forelse($series as $serie)
                    @php
                        $firstQuestion = $serie['questions'][0] ?? null;
                        $lastAttempt = $studentAttempts->firstWhere('series', $serie['label']);
                    @endphp
                    <article class="ec-series-card">
                        <div class="ec-series-img">
                            @if($firstQuestion)
                                <img src="{{ $firstQuestion['image_url'] }}" alt="Aperçu {{ $serie['title'] }}" loading="lazy">
                            @endif
                            <span class="ec-series-chip">{{ $serie['label'] }}</span>
                        </div>
                        <div class="ec-series-body">
                            <div class="ec-series-title">
                                <span>{{ $serie['title'] }}</span>
                                @if($lastAttempt)
                                    <span class="ec-score {{ $lastAttempt->score_percent === null ? 'pending' : '' }}">{{ $formatScore($lastAttempt->score_percent) }}</span>
                                @endif
                            </div>
                            <div class="ec-series-meta">
                                <span class="ec-pill"><i class="fas fa-list-check"></i> {{ $serie['questions_count'] }} questions</span>
                                <span class="ec-pill"><i class="fas fa-key"></i> {{ $serie['verified_answers_count'] }} corrigées</span>
                            </div>
                            <a class="ec-btn primary ec-start-link" href="#serie-{{ strtolower($serie['label']) }}">
                                <i class="fas fa-pen-to-square"></i> Commencer
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="ec-empty">Aucune série d’exercice n’est disponible.</div>
                @endforelse
            </div>
        </section>

        @foreach($series as $serie)
            <details class="ec-series-detail" id="serie-{{ strtolower($serie['label']) }}" data-series-form>
                <summary>
                    <span>{{ $serie['title'] }} · {{ $serie['questions_count'] }} questions</span>
                    <span class="ec-progress">
                        <span class="ec-progress-track"><span class="ec-progress-fill" data-progress-fill></span></span>
                        <span class="ec-progress-count" data-progress-count>0/{{ $serie['questions_count'] }}</span>
                    </span>
                </summary>

                <form method="POST" action="{{ route('exercise-code.submit', $serie['label']) }}">
                    @csrf
                    <div class="ec-question-list">
                        @foreach($serie['questions'] as $question)
                            <article class="ec-question" data-question>
                                <div class="ec-question-media">
                                    <img src="{{ $question['image_url'] }}" alt="{{ $serie['label'] }} {{ $question['title'] }}" loading="lazy">
                                    <button class="ec-zoom" type="button" data-zoom-src="{{ $question['image_url'] }}" aria-label="Agrandir l'image">
                                        <i class="fas fa-magnifying-glass-plus"></i>
                                    </button>
                                </div>
                                <div class="ec-question-body">
                                    <div class="ec-question-top">
                                        <div>
                                            <h3 class="ec-question-title">{{ $question['title'] }}</h3>
                                            <p class="ec-question-help">{{ $question['instruction'] }}</p>
                                        </div>
                                        @if($question['has_correction'])
                                            <span class="ec-badge"><i class="fas fa-check"></i> Notée</span>
                                        @else
                                            <span class="ec-badge"><i class="fas fa-hourglass-half"></i> À corriger</span>
                                        @endif
                                    </div>

                                    <div class="ec-choice-grid">
                                        @foreach($question['choices'] as $choice)
                                            <label class="ec-choice">
                                                <input type="checkbox" name="answers[{{ $question['number'] }}][]" value="{{ $choice['value'] }}">
                                                <strong>{{ $choice['value'] }}</strong>
                                                <span>{{ $choice['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="ec-written">
                                        <label for="written-{{ $question['id'] }}">Réponse écrite ou justification</label>
                                        <textarea id="written-{{ $question['id'] }}" name="written_answers[{{ $question['number'] }}]" placeholder="Expliquez brièvement votre choix si nécessaire."></textarea>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="ec-form-actions">
                        <span class="ec-pill"><i class="fas fa-shield-halved"></i> Score envoyé aux admins après validation</span>
                        <button class="ec-btn primary" type="submit"><i class="fas fa-paper-plane"></i> Terminer la série {{ $serie['label'] }}</button>
                    </div>
                </form>
            </details>
        @endforeach
    </div>
</div>

<dialog class="ec-dialog" id="ec-image-dialog">
    <div class="ec-dialog-head">
        <strong>Aperçu agrandi</strong>
        <button class="ec-btn" type="button" data-dialog-close><i class="fas fa-xmark"></i> Fermer</button>
    </div>
    <img src="" alt="Image d’exercice agrandie" id="ec-dialog-image">
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-series-form]').forEach(function (section) {
        const questions = Array.from(section.querySelectorAll('[data-question]'));
        const fill = section.querySelector('[data-progress-fill]');
        const count = section.querySelector('[data-progress-count]');

        const update = function () {
            const answered = questions.filter(function (question) {
                const checked = question.querySelectorAll('input[type="checkbox"]:checked').length > 0;
                const written = (question.querySelector('textarea')?.value || '').trim().length > 0;
                return checked || written;
            }).length;

            const total = questions.length || 1;
            if (fill) fill.style.width = Math.round(answered / total * 100) + '%';
            if (count) count.textContent = answered + '/' + total;
        };

        section.addEventListener('change', update);
        section.addEventListener('input', update);
        update();
    });

    const dialog = document.getElementById('ec-image-dialog');
    const dialogImage = document.getElementById('ec-dialog-image');

    document.querySelectorAll('[data-zoom-src]').forEach(function (button) {
        button.addEventListener('click', function () {
            const src = button.getAttribute('data-zoom-src');
            if (!dialog || !dialogImage) {
                window.open(src, '_blank', 'noopener');
                return;
            }
            dialogImage.src = src;
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                window.open(src, '_blank', 'noopener');
            }
        });
    });

    document.querySelector('[data-dialog-close]')?.addEventListener('click', function () {
        dialog?.close();
    });
});
</script>
@endsection

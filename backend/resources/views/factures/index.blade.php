@extends('layouts.app')

@section('title', 'Factures')

@section('content')
<style>
  .factures-page {
    max-width: 1180px;
    margin: 0 auto;
    padding: 8rem 1.5rem 5rem;
    color: var(--page-text);
  }

  /* En-tête — sur fond sombre (hero), donc couleurs explicites plutôt que --page-text */
  .factures-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.5rem;
    margin-bottom: 1.25rem;
  }
  .factures-kicker {
    color: #d99a4e;
    font-size: .75rem;
    font-weight: 800;
    letter-spacing: .14em;
    text-transform: uppercase;
  }
  .factures-head h1 {
    margin: .35rem 0 0;
    font-size: clamp(2rem, 4vw, 3rem);
    letter-spacing: -.045em;
    color: #f8f1e4;
    background: none;
    -webkit-text-fill-color: currentColor;
  }
  .factures-create {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .8rem 1.15rem;
    border-radius: 10px;
    color: #fff;
    font-weight: 800;
    white-space: nowrap;
    background: linear-gradient(135deg, #a33a2e, #d06d3b);
    box-shadow: 0 10px 24px rgba(163, 58, 46, .28);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .factures-create:hover {
    transform: translateY(-1px);
    box-shadow: 0 14px 30px rgba(163, 58, 46, .35);
  }
  .factures-create:focus-visible {
    outline: 2px solid #b45309;
    outline-offset: 2px;
  }

  /* Ligne de stats — également sur le fond sombre */
  .factures-stats {
    display: flex;
    align-items: center;
    gap: .5rem;
    margin-bottom: 1.25rem;
    font-size: .85rem;
    color: #cbb98f;
  }
  .factures-stats strong {
    color: #f8f1e4;
    font-weight: 800;
  }

  /* Carte tableau */
  .factures-card {
    overflow: auto;
    max-height: 70vh;
    border: 1px solid #e7d9c1;
    border-radius: 18px;
    background: #fffdf8;
    box-shadow: 0 20px 50px rgba(63, 42, 16, .1);
  }
  html.dark .factures-card {
    background: #151a23;
    border-color: #3a3429;
  }

  .factures-table {
    width: 100%;
    min-width: 920px;
    border-collapse: collapse;
  }
  .factures-table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    padding: 1rem;
    background: #f3e9d6;
    color: #5c431e;
    text-align: left;
    font-size: .72rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    white-space: nowrap;
  }
  html.dark .factures-table thead th {
    background: #272217;
    color: #f3d589;
  }
  .factures-table th.text-right,
  .factures-table td.text-right {
    text-align: right;
  }

  .factures-table tbody tr {
    transition: background-color .12s ease;
  }
  .factures-table tbody tr:hover {
    background: rgba(180, 83, 9, .06);
  }
  html.dark .factures-table tbody tr:hover {
    background: rgba(243, 213, 137, .06);
  }
  .factures-table td {
    padding: 1rem;
    border-top: 1px solid #ecdfca;
    vertical-align: middle;
    color: #3a2f1f;
  }
  html.dark .factures-table td {
    border-top-color: #2c2718;
    color: #eee2c9;
  }

  .factures-number {
    font-weight: 800;
    color: #a33a2e;
    font-variant-numeric: tabular-nums;
  }
  .factures-montant {
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .factures-avance {
    font-variant-numeric: tabular-nums;
    color: #6b5a3d;
  }
  html.dark .factures-avance {
    color: #cbb98f;
  }
  .factures-reste {
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .factures-reste.is-due {
    color: #b3401f;
  }
  .factures-reste.is-settled {
    color: #1f7a4c;
  }
  .factures-view {
    font-weight: 700;
    color: #a33a2e;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: border-color .12s ease;
  }
  .factures-view:hover {
    border-color: currentColor;
  }
  .factures-view:focus-visible {
    outline: 2px solid #b45309;
    outline-offset: 2px;
    border-radius: 4px;
  }

  .badge-paiement {
    display: inline-block;
    padding: .3rem .6rem;
    border-radius: 999px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .02em;
    color: #5c431e;
    background: #f3e9d6;
  }
  html.dark .badge-paiement {
    color: #f3d589;
    background: #272217;
  }
  .badge-settled {
    display: inline-block;
    padding: .3rem .6rem;
    border-radius: 999px;
    font-size: .72rem;
    font-weight: 700;
    color: #1f7a4c;
    background: #e3f3ea;
  }
  html.dark .badge-settled {
    color: #7fd9a8;
    background: #12261c;
  }
  .text-muted {
    color: #a99a80;
  }

  /* État vide — reste dans la carte claire/sombre, var(--page-text) convient ici */
  .factures-empty {
    padding: 4.5rem 1.5rem;
    text-align: center;
    color: #7b6d58;
  }
  .factures-empty svg {
    width: 44px;
    height: 44px;
    margin: 0 auto 1rem;
    color: #d6c39f;
  }
  .factures-empty strong {
    display: block;
    color: var(--page-text);
    font-size: 1.2rem;
    margin-bottom: .4rem;
  }
  .factures-empty p {
    margin: 0;
    font-size: .92rem;
  }

  .factures-pagination {
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid #ecdfca;
  }
  html.dark .factures-pagination {
    border-top-color: #2c2718;
  }

  @media (max-width: 700px) {
    .factures-page { padding: 6.7rem 1rem 3.5rem; }
    .factures-head { align-items: flex-start; flex-direction: column; }
  }
</style>

<div class="factures-page">
  <div class="factures-head">
    <div>
      <div class="factures-kicker">Services · Facturation</div>
      <h1>Historique des factures</h1>
    </div>
    <a class="factures-create" href="{{ route('factures.create') }}">
      <span aria-hidden="true">+</span> Nouvelle facture
    </a>
  </div>

  @if (!$factures->isEmpty())
    <div class="factures-stats">
      <strong>{{ $factures->total() }}</strong>
      {{ $factures->total() > 1 ? 'factures' : 'facture' }} au total
    </div>
  @endif

  <div class="factures-card">
    @if ($factures->isEmpty())
      <div class="factures-empty">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z" />
        </svg>
        <strong>Aucune facture pour le moment</strong>
        <p>Créez votre première facture pour la retrouver ici.</p>
      </div>
    @else
      <table class="factures-table">
        <thead>
          <tr>
            <th>N° facture</th>
            <th>Client</th>
            <th>Date</th>
            <th>Paiement</th>
            <th class="text-right">Montant</th>
            <th class="text-right">Avance</th>
            <th class="text-right">Reste</th>
            <th><span class="sr-only">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($factures as $facture)
            @php($avance = $facture->avance ?? 0)
            @php($reste = $facture->montant_total - $avance)
            <tr>
              <td class="factures-number">{{ $facture->numero }}</td>
              <td>{{ $facture->client_nom }}</td>
              <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
              <td>
                @if ($facture->mode_paiement)
                  <span class="badge-paiement">{{ $facture->mode_paiement }}</span>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="text-right factures-montant">{{ number_format($facture->montant_total, 0, ',', ' ') }} F CFA</td>
              <td class="text-right factures-avance">{{ $avance > 0 ? number_format($avance, 0, ',', ' ') . ' F CFA' : '—' }}</td>
              <td class="text-right">
                @if ($reste <= 0)
                  <span class="badge-settled">Soldée</span>
                @else
                  <span class="factures-reste is-due">{{ number_format($reste, 0, ',', ' ') }} F CFA</span>
                @endif
              </td>
              <td class="text-right">
                <a class="factures-view" href="{{ route('factures.show', $facture) }}">Voir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  @if (!$factures->isEmpty())
    <div class="factures-pagination">{{ $factures->links() }}</div>
  @endif
</div>
@endsection
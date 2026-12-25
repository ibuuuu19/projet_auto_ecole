@extends('layouts.app')

@section('title', 'Facture ' . $facture->numero)

@section('content')
@php
  $avance = $facture->avance ?? 0;
  $reste = $facture->montant_total - $avance;
@endphp

<style>
  .invoice-document-page{max-width:960px;margin:0 auto;padding:8rem 1.5rem 5rem;color:#1d252f}
  html.dark .invoice-document-page{color:#eef2f7}

  .invoice-document-actions{display:flex;justify-content:space-between;gap:1rem;margin-bottom:1.4rem}
  .invoice-document-actions a,.invoice-document-actions button{border:0;border-radius:9px;padding:.72rem .95rem;font-weight:800;cursor:pointer}
  .invoice-document-actions a{background:#f1e7d6;color:#70451a}
  html.dark .invoice-document-actions a{background:#272217;color:#f3d589}
  .invoice-document-actions button{background:#a33a2e;color:#fff}
  html.dark .invoice-document-actions button{background:#c24b3a}

  .invoice-document{overflow:hidden;background:#fffdf8;border:2px solid #2b2924;border-radius:8px;box-shadow:0 22px 48px rgba(0,0,0,.18)}
  html.dark .invoice-document{background:#151a23;border-color:#3a3429;box-shadow:0 22px 48px rgba(0,0,0,.4)}

  .invoice-document-head{display:flex;justify-content:space-between;gap:2rem;padding:2rem;border-bottom:2px solid #2b2924}
  html.dark .invoice-document-head{border-bottom-color:#3a3429}

  .invoice-school{display:flex;align-items:center;gap:1rem}
  .invoice-school img{width:66px;height:66px;object-fit:contain}
  .invoice-school-name{font-size:1.5rem;font-weight:900;letter-spacing:.04em}
  .invoice-school-copy,.invoice-document-meta{font-size:.82rem;line-height:1.65}
  html.dark .invoice-school-copy{color:#cbb98f}
  .invoice-document-meta{text-align:right}

  .invoice-document-label{color:#9f2c25;font-size:.72rem;font-weight:900;letter-spacing:.14em;text-transform:uppercase}
  html.dark .invoice-document-label{color:#e2685a}
  .invoice-document-number{font-size:1.25rem;font-weight:900}

  .invoice-client{display:flex;justify-content:space-between;gap:1rem;padding:1.3rem 2rem;background:#f6f0e5;border-bottom:1px solid #2b2924}
  html.dark .invoice-client{background:#1b2130;border-bottom-color:#3a3429}
  .invoice-client strong{font-size:1.1rem}

  .invoice-document table{width:100%;border-collapse:collapse}
  .invoice-document th,.invoice-document td{padding:1rem;border-right:1px solid #2b2924;border-bottom:1px solid #2b2924}
  html.dark .invoice-document th,html.dark .invoice-document td{border-color:#3a3429}
  .invoice-document th:last-child,.invoice-document td:last-child{border-right:0}
  .invoice-document th{background:#ebe1d1;font-size:.76rem;letter-spacing:.06em;text-align:left;text-transform:uppercase}
  html.dark .invoice-document th{background:#272217;color:#f3d589}
  .invoice-right{text-align:right}

  /* Récapitulatif : total / avance / reste */
  .invoice-document-total td{border-bottom:0;font-size:1.15rem;font-weight:900}
  .invoice-document-total td:last-child{color:#9f2c25}
  html.dark .invoice-document-total td:last-child{color:#e2685a}

  .invoice-document-subtotal td{border-bottom:0;font-size:.88rem;font-weight:700;color:#7b6d58;padding-top:.5rem;padding-bottom:.5rem}
  html.dark .invoice-document-subtotal td{color:#cbb98f}

  .invoice-document-balance td{border-bottom:0;font-size:1.2rem;font-weight:900;padding-top:.75rem}
  .invoice-document-balance td:last-child{color:#9f2c25}
  html.dark .invoice-document-balance td:last-child{color:#e2685a}
  .invoice-document-balance.is-settled td:last-child{color:#1f7a4c}
  html.dark .invoice-document-balance.is-settled td:last-child{color:#7fd9a8}

  .invoice-document-footer{padding:1.5rem 2rem 2rem;line-height:1.65;font-size:.92rem}
  .invoice-document-signature{margin-top:2rem;text-align:right;font-weight:800}

  @media(max-width:650px){
    .invoice-document-page{padding:6.7rem 1rem 3.5rem}
    .invoice-document-head,.invoice-client{flex-direction:column}
    .invoice-document-meta{text-align:left}
    .invoice-document{overflow:auto}
    .invoice-document table{min-width:650px}
  }

  /* L'impression reste toujours en clair, quel que soit le thème actif à l'écran */
  @media print{
    body{background:#fff!important}
    .topbar,.navbar,.invoice-document-actions,footer,.theme-fab{display:none!important}
    .invoice-document-page{padding:0;max-width:none;color:#1d252f!important}
    .invoice-document{box-shadow:none;border-radius:0;background:#fff!important;border-color:#2b2924!important}
    .invoice-document th{background:#ebe1d1!important;color:#1d252f!important}
    .invoice-document th,.invoice-document td{border-color:#2b2924!important}
    .invoice-document-label,.invoice-document-total td:last-child,.invoice-document-balance td:last-child{color:#9f2c25!important}
    .invoice-document-balance.is-settled td:last-child{color:#1f7a4c!important}
    .invoice-document-subtotal td,.invoice-school-copy{color:#4a4032!important}
    .invoice-client{background:#f6f0e5!important}
  }
</style>

<div class="invoice-document-page">
  <div class="invoice-document-actions"><a href="{{ route('factures.index') }}">← Retour à l’historique</a><button type="button" onclick="window.print()">Imprimer la facture</button></div>
  <article class="invoice-document">
    <header class="invoice-document-head"><div class="invoice-school"><img src="{{ asset('images/logo_fagaru.png') }}" alt="Logo AE-FAGARU"><div><div class="invoice-school-name">AUTO-ÉCOLE AE-FAGARU</div><div class="invoice-school-copy">Dakar-Médina · Sénégal<br>+221 78 117 79 07 · +221 76 514 26 79</div></div></div><div class="invoice-document-meta"><div class="invoice-document-label">Facture</div><div class="invoice-document-number">{{ $facture->numero }}</div><div>Date : {{ $facture->date_facture->format('d/m/Y') }}</div>@if($facture->mode_paiement)<div>Règlement : {{ $facture->mode_paiement }}</div>@endif</div></header>
    <section class="invoice-client"><div><div class="invoice-document-label">Facturé à</div><strong>{{ $facture->client_nom }}</strong>@if($facture->client_telephone)<div>{{ $facture->client_telephone }}</div>@endif</div><div><div class="invoice-document-label">Émise par</div><strong>{{ $facture->creator?->name ?? 'AE-FAGARU' }}</strong></div></section>
    <table>
      <thead>
        <tr><th>Désignation</th><th class="invoice-right">Qté</th><th class="invoice-right">Prix. U</th><th class="invoice-right">Montant</th></tr>
      </thead>
      <tbody>
        @foreach ($facture->lignes as $ligne)
          <tr>
            <td>{{ $ligne->designation }}</td>
            <td class="invoice-right">{{ rtrim(rtrim(number_format($ligne->quantite, 2, ',', ' '), '0'), ',') }}</td>
            <td class="invoice-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} F CFA</td>
            <td class="invoice-right">{{ number_format($ligne->montant, 0, ',', ' ') }} F CFA</td>
          </tr>
        @endforeach

        <tr class="invoice-document-total">
          <td colspan="3" class="invoice-right">Montant total</td>
          <td class="invoice-right">{{ number_format($facture->montant_total, 0, ',', ' ') }} F CFA</td>
        </tr>

        @if ($avance > 0)
          <tr class="invoice-document-subtotal">
            <td colspan="3" class="invoice-right">Avance versée</td>
            <td class="invoice-right">− {{ number_format($avance, 0, ',', ' ') }} F CFA</td>
          </tr>
          <tr class="invoice-document-balance @if($reste <= 0) is-settled @endif">
            <td colspan="3" class="invoice-right">{{ $reste <= 0 ? 'Solde' : 'Reste à payer' }}</td>
            <td class="invoice-right">{{ $reste <= 0 ? 'Facture soldée' : number_format($reste, 0, ',', ' ') . ' F CFA' }}</td>
          </tr>
        @endif
      </tbody>
    </table>
    <footer class="invoice-document-footer">
      Arrêtée la présente facture à la somme de : <strong>{{ number_format($facture->montant_total, 0, ',', ' ') }} francs CFA.</strong>
      @if ($avance > 0)
        <br>Avance reçue : <strong>{{ number_format($avance, 0, ',', ' ') }} francs CFA</strong>.
        @if ($reste > 0)
          Reste à payer : <strong>{{ number_format($reste, 0, ',', ' ') }} francs CFA.</strong>
        @else
          Facture intégralement soldée.
        @endif
      @endif
      <div class="invoice-document-signature">AE-FAGARU</div>
    </footer>
  </article>
</div>
@endsection
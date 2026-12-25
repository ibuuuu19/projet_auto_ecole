@extends('layouts.app')

@section('title', 'Nouvelle facture')

@section('content')
@php($lignes = old('lignes', [['designation' => '', 'quantite' => 1, 'prix_unitaire' => '']]))

<style>
  .invoice-form-page{max-width:1120px;margin:0 auto;padding:8rem 1.5rem 5rem;color:var(--page-text)}
  .invoice-form-head{display:flex;align-items:flex-end;justify-content:space-between;gap:1.5rem;margin-bottom:2rem}
  .invoice-kicker{color:#b45309;font-size:.75rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
  .invoice-title{margin:.35rem 0 0;font-size:clamp(2rem,4vw,3rem);line-height:1;letter-spacing:-.045em}
  .invoice-back{color:#a03c2a;font-weight:700;white-space:nowrap}
  .invoice-card{overflow:hidden;background:#fffdf8;border:1px solid #e7d9c1;border-radius:20px;box-shadow:0 20px 50px rgba(63,42,16,.12)}
  html.dark .invoice-card{background:#151a23;border-color:#3a3429;box-shadow:0 20px 50px rgba(0,0,0,.28)}
  .invoice-brand{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1.45rem 2rem;background:linear-gradient(135deg,#16130f,#42321a);color:#fff}
  .invoice-brand strong{display:block;font-size:1.25rem;letter-spacing:.06em}
  .invoice-brand span{color:#f6d88b;font-size:.75rem;letter-spacing:.12em;text-transform:uppercase}
  .invoice-body{padding:2rem}
  .invoice-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.25rem;margin-bottom:2rem}
  .invoice-field{display:flex;flex-direction:column;gap:.45rem}
  .invoice-field label{font-size:.78rem;font-weight:800;letter-spacing:.04em}
  .invoice-field input,.invoice-field select{width:100%;border:1px solid #d9c9af;border-radius:10px;padding:.75rem .85rem;background:#fff;color:#172033}
  html.dark .invoice-field input,html.dark .invoice-field select{background:#0f141d;border-color:#3a4555;color:#eef2f7}
  .invoice-help{margin:.25rem 0 0;color:#7b6d58;font-size:.76rem}
  .invoice-lines-wrap{overflow:auto;border:1px solid #dfd0b8;border-radius:14px}
  .invoice-lines{width:100%;min-width:720px;border-collapse:collapse}
  .invoice-lines th{padding:.8rem;background:#f3e9d6;color:#5c431e;font-size:.72rem;letter-spacing:.08em;text-align:left;text-transform:uppercase}
  html.dark .invoice-lines th{background:#272217;color:#f3d589}
  .invoice-lines td{padding:.65rem .55rem;border-top:1px solid #ecdfca;vertical-align:middle}
  .invoice-lines input{width:100%;border:1px solid #ddcdb5;border-radius:8px;padding:.65rem;background:transparent;color:inherit}
  .invoice-number,.invoice-line-total{text-align:right}
  .invoice-line-total{min-width:120px;font-weight:800}
  .invoice-remove{border:0;background:transparent;color:#c24131;cursor:pointer;font-size:1rem;padding:.5rem}

  .invoice-actions{display:flex;align-items:flex-start;justify-content:space-between;gap:1.5rem;flex-wrap:wrap;padding-top:1.35rem}
  .invoice-add{border:0;border-radius:10px;cursor:pointer;font-weight:800;padding:.78rem 1rem;background:#f4e6cb;color:#72501b}
  .invoice-actions-right{display:flex;align-items:center;gap:1.25rem;flex-wrap:wrap}
  .invoice-submit{border:0;border-radius:10px;cursor:pointer;font-weight:800;padding:.78rem 1rem;background:linear-gradient(135deg,#a33a2e,#d06d3b);color:#fff;box-shadow:0 8px 20px rgba(163,58,46,.25)}

  /* Bloc récapitulatif : total / avance / reste */
  .invoice-summary{display:flex;flex-direction:column;gap:.65rem;min-width:260px;padding:1.1rem 1.3rem;border:1px solid #e7d9c1;border-radius:14px;background:#faf3e3}
  html.dark .invoice-summary{background:#1b2130;border-color:#3a3429}
  .invoice-summary-row{display:flex;align-items:center;justify-content:space-between;gap:1rem}
  .invoice-summary-row span,.invoice-summary-row label{color:#7b6d58;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
  .invoice-summary-total strong{font-size:1.5rem;color:#a33a2e}
  .invoice-summary-reste strong{font-size:1.15rem;color:#1f7a4c}
  .invoice-summary-reste.is-negative strong{color:#c24131}
  .invoice-avance-input{display:flex;align-items:center;gap:.4rem}
  .invoice-avance-input input{width:120px;border:1px solid #ddcdb5;border-radius:8px;padding:.5rem .6rem;background:#fff;color:#172033;text-align:right;font-weight:700}
  html.dark .invoice-avance-input input{background:#0f141d;border-color:#3a4555;color:#eef2f7}
  .invoice-avance-input span{font-size:.76rem;color:#7b6d58;text-transform:none;font-weight:600}

  .invoice-total{margin-left:auto;text-align:right}
  .invoice-error{margin-bottom:1.4rem;padding:1rem 1.15rem;border:1px solid #f5bbb5;border-radius:12px;background:#fff0ee;color:#a11f18}

  @media(max-width:700px){
    .invoice-form-page{padding:6.7rem 1rem 3.5rem}
    .invoice-form-head{align-items:flex-start;flex-direction:column}
    .invoice-grid{grid-template-columns:1fr}
    .invoice-body{padding:1.25rem}
    .invoice-actions-right{width:100%;flex-direction:column;align-items:stretch}
    .invoice-summary{width:100%}
    .invoice-submit{width:100%}
  }
</style>

<div class="invoice-form-page">
  <div class="invoice-form-head"><div><div class="invoice-kicker">Services · Facturation</div><h1 class="invoice-title">Créer une facture</h1></div><a class="invoice-back" href="{{ route('factures.index') }}">← Historique des factures</a></div>

  <form class="invoice-card" method="POST" action="{{ route('factures.store') }}">
    @csrf
    <div class="invoice-brand"><div><strong>AE-FAGARU</strong><span>Auto-école · Document de paiement</span></div><span>Facture officielle</span></div>
    <div class="invoice-body">
      @if ($errors->any())<div class="invoice-error">Veuillez corriger les informations signalées avant de créer la facture.</div>@endif
      <div class="invoice-grid">
        <div class="invoice-field"><label for="client_id">Client enregistré</label><select id="client_id" name="client_id"><option value="">Sélectionner un client</option>@foreach ($clients as $client)<option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>{{ $client->nom }}@if($client->telephone) · {{ $client->telephone }}@endif</option>@endforeach</select><p class="invoice-help">Ou renseignez les coordonnées manuellement ci-dessous.</p></div>
        <div class="invoice-field"><label for="date_facture">Date de la facture</label><input id="date_facture" type="date" name="date_facture" value="{{ old('date_facture', now()->toDateString()) }}" required></div>
        <div class="invoice-field"><label for="client_nom">Nom du client</label><input id="client_nom" type="text" name="client_nom" value="{{ old('client_nom') }}" placeholder="Ex. Cheikh Abdou Lahad Seck">@error('client_nom')<small class="invoice-error">{{ $message }}</small>@enderror</div>
        <div class="invoice-field"><label for="client_telephone">Téléphone</label><input id="client_telephone" type="text" name="client_telephone" value="{{ old('client_telephone') }}" placeholder="77 000 00 00"></div>
        <div class="invoice-field"><label for="mode_paiement">Mode de paiement</label><select id="mode_paiement" name="mode_paiement"><option value="">Non renseigné</option>@foreach (['Espèces', 'Wave', 'Orange Money', 'Virement', 'Carte bancaire'] as $mode)<option value="{{ $mode }}" @selected(old('mode_paiement') === $mode)>{{ $mode }}</option>@endforeach</select></div>
      </div>

      <div class="invoice-lines-wrap"><table class="invoice-lines"><thead><tr><th>Désignation</th><th>Qté</th><th>Prix unitaire</th><th>Montant</th><th></th></tr></thead><tbody id="invoice-lines">@foreach ($lignes as $index => $ligne)<tr class="invoice-line"><td><input type="text" name="lignes[{{ $index }}][designation]" value="{{ $ligne['designation'] ?? '' }}" placeholder="Ex. Avance formation permis B" required></td><td><input class="invoice-quantity invoice-number" type="number" min="0.01" step="0.01" name="lignes[{{ $index }}][quantite]" value="{{ $ligne['quantite'] ?? 1 }}" required></td><td><input class="invoice-price invoice-number" type="number" min="0" step="1" name="lignes[{{ $index }}][prix_unitaire]" value="{{ $ligne['prix_unitaire'] ?? '' }}" required></td><td class="invoice-line-total">0 F CFA</td><td><button class="invoice-remove" type="button" aria-label="Supprimer la ligne">✕</button></td></tr>@endforeach</tbody></table></div>

      <div class="invoice-actions">
        <button class="invoice-add" id="invoice-add-line" type="button">+ Ajouter une ligne</button>

        <div class="invoice-actions-right">
          <div class="invoice-summary">
            <div class="invoice-summary-row invoice-summary-total">
              <span>Montant total</span>
              <strong id="invoice-total">0 F CFA</strong>
            </div>
            <div class="invoice-summary-row invoice-summary-avance">
              <label for="avance">Avance versée</label>
              <div class="invoice-avance-input">
                <input type="number" id="avance" name="avance" min="0" step="1" inputmode="numeric" value="{{ old('avance', 0) }}">
                <span>F CFA</span>
              </div>
            </div>
            <div class="invoice-summary-row invoice-summary-reste">
              <span>Reste à payer</span>
              <strong id="invoice-reste">0 F CFA</strong>
            </div>
          </div>

          <button class="invoice-submit" type="submit">Créer la facture</button>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  (() => {
    const body = document.getElementById('invoice-lines');
    const total = document.getElementById('invoice-total');
    const avanceInput = document.getElementById('avance');
    const resteAmount = document.getElementById('invoice-reste');
    const resteRow = resteAmount.closest('.invoice-summary-reste');
    const resteLabel = resteRow.querySelector('span');

    const formatAmount = (amount) => `${new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(amount)} F CFA`;

    const updateTotals = () => {
      let sum = 0;
      body.querySelectorAll('.invoice-line').forEach((row) => {
        const quantity = Number.parseFloat(row.querySelector('.invoice-quantity').value) || 0;
        const price = Number.parseFloat(row.querySelector('.invoice-price').value) || 0;
        const amount = quantity * price;
        row.querySelector('.invoice-line-total').textContent = formatAmount(amount);
        sum += amount;
      });
      total.textContent = formatAmount(sum);

      const avance = Number.parseFloat(avanceInput.value) || 0;
      const reste = sum - avance;
      resteAmount.textContent = formatAmount(Math.abs(reste));
      resteRow.classList.toggle('is-negative', reste < 0);
      resteLabel.textContent = reste < 0 ? 'Trop perçu' : 'Reste à payer';
    };

    const bindRow = (row) => {
      row.querySelectorAll('input').forEach((input) => input.addEventListener('input', updateTotals));
      row.querySelector('.invoice-remove').addEventListener('click', () => {
        if (body.children.length > 1) row.remove();
        updateTotals();
      });
    };

    body.querySelectorAll('.invoice-line').forEach(bindRow);
    avanceInput.addEventListener('input', updateTotals);

    document.getElementById('invoice-add-line').addEventListener('click', () => {
      const index = body.children.length;
      const row = document.createElement('tr');
      row.className = 'invoice-line';
      row.innerHTML = `<td><input type="text" name="lignes[${index}][designation]" placeholder="Désignation" required></td><td><input class="invoice-quantity invoice-number" type="number" min="0.01" step="0.01" name="lignes[${index}][quantite]" value="1" required></td><td><input class="invoice-price invoice-number" type="number" min="0" step="1" name="lignes[${index}][prix_unitaire]" required></td><td class="invoice-line-total">0 F CFA</td><td><button class="invoice-remove" type="button" aria-label="Supprimer la ligne">✕</button></td>`;
      body.appendChild(row);
      bindRow(row);
      row.querySelector('input').focus();
      updateTotals();
    });

    updateTotals();
  })();
</script>
@endsection
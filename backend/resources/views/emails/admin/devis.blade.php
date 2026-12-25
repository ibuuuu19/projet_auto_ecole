<h2>Nouvelle demande de devis</h2>

<p><strong>Client :</strong> {{ $devis->client->nom }}</p>
<p><strong>Email :</strong> {{ $devis->client->email }}</p>
<p><strong>Téléphone :</strong> {{ $devis->client->telephone ?? '—' }}</p>

<hr>

<p><strong>Type :</strong> {{ $devis->type_devis }}</p>
<p><strong>Voiture :</strong> {{ $devis->voiture->marque }} {{ $devis->voiture->modele }}</p>
<p><strong>Période :</strong> {{ $devis->date_debut }} → {{ $devis->date_fin }}</p>
<p><strong>Montant :</strong> {{ number_format($devis->montant_total, 0, ',', ' ') }} FCFA</p>

<hr>

<p>
    📄 <a href="{{ route('devis.show', $devis->id) }}">Voir le devis</a>
</p>

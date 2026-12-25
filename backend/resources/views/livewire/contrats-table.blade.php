<div>

{{-- STATISTIQUES --}}
<div class="grid grid-cols-4 gap-6 mb-8">

<div class="p-6 bg-white rounded-xl shadow">
<h4>Total Contrats</h4>
<p class="text-2xl font-bold">{{ $stats['total'] }}</p>
</div>

<div class="p-6 bg-white rounded-xl shadow">
<h4>Revenu Total</h4>
<p class="text-2xl font-bold">{{ number_format($stats['revenu'],0,',',' ') }} FCFA</p>
</div>

<div class="p-6 bg-white rounded-xl shadow">
<h4>Contrats Actifs</h4>
<p class="text-2xl font-bold text-green-600">{{ $stats['actifs'] }}</p>
</div>

<div class="p-6 bg-white rounded-xl shadow">
<h4>Contrats Terminés</h4>
<p class="text-2xl font-bold text-gray-600">{{ $stats['termines'] }}</p>
</div>

</div>


{{-- GRAPHIQUE --}}
<div class="bg-white p-6 rounded-xl shadow mb-8">
<canvas id="contratChart"></canvas>
</div>


{{-- RECHERCHE --}}
<div class="mb-6">
<input 
type="text"
wire:model.live="search"
placeholder="Rechercher client ou montant..."
class="w-full border rounded-lg p-3">
</div>


{{-- TABLE --}}
<div class="overflow-x-auto">

<table class="min-w-full bg-white rounded-xl shadow">

<thead class="bg-gray-100">

<tr>

<th wire:click="sortBy('id')" class="cursor-pointer p-3">
ID
</th>

<th wire:click="sortBy('client_id')" class="cursor-pointer p-3">
Client
</th>

<th wire:click="sortBy('voiture_id')" class="cursor-pointer p-3">
Voiture
</th>

<th wire:click="sortBy('date_debut')" class="cursor-pointer p-3">
Date début
</th>

<th wire:click="sortBy('date_fin')" class="cursor-pointer p-3">
Date fin
</th>

<th wire:click="sortBy('montant_total')" class="cursor-pointer p-3">
Montant
</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($contrats as $contrat)

<tr class="border-b hover:bg-gray-50">

<td class="p-3">{{ $contrat->id }}</td>

<td class="p-3">{{ $contrat->client->name ?? '-' }}</td>

<td class="p-3">
{{ $contrat->voiture->marque ?? '' }}
{{ $contrat->voiture->modele ?? '' }}
</td>

<td class="p-3">{{ $contrat->date_debut }}</td>

<td class="p-3">{{ $contrat->date_fin }}</td>

<td class="p-3 font-bold">
{{ number_format($contrat->montant_total,0,',',' ') }} FCFA
</td>

<td class="p-3">
@if($contrat->statut=='actif')
<span class="text-green-600">Actif</span>
@elseif($contrat->statut=='terminé')
<span class="text-gray-600">Terminé</span>
@else
<span class="text-red-500">Annulé</span>
@endif
</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<div class="mt-6">
{{ $contrats->links() }}
</div>


{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const ctx=document.getElementById('contratChart');

new Chart(ctx,{

type:'bar',

data:{
labels:['Actifs','Terminés'],
datasets:[{
label:'Contrats',
data:[
{{ $stats['actifs'] }},
{{ $stats['termines'] }}
]
}]
}

});

});

</script>

</div>
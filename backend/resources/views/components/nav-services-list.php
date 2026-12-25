<?php 
@php
$serviceItems = [
['route'=>'home', 'label'=>('ui.info_sheet'), 'icon'=>'fas fa-id-card-alt', 'color'=>'bg-teal-500', 'desc' => 'Consultez vos informations.'],
['route'=>'devis.create', 'label'=>('ui.quote_request'), 'icon'=>'fas fa-file-invoice', 'color'=>'bg-purple-500', 'desc' => 'Obtenez un devis en ligne.'],
['route'=>'devis.index', 'label'=>('ui.quotes_history'), 'icon'=>'fas fa-history', 'color'=>'bg-blue-500', 'desc' => 'Suivez vos demandes.'],
['route'=>'previsions.index', 'label'=>('ui.forecasts'), 'icon'=>'fas fa-chart-line', 'color'=>'bg-rose-500', 'desc' => 'Planning prévisionnel.'],
['route'=>'alertes.index', 'label'=>('ui.alerts'), 'icon'=>'fas fa-bell', 'color'=>'bg-red-600', 'auth'=>true, 'desc' => 'Alertes de sécurité.'],
['route'=>'voitures.index', 'label'=>('ui.parking'), 'icon'=>'fas fa-parking', 'color'=>'bg-slate-500', 'desc' => 'Gestion du parc.'],
['route'=>'voitures.disponibles', 'label'=>('ui.available_cars'), 'icon'=>'fas fa-car', 'color'=>'bg-indigo-500', 'desc' => 'Véhicules libres.'],
['route'=>'contrats.create', 'label'=>('ui.generate_contract'), 'icon'=>'fas fa-file-contract', 'color'=>'bg-orange-500', 'auth'=>true, 'desc' => 'Création rapide.'],
];
@endphp

@foreach($serviceItems as $item)
@if(!($item['auth'] ?? false) || auth()->check())
<a href="{{ Route::has($item['route']) ? route($item['route']) : url('/') }}"
class="flex items-start gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all group">
<div class="{{ $item['color'] }} w-10 h-10 rounded-lg flex items-center justify-center text-white shadow-sm shrink-0 group-hover:scale-110 transition-transform">
<i class="{{ $item['icon'] }}"></i>
</div>
<div>
<div class="text-sm font-bold text-gray-900 dark:text-white">{{ $item['label'] }}
@if(!isset($isMobile))
<div class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1">{{ $item['desc'] }}</div>
@endif
</div>
</a>
@endif
@endforeach
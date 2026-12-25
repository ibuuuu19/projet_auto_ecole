<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Contrat;
use App\Models\Devis;
use App\Models\User;
use App\Models\Voiture;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class VehicleRecommendationService
{
    public function recommendForUser(User $user, ?Client $client, int $limit = 3): array
    {
        $availableVehicles = Voiture::query()
            ->with('locations')
            ->get()
            ->filter(fn (Voiture $voiture) => $voiture->statutReel() === 'disponible')
            ->values();

        $profile = $this->buildProfile($user, $client, $availableVehicles);

        $recommendations = $availableVehicles
            ->map(fn (Voiture $voiture) => $this->buildRecommendation($voiture, $profile))
            ->sortByDesc('score')
            ->take($limit)
            ->values();

        return [
            'items' => $recommendations,
            'profile' => $profile,
            'available_count' => $availableVehicles->count(),
        ];
    }

    protected function buildProfile(User $user, ?Client $client, Collection $availableVehicles): array
    {
        $favoriteVehicles = $client ? $client->favoris()->get() : collect();

        $quoteVehicles = Devis::query()
            ->with('voiture')
            ->where(function ($query) use ($client, $user) {
                if ($client) {
                    $query->where('client_id', $client->id)
                        ->orWhere('user_id', $user->id);

                    return;
                }

                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get()
            ->pluck('voiture')
            ->filter();

        $contractVehicles = Contrat::query()
            ->with('voiture')
            ->where(function ($query) use ($client, $user) {
                if ($client) {
                    $query->where('client_id', $client->id)
                        ->orWhere('user_id', $user->id);

                    return;
                }

                $query->where('user_id', $user->id);
            })
            ->latest('date_fin')
            ->get()
            ->pluck('voiture')
            ->filter();

        $signalVehicles = $favoriteVehicles
            ->concat($favoriteVehicles)
            ->concat($quoteVehicles)
            ->concat($contractVehicles)
            ->values();

        $budgetSamples = collect()
            ->concat($favoriteVehicles->pluck('tarif_journalier'))
            ->concat($quoteVehicles->pluck('tarif_journalier'))
            ->concat($contractVehicles->pluck('tarif_journalier'))
            ->filter(fn ($value) => is_numeric($value));

        $fleetAverage = round((float) $availableVehicles->avg('tarif_journalier'));
        $budgetTarget = $budgetSamples->isNotEmpty()
            ? round((float) $budgetSamples->avg())
            : ($fleetAverage > 0 ? $fleetAverage : null);

        $age = null;
        if ($client && !empty($client->date_naissance)) {
            try {
                $age = Carbon::parse($client->date_naissance)->age;
            } catch (\Throwable $exception) {
                $age = null;
            }
        }

        $preferredTransmission = $this->topValue($signalVehicles->pluck('transmission'));
        $preferredFuel = $this->topValue($signalVehicles->pluck('carburant'));
        $preferredBrand = $this->topValue($signalVehicles->pluck('marque'));
        $preferredPlaces = $this->topNumericValue($signalVehicles->pluck('places'));
        $preferredPower = $signalVehicles->pluck('puissance')->filter(fn ($value) => is_numeric($value))->avg();

        $insightTags = collect([
            $preferredTransmission ? ucfirst($preferredTransmission) : null,
            $preferredFuel ? ucfirst($preferredFuel) : null,
            $preferredBrand ? $preferredBrand : null,
            $budgetTarget ? 'Budget ~ ' . number_format($budgetTarget, 0, ',', ' ') . ' F / jour' : null,
            $preferredPlaces ? $preferredPlaces . ' places' : null,
        ])->filter()->values();

        return [
            'favorite_ids' => $favoriteVehicles->pluck('id')->all(),
            'preferred_transmission' => $preferredTransmission,
            'preferred_fuel' => $preferredFuel,
            'preferred_brand' => $preferredBrand,
            'preferred_places' => $preferredPlaces,
            'preferred_power' => $preferredPower ? (float) $preferredPower : null,
            'budget_target' => $budgetTarget,
            'fleet_average_budget' => $fleetAverage ?: null,
            'age' => $age,
            'has_history' => $signalVehicles->isNotEmpty(),
            'insight_tags' => $insightTags->all(),
            'source_counts' => [
                'favorites' => $favoriteVehicles->count(),
                'quotes' => $quoteVehicles->count(),
                'contracts' => $contractVehicles->count(),
            ],
        ];
    }

    protected function buildRecommendation(Voiture $voiture, array $profile): array
    {
        $score = 42;
        $reasons = [];
        $strengths = 0;

        if (in_array($voiture->id, $profile['favorite_ids'], true)) {
            $score += 26;
            $strengths++;
            $reasons[] = 'Deja presente dans vos favoris';
        }

        if ($profile['preferred_brand'] && strcasecmp($voiture->marque, $profile['preferred_brand']) === 0) {
            $score += 14;
            $strengths++;
            $reasons[] = 'Marque proche de vos choix habituels';
        }

        if ($profile['preferred_transmission'] && strcasecmp($voiture->transmission, $profile['preferred_transmission']) === 0) {
            $score += 12;
            $strengths++;
            $reasons[] = 'Transmission adaptee a votre profil';
        }

        if ($profile['preferred_fuel'] && strcasecmp($voiture->carburant, $profile['preferred_fuel']) === 0) {
            $score += 10;
            $strengths++;
            $reasons[] = 'Carburant coherent avec vos habitudes';
        }

        if (!empty($profile['preferred_places']) && $voiture->places >= $profile['preferred_places']) {
            $score += 8;
            $strengths++;
            $reasons[] = 'Capacite adaptee a vos usages';
        }

        if (!empty($profile['budget_target']) && $profile['budget_target'] > 0) {
            $priceDelta = abs(((float) $voiture->tarif_journalier) - $profile['budget_target']) / $profile['budget_target'];
            if ($priceDelta <= 0.15) {
                $score += 16;
                $strengths++;
                $reasons[] = 'Tarif tres proche de votre budget cible';
            } elseif ($priceDelta <= 0.30) {
                $score += 9;
                $strengths++;
                $reasons[] = 'Tarif compatible avec votre budget';
            } elseif ((float) $voiture->tarif_journalier < $profile['budget_target']) {
                $score += 6;
                $reasons[] = 'Option plus economique que votre budget moyen';
            } else {
                $score -= 8;
            }
        }

        if (!empty($profile['preferred_power'])) {
            $powerDelta = abs(((float) $voiture->puissance) - $profile['preferred_power']);
            if ($powerDelta <= 20) {
                $score += 8;
                $strengths++;
                $reasons[] = 'Niveau de puissance proche de vos preferences';
            }
        } elseif (!empty($profile['age']) && $profile['age'] <= 25 && (int) $voiture->puissance <= 110) {
            $score += 8;
            $reasons[] = 'Puissance rassurante pour un usage souple';
        }

        if ($voiture->etat_general === 'Excellent') {
            $score += 8;
            $reasons[] = 'Vehicule en excellent etat';
        } elseif ($voiture->etat_general === 'Bon') {
            $score += 5;
            $reasons[] = 'Vehicule en bon etat';
        }

        try {
            if ($voiture->derniere_revision && Carbon::parse($voiture->derniere_revision)->greaterThan(now()->subMonths(8))) {
                $score += 6;
                $reasons[] = 'Revision recente pour plus de fiabilite';
            }
        } catch (\Throwable $exception) {
            // Ignore invalid dates silently and keep recommendation available.
        }

        if ((int) $voiture->annee >= now()->year - 2) {
            $score += 4;
            $reasons[] = 'Modele recent et attractif';
        }

        if (empty($reasons)) {
            $reasons[] = 'Disponible immediatement dans la flotte';
        }

        $confidence = (int) max(52, min(98, round($score)));
        $tier = $confidence >= 85 ? 'forte' : ($confidence >= 70 ? 'bonne' : 'pertinente');

        return [
            'voiture' => $voiture,
            'score' => $confidence,
            'tier' => $tier,
            'strengths' => $strengths,
            'reasons' => collect($reasons)->unique()->take(3)->values()->all(),
        ];
    }

    protected function topValue(Collection $values): ?string
    {
        $filtered = $values
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => (string) $value);

        if ($filtered->isEmpty()) {
            return null;
        }

        return $filtered->countBy()->sortDesc()->keys()->first();
    }

    protected function topNumericValue(Collection $values): ?int
    {
        $filtered = $values
            ->filter(fn ($value) => is_numeric($value))
            ->map(fn ($value) => (int) $value);

        if ($filtered->isEmpty()) {
            return null;
        }

        return (int) $filtered->countBy()->sortDesc()->keys()->first();
    }
}


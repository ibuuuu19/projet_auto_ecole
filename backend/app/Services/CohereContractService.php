<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CohereContractService
{
    public function generate(array $data): string
    {
        $prompt = <<<PROMPT
Tu es un juriste expert en location de voitures au Sénégal.

Rédige un CONTRAT DE LOCATION DE VOITURE clair, professionnel et juridiquement cohérent.

Inclure :
- Objet du contrat
- Identification des parties
- Durée
- Montant et paiement
- Obligations du locataire
- Responsabilités
- Assurance
- Restitution
- Litiges et juridiction compétente (Sénégal)

Données :
Client : {$data['client']}
Pièce d'identité : {$data['piece']}
Véhicule : {$data['vehicule']}
Immatriculation : {$data['immatriculation']}
Période : {$data['periode']}
Durée : {$data['jours']} jours
Couleur : {$data['couleur']}
Carburant : {$data['carburant']}
Type de contrat : {$data['type_contrat']}
Tarif journalier : {$data['tarif']} FCFA
Montant total : {$data['montant']} FCFA
PROMPT;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('COHERE_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.cohere.com/generate', [
            'model' => 'command-xlarge-nightly',
            'prompt' => $prompt,
            'max_tokens' => 900,
            'temperature' => 0.2
        ]);

        // Retry simple en cas de rate limit ou erreur réseau
        if ($response->failed()) {
            sleep(2);
            return $this->generate($data);
        }

        return $response->json('text', 'Erreur génération IA');
    }
}

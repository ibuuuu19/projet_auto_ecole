<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class AiContractService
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
Tarif journalier : {$data['tarif']} FCFA
Montant total : {$data['montant']} FCFA
Type de contrat : {$data['type']}
PROMPT;

         try {
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Tu es un juriste professionnel.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        return trim($response->choices[0]->message->content);

    } catch (RateLimitException $e) {
        sleep(2); // ⏱️ attendre 2 secondes
        return $this->generate($data); // retry
    }
}
}
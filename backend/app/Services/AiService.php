<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiService
{
    public function chat(string $message, string $context = 'general'): string
    {
        $message = trim($message);
        $ruleBasedAnswer = $this->ruleBasedAnswer($message, $context);

        if ($context === 'general' && $ruleBasedAnswer !== null) {
            return $ruleBasedAnswer;
        }

        try {
            $answer = $this->askOpenAi($message, $context);

            if ($answer !== '') {
                return $answer;
            }
        } catch (Throwable $exception) {
            Log::warning('AI assistant fallback triggered.', [
                'context' => $context,
                'message' => $message,
                'error' => $exception->getMessage(),
            ]);
        }

        return $ruleBasedAnswer ?? $this->defaultFallback($context);
    }

    public function generateContract(array $data): string
    {
        $prompt = "
Tu es un juriste. Génère un contrat complet et structuré de location de voiture.
Langue: Français.
Format: sections numérotées, style juridique.

Données :
Client:
- Nom: {$data['nom']}
- Email: {$data['email']}
- Téléphone: {$data['telephone']}
- Pièce d'identité: {$data['piece_identite']}
- Date naissance: {$data['date_naissance']}
- Lieu naissance: {$data['lieu_naissance']}

Location:
- Voiture: {$data['voiture']}
- Date début: {$data['date_debut']}
- Date fin: {$data['date_fin']}
- Tarif journalier: {$data['tarif']} FCFA
- Montant total: {$data['montant_total']} FCFA

Inclure:
- Objet
- Durée
- Paiement
- Caution (à mentionner)
- Responsabilités
- Carburant
- Retard / pénalités
- Litiges
- Signatures
";

        try {
            $answer = $this->askOpenAi($prompt, 'contrat');

            if ($answer !== '') {
                return $answer;
            }
        } catch (Throwable $exception) {
            Log::warning('AI contract generation fallback triggered.', [
                'client' => $data['nom'] ?? null,
                'vehicle' => $data['voiture'] ?? null,
                'error' => $exception->getMessage(),
            ]);
        }

        return $this->buildContractFallback($data);
    }

    protected function askOpenAi(string $message, string $context): string
    {
        $apiKey = trim((string) config('openai.api_key'));

        if ($apiKey === '') {
            return '';
        }

        $response = $this->openAiRequest($apiKey)->post(
            $this->openAiUrl('/chat/completions'),
            [
                'model' => config('openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt($context)],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.3,
            ]
        );

        if (! $response->successful()) {
            Log::warning('OpenAI chat request failed.', [
                'context' => $context,
                'status' => $response->status(),
                'error' => $response->json('error.message'),
            ]);

            return '';
        }

        return trim((string) $response->json('choices.0.message.content', ''));
    }

    protected function openAiRequest(string $apiKey): PendingRequest
    {
        $request = Http::timeout((int) config('openai.request_timeout', 20))
            ->acceptJson()
            ->withToken($apiKey);

        if ($organization = trim((string) config('openai.organization'))) {
            $request = $request->withHeaders(['OpenAI-Organization' => $organization]);
        }

        if ($project = trim((string) config('openai.project'))) {
            $request = $request->withHeaders(['OpenAI-Project' => $project]);
        }

        return $request;
    }

    protected function openAiUrl(string $path): string
    {
        $baseUri = rtrim((string) (config('openai.base_uri') ?: 'https://api.openai.com/v1'), '/');

        return $baseUri.'/'.ltrim($path, '/');
    }

    protected function systemPrompt(string $context): string
    {
        return match ($context) {
            'contrat' => "Tu es un assistant juridique spécialisé en contrats de location de voiture au Sénégal. Réponds clairement, avec un ton professionnel et structuré.",
            'finance' => "Tu es un assistant financier. Réponds avec des explications simples, concrètes et fiables.",
            default => <<<PROMPT
Tu es l'assistant officiel d'AE-FAGARU, une auto-école premium basée à Dakar, Sénégal.

Informations fiables à utiliser :
- Téléphones : 77 531 65 96 / 78 126 27 19
- Email : contact@fagaru.com
- Horaires habituels : lundi à samedi, de 8h à 18h
- Ville : Dakar, Sénégal
- Domaine : renseignements, devis, inscription, accompagnement et suivi autour de la formation de conduite

Consignes :
- Réponds toujours en français, avec un ton clair, rassurant et professionnel.
- Donne des réponses courtes mais utiles, orientées action.
- Si une information chiffrée ou administrative n'est pas certaine, dis-le franchement et invite l'utilisateur à contacter l'équipe.
- N'invente jamais un détail absent.
PROMPT,
        };
    }

    protected function ruleBasedAnswer(string $message, string $context): ?string
    {
        if ($context !== 'general') {
            return null;
        }

        $message = mb_strtolower($message);

        if (preg_match('/\b(bonjour|salut|bonsoir|hello)\b/u', $message)) {
            return "Bonjour. Je peux vous aider pour les tarifs, l'inscription, les horaires, les documents utiles et les contacts AE-FAGARU.";
        }

        if (preg_match('/(prix|tarif|co[uû]t|montant|paiement|combien)/u', $message)) {
            return "AE-FAGARU propose plusieurs formules selon votre besoin. Je n'ai pas la grille tarifaire complète confirmée en temps réel, donc pour un montant exact ou une offre en cours, le plus fiable est d'appeler le 77 531 65 96 ou le 78 126 27 19, ou de demander un devis.";
        }

        if (preg_match('/(horaire|horaires|heure|ouvert|ouverture|fermeture|disponibilit|planning|rendez[- ]?vous)/u', $message)) {
            return "AE-FAGARU vous accueille habituellement du lundi au samedi, de 8h à 18h. Pour confirmer un créneau précis ou une disponibilité, contactez directement l'équipe au 77 531 65 96.";
        }

        if (preg_match('/(inscription|inscrire|m.?inscrire|comment.*inscrire|admission|d[ée]marche)/u', $message)) {
            return "Pour vous inscrire, le plus simple est de contacter l'équipe ou de demander un devis afin d'être orienté vers la bonne formule. En général, préparez votre pièce d'identité et vos coordonnées, puis AE-FAGARU vous indique la suite des étapes selon votre situation.";
        }

        if (preg_match('/(document|pi[eè]ce|papier|dossier|carte|identit[ée])/u', $message)) {
            return "Pour constituer votre dossier, prévoyez au minimum une pièce d'identité valide et vos coordonnées. Selon la formule choisie, l'équipe peut demander des éléments complémentaires, donc le mieux est de confirmer la liste exacte auprès d'AE-FAGARU au 77 531 65 96.";
        }

        if (preg_match('/(contact|t[ée]l[ée]phone|num[ée]ro|appeler|email|mail)/u', $message)) {
            return "Vous pouvez joindre AE-FAGARU au 77 531 65 96 ou au 78 126 27 19, et écrire à contact@fagaru.com.";
        }

        if (preg_match('/(o[uù]|adresse|localisation|situ[ée]|situe|dakar)/u', $message)) {
            return "AE-FAGARU est basée à Dakar, au Sénégal. Pour l'adresse exacte ou un point de rendez-vous, le plus sûr est de contacter directement l'équipe au 77 531 65 96.";
        }

        if (preg_match('/(formation|cours|permis|conduite|auto[- ]?[ée]cole|service|offre)/u', $message)) {
            return "AE-FAGARU accompagne les candidats autour de la formation de conduite, de l'inscription, de l'orientation et du suivi. Si vous me dites ce que vous cherchez exactement, je peux vous orienter vers les démarches utiles ou le bon contact.";
        }

        if (preg_match('/(devis|estimation|offre personnalis[ée]e)/u', $message)) {
            return "Oui, vous pouvez demander un devis ou une orientation personnalisée. Si vous voulez une réponse rapide, appelez le 77 531 65 96 ou le 78 126 27 19 et précisez la formule qui vous intéresse.";
        }

        return null;
    }

    protected function defaultFallback(string $context): string
    {
        return match ($context) {
            'finance' => "Je peux vous aider sur les notions financières générales, mais pour un chiffre confirmé ou un dossier précis, il vaut mieux faire valider l'information par l'équipe AE-FAGARU.",
            'contrat' => "Je peux préparer un contrat type, mais je n'ai pas pu générer une version détaillée pour le moment.",
            default => "Je peux vous aider sur les tarifs, l'inscription, les horaires, les documents utiles et les contacts AE-FAGARU. Si votre demande est très spécifique, l'équipe peut la confirmer rapidement au 77 531 65 96.",
        };
    }

    protected function buildContractFallback(array $data): string
    {
        $nom = $data['nom'] ?? 'Client';
        $email = $data['email'] ?? 'Non renseigné';
        $telephone = $data['telephone'] ?? 'Non renseigné';
        $dateNaissance = $data['date_naissance'] ?? 'Non renseignée';
        $lieuNaissance = $data['lieu_naissance'] ?? 'Non renseigné';
        $pieceIdentite = $data['piece_identite'] ?? 'Non renseignée';
        $voiture = $data['voiture'] ?? 'Non renseignée';
        $dateDebut = $data['date_debut'] ?? 'Non renseignée';
        $dateFin = $data['date_fin'] ?? 'Non renseignée';
        $tarif = number_format((float) ($data['tarif'] ?? 0), 0, ',', ' ');
        $montantTotal = number_format((float) ($data['montant_total'] ?? 0), 0, ',', ' ');

        return <<<TEXT
CONTRAT TYPE DE LOCATION DE VOITURE

1. Parties
Le présent contrat est établi entre AE-FAGARU et {$nom}.
Email : {$email}
Téléphone : {$telephone}
Date de naissance : {$dateNaissance}
Lieu de naissance : {$lieuNaissance}
Pièce d'identité : {$pieceIdentite}

2. Objet
Le présent contrat a pour objet la mise à disposition du véhicule suivant : {$voiture}.

3. Durée
La location débute le {$dateDebut} et prend fin le {$dateFin}.

4. Conditions financières
Tarif journalier : {$tarif} FCFA
Montant total prévu : {$montantTotal} FCFA
Les modalités exactes de règlement et d'échéance doivent être confirmées par AE-FAGARU.

5. Caution
Une caution peut être demandée selon le véhicule et le dossier. Son montant et ses conditions doivent être précisés avant signature.

6. Obligations du locataire
Le locataire s'engage à utiliser le véhicule de manière prudente, à respecter le code de la route et à restituer le véhicule dans l'état convenu, sous réserve de l'usure normale.

7. Carburant et restitution
Le niveau de carburant et l'état du véhicule doivent être vérifiés au départ et au retour. Toute anomalie doit être signalée immédiatement.

8. Retard, incident et pénalités
Tout retard de restitution, sinistre ou usage non conforme peut entraîner des frais complémentaires selon les conditions validées par AE-FAGARU.

9. Litiges
Les parties privilégient un règlement amiable. À défaut, le litige relève des juridictions compétentes au Sénégal.

10. Signatures
Fait pour servir et valoir ce que de droit.

Signature AE-FAGARU : __________________
Signature du client : __________________
TEXT;
    }
}

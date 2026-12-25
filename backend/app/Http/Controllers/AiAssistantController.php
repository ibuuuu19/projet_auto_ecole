<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiAssistantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only('generateContract');
    }

    public function chat(Request $request, AiService $ai)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
            'context' => 'nullable|string|max:50',
        ]);

        $context = $request->context ?? 'general';
        $answer = $ai->chat($request->message, $context);

        try {
            AiConversation::create([
                'user_id' => Auth::id(),
                'context' => $context,
                'user_message' => $request->message,
                'ai_message' => $answer,
            ]);
        } catch (Throwable $exception) {
            Log::warning('Unable to persist AI conversation.', [
                'context' => $context,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'answer' => $answer,
        ]);
    }

    public function generateContract(Request $request, AiService $ai)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'date_naissance' => 'nullable|string|max:50',
            'lieu_naissance' => 'nullable|string|max:255',
            'piece_identite' => 'required|string|max:255',
            'voiture' => 'required|string|max:255',
            'date_debut' => 'required|string|max:50',
            'date_fin' => 'required|string|max:50',
            'tarif' => 'required|numeric',
            'montant_total' => 'required|numeric',
        ]);

        $text = $ai->generateContract($request->all());

        try {
            AiConversation::create([
                'user_id' => Auth::id(),
                'context' => 'contrat',
                'user_message' => "Génère un contrat pour {$request->nom} / {$request->voiture}",
                'ai_message' => $text,
            ]);
        } catch (Throwable $exception) {
            Log::warning('Unable to persist generated contract conversation.', [
                'client' => $request->nom,
                'vehicle' => $request->voiture,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'contrat' => $text,
        ]);
    }
}

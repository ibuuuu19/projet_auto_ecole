<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use OpenAI\Laravel\Facades\OpenAI;


class AdminContactController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:access-admin-area');
        
    }

    /**
     * Liste des messages
     */
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = (string) $request->status;

            if (in_array($status, ['new', 'answered', 'ai_replied', 'closed'], true)) {
                $query->where('status', $status);
            }
        }

        $contacts = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::where('is_read', false)->count(),
            'new' => Contact::where('status', 'new')->count(),
            'answered' => Contact::whereIn('status', ['answered', 'ai_replied'])->count(),
            'closed' => Contact::where('status', 'closed')->count(),
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    /**
     *   Inbox
     */
    public function inbox(Request $request)
    {
        $q = Contact::query();

        if($request->search){
            $q->where('name','like',"%{$request->search}%")
            ->orWhere('email','like',"%{$request->search}%");
        }

        if($request->status){
            $q->where('status',$request->status);
        }

        if($request->tag){
            $q->where('tag',$request->tag);
        }

        $contacts = $q->latest()->paginate(20);

        return view('admin.contacts.inbox', compact('contacts'));
    }


    /**
     * Voir un message
     */
    public function show(Contact $contact)
    {
        // Marquer comme lu
        $contact->update(['is_read' => true]);

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Répondre au message
     */
    public function reply(Request $request, Contact $contact)
    {
        $request->validate([
            'reply' => 'required|string|min:5'
        ]);

        Mail::raw($request->reply, function ($m) use ($contact) {
            $m->to($contact->email)
              ->subject("Réponse AE-FAGARU");
        });


        $contact->update([
            'ai_reply' => $request->reply,
            'status' => 'answered'
        ]);


        return back()->with('success', 'Réponse envoyée au client');
    }

    /**
     * Réponse automatique IA
     */
    public function aiReply(Contact $contact)
    {
        // Sécurité si API non configurée
        if (!config('openai.api_key')) {
            return response()->json([
                'error' => 'OpenAI API non configurée'
            ], 500);
        }

        try {
            $prompt = "
Tu es le support client professionnel de l’auto-école AE-FAGARU.
Message client :
Nom: {$contact->name}
Email: {$contact->email}
Sujet: {$contact->subject}
Message: {$contact->message}

Rédige une réponse courte, professionnelle, polie et claire.
";

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4.1-mini', // modèle stable
                'messages' => [
                    ['role' => 'system', 'content' => 'Tu es un agent support client professionnel.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            $reply = $response->choices[0]->message->content ?? null;

            if ($reply) {
                $contact->update([
                    'ai_reply' => $reply,
                    'status' => 'ai_replied'
                ]);
            }

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Exception $e) {
            Log::error("AI Reply Error: " . $e->getMessage());

            return response()->json([
                'error' => 'Erreur IA'
            ], 500);
        }
    }

 
    /**
     * Supprimer un message
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return back()->with('success', 'Message supprimé');
    }
}

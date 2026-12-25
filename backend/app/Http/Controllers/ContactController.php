<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Affiche le formulaire de contact
     */
    public function index()
    {
        return view('contact.index');
    }

    /**
     * Envoi du message de contact
     */
    

   public function send(Request $request)
{
    $validated = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'subject' => 'required|in:registration,pricing,schedule,license,other',
        'message' => 'required|string|min:10',
    ]);

    try {
        // ✅ Save in DB
        $contact = Contact::create($validated);

        // ✅ Send mail to admin
        Mail::to(config('mail.from.address'))
            ->send(new ContactMail($validated));

        // ✅ AUTO IA REPLY (OPTIONNEL)
        try {
            $aiReply = $this->aiReply($contact);

            if ($aiReply) {
                $contact->update([
                    'ai_reply' => $aiReply,
                    'status'   => 'ai_replied'
                ]);
            }
        } catch (\Exception $e) {
            Log::error("AI Reply error: " . $e->getMessage());
            // ❗ On ne bloque pas l'utilisateur
        }

    } catch (\Exception $e) {
        Log::error('Erreur Contact Mail : ' . $e->getMessage());

        return back()->with('error',
            "Une erreur est survenue lors de l'envoi. Réessayez plus tard."
        );
    }

    return back()->with('success', __('contact.success'));
}


}

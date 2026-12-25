<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Notifications\InvitationClientNotification;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* ===================== INDEX ===================== */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->is_admin, 403, __('clients.access_denied_list'));

        $query = Client::query();

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('piece_identite', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate(15)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    /* ===================== CREATE ===================== */
    public function create()
    {
        abort_unless(Auth::user()->is_admin, 403, __('clients.access_denied_create'));

        return view('clients.create');
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->is_admin, 403);

        $validated = $request->validate([
            'user_id'         => 'nullable|exists:users,id',
            'nom'             => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'piece_identite'  => 'required|string|unique:clients,piece_identite',
            'telephone'       => 'nullable|string|max:20',
            'date_naissance'  => 'nullable|date',
            'lieu_naissance'  => 'nullable|string|max:255',
        ]);

        // 1️⃣ Créer l'utilisateur client
        $user = User::create([
            'name'     => $validated['nom'],
            'email'    => $validated['email'],
            'password' => Hash::make(Str::random(16)),
        ]);

        // 2️⃣ Créer le client lié AU user
        Client::create([
            'user_id'         => $user->id,
            'nom'             => $validated['nom'],
            'email'           => $validated['email'],
            'piece_identite'  => $validated['piece_identite'],
            'telephone'       => $validated['telephone'] ?? null,
            'date_naissance'  => $validated['date_naissance'] ?? null,
            'lieu_naissance'  => $validated['lieu_naissance'] ?? null,
        ]);

        // 3️⃣ Invitation email
        Password::sendResetLink(['email' => $user->email]);
        $user->notify(new InvitationClientNotification($user));

        return redirect()
            ->route('clients.index')
            ->with('success', __('clients.added_success', ['name' => $validated['nom']]));
    }

    /* ===================== SHOW ===================== */
    public function show(Client $client)
    {
        abort_unless(Auth::user()->is_admin, 403);

        return view('clients.show', compact('client'));
    }

    /* ===================== EDIT ===================== */
    public function edit(Client $client)
    {
        abort_unless(Auth::user()->is_admin, 403);

        return view('clients.edit', compact('client'));
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, Client $client)
    {
        abort_unless(Auth::user()->is_admin, 403);

        $validated = $request->validate([
            'nom'             => 'required|string|max:255',
            'email'           => 'required|email|unique:clients,email,' . $client->id,
            'piece_identite'  => 'required|string|unique:clients,piece_identite,' . $client->id,
            'telephone'       => 'nullable|string|max:20',
            'date_naissance'  => 'nullable|date',
            'lieu_naissance'  => 'nullable|string|max:255',
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', __('clients.updated_success', ['name' => $client->nom]));
    }

    /* ===================== DESTROY ===================== */
    public function destroy(Client $client)
    {
        abort_unless(Auth::user()->is_admin, 403, __('clients.access_denied_delete'));

        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', __('clients.deleted_success', ['name' => $client->nom]));
    }

    

  
}

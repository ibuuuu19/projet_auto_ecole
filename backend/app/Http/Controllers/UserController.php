<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Protection globale : auth + admin
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Liste des utilisateurs + recherche
     * @param Request $request
     */
    public function index(Request $request)
{
    $query = User::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $users = $query->latest()->paginate(10)->withQueryString();

    return view('user.index', compact('users'));
}

    /**
     * Formulaire création utilisateur
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Enregistrement utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', __('users.messages.created'));
    }

    /**
     * Affichage utilisateur
     */
    public function show(User $user)
    {
        return view('user.show', compact('user'));
    }

    /**
     * Formulaire édition utilisateur
     */
    public function edit(User $user)
    {
        if ($user->is_principal_admin && !Auth::user()->is_principal_admin) {
            abort(403, __('users.messages.forbidden'));
        }

        return view('user.edit', compact('user'));
    }

    /**
     * Mise à jour utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with(
                'success',
                __('users.messages.updated', ['name' => $user->name])
            );
    }

    /**
     * Suppression utilisateur
     */
    public function destroy(User $user)
    {
        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return redirect()->back()
                ->with('error', __('users.messages.delete_self'));
        }

        if ($user->is_principal_admin && !$authUser->is_principal_admin) {
            return redirect()->back()
                ->with('error', __('users.messages.delete_forbidden'));
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with(
                'success',
                __('users.messages.deleted', ['name' => $user->name])
            );
    }
}

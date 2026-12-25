<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PrincipalAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'super.admin']);
    }

    /**
     * Liste des administrateurs
     */
    public function index()
    {
        $admins = User::where('is_admin', true)->orderBy('id')->get();
        return view('admin.principal.index', compact('admins'));
    }

    /**
     * Formulaire création admin
     */
    public function create()
    {
        return view('admin.principal.create');
    }

    /**
     * Enregistrement admin
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'role' => 'required|in:admin,principal',
    ]);

    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'is_admin' => true,
        'is_principal_admin' => $data['role'] === 'principal',
        'is_super_admin' => false,
        'email_verified_at' => now(),
    ]);

    return redirect()
        ->route('principal.admins.index')
        ->with('success', __('admins.created_success'));
}

    /**
     * Édition admin
     */
    public function edit(User $admin)
    {
        if (!$admin->is_admin) {
            abort(404);
        }

        return view('admin.principal.edit', compact('admin'));
    }

    /**
     * Mise à jour admin
     */
    public function update(Request $request, User $admin)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'is_admin' => 'required|boolean',
            'is_super_admin' => 'required|boolean',
        ]);

        // Empêche de retirer le dernier super admin
        if ($admin->is_super_admin && !$request->boolean('is_super_admin')) {
            $count = User::where('is_super_admin', true)->count();
            if ($count <= 1) {
                return back()->with('error', 'Impossible de retirer le dernier Super Admin.');
            }
        }

        $admin->update($data);

      return redirect()
    ->route('principal.admins.index')
    ->with('success', __('admins.success.updated'));
    }

    /**
     * Suppression admin
     */
    public function destroy(User $admin)
    {
        if ($admin->id === Auth::id()) {
    return back()->with('error', __('admins.errors.cannot_delete_self'));
    } 

    if ($admin->is_super_admin) {
        $count = User::where('is_super_admin', true)->count();
        if ($count <= 1) {
            return back()->with('error', __('admins.errors.cannot_delete_last_super'));
        }
    }

$admin->delete();

     return redirect()
    ->route('principal.admins.index')
    ->with('success', __('admins.success.deleted'));
    }
}

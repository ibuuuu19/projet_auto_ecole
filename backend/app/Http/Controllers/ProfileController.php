<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */

        public function index(Request $request)
    {
        $query = \App\Models\User::query()
            ->with('client')
            ->whereHas('client'); // uniquement ceux qui ont des infos client

        // 🔍 Recherche
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhereHas('client', function ($qc) use ($search) {
                    $qc->where('telephone', 'like', "%$search%")
                        ->orWhere('piece_identite', 'like', "%$search%")
                        ->orWhere('lieu_naissance', 'like', "%$search%");
                });
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('profile.index', compact('users'));
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function show()
    {
        // Logique pour afficher le profil de l'utilisateur 
        $user = Auth::user();
        return view('profile.show', compact('user'));

    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.show')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

   public function updatePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|max:2048',
    ]);

    $user = $request->user();

    if ($user->profile_photo && file_exists(public_path($user->profile_photo))) {
        unlink(public_path($user->profile_photo));
    }

    $filename = $request->file('profile_photo')->hashName();
    $request->file('profile_photo')->move(public_path('images/profile-photos'), $filename);
    $user->profile_photo = 'images/profile-photos/' . $filename;
    $user->save();

    return back()->with('success', __('photo mise à jour avec succès'));
}



// Afficher le formulaire de changement de mot de passe
public function password(Request $request): View
{
    return view('profile.password', [
        'user' => $request->user(),
    ]);
}

// Mettre à jour le mot de passe
public function updatePassword(Request $request): RedirectResponse
{
    $request->validate([
        'current_password'      => ['required', 'current_password'],
        'password'              => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $request->user()->update([
        'password' => Hash::make($request->password),
    ]);

    return back()->with('success', 'votre mot de passe a été mis à jour avec succès');
}



}

<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function confirmDelete()
    {
        return view('profile.delete');
    }

    // Suppression du compte
    public function delete(Request $request)
    {
        $request->validate([
            'password' => ['required'],
        ]);

        $user = auth()->user();

        // Vérification mot de passe
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->with('status', 'Mot de passe incorrect.')
                ->with('status_type', 'error');
        }

        // Logout propre
        Auth::logout();

        // Supprime le compte
        $user->delete();

        // Invalide la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('status', 'Votre compte a été supprimé définitivement.')
            ->with('status_type', 'success');
    }

    /**
     * Affiche la page de profil de l'utilisateur connecté.
     */
    public function show()
    {
        $user = auth()->user();
        $comments = $user->comments()->with('arrangement')->latest()->get();

        return view('profile.profile', [
            'user' => $user,
            'comments' => $comments
        ]);
    }

    /**
     * Met à jour les informations de l'utilisateur (nom, email, avatar).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validation des données
        $validatedData = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        // 2. Gestion de l'Avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'avatars/default_')) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->username = $validatedData['username'];
        $user->email = $validatedData['email'];

        $user->save();

        return redirect()->route('profile')
            ->with('status', 'Votre profil a été mis à jour avec succès.')
            ->with('status_type', 'success');
    }

    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'Mot de passe actuel incorrect.',
            ]);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'Mot de passe modifié avec succès.');
    }
}

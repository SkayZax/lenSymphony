<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Affiche la page de profil de l'utilisateur connecté.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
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
}

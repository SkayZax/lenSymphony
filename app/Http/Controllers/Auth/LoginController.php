<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    // Page de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Traitement login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('status', 'Connexion réussie')->with('status_type', 'success');
        }

        return back()
            ->with('status', 'Email ou mot de passe incorrect.')
            ->with('status_type', 'error')
            ->withInput();
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Déconnecté')->with('status_type', 'success');
    }

    // Page mot de passe oublié
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Envoyer lien réinitialisation
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required','email']]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Lien de réinitialisation envoyé !')->with('status_type', 'success');
        } else {
            return back()->withErrors(['email' => 'Impossible d’envoyer le lien'])->with('status_type', 'error');
        }
    }
}

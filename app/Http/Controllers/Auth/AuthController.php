<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /* ======================
        LOGIN
    ====================== */

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/')
                ->with('status', 'Connexion réussie')
                ->with('status_type', 'success');
        }

        return back()
            ->with('status', 'Email ou mot de passe incorrect.')
            ->with('status_type', 'error')
            ->withInput();
    }

    /* ======================
        REGISTER
    ====================== */

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:users,username'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', 'min:8'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // On prend toutes les erreurs et on les concatène
            $errors = implode('<br>', array_map(fn($v) => $v[0], $e->errors()));

            return back()
                ->with('status', $errors)
                ->with('status_type', 'error')
                ->withInput();
        }

        // Crée le compte
        $user = User::create([
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect('/')
            ->with('status', 'Compte créé avec succès 🎉')
            ->with('status_type', 'success');
    }

    /* ======================
        LOGOUT
    ====================== */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('status', 'Déconnecté')
            ->with('status_type', 'success');
    }

    /* ======================
        PASSWORD RESET
    ====================== */

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Lien de réinitialisation envoyé !')->with('status_type', 'success')
            : back()->with('status', 'Impossible d’envoyer le lien, le compte n\'existe pas')->with('status_type', 'error');
    }

    /* ======================
    RESET PASSWORD FORM
    ====================== */

    public function showResetForm($token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required','email'],
            'password' => ['required','confirmed','min:8'],
        ]);

        $reset = DB::table('password_resets')->where('email', $request->email)->where('token', $request->token)->first();

        if (!$reset) {
            return back()->with('status', 'Token invalide ou expiré')->with('status_type','error');
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('status', 'Utilisateur non trouvé')->with('status_type','error');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('status','Mot de passe réinitialisé !')->with('status_type','success');
    }
}

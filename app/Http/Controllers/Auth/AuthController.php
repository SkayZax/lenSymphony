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
            $messages = [
                'password.required'  => 'Le mot de passe est obligatoire.',
                'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
                'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.regex'     => 'Le mot de passe doit contenir au moins une majuscule, une minuscule et un chiffre.',
            ];

            $validated = $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:users,username'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => [
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
                ],
            ], $messages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // On prend toutes les erreurs et on les concatène
            $errors = implode(' ', array_map(fn($v) => $v[0], $e->errors()));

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

    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        // On récupère tous les tokens
        $resets = DB::table('password_resets')->get();

        // Cherche le token valide (hashé)
        $reset = null;
        foreach ($resets as $r) {
            if (Hash::check($request->token, $r->token)) {
                $reset = $r;
                break;
            }
        }

        if (!$reset) {
            return back()
                ->with('status', 'Token invalide ou expiré.')
                ->with('status_type', 'error');
        }

        $user = User::where('email', $reset->email)->first();
        if (!$user) {
            return back()
                ->with('status', 'Utilisateur non trouvé.')
                ->with('status_type', 'error');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Supprime le token
        DB::table('password_resets')->where('email', $reset->email)->delete();

        return redirect()->route('login')
            ->with('status', 'Mot de passe changé avec succès !')
            ->with('status_type', 'success');
    }

}

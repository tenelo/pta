<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\{User, LogActivite};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        // Vérifier si l'utilisateur existe
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['Aucun compte n\'est associé à cette adresse email.'],
            ]);
        }

        // Vérifier si le compte est actif
        if ($user->statut !== 'actif') {
            throw ValidationException::withMessages([
                'email' => ['Votre compte est ' . $user->statut . '. Contactez votre administrateur.'],
            ]);
        }

        // Tentative de connexion
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Mettre à jour la dernière connexion
            $user->update(['derniere_connexion' => now()]);
            
            // Logger la connexion
            LogActivite::log('connexion', null, [
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
                'organisation' => $user->organisation->nom
            ]);

            return redirect()->intended($this->redirectTo);
        }

        // Échec de connexion
        LogActivite::create([
            'user_id' => $user->id ?? null,
            'action' => 'tentative_connexion_echec',
            'details' => [
                'email' => $request->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now()
        ]);

        throw ValidationException::withMessages([
            'email' => ['Les identifiants fournis ne correspondent pas à nos enregistrements.'],
        ]);
    }

    public function logout(Request $request)
    {
        // Logger la déconnexion
        if (Auth::check()) {
            LogActivite::log('deconnexion', null, [
                'duree_session' => now()->diffInMinutes(auth()->user()->derniere_connexion ?? now()),
                'organisation' => auth()->user()->organisation->nom
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);
    }
}
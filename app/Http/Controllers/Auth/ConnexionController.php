<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Telephone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConnexionController extends Controller
{
    public function create(): View
    {
        if (Auth::check()) {
            return redirect()->to(self::espaceDe(Auth::user()));
        }

        return view('auth.connexion');
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'role' => ['required', 'in:convoyeur,voyageur'],
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Choisissez votre type de compte.',
            'role.in' => 'Le type de compte sélectionné est invalide.',
            'login.required' => 'Saisissez votre adresse e-mail ou votre numéro de téléphone.',
            'password.required' => 'Saisissez votre mot de passe.',
        ]);

        $identifiants = filter_var($donnees['login'], FILTER_VALIDATE_EMAIL)
            ? ['email' => $donnees['login']]
            : ['telephone' => Telephone::normaliser($donnees['login'])];

        $identifiants['role'] = $donnees['role'];
        $identifiants['password'] = $donnees['password'];

        if (! Auth::attempt($identifiants)) {
            return back()
                ->withErrors(['login' => 'Identifiants incorrects.'])
                ->onlyInput('login', 'role');
        }

        $request->session()->regenerate();

        return redirect()->to(self::espaceDe($request->user()));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public static function espaceDe(User $user): string
    {
        return match ($user->role) {
            'convoyeur' => route('convoyeur.accueil'),
            'voyageur' => route('voyageur.accueil'),
            default => url('/'),
        };
    }
}

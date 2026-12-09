<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Telephone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * E3-02 – Connexion et déconnexion (issue #15).
 *
 * Le login est au choix l'adresse e-mail ou le numéro de téléphone, dans un seul champ « login ».
 */
class ConnexionController extends Controller
{
    /**
     * Affiche la page de connexion.
     */
    public function create(): View
    {
        return view('auth.connexion');
    }

    /**
     * Vérifie le login et le mot de passe, puis envoie l'utilisateur vers son espace.
     */
    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Saisissez votre adresse e-mail ou votre numéro de téléphone.',
            'password.required' => 'Saisissez votre mot de passe.',
        ]);

        // Une adresse e-mail valide → on cherche par e-mail ; sinon → par téléphone (format commun).
        $identifiants = filter_var($donnees['login'], FILTER_VALIDATE_EMAIL)
            ? ['email' => $donnees['login']]
            : ['telephone' => Telephone::normaliser($donnees['login'])];

        // Pas d'option « se souvenir de moi » : la table users n'a pas de colonne remember_token (#14).
        if (! Auth::attempt($identifiants + ['password' => $donnees['password']])) {
            return back()
                ->withErrors(['login' => 'Identifiants incorrects.'])
                ->onlyInput('login');
        }

        // Nouvelle session après la connexion : protège contre le vol de session.
        $request->session()->regenerate();

        return redirect()->to(self::espaceDe($request->user()));
    }

    /**
     * Déconnecte l'utilisateur et le renvoie à l'accueil.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Adresse de l'espace d'un utilisateur, selon son rôle.
     */
    public static function espaceDe(User $user): string
    {
        return match ($user->role) {
            'convoyeur' => route('convoyeur.accueil'),
            'voyageur' => route('voyageur.accueil'),
            default => url('/'),
        };
    }
}

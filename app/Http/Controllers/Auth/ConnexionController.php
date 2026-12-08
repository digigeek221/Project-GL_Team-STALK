<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * E3-02 – Connexion et déconnexion (issue #15).
 *
 * Le login est l'adresse e-mail. Si le schéma validé utilise le téléphone,
 * il suffit de remplacer « email » par « telephone » dans store() et dans la vue.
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
        $identifiants = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Saisis ton adresse e-mail.',
            'email.email' => "Cette adresse e-mail n'est pas valide.",
            'password.required' => 'Saisis ton mot de passe.',
        ]);

        if (! Auth::attempt($identifiants, $request->boolean('se_souvenir'))) {
            return back()
                ->withErrors(['email' => 'Identifiants incorrects.'])
                ->onlyInput('email');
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

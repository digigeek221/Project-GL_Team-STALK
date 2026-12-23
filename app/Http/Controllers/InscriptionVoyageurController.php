<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscriptionVoyageurRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InscriptionVoyageurController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     */
    public function create(): View
    {
        return view('inscription.voyageur');
    }

    /**
     * Enregistrer le voyageur et le connecter automatiquement.
     */
    public function store(InscriptionVoyageurRequest $request): RedirectResponse
    {
        $donnees = $request->validated();

        $user = DB::transaction(function () use ($donnees) {
            return User::create([
                'role' => 'voyageur',
                'prenom' => $donnees['prenom'],
                'nom' => $donnees['nom'],
                'date_naissance' => $donnees['date_naissance'],
                'telephone' => $donnees['telephone'],
                'adresse_domicile' => $donnees['adresse_domicile'],
                'email' => $donnees['email'],
                'mot_de_passe_hash' => $donnees['password'],
            ]);
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('voyageur.accueil');
    }
}

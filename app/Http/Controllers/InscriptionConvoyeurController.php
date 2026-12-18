<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscriptionConvoyeurRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class InscriptionConvoyeurController extends Controller
{
    public function create(): View
    {
        return view('inscription.convoyeur');
    }

    public function store(InscriptionConvoyeurRequest $request): RedirectResponse
    {
        $donnees = $request->validated();

        $convoyeur = DB::transaction(function () use ($donnees): User {
            $convoyeur = User::create([
                'role' => 'convoyeur',
                'prenom' => $donnees['prenom'],
                'nom' => $donnees['nom'],
                'date_naissance' => $donnees['date_naissance'],
                'telephone' => $donnees['telephone'],
                'adresse_domicile' => $donnees['adresse_domicile'],
                'mot_de_passe_hash' => Hash::make($donnees['password']),
                'email' => $donnees['email'],
            ]);

            $convoyeur->voiture()->create([
                'marque' => $donnees['marque'],
                'nombre_places' => $donnees['nombre_places'],
                'climatisee' => (bool) $donnees['climatisee'],
            ]);

            return $convoyeur;
        });

        Auth::login($convoyeur);
        $request->session()->regenerate();

        return redirect()
            ->route('convoyeur.accueil')
            ->with('succes', "Bienvenue {$convoyeur->prenom}, votre compte convoyeur est créé.");
    }
}

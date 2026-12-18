<?php

namespace App\Http\Requests;

use App\Support\Telephone;
use Illuminate\Foundation\Http\FormRequest;

class InscriptionConvoyeurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $telephone = $this->input('telephone');

        if (is_string($telephone)) {
            $this->merge(['telephone' => Telephone::normaliser($telephone)]);
        }
    }

    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'telephone' => ['required', 'digits:9', 'unique:users,telephone'],
            'adresse_domicile' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'marque' => ['required', 'string', 'max:60'],
            'nombre_places' => ['required', 'integer', 'min:1', 'max:255'],
            'climatisee' => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'prenom.required' => 'Saisissez votre prénom.',
            'prenom.max' => 'Le prénom ne doit pas dépasser 80 caractères.',
            'nom.required' => 'Saisissez votre nom.',
            'nom.max' => 'Le nom ne doit pas dépasser 80 caractères.',
            'date_naissance.required' => 'Saisissez votre date de naissance.',
            'date_naissance.date' => 'La date de naissance n’est pas valide.',
            'date_naissance.before' => 'La date de naissance doit être passée.',
            'telephone.required' => 'Saisissez votre numéro de téléphone.',
            'telephone.digits' => 'Le téléphone doit contenir 9 chiffres, avec ou sans indicatif.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'adresse_domicile.required' => 'Saisissez votre adresse de domicile.',
            'adresse_domicile.max' => 'L’adresse ne doit pas dépasser 255 caractères.',
            'email.required' => 'Saisissez votre adresse e-mail.',
            'email.email' => 'Saisissez une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Saisissez un mot de passe.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'marque.required' => 'Saisissez la marque de votre voiture.',
            'marque.max' => 'La marque ne doit pas dépasser 60 caractères.',
            'nombre_places.required' => 'Indiquez le nombre de places disponibles.',
            'nombre_places.integer' => 'Le nombre de places doit être un nombre entier.',
            'nombre_places.min' => 'Votre voiture doit proposer au moins une place.',
            'nombre_places.max' => 'Le nombre de places ne peut pas dépasser 255.',
            'climatisee.required' => 'Indiquez si votre voiture est climatisée.',
            'climatisee.in' => 'Choisissez oui ou non pour la climatisation.',
        ];
    }
}

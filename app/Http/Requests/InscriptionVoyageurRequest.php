<?php

namespace App\Http\Requests;

use App\Support\Telephone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InscriptionVoyageurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'telephone' => Telephone::normaliser(
                (string) $this->input('telephone')
            ),
        ]);
    }

    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:80'],

            'nom' => ['required', 'string', 'max:80'],

            'date_naissance' => ['required', 'date', 'before:today'],

            'telephone' => [
                'required',
                'digits:9',
                Rule::unique('users', 'telephone')
                    ->where(fn ($query) => $query->where('role', 'voyageur')),
            ],

            'adresse_domicile' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->where(fn ($query) => $query->where('role', 'voyageur')),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'prenom.required' => 'Le prénom est obligatoire.',
            'nom.required' => 'Le nom est obligatoire.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd’hui.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.digits' => 'Le numéro doit contenir exactement 9 chiffres.',
            'adresse_domicile.required' => 'L’adresse est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ];
    }
}

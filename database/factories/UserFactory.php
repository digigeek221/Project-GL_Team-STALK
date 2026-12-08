<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'role' => fake()->randomElement([
                'convoyeur',
                'voyageur',
                'administrateur',
            ]),
            'prenom' => fake()->firstName(),
            'nom' => fake()->lastName(),
            'date_naissance' => fake()->date(),
            'telephone' => fake()->unique()->numerify('77#######'),
            'adresse_domicile' => fake()->address(),
            'email' => fake()->unique()->safeEmail(),
            'mot_de_passe_hash' => Hash::make('password'),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/* Compte de test Laravel. GRADIN ne l'appelle pas : le site n'a pas de login. */
class UserFactory extends Factory
{
    /* Mot de passe réutilisé pour ne pas le hasher à chaque utilisateur. */
    protected static ?string $password;

    /* Nom, e-mail unique, e-mail déjà vérifié, mot de passe « password ». */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /* Variante : l'e-mail n'est pas encore vérifié. */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

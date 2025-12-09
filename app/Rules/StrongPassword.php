<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Vérifie :
        // - Longueur minimale de 12 caractères
        // - Au moins une lettre majuscule
        // - Au moins une lettre minuscule
        // - Au moins un chiffre
        // - Au moins un caractère spécial
        if (
            strlen($value) < 12 ||
            !preg_match('/[A-Z]/', $value) ||
            !preg_match('/[a-z]/', $value) ||
            !preg_match('/[0-9]/', $value) ||
            !preg_match('/[^A-Za-z0-9]/', $value)
        ) {
            $fail('Le mot de passe ne respecte pas les critères de sécurité.');
        }
    }
}

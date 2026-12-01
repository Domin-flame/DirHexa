<?php
declare(strict_types=1);

namespace App\Domain\Employee;

// Objet-valeur : numéro camerounais normalisé en +237XXXXXXXXX
// Règle à confirmer : 9 chiffres, commençant par 6 (mobile) ou 2 (fixe)
final readonly class PhoneNumber
{
    public string $value;

    public function __construct(string $raw)
    {
        $digits = preg_replace('/[\s.\-()]/', '', $raw) ?? '';
        $digits = preg_replace('/^(\+237|00237|237)/', '', $digits) ?? '';

        if (preg_match('/^[62]\d{8}$/', $digits) !== 1) {
            throw new InvalidPhoneNumber("Numéro invalide : $raw");
        }
        $this->value = '+237' . $digits;
    }
}

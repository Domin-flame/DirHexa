<?php
declare(strict_types=1);

namespace App\Domain\Employee;

// Objet-valeur : un email valide, toujours en minuscules
final readonly class Email
{
    public string $value;

    public function __construct(string $raw)
    {
        $clean = strtolower(trim($raw));
        if (filter_var($clean, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidEmail("Email invalide : $raw");
        }
        $this->value = $clean;
    }
}

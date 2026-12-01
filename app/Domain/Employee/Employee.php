<?php
declare(strict_types=1);

namespace App\Domain\Employee;

// L'entité métier : pas un Model Eloquent, aucune dépendance à Laravel
final readonly class Employee
{
    public function __construct(
        public ?int $id,
        public string $firstName,
        public string $lastName,
        public Email $email,
        public PhoneNumber $phone,
        public string $department,
        public string $position,
        public bool $archived = false,
    ) {
        $required = [
            'prénom' => $firstName, 'nom' => $lastName,
            'département' => $department, 'poste' => $position,
        ];
        foreach ($required as $label => $value) {
            if (trim($value) === '') {
                throw new InvalidEmployeeData("Le champ $label est obligatoire.");
            }
        }
    }

    public function withId(int $id): self
    {
        return new self($id, $this->firstName, $this->lastName, $this->email,
            $this->phone, $this->department, $this->position, $this->archived);
    }

    // Règle métier : on archive, on ne supprime pas
    public function archive(): self
    {
        return new self($this->id, $this->firstName, $this->lastName, $this->email,
            $this->phone, $this->department, $this->position, true);
    }
}

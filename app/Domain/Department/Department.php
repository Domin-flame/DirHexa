<?php
declare(strict_types=1);

namespace App\Domain\Department;

final readonly class Department
{
    public string $name;

    public function __construct(public ?int $id, string $name)
    {
        $clean = trim($name);
        if ($clean === '' || mb_strlen($clean) > 50) {
            throw new InvalidDepartmentName('Le nom du département doit faire entre 1 et 50 caractères.');
        }
        $this->name = $clean;
    }

    public function withId(int $id): self
    {
        return new self($id, $this->name);
    }
}

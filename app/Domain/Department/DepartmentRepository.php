<?php
declare(strict_types=1);

namespace App\Domain\Department;

// PORT de sortie pour les départements
interface DepartmentRepository
{
    public function save(Department $department): Department;

    public function findById(int $id): ?Department;

    // Insensible à la casse : « rh » retrouve « RH »
    public function findByName(string $name): ?Department;

    /** @return Department[] */
    public function all(): array;

    public function delete(int $id): void;
}

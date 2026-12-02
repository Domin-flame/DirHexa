<?php
declare(strict_types=1);

namespace App\Domain\Employee;

// PORT de sortie : le cœur métier décrit ce dont il a besoin,
// Eloquent (ou autre chose) viendra l'implémenter.
interface EmployeeRepository
{
    public function save(Employee $employee): Employee;

    public function findById(int $id): ?Employee;

    public function findByEmail(Email $email): ?Employee;

    /** @return Employee[] */
    public function search(?string $query, ?string $department, bool $includeArchived): array;

    public function delete(int $id): void;

    public function countInDepartment(string $department): int;
}

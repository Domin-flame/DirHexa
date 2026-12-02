<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Employee\{Email, Employee, EmployeeRepository};

// Adaptateur pour les tests : pas de base, pas de Laravel
final class InMemoryEmployeeRepository implements EmployeeRepository
{
    /** @var array<int, Employee> */
    private array $items = [];
    private int $nextId = 1;

    public function save(Employee $employee): Employee
    {
        $saved = $employee->id === null ? $employee->withId($this->nextId++) : $employee;
        $this->items[$saved->id] = $saved;
        return $saved;
    }

    public function findById(int $id): ?Employee
    {
        return $this->items[$id] ?? null;
    }

    public function findByEmail(Email $email): ?Employee
    {
        foreach ($this->items as $e) {
            if ($e->email->value === $email->value) return $e;
        }
        return null;
    }

    public function search(?string $query, ?string $department, bool $includeArchived): array
    {
        $q = $query === null ? null : mb_strtolower(trim($query));
        $found = array_filter($this->items, function (Employee $e) use ($q, $department, $includeArchived) {
            if (!$includeArchived && $e->archived) return false;
            if ($department !== null && $department !== '' && $e->department !== $department) return false;
            if ($q !== null && $q !== '') {
                $hay = mb_strtolower("{$e->firstName} {$e->lastName} {$e->email->value}");
                if (!str_contains($hay, $q)) return false;
            }
            return true;
        });
        return array_values($found);
    }

    public function delete(int $id): void
    {
        unset($this->items[$id]);
    }

    public function countInDepartment(string $department): int
    {
        return count(array_filter($this->items, fn (Employee $e) => $e->department === $department));
    }
}

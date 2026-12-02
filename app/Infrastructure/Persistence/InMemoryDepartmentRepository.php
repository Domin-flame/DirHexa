<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Department\{Department, DepartmentRepository};

final class InMemoryDepartmentRepository implements DepartmentRepository
{
    /** @var array<int, Department> */
    private array $items = [];
    private int $nextId = 1;

    public function save(Department $department): Department
    {
        $saved = $department->id === null ? $department->withId($this->nextId++) : $department;
        $this->items[$saved->id] = $saved;
        return $saved;
    }

    public function findById(int $id): ?Department
    {
        return $this->items[$id] ?? null;
    }

    public function findByName(string $name): ?Department
    {
        foreach ($this->items as $d) {
            if (mb_strtolower($d->name) === mb_strtolower(trim($name))) return $d;
        }
        return null;
    }

    public function all(): array
    {
        $list = array_values($this->items);
        usort($list, fn (Department $a, Department $b) => strcmp($a->name, $b->name));
        return $list;
    }

    public function delete(int $id): void
    {
        unset($this->items[$id]);
    }
}

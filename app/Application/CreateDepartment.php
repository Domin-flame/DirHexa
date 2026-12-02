<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Department\{Department, DepartmentRepository, DuplicateDepartment};

final class CreateDepartment
{
    public function __construct(private DepartmentRepository $departments) {}

    public function execute(string $name): Department
    {
        $department = new Department(null, $name);
        if ($this->departments->findByName($department->name) !== null) {
            throw new DuplicateDepartment("Le département « {$department->name} » existe déjà.");
        }
        return $this->departments->save($department);
    }
}

<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Department\{DepartmentInUse, DepartmentNotFound, DepartmentRepository};
use App\Domain\Employee\EmployeeRepository;

final class DeleteDepartment
{
    public function __construct(
        private DepartmentRepository $departments,
        private EmployeeRepository $employees,
    ) {}

    // Règle métier : on ne supprime pas un département qui a encore des employés
    public function execute(int $id): void
    {
        $department = $this->departments->findById($id)
            ?? throw new DepartmentNotFound("Département $id introuvable.");

        $count = $this->employees->countInDepartment($department->name);
        if ($count > 0) {
            throw new DepartmentInUse("Impossible : $count employé(s) sont rattachés à « {$department->name} ».");
        }
        $this->departments->delete($id);
    }
}

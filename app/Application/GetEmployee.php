<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Employee\{Employee, EmployeeNotFound, EmployeeRepository};

final class GetEmployee
{
    public function __construct(private EmployeeRepository $repo) {}

    public function execute(int $id): Employee
    {
        return $this->repo->findById($id) ?? throw new EmployeeNotFound("Employé $id introuvable.");
    }
}

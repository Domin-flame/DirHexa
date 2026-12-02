<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Department\{DepartmentRepository, UnknownDepartment};
use App\Domain\Employee\{DuplicateEmail, Email, Employee, EmployeeNotFound, EmployeeRepository, PhoneNumber};

final class UpdateEmployee
{
    public function __construct(
        private EmployeeRepository $repo,
        private DepartmentRepository $departments,
    ) {}

    public function execute(
        int $id, string $firstName, string $lastName, string $email,
        string $phone, string $department, string $position,
    ): Employee {
        $current = $this->repo->findById($id)
            ?? throw new EmployeeNotFound("Employé $id introuvable.");

        $emailVo = new Email($email);
        $other = $this->repo->findByEmail($emailVo);
        if ($other !== null && $other->id !== $id) {
            throw new DuplicateEmail("Cet email est déjà utilisé : {$emailVo->value}");
        }
        $dept = $this->departments->findByName($department)
            ?? throw new UnknownDepartment("Département inconnu : $department");

        return $this->repo->save($current->withDetails(
            $firstName, $lastName, $emailVo, new PhoneNumber($phone), $dept->name, $position,
        ));
    }
}

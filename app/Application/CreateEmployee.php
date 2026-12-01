<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Employee\{DuplicateEmail, Email, Employee, EmployeeRepository, PhoneNumber};

final class CreateEmployee
{
    public function __construct(private EmployeeRepository $repo) {}

    public function execute(
        string $firstName, string $lastName, string $email,
        string $phone, string $department, string $position,
    ): Employee {
        $emailVo = new Email($email);
        if ($this->repo->findByEmail($emailVo) !== null) {
            throw new DuplicateEmail("Cet email est déjà utilisé : {$emailVo->value}");
        }

        return $this->repo->save(new Employee(
            null, $firstName, $lastName, $emailVo,
            new PhoneNumber($phone), $department, $position,
        ));
    }
}

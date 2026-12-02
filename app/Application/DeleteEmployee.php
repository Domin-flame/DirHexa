<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Employee\{EmployeeNotArchived, EmployeeNotFound, EmployeeRepository};

final class DeleteEmployee
{
    public function __construct(private EmployeeRepository $repo) {}

    // Règle métier : seul un employé archivé peut être supprimé définitivement
    public function execute(int $id): void
    {
        $employee = $this->repo->findById($id)
            ?? throw new EmployeeNotFound("Employé $id introuvable.");

        if (!$employee->archived) {
            throw new EmployeeNotArchived('Archive d\'abord cet employé avant de le supprimer.');
        }
        $this->repo->delete($id);
    }
}

<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Department\DepartmentRepository;

final class ListDepartments
{
    public function __construct(private DepartmentRepository $departments) {}

    /** @return \App\Domain\Department\Department[] */
    public function execute(): array
    {
        return $this->departments->all();
    }
}

<?php
declare(strict_types=1);

namespace App\Application;

use App\Domain\Employee\EmployeeRepository;

final class SearchEmployees
{
    public function __construct(private EmployeeRepository $repo) {}

    /** @return \App\Domain\Employee\Employee[] */
    public function execute(?string $query = null, ?string $department = null, bool $includeArchived = false): array
    {
        return $this->repo->search($query, $department, $includeArchived);
    }
}
